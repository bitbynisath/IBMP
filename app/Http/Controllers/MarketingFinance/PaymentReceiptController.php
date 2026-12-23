<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\PaymentReceipt;
use App\Services\MarketingFinance\PaymentReceiptService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function store(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentReceiptService $service
    ): JsonResponse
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

        $receipt = $service->create(
            $customerPayment,
            $validated,
            $request->file('receipt_file')
        );

        return response()->json([
            'message' => 'Payment receipt created successfully.',
            'id' => $receipt->id,
        ], 201);
    }

    public function show(
        CustomerPayment $customerPayment,
        PaymentReceipt $paymentReceipt,
        PaymentReceiptService $service
    ): JsonResponse {
        abort_unless(
            $paymentReceipt->customer_payment_id === $customerPayment->id,
            404
        );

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

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        PaymentReceipt $paymentReceipt
    ): JsonResponse {
        abort_unless(
            $paymentReceipt->customer_payment_id === $customerPayment->id,
            404
        );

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

        $service->update(
            $customerPayment,
            $paymentReceipt,
            $validated,
            $request->file('receipt_file')
        );

        return response()->json([
            'message' => 'Payment receipt updated successfully.',
            'id' => $paymentReceipt->id,
        ]);
    }

    public function destroy(
        CustomerPayment $customerPayment,
        PaymentReceipt $paymentReceipt,
        PaymentReceiptService $service
    ): JsonResponse {
        abort_unless(
            $paymentReceipt->customer_payment_id === $customerPayment->id,
            404
        );

        $service->delete($paymentReceipt);

        return response()->json([
            'message' => 'Payment receipt deleted successfully.',
            'id' => $paymentReceipt->id,
        ]);
    }
}
