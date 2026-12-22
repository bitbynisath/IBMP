<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Models\PaymentVerification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    public function create(PaymentTransaction $paymentTransaction)
    {
        if ($paymentTransaction->verification()->exists()) {
            return redirect()
                ->route('payment-transactions.show', $paymentTransaction)
                ->with('error', 'This payment transaction already has a verification.');
        }

        return view('marketing_finance.payment_verifications.create', [
            'paymentTransaction' => $paymentTransaction,
        ]);
    }

    public function store(
        Request $request,
        PaymentTransaction $paymentTransaction
    ) {
        $validated = $request->validate([
            'verification_status' => ['required', 'string', Rule::in([
                'pending',
                'verified',
                'rejected',
            ])],
            'verification_remarks' => ['nullable', 'string'],
            'verified_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($validated, $paymentTransaction) {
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

            $this->syncTransactionStatus(
                $paymentTransaction,
                $validated['verification_status']
            );
        });

        return redirect()
            ->route('payment-transactions.show', $paymentTransaction)
            ->with('success', 'Payment verification created successfully.');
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

    public function edit(PaymentVerification $paymentVerification)
    {
        $paymentVerification->load([
            'paymentTransaction',
            'verifier',
        ]);

        return view('marketing_finance.payment_verifications.edit', [
            'paymentVerification' => $paymentVerification,
        ]);
    }

    public function update(
        Request $request,
        PaymentVerification $paymentVerification
    ) {
        $validated = $request->validate([
            'verification_status' => ['required', 'string', Rule::in([
                'pending',
                'verified',
                'rejected',
            ])],
            'verification_remarks' => ['nullable', 'string'],
            'verified_at' => ['nullable', 'date'],
        ]);

        DB::transaction(function () use ($validated, $paymentVerification) {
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
        });

        return redirect()
            ->route('payment-verifications.show', $paymentVerification)
            ->with('success', 'Payment verification updated successfully.');
    }

    public function destroy(PaymentVerification $paymentVerification)
    {
        DB::transaction(function () use ($paymentVerification) {
            $transaction = $paymentVerification->paymentTransaction;

            $paymentVerification->delete();

            if (
                $transaction &&
                in_array($transaction->status, ['successful', 'failed'], true)
            ) {
                $transaction->update([
                    'status' => 'pending',
                ]);
            }
        });

        return redirect()
            ->route('payment-transactions.show', $paymentVerification->payment_transaction_id)
            ->with('success', 'Payment verification deleted successfully.');
    }

    private function syncTransactionStatus(
        PaymentTransaction $paymentTransaction,
        string $verificationStatus
    ): void {
        $paymentTransaction->update([
            'status' => match ($verificationStatus) {
                'verified' => 'successful',
                'rejected' => 'failed',
                'pending' => 'pending',
            },
        ]);
    }
}
