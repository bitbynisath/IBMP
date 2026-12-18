<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class LicenceApplication extends Model
{
    protected $table = 'licence_applications';
    protected $primaryKey = 'licence_id';
    public $timestamps = false;

    protected $fillable = [
        'delivery_id', 'licence_officer_id', 'licence_type', 'status',
        'hold_reason', 'reject_reason', 'submitted_at', 'issued_at', 'licence_number',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'issued_at' => 'datetime',
    ];

    public function delivery()
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'delivery_id');
    }

    public function officer()
    {
        return $this->belongsTo(Staff::class, 'licence_officer_id', 'staff_id');
    }

    public function documents()
    {
        return $this->hasMany(LicenceDocument::class, 'licence_id', 'licence_id');
    }
}