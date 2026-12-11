<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinanceRelease extends Model
{
    protected $fillable = [
        'budget_request_id',
        'release_number',
        'released_amount',
        'release_date',
        'payment_method',
        'payment_reference',
        'proof_file',
        'released_by',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'released_amount' => 'decimal:2',
            'release_date' => 'date',
        ];
    }

    // Related budget request
    public function budgetRequest(): BelongsTo
    {
        return $this->belongsTo(BudgetRequest::class);
    }

    // User who released the finance
    public function releasedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'released_by');
    }

    // Expenses recorded under this finance release
    public function marketingExpenses(): HasMany
    {
        return $this->hasMany(MarketingExpense::class);
    }

    // Expense reconciliations for this release
    public function expenseReconciliations(): HasMany
    {
        return $this->hasMany(ExpenseReconciliation::class);
    }
}

