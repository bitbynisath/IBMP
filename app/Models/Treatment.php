<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Treatment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_item_id',
        'duration',
        'daily_capacity',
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
            'daily_capacity' => 'integer',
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
