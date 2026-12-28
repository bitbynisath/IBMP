<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LeadAlternative extends Model
{
    use HasFactory;

    protected $fillable = [
        'lead_id',
        'alternative_business_item_id',
        'suggestion_reason',
        'customer_response',
        'suggested_by',
        'suggested_at',
    ];

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function suggestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'suggested_by');
    }
}
