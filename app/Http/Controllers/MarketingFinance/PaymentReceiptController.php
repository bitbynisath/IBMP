<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentReceipt;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PaymentReceiptController extends Controller
{
    public function index(CustomerPayment $customerPayment)
    {
        $receipts = $customerPayment->receipts()
            ->with(['paymentTransaction', 'generator'])
            ->latest('issued_at')
            ->latest()
            ->paginate(15);

        return view('marketing_finance.payment_receipts.index', [
            'customerPayment' => $customerPayment,
            'receipts' => $receipts,
        ]);
    }

    public function store(Request $request, CustomerPayment $customerPayment): JsonResponse
    {
        $validated = $request->validate([
            'payment_transaction_id' => [
                'required',
                'integer',
                'exists:payment_transactions,id',
                Rule::unique('payment_receipts', 'payment_transaction_id'),
            ],
            'receipt_number' => [
                'required',
                'string',
                'max:255',
                'unique:payment_receipts,receipt_number',
            ],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'issued_at' => ['required', 'date'],
            'receipt_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $transaction = $customerPayment->transactions()
            ->whereKey($validated['payment_transaction_id'])
            ->firstOrFail();
        $filePath = null;

        if ($request->hasFile('receipt_file')) {
            $filePath = $request->file('receipt_file')
                ->store('payment-receipts', 'public');
        }

        PaymentReceipt::create([
            'customer_payment_id' => $customerPayment->id,
            'payment_transaction_id' => $transaction->id,
            'receipt_number' => $validated['receipt_number'],
            'amount' => $validated['amount'],
            'issued_at' => $validated['issued_at'],
            'file_path' => $filePath,
            'generated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Payment receipt created successfully.',
        ], 201);
    }

    public function show(CustomerPayment $customerPayment, PaymentReceipt $paymentReceipt): JsonResponse|View
    {
        if ($paymentReceipt->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Payment receipt not found.',
            ], 404);
        }

        $paymentReceipt->load([
            'customerPayment',
            'paymentTransaction',
            'generator',
        ]);

        return view('marketing_finance.payment_receipts.show', [
            'customerPayment' => $customerPayment,
            'paymentReceipt' => $paymentReceipt,
        ]);
    }

    public function update(Request $request, CustomerPayment $customerPayment, PaymentReceipt $paymentReceipt): JsonResponse
    {
        if ($paymentReceipt->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Payment receipt not found.',
            ], 404);
        }

        $validated = $request->validate([
            'payment_transaction_id' => [
                'required',
                'integer',
                'exists:payment_transactions,id',
                Rule::unique('payment_receipts', 'payment_transaction_id')
                    ->ignore($paymentReceipt->id),
            ],
            'receipt_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('payment_receipts', 'receipt_number')
                    ->ignore($paymentReceipt->id),
            ],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'issued_at' => ['required', 'date'],
            'receipt_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $transaction = $customerPayment->transactions()
            ->whereKey($validated['payment_transaction_id'])
            ->firstOrFail();
        $filePath = $paymentReceipt->file_path;

        if ($request->hasFile('receipt_file')) {
            if ($filePath) {
                Storage::disk('public')->delete($filePath);
            }
            $filePath = $request->file('receipt_file')
                ->store('payment-receipts', 'public');
        }

        $paymentReceipt->update([
            'payment_transaction_id' => $transaction->id,
            'receipt_number' => $validated['receipt_number'],
            'amount' => $validated['amount'],
            'issued_at' => $validated['issued_at'],
            'file_path' => $filePath,
        ]);

        return response()->json([
            'message' => 'Payment receipt updated successfully.',
            'id' => $paymentReceipt->id,
        ]);
    }

    public function destroy(CustomerPayment $customerPayment, PaymentReceipt $paymentReceipt): JsonResponse
    {
        if ($paymentReceipt->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Payment receipt not found.',
            ], 404);
        }

        if ($paymentReceipt->file_path) {
            Storage::disk('public')->delete($paymentReceipt->file_path);
        }
        $paymentReceipt->delete();

        return response()->json([
            'message' => 'Payment receipt deleted successfully.',
            'id' => $paymentReceipt->id,
        ]);
    }
}
