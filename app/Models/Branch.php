<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'business_unit_id',
        'code',
        'name',
        'location',
        'city',
        'phone',
        'email',
        'working_hours',
        'manager_user_id',
        'image',
        'status',
        'created_by',
        'updated_by',
    ];

    public function businessUnit(): BelongsTo
    {
        return $this->belongsTo(BusinessUnit::class);
    }

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_user_id');
    }

    public function departments(): HasMany
    {
        return $this->hasMany(Department::class);
    }
    public function businessItems(): HasMany
    {
        return $this->hasMany(BusinessItem::class);
    }
}
