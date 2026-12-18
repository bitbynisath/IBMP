<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class CourseClass extends Model
{
    protected $table = 'course_classes';
    protected $primaryKey = 'class_id';
    public $timestamps = false;

    protected $fillable = [
        'delivery_id', 'trainer_id', 'module_name', 'scheduled_date',
        'scheduled_time', 'status', 'attendance', 'not_arrived_reason',
    ];

    protected $casts = ['scheduled_date' => 'date'];

    public function delivery()
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'delivery_id');
    }

    public function trainer()
    {
        return $this->belongsTo(Staff::class, 'trainer_id', 'staff_id');
    }
}