<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreatmentSession extends Model
{
    use HasFactory;

    protected $table = 'treatment_sessions';
    protected $primaryKey = 'session_id';
    public $timestamps = false;

    protected $fillable = [
        'treatment_id',
        'therapist_id',
        'session_no',
        'scheduled_date',
        'scheduled_time',
        'status',
        'notes',
        'not_arrived_reason',
    ];

    protected $casts = [
        'scheduled_date' => 'date',
    ];

    public function treatment(): BelongsTo
    {
        return $this->belongsTo(TreatmentCase::class, 'treatment_id', 'treatment_id');
    }

    public function therapist(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'therapist_id', 'staff_id');
    }
}