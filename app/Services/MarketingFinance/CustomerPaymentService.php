<?php

namespace App\Services\MarketingFinance;

use App\Models\CustomerPayment;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CustomerPaymentService
{
    public function create(array $validated): CustomerPayment
    {
        return DB::transaction(function () use ($validated) {
            $paidAmount = min(
                (float) ($validated['paid_amount'] ?? 0),
                (float) $validated['total_amount']
            );

            return CustomerPayment::create([
                'payment_number' => $validated['payment_number'],
                'customer_id' => $validated['customer_id'],
                'total_amount' => $validated['total_amount'],
                'paid_amount' => $paidAmount,
                'balance_amount' => (float) $validated['total_amount'] - $paidAmount,
                'payment_type' => $validated['payment_type'],
                'payment_status' => $validated['payment_status'],
                'description' => $validated['description'] ?? null,
                'created_by' => Auth::id(),
            ]);
        });
    }

    public function update(CustomerPayment $customerPayment, array $validated): CustomerPayment
    {
        return DB::transaction(function () use ($customerPayment, $validated) {
            $paidAmount = min(
                (float) ($validated['paid_amount'] ?? $customerPayment->paid_amount),
                (float) $validated['total_amount']
            );

            $customerPayment->update([
                'payment_number' => $validated['payment_number'],
                'customer_id' => $validated['customer_id'],
                'total_amount' => $validated['total_amount'],
                'paid_amount' => $paidAmount,
                'balance_amount' => (float) $validated['total_amount'] - $paidAmount,
                'payment_type' => $validated['payment_type'],
                'payment_status' => $validated['payment_status'],
                'description' => $validated['description'] ?? null,
            ]);

            return $customerPayment;
        });
    }

    public function delete(CustomerPayment $customerPayment): void
    {
        DB::transaction(function () use ($customerPayment) {
            $customerPayment->delete();
        });
    }
}
