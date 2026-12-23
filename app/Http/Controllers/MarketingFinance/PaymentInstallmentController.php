<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentInstallment;
use App\Services\MarketingFinance\PaymentInstallmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentInstallmentController extends Controller
{
    public function index(CustomerPayment $customerPayment)
    {
        $installments = $customerPayment->installments()
            ->with('transactions')
            ->orderBy('installment_number')
            ->paginate(15);

        return view('marketing_finance.payment_installments.index', [
            'customerPayment' => $customerPayment,
            'installments' => $installments,
        ]);
    }

    public function store(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentInstallmentService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'installment_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('payment_installments', 'installment_number')
                    ->where('customer_payment_id', $customerPayment->id),
            ],
            'installment_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in([
                'pending',
                'partially_paid',
                'paid',
                'overdue',
            ])],
            'remarks' => ['nullable', 'string'],
        ]);

        $installment = $service->create($customerPayment, $validated);

        return response()->json([
            'message' => 'Payment installment created successfully.',
            'id' => $installment->id,
        ], 201);
    }

    public function show(
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment,
        PaymentInstallmentService $service
    ): JsonResponse {
        abort_unless(
            $paymentInstallment->customer_payment_id === $customerPayment->id,
            404
        );

        $paymentInstallment->load(['customerPayment', 'transactions']);

        return view('marketing_finance.payment_installments.show', [
            'customerPayment' => $customerPayment,
            'paymentInstallment' => $paymentInstallment,
        ]);
    }

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment
    ): JsonResponse {
        abort_unless(
            $paymentInstallment->customer_payment_id === $customerPayment->id,
            404
        );

        $validated = $request->validate([
            'installment_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('payment_installments', 'installment_number')
                    ->where('customer_payment_id', $customerPayment->id)
                    ->ignore($paymentInstallment->id),
            ],
            'installment_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'paid_amount' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in([
                'pending',
                'partially_paid',
                'paid',
                'overdue',
            ])],
            'remarks' => ['nullable', 'string'],
        ]);

        $service->update($customerPayment, $paymentInstallment, $validated);

        return response()->json([
            'message' => 'Payment installment updated successfully.',
            'id' => $paymentInstallment->id,
        ]);
    }

    public function destroy(
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment,
        PaymentInstallmentService $service
    ): JsonResponse {
        abort_unless(
            $paymentInstallment->customer_payment_id === $customerPayment->id,
            404
        );

        $service->delete($customerPayment, $paymentInstallment);

        return response()->json([
            'message' => 'Payment installment deleted successfully.',
            'id' => $paymentInstallment->id,
        ]);
    }

}
