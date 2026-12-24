<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'delivery_id', 'trainer_id', 'module_name', 'scheduled_date',
        'scheduled_time', 'status', 'attendance', 'not_arrived_reason',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date',
        ];
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'id');
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'trainer_id', 'id');
    }
}