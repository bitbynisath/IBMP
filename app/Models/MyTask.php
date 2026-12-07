<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Cache;

class MyTask extends Model
{
    use SoftDeletes;

    protected $table = 'tasks';

    protected $fillable = [
        'title',
        'description',
        'image',
        'status',
        'user_id',
    ];

    protected function casts(): array
    {
        return [
            'completed_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        // Keep completed_at in step with status.
        static::saving(function (MyTask $task) {
            if (! $task->isDirty('status')) {
                return;
            }

            $task->completed_at = $task->status === 'completed' ? now() : null;
        });

        // The sidebar "open tasks" badge is cached per owner (AppServiceProvider):
        // clear it whenever one of their tasks changes.
        $forgetBadge = fn (MyTask $task) => $task->user_id
            ? Cache::forget("nav.open_tasks.{$task->user_id}")
            : null;

        static::saved($forgetBadge);
        static::deleted($forgetBadge);
        static::restored($forgetBadge);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
