<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Consultation extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'consultant_user_id',
        'branch_id',
        'consultation_date',
        'consultation_type',
        'consultation_status',
        'notes',
        'next_action',
        'follow_up_date',
        'follow_up_status',
        'sla_due_at',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function consultantUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'consultant_user_id');
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function findings(): HasMany
    {
        return $this->hasMany(ConsultationFinding::class);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }
}
