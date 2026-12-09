<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'budget_type',
        'requested_amount',
        'currency',
        'purpose',
        'date_required',
        'quotation_attachment_id',
        'requested_by',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'date_required' => 'date',
        ];
    }

    public function requester(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function quotationAttachment(): BelongsTo
    {
        return $this->belongsTo(Attachment::class, 'quotation_attachment_id');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(BudgetApproval::class);
    }

    public function financeReleases(): HasMany
    {
        return $this->hasMany(FinanceRelease::class);
    }
}
