<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LicenceApplication extends Model
{
    use HasFactory;

    protected $table = 'licence_applications';
    protected $primaryKey = 'licence_id';
    public $timestamps = false;

    protected $fillable = [
        'delivery_id',
        'licence_officer_id',
        'licence_type',
        'status',
        'hold_reason',
        'reject_reason',
        'submitted_at',
        'issued_at',
        'licence_number',
    ];

    protected $casts = [
        'submitted_at' => 'datetime',
        'issued_at' => 'datetime',
    ];

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(ServiceDelivery::class, 'delivery_id', 'delivery_id');
    }

    public function officer(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'licence_officer_id', 'staff_id');
    }

    public function documents(): HasMany
    {
        return $this->hasMany(LicenceDocument::class, 'licence_id', 'licence_id');
    }
}