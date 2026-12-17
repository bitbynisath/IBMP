<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Treatment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_item_id',
        'duration',
        'daily_capacity',
        'target_patients',
        'consultation_fee',
        'package_price',
        'offer_start',
        'offer_expiry',
        'consultation_required',
        'suitable_patient_profile',
        'treatment_concern',
        'operational_requirements',
        'responsible_team',
        'is_multi_session',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'consultation_fee' => 'decimal:2',
            'package_price' => 'decimal:2',
            'offer_start' => 'date',
            'offer_expiry' => 'date',
            'consultation_required' => 'boolean',
            'is_multi_session' => 'boolean',
        ];
    }

    public function businessItem(): BelongsTo
    {
        return $this->belongsTo(BusinessItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}