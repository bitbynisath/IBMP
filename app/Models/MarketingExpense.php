<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MarketingExpense extends Model
{
    protected $fillable = [
        'finance_release_id',
        'expense_title',
        'description',
        'category',
        'expense_amount',
        'expense_date',
        'receipt_file',
        'status',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'expense_amount' => 'decimal:2',
            'expense_date' => 'date',
        ];
    }

    // Related finance release
    public function financeRelease(): BelongsTo
    {
        return $this->belongsTo(FinanceRelease::class);
    }

    // User who recorded the expense
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
