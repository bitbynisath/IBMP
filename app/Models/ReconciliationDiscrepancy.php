<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReconciliationDiscrepancy extends Model
{
    protected $fillable = [
        'reconciliation_id',
        'discrepancy_type',
        'description',
        'discrepancy_amount',
        'resolution_status',
        'resolution_notes',
        'reported_by',
        'resolved_by',
        'reported_at',
        'resolved_at',
    ];

    protected function casts(): array
    {
        return [
            'discrepancy_amount' => 'decimal:2',
            'reported_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    // Related expense reconciliation
    public function reconciliation(): BelongsTo
    {
        return $this->belongsTo(
            ExpenseReconciliation::class,
            'reconciliation_id'
        );
    }

    // User who reported the discrepancy
    public function reportedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reported_by');
    }

    // User who resolved the discrepancy
    public function resolvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }
}
