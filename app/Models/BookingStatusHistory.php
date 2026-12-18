<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class BookingStatusHistory extends Model
{
    protected $table = 'booking_status_history';
    protected $primaryKey = 'history_id';
    public $timestamps = false;

    protected $fillable = [
        'booking_id', 'old_status', 'new_status',
        'old_date', 'old_time', 'new_date', 'new_time',
        'reason', 'changed_by',
    ];

    protected $casts = ['changed_at' => 'datetime'];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

    public function changedBy()
    {
        return $this->belongsTo(Staff::class, 'changed_by', 'staff_id');
    }
}