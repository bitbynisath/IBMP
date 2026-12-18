<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
class TreatmentSession extends Model
{
    protected $table = 'treatment_sessions';
    protected $primaryKey = 'session_id';
    public $timestamps = false;

    protected $fillable = [
        'treatment_id', 'therapist_id', 'session_no', 'scheduled_date',
        'scheduled_time', 'status', 'notes', 'not_arrived_reason',
    ];

    protected $casts = ['scheduled_date' => 'date'];

    public function treatment()
    {
        return $this->belongsTo(TreatmentCase::class, 'treatment_id', 'treatment_id');
    }

    public function therapist()
    {
        return $this->belongsTo(Staff::class, 'therapist_id', 'staff_id');
    }
}