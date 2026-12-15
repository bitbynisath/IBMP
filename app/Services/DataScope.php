<?php

namespace App\Services;

use App\Models\Organization;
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
}
