<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    public function store(Request $request): JsonResponse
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

        $paidAmount = min(
            (float) ($validated['paid_amount'] ?? 0),
            (float) $validated['total_amount']
        );

        CustomerPayment::create([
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

        return response()->json([
            'message' => 'Customer payment created successfully.',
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

    public function update(Request $request, CustomerPayment $customerPayment): JsonResponse
    {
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

        return response()->json([
            'message' => 'Customer payment updated successfully.',
            'id' => $customerPayment->id,
        ]);
    }

    public function destroy(CustomerPayment $customerPayment): JsonResponse
    {
        $customerPayment->delete();

        return response()->json([
            'message' => 'Customer payment deleted successfully.',
            'id' => $customerPayment->id,
        ]);
    }
}
