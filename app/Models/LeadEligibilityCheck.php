<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadEligibilityCheck extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'is_eligible',
        'eligibility_notes',
        'documents_needed',
        'checked_by',
        'checked_at',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function checkedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'checked_by');
    }
}
