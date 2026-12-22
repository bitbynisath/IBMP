<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExpenseReconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'finance_release_id',
        'marketing_expense_id',
        'status',
        'reconciled_by',
        'reconciled_at',
    ];

    protected function casts(): array
    {
        return [
            'reconciled_at' => 'datetime',
        ];
    }

    public function financeRelease(): BelongsTo
    {
        return $this->belongsTo(FinanceRelease::class);
    }

    public function marketingExpense(): BelongsTo
    {
        return $this->belongsTo(MarketingExpense::class);
    }

    public function reconciledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }

    public function discrepancies(): HasMany
    {
        return $this->hasMany(
            ReconciliationDiscrepancy::class,
            'reconciliation_id'
        );
    }
}
