<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Creative extends Model
{
    use HasFactory;

    public const TYPES = ['Image', 'Video', 'Carousel', 'Reel', 'Story', 'Copy'];

    public const STATUSES = [
        'Requested',
        'In Progress',
        'Submitted',
        'Changes Requested',
        'Approved',
        'Archived',
    ];

    protected $fillable = [
        'campaign_id',
        'campaign_phase_id',
        'type',
        'title',
        'status',
        'created_by',
    ];

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function campaignPhase(): BelongsTo
    {
        return $this->belongsTo(CampaignPhase::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function versions(): HasMany
    {
        return $this->hasMany(CreativeVersion::class);
    }

    public function assignments(): HasMany
    {
        return $this->hasMany(CreativeAssignment::class);
    }
}
