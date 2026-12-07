<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Spatie\Permission\PermissionRegistrar;

/**
 * Turns config/navigation.php into the menu the current user may see.
 */
class Navigation
{
    protected bool $showUpcoming;

    protected bool $isUpcomingRole;

    /** @var Collection<string, int> permission names that exist */
    protected Collection $existingPermissions;

    public function __construct(protected User $user)
    {
        $this->showUpcoming = (bool) config('navigation.show_upcoming', true);
        $this->isUpcomingRole = $user->hasRole(config('navigation.upcoming_role', 'Super Admin'));
        $this->existingPermissions = app(PermissionRegistrar::class)
            ->getPermissions()
            ->pluck('name')
            ->flip();
    }

    /**
     * The visible sections for the signed-in user. Built once per request
     * (the partial is included for the desktop sidebar and the offcanvas).
     *
     * @return array<int, array<string, mixed>>
     */
    public static function forCurrentUser(): array
    {
        return once(function () {
            $user = auth()->user();

            return $user instanceof User ? (new static($user))->sections() : [];
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function sections(): array
    {
        $sections = [];

        foreach (config('navigation.sections', []) as $section) {
            $items = array_values(array_filter(array_map(
                fn (array $item) => $this->item($item, $section['key']),
                $section['items'] ?? []
            )));

            if ($items === []) {
                continue;
            }

            $sections[] = [
                'key' => $section['key'],
                'title' => $section['title'],
                'items' => $items,
                'active' => collect($items)->contains('active', true),
            ];
        }

        return $sections;
    }

    /**
     * @return array<string, mixed>|null  null when the user can't see it
     */
    protected function item(array $item, string $prefix): ?array
    {
        $id = $prefix.'-'.Str::slug($item['label']);

        // Parent: visible when at least one child is.
        if (! empty($item['children'])) {
            $children = array_values(array_filter(array_map(
                fn (array $child) => $this->item($child, $id),
                $item['children']
            )));

            if ($children === []) {
                return null;
            }

            return [
                'id' => $id,
                'label' => $item['label'],
                'icon' => $item['icon'] ?? null,
                'url' => null,
                'upcoming' => false,
                'active' => collect($children)->contains('active', true),
                'badge' => $item['badge'] ?? null,
                'children' => $children,
            ];
        }

        $route = $item['route'] ?? null;
        $hasRoute = $route !== null && Route::has($route);
        $upcoming = ! $hasRoute;

        if ($upcoming && ! $this->showUpcoming) {
            return null;
        }

        if (! $this->allowed($item['permission'] ?? null, $upcoming)) {
            return null;
        }

        return [
            'id' => $id,
            'label' => $item['label'],
            'icon' => $item['icon'] ?? null,
            'url' => $hasRoute ? route($route) : null,
            'upcoming' => $upcoming,
            'active' => $hasRoute && request()->routeIs(...(array) ($item['active'] ?? $route)),
            'badge' => $item['badge'] ?? null,
            'children' => [],
        ];
    }

    protected function allowed(?string $permission, bool $upcoming): bool
    {
        if ($permission === null) {
            return ! $upcoming || $this->isUpcomingRole;
        }

        if ($this->existingPermissions->has($permission)) {
            return $this->user->can($permission);
        }

        // Permission not created yet: only preview upcoming items to the upcoming role.
        return $upcoming && $this->isUpcomingRole;
    }
}
