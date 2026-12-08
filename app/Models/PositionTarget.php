<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PositionTarget extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'position_id',
        'effective_from',
        'target_leads_assigned',
        'target_qualified_leads',
        'target_consultations',
        'target_bookings',
        'target_conversions',
        'target_avg_first_response_minutes',
        'target_revenue',
        'created_by',
    ];

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }
}
