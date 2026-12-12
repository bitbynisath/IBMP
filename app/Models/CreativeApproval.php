<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreativeApproval extends Model
{
    use HasFactory;

    public $timestamps = false;

    public const DECISIONS = ['Approved', 'Changes Requested', 'Rejected'];

    protected $fillable = [
        'creative_version_id',
        'approver_id',
        'decision',
        'comment',
        'decided_at',
    ];

    protected function casts(): array
    {
        return [
            'decided_at' => 'datetime',
        ];
    }

    public function creativeVersion(): BelongsTo
    {
        return $this->belongsTo(CreativeVersion::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approver_id');
    }
}
