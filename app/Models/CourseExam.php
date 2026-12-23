<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseExam extends Model
{
    use HasFactory;

    protected $table = 'course_exams';
    protected $primaryKey = 'exam_id';
    public $timestamps = false;

    protected $fillable = ['delivery_id', 'exam_date', 'score', 'eligibility'];

    protected $casts = [
        'exam_date' => 'date',
    ];

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'delivery_id');
    }
}