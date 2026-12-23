<?php

namespace App\Services\MarketingFinance;

use App\Models\PaymentInstallment;
use App\Models\PaymentTransaction;
use App\Models\PaymentVerification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PaymentVerificationService
{
    public function create(PaymentTransaction $transaction, array $validated): PaymentVerification
    {
        return DB::transaction(function () use ($transaction, $validated) {
            if ($transaction->verification()->exists()) {
                abort(422, 'This payment transaction already has a verification.');
            }

            $verification = PaymentVerification::create([
                'payment_transaction_id' => $transaction->id,
                'verified_by' => Auth::id(),
                'verification_status' => $validated['verification_status'],
                'verification_remarks' => $validated['verification_remarks'] ?? null,
                'verified_at' => $validated['verified_at']
                    ?? ($validated['verification_status'] === 'pending' ? null : now()),
            ]);

            $this->syncTransactionStatus($transaction, $validated['verification_status']);
            $this->syncPaymentTotals($transaction);

            return $verification;
        });
    }

    public function update(PaymentVerification $verification, array $validated): PaymentVerification
    {
        return DB::transaction(function () use ($verification, $validated) {
            $verification->update([
                'verified_by' => Auth::id(),
                'verification_status' => $validated['verification_status'],
                'verification_remarks' => $validated['verification_remarks'] ?? null,
                'verified_at' => $validated['verified_at']
                    ?? ($validated['verification_status'] === 'pending' ? null : now()),
            ]);

            $transaction = $verification->paymentTransaction;

            $this->syncTransactionStatus($transaction, $validated['verification_status']);
            $this->syncPaymentTotals($transaction);

            return $verification;
        });
    }

    public function delete(PaymentVerification $verification): void
    {
        DB::transaction(function () use ($verification) {
            $transaction = $verification->paymentTransaction;
            $verification->delete();

            if ($transaction && in_array($transaction->status, ['successful', 'failed'], true)) {
                $transaction->update(['status' => 'pending']);
            }

            if ($transaction) {
                $this->syncPaymentTotals($transaction);
            }
        });
    }

    private function syncTransactionStatus(PaymentTransaction $transaction, string $verificationStatus): void
    {
        $transaction->update([
            'status' => match ($verificationStatus) {
                'verified' => 'successful',
                'rejected' => 'failed',
                'pending' => 'pending',
            },
        ]);
    }

    private function syncPaymentTotals(PaymentTransaction $transaction): void
    {
        $customerPayment = $transaction->customerPayment;

        if ($customerPayment) {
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

        if (! $transaction->payment_installment_id) {
            return;
        }

        $installment = PaymentInstallment::find($transaction->payment_installment_id);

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
}
