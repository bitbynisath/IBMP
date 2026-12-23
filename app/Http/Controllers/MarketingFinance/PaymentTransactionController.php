<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentTransaction;
use App\Services\MarketingFinance\PaymentTransactionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentTransactionController extends Controller
{
    public function index(CustomerPayment $customerPayment)
    {
        $transactions = $customerPayment->transactions()
            ->with(['installment', 'verification', 'receipt'])
            ->latest('payment_date')
            ->latest()
            ->paginate(15);

        return view('marketing_finance.payment_transactions.index', [
            'customerPayment' => $customerPayment,
            'transactions' => $transactions,
        ]);
    }

    public function store(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentTransactionService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'payment_installment_id' => [
                'nullable',
                'integer',
                'exists:payment_installments,id',
            ],
            'transaction_number' => [
                'required',
                'string',
                'max:255',
                'unique:payment_transactions,transaction_number',
            ],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'payment_method' => ['required', 'string', Rule::in([
                'cash',
                'card',
                'bank_transfer',
                'online',
            ])],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'payment_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in([
                'pending',
                'successful',
                'failed',
                'refunded',
            ])],
            'remarks' => ['nullable', 'string'],
        ]);

        $transaction = $service->create($customerPayment, $validated);

        return response()->json([
            'message' => 'Payment transaction created successfully.',
            'id' => $transaction->id,
        ], 201);
    }

    public function show(
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction,
        PaymentTransactionService $service
    ): JsonResponse {
        abort_unless(
            $paymentTransaction->customer_payment_id === $customerPayment->id,
            404
        );

        $paymentTransaction->load([
            'customerPayment',
            'installment',
            'verification',
            'receipt',
        ]);

        return view('marketing_finance.payment_transactions.show', [
            'customerPayment' => $customerPayment,
            'paymentTransaction' => $paymentTransaction,
        ]);
    }

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction
    ): JsonResponse {
        abort_unless(
            $paymentTransaction->customer_payment_id === $customerPayment->id,
            404
        );

        $validated = $request->validate([
            'payment_installment_id' => [
                'nullable',
                'integer',
                'exists:payment_installments,id',
            ],
            'transaction_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('payment_transactions', 'transaction_number')
                    ->ignore($paymentTransaction->id),
            ],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'payment_method' => ['required', 'string', Rule::in([
                'cash',
                'card',
                'bank_transfer',
                'online',
            ])],
            'reference_number' => ['nullable', 'string', 'max:255'],
            'payment_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in([
                'pending',
                'successful',
                'failed',
                'refunded',
            ])],
            'remarks' => ['nullable', 'string'],
        ]);

        $service->update($customerPayment, $paymentTransaction, $validated);

        return response()->json([
            'message' => 'Payment transaction updated successfully.',
            'id' => $paymentTransaction->id,
        ]);
    }

    public function destroy(
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction,
        PaymentTransactionService $service
    ): JsonResponse {
        abort_unless(
            $paymentTransaction->customer_payment_id === $customerPayment->id,
            404
        );

        $service->delete($customerPayment, $paymentTransaction);

        return response()->json([
            'message' => 'Payment transaction deleted successfully.',
            'id' => $paymentTransaction->id,
        ]);
    }

}
