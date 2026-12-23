<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\PaymentInstallment;
use App\Models\PaymentTransaction;
use App\Models\PaymentVerification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaymentVerificationController extends Controller
{
    public function index(PaymentTransaction $paymentTransaction)
    {
        $verification = $paymentTransaction->verification()
            ->with('verifier')
            ->first();

        return view('marketing_finance.payment_verifications.index', [
            'paymentTransaction' => $paymentTransaction,
            'verification' => $verification,
        ]);
    }

    public function store(Request $request, PaymentTransaction $paymentTransaction): JsonResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'string', Rule::in([
                'pending',
                'verified',
                'rejected',
            ])],
            'verification_remarks' => ['nullable', 'string'],
            'verified_at' => ['nullable', 'date'],
        ]);

        if ($paymentTransaction->verification()->exists()) {
            abort(422, 'This payment transaction already has a verification.');
        }

        PaymentVerification::create([
            'payment_transaction_id' => $paymentTransaction->id,
            'verified_by' => Auth::id(),
            'verification_status' => $validated['verification_status'],
            'verification_remarks' => $validated['verification_remarks'] ?? null,
            'verified_at' => $validated['verified_at']
                ?? ($validated['verification_status'] === 'pending' ? null : now()),
        ]);

        $this->syncTransactionStatus($paymentTransaction, $validated['verification_status']);
        $this->syncPaymentTotals($paymentTransaction);

        return response()->json([
            'message' => 'Payment verification created successfully.',
        ], 201);
    }

    public function show(PaymentVerification $paymentVerification)
    {
        $paymentVerification->load([
            'paymentTransaction.customerPayment',
            'verifier',
        ]);

        return view('marketing_finance.payment_verifications.show', [
            'paymentVerification' => $paymentVerification,
        ]);
    }

    public function update(Request $request, PaymentVerification $paymentVerification): JsonResponse
    {
        $validated = $request->validate([
            'verification_status' => ['required', 'string', Rule::in([
                'pending',
                'verified',
                'rejected',
            ])],
            'verification_remarks' => ['nullable', 'string'],
            'verified_at' => ['nullable', 'date'],
        ]);

        $paymentVerification->update([
            'verified_by' => Auth::id(),
            'verification_status' => $validated['verification_status'],
            'verification_remarks' => $validated['verification_remarks'] ?? null,
            'verified_at' => $validated['verified_at']
                ?? ($validated['verification_status'] === 'pending' ? null : now()),
        ]);

        $this->syncTransactionStatus(
            $paymentVerification->paymentTransaction,
            $validated['verification_status']
        );
        $this->syncPaymentTotals($paymentVerification->paymentTransaction);

        return response()->json([
            'message' => 'Payment verification updated successfully.',
            'id' => $paymentVerification->id,
        ]);
    }

    public function destroy(PaymentVerification $paymentVerification): JsonResponse
    {
        $transaction = $paymentVerification->paymentTransaction;
        $paymentVerification->delete();

        if ($transaction && in_array($transaction->status, ['successful', 'failed'], true)) {
            $transaction->update(['status' => 'pending']);
        }

        if ($transaction) {
            $this->syncPaymentTotals($transaction);
        }

        return response()->json([
            'message' => 'Payment verification deleted successfully.',
            'id' => $paymentVerification->id,
        ]);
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
