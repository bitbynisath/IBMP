<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AdMetric extends Model
{
    use HasFactory;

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
        'recorded_by',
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

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
