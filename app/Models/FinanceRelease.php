<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FinanceRelease extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'budget_request_id',
        'released_amount',
        'release_date',
        'payment_method',
        'reference_no',
        'proof_attachment_id',
        'finance_officer_id',
        'notes',
        'reconciliation_status',
    ];

    protected function casts(): array
    {
        return [
            'released_amount' => 'decimal:2',
            'release_date' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function budgetRequest(): BelongsTo
    {
        return $this->belongsTo(BudgetRequest::class);
    }

    public function proofAttachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'proof_attachment_id');
    }

    public function financeOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finance_officer_id');
    }

    public function marketingExpenses(): HasMany
    {
        return $this->hasMany(MarketingExpense::class);
    }

    public function expenseReconciliations(): HasMany
    {
        return $this->hasMany(ExpenseReconciliation::class);
    }
}

