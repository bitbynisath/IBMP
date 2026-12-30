<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HistoricalBenchmarkBreakdown extends Model
{
    use HasFactory;

    protected $fillable = [
        'historical_benchmark_id',
        'type',
        'segment',
        'leads',
        'cpl',
        'conversion_rate',
    ];

    protected function casts(): array
    {
        return [
            'leads' => 'integer',
            'cpl' => 'decimal:2',
            'conversion_rate' => 'decimal:3',
        ];
    }

    public function historicalBenchmark(): BelongsTo
    {
        return $this->belongsTo(HistoricalBenchmark::class);
    }
}
