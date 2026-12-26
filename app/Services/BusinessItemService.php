<?php

namespace App\Services;

use App\Models\Branch;
use App\Models\BusinessItem;
use App\Models\BusinessUnit;
use App\Models\CodeSequence;
use App\Models\Course;
use App\Models\Treatment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use InvalidArgumentException;

class BusinessItemService
{
    public function __construct(
        protected CodeGenerator $codeGenerator,
        protected AuditLogger $auditLogger,
        protected DataScope $dataScope,
    ) {}

    public function nextCode(): string
    {
        return $this->codeGenerator->peek('business_item');
    }

    /**
     * Create a Business Item.
     */
    public function create(array $data): BusinessItem
    {
        return DB::transaction(function () use ($data) {
            $businessUnit = $this->accessibleBusinessUnit(
                (int) $data['business_unit_id']
            );

            $this->validateBranch(
                $data['branch_id'] ?? null,
                $businessUnit
            );

            $userId = Auth::id();

            $item = BusinessItem::create([
                ...$this->businessItemAttributes($data),
                'item_code' => $this->generateCode(),
                'created_by' => $userId,
                'updated_by' => $userId,
            ]);

            $this->saveTypeDetails($item, $data);

            $this->auditLogger->record(
                'create',
                $item,
                null,
                [
                    'item_code' => $item->item_code,
                    'item_type' => $item->item_type,
                    'name' => $item->name,
                    'status' => $item->status,
                ]
            );

            return $item->fresh([
                'businessUnit',
                'branch',
                'course',
                'treatment',
            ]);
        });
    }

    /**
     * Update a Business Item.
     */
    public function update(
        BusinessItem $item,
        array $data
    ): BusinessItem {
        return DB::transaction(function () use ($item, $data) {
            $this->ensureAccess($item);

            $businessUnit = $this->accessibleBusinessUnit(
                (int) $data['business_unit_id']
            );

            $this->validateBranch(
                $data['branch_id'] ?? null,
                $businessUnit
            );

            $previous = [
                'business_unit_id' => $item->business_unit_id,
                'branch_id' => $item->branch_id,
                'item_type' => $item->item_type,
                'name' => $item->name,
                'status' => $item->status,
            ];

            $attributes = $this->businessItemAttributes($data);

            // Status changes must use the audited
            // deactivate/reactivate methods.
            unset($attributes['status']);

            $item->update([
                ...$attributes,
                'updated_by' => Auth::id(),
            ]);

            $this->saveTypeDetails($item, $data);

            $item->refresh();

            $this->auditLogger->record(
                'update',
                $item,
                $previous,
                [
                    'business_unit_id' => $item->business_unit_id,
                    'branch_id' => $item->branch_id,
                    'item_type' => $item->item_type,
                    'name' => $item->name,
                    'status' => $item->status,
                ]
            );

            return $item->fresh([
                'businessUnit',
                'branch',
                'course',
                'treatment',
            ]);
        });
    }

    /**
     * Deactivate a Business Item.
     */
    public function deactivate(
        BusinessItem $item,
        ?string $reason = null
    ): ?string {
        return DB::transaction(function () use ($item, $reason) {
            $this->ensureAccess($item);

            if ($item->status === 'inactive') {
                return 'Business Item is already inactive.';
            }

            $previousStatus = $item->status;

            $item->update([
                'status' => 'inactive',
                'updated_by' => Auth::id(),
            ]);

            $this->auditLogger->record(
                'deactivate',
                $item,
                ['status' => $previousStatus],
                ['status' => 'inactive'],
                $reason
            );

            return null;
        });
    }

    /**
     * Reactivate a Business Item.
     */
    public function reactivate(
        BusinessItem $item,
        ?string $reason = null
    ): ?string {
        return DB::transaction(function () use ($item, $reason) {
            $this->ensureAccess($item);

            if ($item->status !== 'inactive') {
                return 'Only inactive Business Items can be reactivated.';
            }

            $businessUnit = $item->businessUnit;

            if (! $businessUnit || $businessUnit->status !== 'active') {
                return 'Cannot reactivate: Business Unit is inactive.';
            }

            if (
                $item->branch_id !== null &&
                (! $item->branch || $item->branch->status !== 'active')
            ) {
                return 'Cannot reactivate: Branch is inactive.';
            }

            $item->update([
                'status' => 'active',
                'updated_by' => Auth::id(),
            ]);

            $this->auditLogger->record(
                'reactivate',
                $item,
                ['status' => 'inactive'],
                ['status' => 'active'],
                $reason
            );

            return null;
        });
    }

    /**
     * Only allow master-table attributes.
     */
    protected function businessItemAttributes(array $data): array
    {
        $allowed = [
            'business_unit_id',
            'branch_id',
            'item_type',
            'name',
            'category',
            'description',
            'start_date',
            'end_date',
            'registration_close_date',
            'eligibility',
            'languages',
            'locations',
            'status',
        ];

        return array_intersect_key(
            $data,
            array_flip($allowed)
        );
    }

    /**
     * Generate the next Business Item code.
     */
    protected function generateCode(): string
    {
        $sequence = CodeSequence::query()
            ->where('record_type', 'business_item')
            ->lockForUpdate()
            ->first();

        if (! $sequence) {
            throw new InvalidArgumentException(
                'Business Item code sequence is not configured.'
            );
        }

        $nextNumber = $sequence->last_number + 1;

        $sequence->update([
            'last_number' => $nextNumber,
        ]);

        return $sequence->prefix.str_pad(
            (string) $nextNumber,
            $sequence->number_length,
            '0',
            STR_PAD_LEFT
        );
    }

    /**
     * Get an active Business Unit accessible to the user.
     */
    protected function accessibleBusinessUnit(int $id): BusinessUnit
    {
        $businessUnit = BusinessUnit::query()
            ->whereKey($id)
            ->where('status', 'active')
            ->first();

        if (
            ! $businessUnit ||
            ! $this->dataScope->canAccessBusinessUnit(
                Auth::user(),
                $businessUnit
            )
        ) {
            throw ValidationException::withMessages([
                'business_unit_id' =>
                    'Selected Business Unit is invalid or inaccessible.',
            ]);
        }

        return $businessUnit;
    }

    /**
     * Validate the selected Branch.
     */
    protected function validateBranch(
        mixed $branchId,
        BusinessUnit $businessUnit
    ): void {
        if ($branchId === null || $branchId === '') {
            return;
        }

        $branch = Branch::query()
            ->whereKey($branchId)
            ->where('business_unit_id', $businessUnit->id)
            ->where('status', 'active')
            ->exists();

        if (! $branch) {
            throw ValidationException::withMessages([
                'branch_id' =>
                    'Selected Branch must be active and belong to the selected Business Unit.',
            ]);
        }
    }

    /**
     * Ensure the user can access this Business Item.
     */
    protected function ensureAccess(BusinessItem $item): void
    {
        if (
            ! $item->businessUnit ||
            ! $this->dataScope->canAccessBusinessUnit(
                Auth::user(),
                $item->businessUnit
            )
        ) {
            abort(404);
        }
    }

    /**
     * Save the type-specific details.
     *
     * Existing soft-deleted records are restored instead
     * of creating duplicate records.
     */
    protected function saveTypeDetails(
        BusinessItem $item,
        array $data
    ): void {
        $userId = Auth::id();

        if ($item->item_type === 'course') {
            $details = $data['course'] ?? [];

            $course = Course::withTrashed()
                ->firstOrNew([
                    'business_item_id' => $item->id,
                ]);

            if (! $course->exists) {
                $course->created_by = $userId;
            }

            if ($course->trashed()) {
                $course->restore();
            }

            $course->fill($details);
            $course->updated_by = $userId;
            $course->save();

            $item->treatment()->delete();

            return;
        }

        if ($item->item_type === 'treatment') {
            $details = $data['treatment'] ?? [];

            $treatment = Treatment::withTrashed()
                ->firstOrNew([
                    'business_item_id' => $item->id,
                ]);

            if (! $treatment->exists) {
                $treatment->created_by = $userId;
            }

            if ($treatment->trashed()) {
                $treatment->restore();
            }

            $treatment->fill($details);
            $treatment->updated_by = $userId;
            $treatment->save();

            $item->course()->delete();

            return;
        }

        if ($item->item_type === 'service') {
            $item->course()->delete();
            $item->treatment()->delete();
        }
    }
}
