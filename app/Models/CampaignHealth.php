<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CampaignHealth extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'campaign_id',
        'status',
        'expected_pct',
        'actual_pct',
        'reason',
        'evaluated_at',
    ];

    protected function casts(): array
    {
        return [
            'expected_pct' => 'decimal:2',
            'actual_pct' => 'decimal:2',
            'evaluated_at' => 'datetime',
        ];
    }
}
