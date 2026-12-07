<?php

namespace App\Providers;

use App\Models\MyTask;
use App\Support\Navigation;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Sidebar menu + badge counts. The partial is included twice (desktop +
        // mobile offcanvas), so once() keeps the work to one run per request.
        View::composer('layouts.partials.sidebar-nav', function ($view) {
            $view->with([
                'navSections' => Navigation::forCurrentUser(),
                'navBadges' => once(fn () => $this->navBadges()),
            ]);
        });
    }

    /**
     * @return array<string, int>
     */
    protected function navBadges(): array
    {
        $user = auth()->user();

        if (! $user || ! $user->can('view tasks')) {
            return [];
        }

        return [
            // Open tasks the user created (pending + in progress), cached 60s.
            'open_tasks' => (int) Cache::remember(
                "nav.open_tasks.{$user->id}",
                60,
                fn () => MyTask::where('user_id', $user->id)
                    ->whereIn('status', ['pending', 'in_progress'])
                    ->count()
            ),
        ];
    }
}
