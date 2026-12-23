<?php

namespace App\Services\MarketingFinance;

use App\Models\CustomerPayment;
use App\Models\PaymentInstallment;
use App\Models\PaymentTransaction;
use Illuminate\Support\Facades\DB;

class PaymentTransactionService
{
    public function create(CustomerPayment $customerPayment, array $validated): PaymentTransaction
    {
        return DB::transaction(function () use ($customerPayment, $validated) {
            if (
                isset($validated['payment_installment_id']) &&
                ! $customerPayment->installments()
                    ->whereKey($validated['payment_installment_id'])
                    ->exists()
            ) {
                abort(404);
            }

            $transaction = PaymentTransaction::create([
                'customer_payment_id' => $customerPayment->id,
                'payment_installment_id' => $validated['payment_installment_id'] ?? null,
                'transaction_number' => $validated['transaction_number'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'payment_date' => $validated['payment_date'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $this->syncPaymentTotals($transaction);

            return $transaction;
        });
    }

    public function update(CustomerPayment $customerPayment, PaymentTransaction $transaction, array $validated): PaymentTransaction
    {
        return DB::transaction(function () use ($customerPayment, $transaction, $validated) {
            if (
                isset($validated['payment_installment_id']) &&
                ! $customerPayment->installments()
                    ->whereKey($validated['payment_installment_id'])
                    ->exists()
            ) {
                abort(404);
            }

            $oldInstallmentId = $transaction->payment_installment_id;

            $transaction->update([
                'payment_installment_id' => $validated['payment_installment_id'] ?? null,
                'transaction_number' => $validated['transaction_number'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'payment_date' => $validated['payment_date'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $this->syncPaymentTotals($transaction);

            if ($oldInstallmentId && $oldInstallmentId !== $transaction->payment_installment_id) {
                $this->syncInstallment($oldInstallmentId);
            }

            return $transaction;
        });
    }

    public function delete(CustomerPayment $customerPayment, PaymentTransaction $transaction): void
    {
        DB::transaction(function () use ($customerPayment, $transaction) {
            $oldInstallmentId = $transaction->payment_installment_id;

            $transaction->delete();
            $this->syncCustomerPayment($customerPayment);

            if ($oldInstallmentId) {
                $this->syncInstallment($oldInstallmentId);
            }
        });
    }

    private function syncPaymentTotals(PaymentTransaction $transaction): void
    {
        $customerPayment = $transaction->customerPayment;

        if ($customerPayment) {
            $this->syncCustomerPayment($customerPayment);
        }

        if ($transaction->payment_installment_id) {
            $this->syncInstallment($transaction->payment_installment_id);
        }
    }

    private function syncInstallment(int $installmentId): void
    {
        $installment = PaymentInstallment::find($installmentId);

        if (! $installment) {
            return;
        }

        $paidAmount = (float) $installment->transactions()
            ->where('status', 'successful')
            ->sum('amount');
        $paidAmount = min($paidAmount, (float) $installment->installment_amount);

        $installment->update([
            'paid_amount' => $paidAmount,
            'status' => $paidAmount >= (float) $installment->installment_amount
                ? 'paid'
                : ($paidAmount > 0 ? 'partially_paid' : 'pending'),
        ]);
    }

    private function syncCustomerPayment(CustomerPayment $customerPayment): void
    {
        $paidAmount = (float) $customerPayment->transactions()
            ->where('status', 'successful')
            ->sum('amount');
        $paidAmount = min($paidAmount, (float) $customerPayment->total_amount);

        $customerPayment->update([
            'paid_amount' => $paidAmount,
            'balance_amount' => (float) $customerPayment->total_amount - $paidAmount,
            'payment_status' => $customerPayment->payment_status === 'cancelled'
                ? 'cancelled'
                : ($paidAmount >= (float) $customerPayment->total_amount
                    ? 'paid'
                    : ($paidAmount > 0 ? 'partially_paid' : 'pending')),
        ]);
    }
}
