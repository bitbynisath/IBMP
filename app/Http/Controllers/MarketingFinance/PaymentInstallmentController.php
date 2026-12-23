<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentInstallment;
use Illuminate\Contracts\View\View;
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

    public function store(Request $request, CustomerPayment $customerPayment): JsonResponse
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

        $paidAmount = min(
            (float) ($validated['paid_amount'] ?? 0),
            (float) $validated['installment_amount']
        );

        PaymentInstallment::create([
            'customer_payment_id' => $customerPayment->id,
            'installment_number' => $validated['installment_number'],
            'installment_amount' => $validated['installment_amount'],
            'paid_amount' => $paidAmount,
            'due_date' => $validated['due_date'],
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
        ]);

        $this->syncCustomerPayment($customerPayment);

        return response()->json([
            'message' => 'Payment installment created successfully.',
        ], 201);
    }

    public function show(CustomerPayment $customerPayment, PaymentInstallment $paymentInstallment): JsonResponse|View
    {
        if ($paymentInstallment->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Payment installment not found.',
            ], 404);
        }

        $paymentInstallment->load(['customerPayment', 'transactions']);

        return view('marketing_finance.payment_installments.show', [
            'customerPayment' => $customerPayment,
            'paymentInstallment' => $paymentInstallment,
        ]);
    }

    public function update(Request $request, CustomerPayment $customerPayment, PaymentInstallment $paymentInstallment): JsonResponse
    {
        if ($paymentInstallment->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Payment installment not found.',
            ], 404);
        }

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

        $paidAmount = min(
            (float) $validated['paid_amount'],
            (float) $validated['installment_amount']
        );

        $paymentInstallment->update([
            'installment_number' => $validated['installment_number'],
            'installment_amount' => $validated['installment_amount'],
            'paid_amount' => $paidAmount,
            'due_date' => $validated['due_date'],
            'status' => $validated['status'],
            'remarks' => $validated['remarks'] ?? null,
        ]);

        $this->syncCustomerPayment($customerPayment);

        return response()->json([
            'message' => 'Payment installment updated successfully.',
            'id' => $paymentInstallment->id,
        ]);
    }

    public function destroy(CustomerPayment $customerPayment, PaymentInstallment $paymentInstallment): JsonResponse
    {
        if ($paymentInstallment->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Payment installment not found.',
            ], 404);
        }

        $paymentInstallment->delete();
        $this->syncCustomerPayment($customerPayment);

        return response()->json([
            'message' => 'Payment installment deleted successfully.',
            'id' => $paymentInstallment->id,
        ]);
    }

    private function syncCustomerPayment(CustomerPayment $customerPayment): void
    {
        $paidAmount = (float) $customerPayment->installments()->sum('paid_amount');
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
