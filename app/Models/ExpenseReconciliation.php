<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseReconciliation extends Model
{
    protected $fillable = [
        'finance_release_id',
        'reconciled_by',
        'total_released',
        'total_spent',
        'remaining_amount',
        'discrepancy_amount',
        'status',
        'comments',
        'reconciled_at',
    ];

    protected function casts(): array
    {
        return [
            'total_released' => 'decimal:2',
            'total_spent' => 'decimal:2',
            'remaining_amount' => 'decimal:2',
            'discrepancy_amount' => 'decimal:2',
            'reconciled_at' => 'datetime',
        ];
    }

    // Related finance release
    public function financeRelease(): BelongsTo
    {
        return $this->belongsTo(FinanceRelease::class);
    }

    // User who reconciled the expenses
    public function reconciledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    // Reconciliation discrepancies
    public function discrepancies(): HasMany
    {
        return $this->hasMany(
            ReconciliationDiscrepancy::class,
            'reconciliation_id'
        );
    }
}
