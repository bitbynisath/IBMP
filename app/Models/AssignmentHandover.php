<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssignmentHandover extends Model
{
    use HasFactory;

    protected $fillable = [
        'from_assignment_id',
        'to_user_id',
        'item_type',
        'item_id',
        'done_by',
        'handed_at',
    ];

    protected function casts(): array
    {
        return [
            'handed_at' => 'datetime',
        ];
    }

    public function fromAssignment(): BelongsTo
    {
        return $this->belongsTo(PositionAssignment::class, 'from_assignment_id');
    }

    public function toUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'to_user_id');
    }

    public function doneBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'done_by');
    }
}
