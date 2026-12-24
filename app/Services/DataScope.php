<?php

namespace App\Services;

use App\Models\BusinessUnit;
use App\Models\Organization;
use App\Models\PositionAssignment;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;

class DataScope
{
    public function applyToOrganizations(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->can('view all companies')) {
            return $query;
        }

        if ($user->can('view own company')) {
            return $query->where('organizations.id', $user->organization_id ?? 0);
        }

        return $query->where('organizations.created_by', $user->id);
    }

    public function canAccessOrganization(?User $user, Organization $organization): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->can('view all companies')) {
            return true;
        }

        if ($user->can('view own company')) {
            return $user->organization_id !== null
                && (int) $organization->id === (int) $user->organization_id;
        }

        return (int) $organization->created_by === (int) $user->id;
    }

    public function applyToBusinessUnits(Builder $query, ?User $user): Builder
    {
        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->can('view all companies')) {
            return $query;
        }

        if ($user->can('view own company')) {
            return $query->where('business_units.organization_id', $user->organization_id ?? 0);
        }

        if ($user->can('view own business unit')) {
            $businessUnitIds = $this->assignedBusinessUnitIds($user);

            if ($businessUnitIds === []) {
                return $query->whereRaw('1 = 0');
            }

            return $query->whereIn('business_units.id', $businessUnitIds);
        }

        return $query->where('business_units.created_by', $user->id);
    }

    public function canAccessBusinessUnit(?User $user, BusinessUnit $businessUnit): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->can('view all companies')) {
            return true;
        }

        if ($user->can('view own company')) {
            return $user->organization_id !== null
                && (int) $businessUnit->organization_id === (int) $user->organization_id;
        }

        if ($user->can('view own business unit')) {
            return in_array((int) $businessUnit->id, $this->assignedBusinessUnitIds($user), true);
        }

        return (int) $businessUnit->created_by === (int) $user->id;
    }

    /**
     * @return array<int, int>
     */
    protected function assignedBusinessUnitIds(User $user): array
    {
        $assignments = PositionAssignment::query()
            ->with(['position.branch', 'position.department.branch'])
            ->where('user_id', $user->id)
            ->where('assignment_type', 'permanent')
            ->whereNull('end_date')
            ->get();

        $businessUnitIds = [];

        foreach ($assignments as $assignment) {
            $position = $assignment->position;
            if (! $position) {
                continue;
            }

            $branch = $position->branch ?? $position->department?->branch;
            if ($branch?->business_unit_id) {
                $businessUnitIds[] = (int) $branch->business_unit_id;
            }
        }

        return array_values(array_unique($businessUnitIds));
    }
}
