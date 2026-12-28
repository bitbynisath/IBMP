<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CourseApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'requested_start_date',
        'preferred_study_mode',
        'preferred_schedule',
        'previous_qualification',
        'applicant_notes',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
