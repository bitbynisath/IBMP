<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'business_item_id',
        'consultation_id',
        'application_number',
        'application_type',
        'application_date',
        'customer_interest_confirmed',
        'customer_interest_confirmed_at',
        'application_status',
        'notes',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function consultation(): BelongsTo
    {
        return $this->belongsTo(Consultation::class);
    }

    public function courseApplication(): HasOne
    {
        return $this->hasOne(CourseApplication::class);
    }

    public function treatmentApplication(): HasOne
    {
        return $this->hasOne(TreatmentApplication::class);
    }

    public function serviceApplication(): HasOne
    {
        return $this->hasOne(ServiceApplication::class);
    }
}
