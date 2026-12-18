<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class TreatmentCase extends Model
{
    protected $table = 'treatment_cases';
    protected $primaryKey = 'treatment_id';
    public $timestamps = false;

    protected $fillable = [
        'delivery_id', 'customer_id', 'doctor_id', 'total_sessions',
        'completed_sessions', 'status', 'closed_reason',
    ];

    public function delivery()
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'delivery_id');
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'customer_id');
    }

    public function doctor()
    {
        return $this->belongsTo(Staff::class, 'doctor_id', 'staff_id');
    }

    public function sessions()
    {
        return $this->hasMany(TreatmentSession::class, 'treatment_id', 'treatment_id');
    }
}