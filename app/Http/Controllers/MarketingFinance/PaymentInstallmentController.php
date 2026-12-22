<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentInstallment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function create(CustomerPayment $customerPayment)
    {
        return view('marketing_finance.payment_installments.create', [
            'customerPayment' => $customerPayment,
        ]);
    }

    public function store(Request $request, CustomerPayment $customerPayment)
    {
        $validated = $request->validate([
            'installment_number' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('payment_installments', 'installment_number')
                    ->where('customer_payment_id', $customerPayment->id),
            ],
            'installment_amount' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
            'paid_amount' => ['nullable', 'numeric', 'min:0', 'max:999999999999.99'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in([
                'pending',
                'partially_paid',
                'paid',
                'overdue',
            ])],
            'remarks' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $customerPayment) {
            $paidAmount = min(
                $validated['paid_amount'] ?? 0,
                $validated['installment_amount']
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
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Payment installment created successfully.');
    }

    public function show(
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment
    ) {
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

    public function edit(
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment
    ) {
        abort_unless(
            $paymentInstallment->customer_payment_id === $customerPayment->id,
            404
        );

        return view('marketing_finance.payment_installments.edit', [
            'customerPayment' => $customerPayment,
            'paymentInstallment' => $paymentInstallment,
        ]);
    }

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment
    ) {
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
            'installment_amount' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
            'paid_amount' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'due_date' => ['required', 'date'],
            'status' => ['required', 'string', Rule::in([
                'pending',
                'partially_paid',
                'paid',
                'overdue',
            ])],
            'remarks' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $customerPayment, $paymentInstallment) {
            $paidAmount = min(
                $validated['paid_amount'],
                $validated['installment_amount']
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
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Payment installment updated successfully.');
    }

    public function destroy(
        CustomerPayment $customerPayment,
        PaymentInstallment $paymentInstallment
    ) {
        abort_unless(
            $paymentInstallment->customer_payment_id === $customerPayment->id,
            404
        );

        DB::transaction(function () use ($customerPayment, $paymentInstallment) {
            $paymentInstallment->delete();
            $this->syncCustomerPayment($customerPayment);
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Payment installment deleted successfully.');
    }

    private function syncCustomerPayment(CustomerPayment $customerPayment): void
    {
        $paidAmount = $customerPayment->installments()->sum('paid_amount');
        $paidAmount = min((float) $paidAmount, (float) $customerPayment->total_amount);

        $customerPayment->update([
            'paid_amount' => $paidAmount,
            'balance_amount' => $customerPayment->total_amount - $paidAmount,
            'payment_status' => $this->resolvePaymentStatus(
                $customerPayment,
                $paidAmount
            ),
        ]);
    }

    private function resolvePaymentStatus(
        CustomerPayment $customerPayment,
        float $paidAmount
    ): string {
        if ($customerPayment->payment_status === 'cancelled') {
            return 'cancelled';
        }

        if ($paidAmount >= (float) $customerPayment->total_amount) {
            return 'paid';
        }

        if ($paidAmount > 0) {
            return 'partially_paid';
        }

        return 'pending';
    }
}
