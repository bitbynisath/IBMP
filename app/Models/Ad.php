<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ad extends Model
{
    use HasFactory;

    public const TYPES = ['Paid', 'Organic'];

    public const PLATFORMS = ['Facebook', 'Instagram', 'Google', 'TikTok', 'YouTube', 'WhatsApp'];

    public const STATUSES = ['Draft', 'Active', 'Paused', 'Stopped'];

    protected $fillable = [
        'creative_version_id',
        'type',
        'platform',
        'ad_ref',
        'status',
        'launched_at',
        'launched_by',
    ];

    protected function casts(): array
    {
        return [
            'launched_at' => 'datetime',
        ];
    }

    public function creativeVersion(): BelongsTo
    {
        return $this->belongsTo(CreativeVersion::class);
    }

    public function launcher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'launched_by');
    }
}
