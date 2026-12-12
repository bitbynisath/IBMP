<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CreativeAssignment extends Model
{
    use HasFactory;

    public $timestamps = false;

    public const ROLES = ['Designer', 'Copywriter'];

    public const STATUSES = ['Pending', 'In Progress', 'Done'];

    protected $fillable = [
        'creative_id',
        'assignee_id',
        'role',
        'request_date',
        'due_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'due_date' => 'date',
        ];
    }

    public function creative(): BelongsTo
    {
        return $this->belongsTo(Creative::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assignee_id');
    }
}
