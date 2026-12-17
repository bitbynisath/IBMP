<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class BusinessItem extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'item_type_id',
        'business_unit_id',
        'branch_id',
        'name',
        'category',
        'description',
        'regular_price',
        'offer_price',
        'currency',
        'start_date',
        'end_date',
        'registration_close_date',
        'capacity',
        'target_sales',
        'target_revenue',
        'eligibility',
        'languages',
        'locations',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'regular_price' => 'decimal:2',
            'offer_price' => 'decimal:2',
            'target_revenue' => 'decimal:2',
            'start_date' => 'date',
            'end_date' => 'date',
            'registration_close_date' => 'date',
            'languages' => 'array',
        ];
    }

    // Business Item belongs to an Item Type
    public function itemType(): BelongsTo
    {
        return $this->belongsTo(ItemType::class);
    }

    // Business Item belongs to a Business Unit
    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    // Business Item belongs to a Branch
    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    // Business Item has one Course
    public function course(): HasOne
    {
        return $this->hasOne(Course::class);
    }

    // Business Item has one Treatment
    public function treatment(): HasOne
    {
        return $this->hasOne(Treatment::class);
    }

    // User who created the Business Item
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // User who updated the Business Item
    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
