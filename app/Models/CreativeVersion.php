<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreativeVersion extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'creative_id',
        'version_no',
        'attachment_id',
        'submitted_by',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'version_no' => 'integer',
            'submitted_at' => 'datetime',
        ];
    }

    public function creative(): BelongsTo
    {
        return $this->belongsTo(Creative::class);
    }

    public function submitter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(CreativeApproval::class);
    }

    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }
}
