<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CampaignPhase extends Model
{
    use HasFactory;

    public const PHASE_TYPES = ['Teaser', 'Launch', 'Sustain', 'Retargeting', 'Last Call'];

    protected $fillable = [
        'campaign_id',
        'phase_type',
        'start_date',
        'end_date',
        'budget',
        'target_leads',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'budget' => 'decimal:2',
            'target_leads' => 'integer',
        ];
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function creatives(): HasMany
    {
        return $this->hasMany(Creative::class);
    }
}
