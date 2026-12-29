<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'parent_id',
        'org_type',
        'code',
        'name',
        'registration_no',
        'founded_by',
        'address',
        'phone',
        'email',
        'currency_code',
        'image',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'parent_id' => 'integer',
            'created_by' => 'integer',
            'updated_by' => 'integer',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    /**
     * Restrict organization list/DataTable queries to records the given user is allowed to view.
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
            return $query->where('organizations.id', $user->organization_id ?? 0);
        }

        return $query->where('organizations.created_by', $user->id);
    }

    /**
     * Determine whether the given user can access or manage this organization.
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
                && (int) $this->id === (int) $user->organization_id;
        }

        return (int) $this->created_by === (int) $user->id;
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return asset('Images/organizations/'.basename($this->image));
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Organization::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Organization::class, 'parent_id');
    }

    public function businessUnits(): HasMany
    {
        return $this->hasMany(BusinessUnit::class);
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * @return array<int, string>
     */
    public function deactivationBlockers(): array
    {
        $blockers = [];

        $childOrgs = $this->children()->where('status', 'active')->count();
        if ($childOrgs > 0) {
            $blockers[] = "{$childOrgs} active child ".Str::plural('organization', $childOrgs);
        }

        $businessUnits = $this->businessUnits()->where('status', 'active')->count();
        if ($businessUnits > 0) {
            $blockers[] = "{$businessUnits} active business ".Str::plural('unit', $businessUnits);
        }

        $departments = $this->departments()->where('status', 'active')->count();
        if ($departments > 0) {
            $blockers[] = "{$departments} active ".Str::plural('department', $departments);
        }

        $employees = $this->users()->where('status', 'active')->count();
        if ($employees > 0) {
            $blockers[] = "{$employees} active ".Str::plural('employee', $employees);
        }

        return $blockers;
    }
}
