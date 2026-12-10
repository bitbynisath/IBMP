<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignHealth extends Model
{
    use HasFactory;

    protected $fillable = [
        'campaign_id',
        'status',
        'expected_pct',
        'actual_pct',
        'days_remaining',
        'reason',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_pct' => 'decimal:2',
            'actual_pct' => 'decimal:2',
            'days_remaining' => 'integer',
            'evaluated_at' => 'datetime',
        ];
    }
}
