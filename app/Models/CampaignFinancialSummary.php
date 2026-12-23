<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CampaignFinancialSummary extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'total_budget_requested',
        'total_budget_approved',
        'total_released',
        'total_expenses',
        'remaining_budget',
        'generated_at',
        'generated_by',
    ];

    protected function casts(): array
    {
        return [
            'campaign_id' => 'integer',
            'generated_by' => 'integer',
            'total_budget_requested' => 'decimal:2',
            'total_budget_approved' => 'decimal:2',
            'total_released' => 'decimal:2',
            'total_expenses' => 'decimal:2',
            'remaining_budget' => 'decimal:2',
            'generated_at' => 'datetime',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function generatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
