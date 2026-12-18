<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class ServiceDelivery extends Model
{
    protected $table = 'service_deliveries';
    protected $primaryKey = 'delivery_id';
    public $timestamps = false;

    protected $fillable = ['booking_id', 'customer_id', 'item_id', 'status', 'started_at', 'completed_at'];

    protected $casts = [
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class, 'item_id', 'item_id');
    }

    public function treatmentCase()
    {
        return $this->hasOne(TreatmentCase::class, 'delivery_id', 'delivery_id');
    }

    public function courseClasses()
    {
        return $this->hasMany(CourseClass::class, 'delivery_id', 'delivery_id');
    }

    public function courseExams()
    {
        return $this->hasMany(CourseExam::class, 'delivery_id', 'delivery_id');
    }

    public function licenceApplication()
    {
        return $this->hasOne(LicenceApplication::class, 'delivery_id', 'delivery_id');
    }
}