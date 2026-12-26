<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Course extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'business_item_id',
        'qualification_type',
        'duration',
        'delivery_method',
        'registration_open_date',
        'max_seats',
        'min_students',
        'benefits',
        'certification',
        'trainers',
        'career_outcomes',
        'created_by',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'registration_open_date' => 'date',
            'max_seats' => 'integer',
            'min_students' => 'integer',
        ];
    }

    public function businessItem(): BelongsTo
    {
        return $this->belongsTo(BusinessItem::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }
}
