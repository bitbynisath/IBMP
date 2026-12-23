<?php

namespace App\Services\MarketingFinance;

use App\Models\CustomerPayment;
use App\Models\PaymentInstallment;
use Illuminate\Support\Facades\DB;

class PaymentInstallmentService
{
    public function create(CustomerPayment $customerPayment, array $validated): PaymentInstallment
    {
        return DB::transaction(function () use ($customerPayment, $validated) {
            $paidAmount = min(
                (float) ($validated['paid_amount'] ?? 0),
                (float) $validated['installment_amount']
            );

            $installment = PaymentInstallment::create([
                'customer_payment_id' => $customerPayment->id,
                'installment_number' => $validated['installment_number'],
                'installment_amount' => $validated['installment_amount'],
                'paid_amount' => $paidAmount,
                'due_date' => $validated['due_date'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $this->syncCustomerPayment($customerPayment);

            return $installment;
        });
    }

    public function update(CustomerPayment $customerPayment, PaymentInstallment $installment, array $validated): PaymentInstallment
    {
        return DB::transaction(function () use ($customerPayment, $installment, $validated) {
            $paidAmount = min(
                (float) $validated['paid_amount'],
                (float) $validated['installment_amount']
            );

            $installment->update([
                'installment_number' => $validated['installment_number'],
                'installment_amount' => $validated['installment_amount'],
                'paid_amount' => $paidAmount,
                'due_date' => $validated['due_date'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $this->syncCustomerPayment($customerPayment);

            return $installment;
        });
    }

    public function delete(CustomerPayment $customerPayment, PaymentInstallment $installment): void
    {
        DB::transaction(function () use ($customerPayment, $installment) {
            $installment->delete();
            $this->syncCustomerPayment($customerPayment);
        });
    }

    private function syncCustomerPayment(CustomerPayment $customerPayment): void
    {
        $paidAmount = (float) $customerPayment->installments()->sum('paid_amount');
        $paidAmount = min($paidAmount, (float) $customerPayment->total_amount);

        $customerPayment->update([
            'paid_amount' => $paidAmount,
            'balance_amount' => (float) $customerPayment->total_amount - $paidAmount,
            'payment_status' => $this->resolvePaymentStatus($customerPayment, $paidAmount),
        ]);
    }

    private function resolvePaymentStatus(CustomerPayment $customerPayment, float $paidAmount): string
    {
        if ($customerPayment->payment_status === 'cancelled') {
            return 'cancelled';
        }

        if ($paidAmount >= (float) $customerPayment->total_amount) {
            return 'paid';
        }

        if ($paidAmount > 0) {
            return 'partially_paid';
        }

        return 'pending';
    }
}
