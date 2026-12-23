<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\PaymentTransaction;
use App\Models\PaymentVerification;
use App\Services\MarketingFinance\PaymentVerificationService;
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

    public function store(
        Request $request,
        PaymentTransaction $paymentTransaction,
        PaymentVerificationService $service
    ): JsonResponse {
        $validated = $request->validate([
            'verification_status' => ['required', 'string', Rule::in([
                'pending',
                'verified',
                'rejected',
            ])],
            'verification_remarks' => ['nullable', 'string'],
            'verified_at' => ['nullable', 'date'],
        ]);

        $verification = $service->create($paymentTransaction, $validated);

        return response()->json([
            'message' => 'Payment verification created successfully.',
            'id' => $verification->id,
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

    public function update(
        Request $request,
        PaymentVerification $paymentVerification,
        PaymentVerificationService $service
    ): JsonResponse {
        $validated = $request->validate([
            'verification_status' => ['required', 'string', Rule::in([
                'pending',
                'verified',
                'rejected',
            ])],
            'verification_remarks' => ['nullable', 'string'],
            'verified_at' => ['nullable', 'date'],
        ]);

        $service->update($paymentVerification, $validated);

        return response()->json([
            'message' => 'Payment verification updated successfully.',
            'id' => $paymentVerification->id,
        ]);
    }

    public function destroy(
        PaymentVerification $paymentVerification,
        PaymentVerificationService $service
    ): JsonResponse
    {
        $service->delete($paymentVerification);

        return response()->json([
            'message' => 'Payment verification deleted successfully.',
            'id' => $paymentVerification->id,
        ]);
    }

}
