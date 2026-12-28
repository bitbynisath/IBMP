<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadActivity extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'sales_executive_id',
        'activity_type',
        'notes',
        'next_action',
        'next_action_date',
        'activity_date',
        'completed_at',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function salesExecutive(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sales_executive_id');
    }
}
