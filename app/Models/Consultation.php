<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class Consultation extends Model
{
    protected $table = 'consultations';
    protected $primaryKey = 'consultation_id';
    public $timestamps = false;

    protected $fillable = [
        'booking_id', 'customer_id', 'branch_id', 'staff_id',
        'consultation_type_id', 'consultation_date', 'findings',
        'recommendation', 'item_id', 'quotation', 'next_action',
        'follow_up_date', 'status',
    ];

    protected $casts = [
        'consultation_date' => 'date',
        'follow_up_date' => 'date',
    ];

    public function booking()
    {
        return $this->belongsTo(Booking::class, 'booking_id', 'booking_id');
    }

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

    public function type()
    {
        return $this->belongsTo(ConsultationType::class, 'consultation_type_id', 'consultation_type_id');
    }

    public function serviceItem()
    {
        return $this->belongsTo(ServiceItem::class, 'item_id', 'item_id');
    }
}