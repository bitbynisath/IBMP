<?php

namespace App\Services;

use App\Models\Organization;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class DeactivationGuard
{
    /**
     * Return human-readable blocking items (name and count) preventing deactivation.
     *
     * @return array<int, string>
     */
    public function blockers(Model $record): array
    {
        if ($record instanceof Organization) {
            return $this->organizationBlockers($record);
        }

        return [];
    }

    /**
     * @return array<int, string>
     */
    protected function organizationBlockers(Organization $organization): array
    {
        $blockers = [];

        $childOrgs = $organization->children()->where('status', 'active')->count();
        if ($childOrgs > 0) {
            $blockers[] = "{$childOrgs} active child ".Str::plural('organization', $childOrgs);
        }

        $businessUnits = $organization->businessUnits()->where('status', 'active')->count();
        if ($businessUnits > 0) {
            $blockers[] = "{$businessUnits} active business ".Str::plural('unit', $businessUnits);
        }

        $departments = $organization->departments()->where('status', 'active')->count();
        if ($departments > 0) {
            $blockers[] = "{$departments} active ".Str::plural('department', $departments);
        }

        $employees = $organization->users()->where('status', 'active')->count();
        if ($employees > 0) {
            $blockers[] = "{$employees} active ".Str::plural('employee', $employees);
        }

        return $blockers;
    }
}
