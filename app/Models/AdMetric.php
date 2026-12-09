<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdMetric extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'ad_id',
        'date',
        'spend',
        'impressions',
        'reach',
        'clicks',
        'leads',
        'qualified_leads',
        'conversions',
        'revenue',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'spend' => 'decimal:2',
            'impressions' => 'integer',
            'reach' => 'integer',
            'clicks' => 'integer',
            'leads' => 'integer',
            'qualified_leads' => 'integer',
            'conversions' => 'integer',
            'revenue' => 'decimal:2',
        ];
    }
}
