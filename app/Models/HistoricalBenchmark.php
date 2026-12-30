<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HistoricalBenchmark extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'business_item_id',
        'source_campaign_id',
        'period_start',
        'period_end',
        'spend',
        'leads',
        'qualified_leads',
        'conversions',
        'revenue',
        'method',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'period_start' => 'date',
            'period_end' => 'date',
            'spend' => 'decimal:2',
            'leads' => 'integer',
            'qualified_leads' => 'integer',
            'conversions' => 'integer',
            'revenue' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function breakdowns(): HasMany
    {
        return $this->hasMany(HistoricalBenchmarkBreakdown::class);
    }
}
