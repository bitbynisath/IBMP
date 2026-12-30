<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_payment_id',
        'payment_transaction_id',
        'receipt_number',
        'amount',
        'issued_at',
        'file_path',
        'generated_by',
    ];

    protected function casts(): array
    {
        return [
            'customer_payment_id' => 'integer',
            'payment_transaction_id' => 'integer',
            'generated_by' => 'integer',
            'amount' => 'decimal:2',
            'issued_at' => 'datetime',
        ];
    }

    public function customerPayment(): BelongsTo
    {
        return $this->belongsTo(CustomerPayment::class);
    }

    public function paymentTransaction(): BelongsTo
    {
        return $this->belongsTo(PaymentTransaction::class, 'payment_transaction_id');
    }

    public function generator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'generated_by');
    }
}
