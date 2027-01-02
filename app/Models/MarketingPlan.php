<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketingPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_item_id',
        'name',
        'objective',
        'period_start',
        'period_end',
        'lead_to_qualified_rate',
        'qualified_to_conversion_rate',
        'assumption_source',
        'assumption_note',
        'target_enrollment',
        'target_revenue',
        'expected_cpl',
        'testing_reserve',
        'status',
        'version',
        'approved_by',
        'approved_at',
        'approval_comment',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'lead_to_qualified_rate' => 'decimal:3',
            'qualified_to_conversion_rate' => 'decimal:3',
            'target_enrollment' => 'integer',
            'target_revenue' => 'decimal:2',
            'expected_cpl' => 'decimal:2',
            'testing_reserve' => 'decimal:2',
            'version' => 'integer',
            'approved_at' => 'datetime',
        ];
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(MarketingPlanStatusHistory::class);
    }
}
