<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExpenseReconciliation extends Model
{
    use HasFactory;

    public $timestamps = false;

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

    public function reconciler(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reconciled_by');
    }
}
