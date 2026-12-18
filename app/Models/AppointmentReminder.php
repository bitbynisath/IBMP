<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class AppointmentReminder extends Model
{
    protected $table = 'appointment_reminders';
    protected $primaryKey = 'reminder_id';
    public $timestamps = false;

    protected $fillable = ['customer_id', 'booking_id', 'channel', 'message', 'remind_at', 'sent_at'];

    protected $casts = [
        'remind_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }
}