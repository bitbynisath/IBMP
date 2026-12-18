<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Booking extends Model
{
    protected $table = 'bookings';
    protected $primaryKey = 'booking_id';
    public $timestamps = false;

    protected $fillable = [
        'customer_id', 'branch_id', 'staff_id', 'item_id',
        'appointment_date', 'appointment_time', 'payment_id',
        'status', 'case_reason', 'notes',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'created_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class, 'branch_id', 'id');
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class, 'staff_id', 'staff_id');
    }

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class, 'item_id', 'item_id');
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class, 'payment_id', 'payment_id');
    }

    public function statusHistory()
    {
        return $this->hasMany(BookingStatusHistory::class, 'booking_id', 'booking_id');
    }

    public function reminders()
    {
        return $this->hasMany(AppointmentReminder::class, 'booking_id', 'booking_id');
    }

    public function consultations()
    {
        return $this->hasMany(Consultation::class, 'booking_id', 'booking_id');
    }

    public function deliveries()
    {
        return $this->hasMany(ServiceDelivery::class, 'booking_id', 'booking_id');
    }
}