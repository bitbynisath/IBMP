<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PositionAssignment extends Model
{
    use HasFactory;

    const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'position_id',
        'assignment_type',
        'reason',
        'start_date',
        'end_date',
        'approved_by',
        'notes',
        'created_by',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function handovers(): HasMany
    {
        return $this->hasMany(AssignmentHandover::class, 'from_assignment_id');
    }

    public function snapshots(): HasMany
    {
        return $this->hasMany(ProgressSnapshot::class, 'assignment_id');
    }
}
