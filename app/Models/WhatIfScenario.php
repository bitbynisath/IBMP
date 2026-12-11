<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatIfScenario extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'business_item_id',
        'name',
        'type',
        'budget',
        'cpl',
        'lead_to_qualified_rate',
        'qualified_to_conversion_rate',
        'created_by',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
