<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgressSnapshot extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'assignment_id',
        'snapshot_type',
        'period_start',
        'period_end',
        'leads_assigned',
        'leads_contacted',
        'avg_first_response_minutes',
        'followups_completed',
        'followups_overdue',
        'qualified_leads',
        'consultations',
        'bookings',
        'conversions',
        'revenue',
        'lead_quality',
        'workload_open_items',
        'inherited_conversions',
        'inherited_overdue_followups',
    ];

    public function assignment(): BelongsTo
    {
        return $this->belongsTo(PositionAssignment::class, 'assignment_id');
    }
}
