<?php

namespace App\Services;

use App\Models\Organization;
use Illuminate\Support\Facades\Auth;

class OrganizationService
{
    public function __construct(
        protected CodeGenerator $codeGenerator,
        protected AuditLogger $auditLogger,
        protected DataScope $dataScope,
    ) {}

    public function nextCode(): string
    {
        return $this->codeGenerator->peek('organization');
    }

    /**
     * @return string|null Error message if blocked, or null on success.
     */
    public function deactivate(Organization $organization, ?string $reason = null): ?string
    {
        if (! $this->dataScope->canAccessOrganization(Auth::user(), $organization)) {
            abort(404);
        }

        $blockers = $organization->deactivationBlockers();
        if (! empty($blockers)) {
            return 'Cannot deactivate: '.implode(', ', $blockers).'.';
        }

        $previousStatus = $organization->status;

        $organization->update([
            'status' => 'inactive',
            'updated_by' => Auth::id(),
        ]);

        $this->auditLogger->record(
            'deactivate',
            $organization,
            ['status' => $previousStatus],
            ['status' => 'inactive'],
            $reason
        );

        return null;
    }

    /**
     * @return string|null Error message if blocked, or null on success.
     */
    public function reactivate(Organization $organization, ?string $reason = null): ?string
    {
        if (! $this->dataScope->canAccessOrganization(Auth::user(), $organization)) {
            abort(404);
        }

        if ($organization->parent_id !== null) {
            $parent = $organization->parent;
            if ($parent && $parent->status !== 'active') {
                return 'Cannot reactivate: parent organization is inactive.';
            }
        }

        $previousStatus = $organization->status;

        $organization->update([
            'status' => 'active',
            'updated_by' => Auth::id(),
        ]);

        $this->auditLogger->record(
            'reactivate',
            $organization,
            ['status' => $previousStatus],
            ['status' => 'active'],
            $reason
        );

        return null;
    }
}
