<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TreatmentApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'treatment_plan',
        'proposed_start_date',
        'preferred_date',
        'preferred_time',
        'customer_accepted',
        'accepted_at',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
