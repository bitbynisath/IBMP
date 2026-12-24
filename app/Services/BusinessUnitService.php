<?php

namespace App\Services;

use App\Models\BusinessUnit;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class BusinessUnitService
{
    public function __construct(
        protected CodeGenerator $codeGenerator,
        protected AuditLogger $auditLogger,
        protected DataScope $dataScope,
    ) {}

    public function nextCode(): string
    {
        return $this->codeGenerator->peek('business_unit');
    }

    /**
     * @return Collection<int, User>|array<int, never>
     */
    public function heads(int $organizationId): Collection|array
    {
        if ($organizationId <= 0) {
            return [];
        }

        $organization = Organization::find($organizationId);
        if (! $organization || ! $this->dataScope->canAccessOrganization(Auth::user(), $organization)) {
            return [];
        }

        return User::query()
            ->where('organization_id', $organizationId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name']);
    }

    /**
     * @return string|null Error message if blocked, or null on success.
     */
    public function deactivate(BusinessUnit $businessUnit, ?string $reason = null): ?string
    {
        if (! $this->dataScope->canAccessBusinessUnit(Auth::user(), $businessUnit)) {
            abort(404);
        }

        $blockers = $businessUnit->deactivationBlockers();
        if (! empty($blockers)) {
            return 'Cannot deactivate: '.implode(', ', $blockers).'.';
        }

        $previousStatus = $businessUnit->status;

        $businessUnit->update([
            'status' => 'inactive',
            'updated_by' => Auth::id(),
        ]);

        $this->auditLogger->record(
            'deactivate',
            $businessUnit,
            ['status' => $previousStatus],
            ['status' => 'inactive'],
            $reason
        );

        return null;
    }

    /**
     * @return string|null Error message if blocked, or null on success.
     */
    public function reactivate(BusinessUnit $businessUnit, ?string $reason = null): ?string
    {
        if (! $this->dataScope->canAccessBusinessUnit(Auth::user(), $businessUnit)) {
            abort(404);
        }

        $organization = $businessUnit->organization;
        if ($organization && $organization->status !== 'active') {
            return 'Cannot reactivate: organization is inactive.';
        }

        $previousStatus = $businessUnit->status;

        $businessUnit->update([
            'status' => 'active',
            'updated_by' => Auth::id(),
        ]);

        $this->auditLogger->record(
            'reactivate',
            $businessUnit,
            ['status' => $previousStatus],
            ['status' => 'active'],
            $reason
        );

        return null;
    }
}
