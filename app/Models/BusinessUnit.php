<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class BusinessUnit extends Model
{
    use HasFactory;

    protected $fillable = [
        'organization_id',
        'code',
        'name',
        'description',
        'head_user_id',
        'image',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'organization_id' => 'integer',
            'head_user_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Restrict business unit list/DataTable queries to records the given user is allowed to view.
     */
    public function scopeForUser(Builder $query, ?User $user): Builder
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
            $businessUnitIds = static::assignedBusinessUnitIds($user);

            if ($businessUnitIds === []) {
                return $query->whereRaw('1 = 0');
            }

            return $query->whereIn('business_units.id', $businessUnitIds);
        }

        return $query->where('business_units.created_by', $user->id);
    }

    /**
     * Determine whether the given user can access or manage this business unit.
     */
    public function canBeAccessedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->can('view all companies')) {
            return true;
        }

        if ($user->can('view own company')) {
            return $user->organization_id !== null
                && (int) $this->organization_id === (int) $user->organization_id;
        }

        if ($user->can('view own business unit')) {
            return in_array((int) $this->id, static::assignedBusinessUnitIds($user), true);
        }

        return (int) $this->created_by === (int) $user->id;
    }

    /**
     * Get IDs of business units where the user holds an active permanent position assignment.
     *
     * @return array<int, int>
     */
    protected static function assignedBusinessUnitIds(User $user): array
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

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return asset('Images/business-units/'.basename($this->image));
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function head(): BelongsTo
    {
        return $this->belongsTo(User::class, 'head_user_id');
    }

    public function branches(): HasMany
    {
        return $this->hasMany(Branch::class);
    }

    /**
     * @return array<int, string>
     */
    public function deactivationBlockers(): array
    {
        $blockers = [];

        $branches = $this->branches()->where('status', 'active')->count();
        if ($branches > 0) {
            $blockers[] = "{$branches} active ".Str::plural('branch', $branches);
        }

        return $blockers;
    }
}
