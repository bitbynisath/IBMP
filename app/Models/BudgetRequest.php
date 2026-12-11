<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BudgetRequest extends Model
{
    protected $fillable = [
        'request_number',
        'business_item_id',
        'campaign_id',
        'requested_amount',
        'request_description',
        'attachment',
        'created_by',
        'status',
        'reviewed_by',
        'review_reason',
        'reviewed_at',
        'approved_by',
        'approved_amount',
        'approval_reason',
        'approved_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'requested_amount' => 'decimal:2',
            'approved_amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
            'approved_at' => 'datetime',
        ];
    }

    // Campaign relationship
    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    // Business Item relationship
    public function businessItem(): BelongsTo
    {
        return $this->belongsTo(BusinessItem::class);
    }

    // User who created the budget request
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // User who reviewed the request
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    // User who approved the request
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Approval history
    public function approvals(): HasMany
    {
        return $this->hasMany(BudgetApproval::class);
    }

    // Finance releases
    public function financeReleases(): HasMany
    {
        return $this->hasMany(FinanceRelease::class);
    }
}
