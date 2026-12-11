<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BudgetApproval extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_request_id',
        'level',
        'approver_id',
        'decision',
        'approved_amount',
        'comment',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'level' => 'integer',
            'approved_amount' => 'decimal:2',
            'decided_at' => 'datetime',
        ];
    }

    public function budgetRequest(): BelongsTo
    {
        return $this->belongsTo(BudgetRequest::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
