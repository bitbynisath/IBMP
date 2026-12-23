<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MarketingExpense extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'campaign_id',
        'category',
        'description',
        'amount',
        'currency',
        'spent_on',
        'receipt_attachment_id',
        'recorded_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'spent_on' => 'date',
            'created_at' => 'datetime',
        ];
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function receiptAttachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'receipt_attachment_id');
    }

    public function reconciliations(): HasMany
    {
        return $this->hasMany(ExpenseReconciliation::class);
    }
}
