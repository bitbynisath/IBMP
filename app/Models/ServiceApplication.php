<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceApplication extends Model
{
    use HasFactory;

    protected $fillable = [
        'application_id',
        'requested_service_date',
        'service_details',
    ];

    public function application(): BelongsTo
    {
        return $this->belongsTo(Application::class);
    }
}
