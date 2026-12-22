<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function create(CustomerPayment $customerPayment)
    {
        return view('marketing_finance.payment_transactions.create', [
            'customerPayment' => $customerPayment,
            'installments' => $customerPayment->installments()
                ->orderBy('installment_number')
                ->get(),
        ]);
    }

    public function store(Request $request, CustomerPayment $customerPayment)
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
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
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

        DB::transaction(function () use ($validated, $customerPayment) {
            if (
                isset($validated['payment_installment_id']) &&
                ! $customerPayment->installments()
                    ->whereKey($validated['payment_installment_id'])
                    ->exists()
            ) {
                abort(404);
            }

            $transaction = PaymentTransaction::create([
                'customer_payment_id' => $customerPayment->id,
                'payment_installment_id' => $validated['payment_installment_id'] ?? null,
                'transaction_number' => $validated['transaction_number'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'payment_date' => $validated['payment_date'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $this->syncPaymentTotals($transaction);
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Payment transaction created successfully.');
    }

    public function show(
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction
    ) {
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

    public function edit(
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction
    ) {
        abort_unless(
            $paymentTransaction->customer_payment_id === $customerPayment->id,
            404
        );

        return view('marketing_finance.payment_transactions.edit', [
            'customerPayment' => $customerPayment,
            'paymentTransaction' => $paymentTransaction,
            'installments' => $customerPayment->installments()
                ->orderBy('installment_number')
                ->get(),
        ]);
    }

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction
    ) {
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
            'amount' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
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

        DB::transaction(function () use (
            $validated,
            $customerPayment,
            $paymentTransaction
        ) {
            if (
                isset($validated['payment_installment_id']) &&
                ! $customerPayment->installments()
                    ->whereKey($validated['payment_installment_id'])
                    ->exists()
            ) {
                abort(404);
            }

            $paymentTransaction->update([
                'payment_installment_id' => $validated['payment_installment_id'] ?? null,
                'transaction_number' => $validated['transaction_number'],
                'amount' => $validated['amount'],
                'payment_method' => $validated['payment_method'],
                'reference_number' => $validated['reference_number'] ?? null,
                'payment_date' => $validated['payment_date'],
                'status' => $validated['status'],
                'remarks' => $validated['remarks'] ?? null,
            ]);

            $this->syncPaymentTotals($paymentTransaction);
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Payment transaction updated successfully.');
    }

    public function destroy(
        CustomerPayment $customerPayment,
        PaymentTransaction $paymentTransaction
    ) {
        abort_unless(
            $paymentTransaction->customer_payment_id === $customerPayment->id,
            404
        );

        DB::transaction(function () use ($customerPayment, $paymentTransaction) {
            $paymentTransaction->delete();
            $this->syncCustomerPayment($customerPayment);
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Payment transaction deleted successfully.');
    }

    private function syncPaymentTotals(PaymentTransaction $transaction): void
    {
        $customerPayment = $transaction->customerPayment;
        $this->syncCustomerPayment($customerPayment);

        if ($transaction->payment_installment_id) {
            $installment = $transaction->installment;

            if ($installment) {
                $paidAmount = $installment->transactions()
                    ->where('status', 'successful')
                    ->sum('amount');

                $paidAmount = min(
                    (float) $paidAmount,
                    (float) $installment->installment_amount
                );

                $installment->update([
                    'paid_amount' => $paidAmount,
                    'status' => $paidAmount >= (float) $installment->installment_amount
                        ? 'paid'
                        : ($paidAmount > 0 ? 'partially_paid' : 'pending'),
                ]);
            }
        }
    }

    private function syncCustomerPayment(CustomerPayment $customerPayment): void
    {
        $paidAmount = $customerPayment->transactions()
            ->where('status', 'successful')
            ->sum('amount');

        $paidAmount = min((float) $paidAmount, (float) $customerPayment->total_amount);

        $customerPayment->update([
            'paid_amount' => $paidAmount,
            'balance_amount' => $customerPayment->total_amount - $paidAmount,
            'payment_status' => $customerPayment->payment_status === 'cancelled'
                ? 'cancelled'
                : ($paidAmount >= (float) $customerPayment->total_amount
                    ? 'paid'
                    : ($paidAmount > 0 ? 'partially_paid' : 'pending')),
        ]);
    }
}
