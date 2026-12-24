<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ServiceDelivery extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'customer_id',
        'item_id',
        'status',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'id');
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function serviceItem(): BelongsTo
    {
        return $this->belongsTo(ServiceItem::class, 'item_id', 'id');
    }

    public function treatmentCase(): HasOne
    {
        return $this->hasOne(TreatmentCase::class, 'delivery_id', 'id');
    }

    public function courseClasses(): HasMany
    {
        return $this->hasMany(CourseClass::class, 'delivery_id', 'id');
    }

    public function courseExams(): HasMany
    {
        return $this->hasMany(CourseExam::class, 'delivery_id', 'id');
    }

    public function licenceApplication(): HasOne
    {
        return $this->hasOne(LicenceApplication::class, 'delivery_id', 'id');
    }
}