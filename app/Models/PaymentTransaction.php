<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PaymentTransaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_payment_id',
        'payment_installment_id',
        'transaction_number',
        'amount',
        'payment_method',
        'reference_number',
        'payment_date',
        'status',
        'remarks',
    ];

    protected function casts(): array
    {
        return [
            'customer_payment_id' => 'integer',
            'payment_installment_id' => 'integer',
            'amount' => 'decimal:2',
            'payment_date' => 'datetime',
        ];
    }

    public function customerPayment(): BelongsTo
    {
        return $this->belongsTo(CustomerPayment::class);
    }

    public function installment(): BelongsTo
    {
        return $this->belongsTo(PaymentInstallment::class, 'payment_installment_id');
    }

    public function verification(): HasOne
    {
        return $this->hasOne(PaymentVerification::class);
    }

    public function receipt(): HasOne
    {
        return $this->hasOne(PaymentReceipt::class, 'payment_transaction_id');
    }
}
