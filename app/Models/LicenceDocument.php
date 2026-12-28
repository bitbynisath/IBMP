<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LicenceDocument extends Model
{
    use HasFactory;

    protected $fillable = [
        'licence_id',
        'document_name',
        'file_url',
        'verification_status',
        'remarks',
        'verified_by',
        'collected_at',
    ];

    protected function casts(): array
    {
        return [
            'collected_at' => 'datetime',
        ];
    }

    public function licence(): BelongsTo
    {
        return $this->belongsTo(LicenceApplication::class, 'licence_id', 'id');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(Staff::class, 'verified_by', 'id');
    }
}