<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TreatmentCase extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_id',
        'customer_id',
        'doctor_id',
        'total_sessions',
        'completed_sessions',
        'status',
        'closed_reason',
    ];

    protected function casts(): array
    {
        return [
            'total_sessions' => 'integer',
            'completed_sessions' => 'integer',
        ];
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'doctor_id', 'id');
    }

    public function sessions(): HasMany
    {
        return $this->hasMany(TreatmentSession::class, 'treatment_id', 'id');
    }
}