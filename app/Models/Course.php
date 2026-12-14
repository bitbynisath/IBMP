<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'business_item_id',
        'qualification_type',
        'duration',
        'delivery_method',
        'registration_open_date',
        'max_seats',
        'min_students',
        'target_enrollments',
        'registration_fee',
        'initial_payment',
        'installment_available',
        'expected_revenue_per_student',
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
            'registration_fee' => 'decimal:2',
            'initial_payment' => 'decimal:2',
            'expected_revenue_per_student' => 'decimal:2',
            'installment_available' => 'boolean',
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