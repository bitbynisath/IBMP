<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forecast extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'campaign_id',
        'target',
        'current_value',
        'assumption_rate',
        'assumption_source',
        'days_remaining',
    ];

    protected function casts(): array
    {
        return [
            'target' => 'decimal:2',
            'current_value' => 'decimal:2',
            'assumption_rate' => 'decimal:3',
            'days_remaining' => 'integer',
        ];
    }
}
