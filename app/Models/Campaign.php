<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Campaign extends Model
{
    use HasFactory;

    public const OBJECTIVES = ['Awareness', 'Lead Generation', 'Conversion', 'Retargeting'];

    public const PLATFORMS = ['Facebook', 'Instagram', 'Google', 'TikTok', 'YouTube', 'WhatsApp'];

    public const STATUSES = [
        'Draft',
        'Planning',
        'Approval Pending',
        'Approved',
        'Finance Pending',
        'Funded',
        'Ready to Launch',
        'Scheduled',
        'Active',
        'Paused',
        'Completed',
        'Closed',
    ];

    protected $fillable = [
        'marketing_plan_id',
        'name',
        'image_attachment_id',
        'objective',
        'platform',
        'language',
        'start_date',
        'end_date',
        'lead_target',
        'conversion_target',
        'revenue_target',
        'proposed_budget',
        'owner_id',
        'status',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'lead_target' => 'integer',
            'conversion_target' => 'integer',
            'revenue_target' => 'decimal:2',
            'proposed_budget' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function locations(): HasMany
    {
        return $this->hasMany(CampaignLocation::class);
    }

    public function audiences(): HasMany
    {
        return $this->hasMany(CampaignAudience::class);
    }

    public function phases(): HasMany
    {
        return $this->hasMany(CampaignPhase::class);
    }

    public function creatives(): HasMany
    {
        return $this->hasMany(Creative::class);
    }
}
