<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Services\MarketingFinance\CustomerPaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerPaymentController extends Controller
{
    public function index()
    {
        $payments = CustomerPayment::query()
            ->with(['creator', 'items', 'installments', 'transactions', 'receipts'])
            ->latest()
            ->paginate(15);

        return view('marketing_finance.customer_payments.index', [
            'payments' => $payments,
        ]);
    }

    public function store(Request $request, CustomerPaymentService $service): JsonResponse
    {
        $validated = $request->validate([
            'payment_number' => ['required', 'string', 'max:255', 'unique:customer_payments,payment_number'],
            'customer_id' => ['required', 'integer'],
            'total_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'payment_type' => ['required', 'string', Rule::in(['full', 'installment'])],
            'payment_status' => ['required', 'string', Rule::in([
                'pending',
                'partially_paid',
                'paid',
                'cancelled',
            ])],
            'description' => ['nullable', 'string'],
        ]);

        $payment = $service->create($validated);

        return response()->json([
            'message' => 'Customer payment created successfully.',
            'id' => $payment->id,
        ], 201);
    }

    public function show(CustomerPayment $customerPayment)
    {
        $customerPayment->load([
            'creator',
            'items',
            'installments',
            'transactions',
            'receipts',
        ]);

        return view('marketing_finance.customer_payments.show', [
            'customerPayment' => $customerPayment,
        ]);
    }

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        CustomerPaymentService $service
    ): JsonResponse {
        $validated = $request->validate([
            'payment_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('customer_payments', 'payment_number')->ignore($customerPayment->id),
            ],
            'customer_id' => ['required', 'integer'],
            'total_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:9999999999.99'],
            'payment_type' => ['required', 'string', Rule::in(['full', 'installment'])],
            'payment_status' => ['required', 'string', Rule::in([
                'pending',
                'partially_paid',
                'paid',
                'cancelled',
            ])],
            'description' => ['nullable', 'string'],
        ]);

        $service->update($customerPayment, $validated);

        return response()->json([
            'message' => 'Customer payment updated successfully.',
            'id' => $customerPayment->id,
        ]);
    }

    public function destroy(
        CustomerPayment $customerPayment,
        CustomerPaymentService $service
    ): JsonResponse {
        $service->delete($customerPayment);

        return response()->json([
            'message' => 'Customer payment deleted successfully.',
            'id' => $customerPayment->id,
        ]);
    }
}
