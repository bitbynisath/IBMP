<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class CourseExam extends Model
{
    protected $table = 'course_exams';
    protected $primaryKey = 'exam_id';
    public $timestamps = false;

    protected $fillable = ['delivery_id', 'exam_date', 'score', 'eligibility'];

    protected $casts = ['exam_date' => 'date'];

    public function delivery()
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'delivery_id');
    }
}