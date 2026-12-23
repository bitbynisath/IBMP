<?php

namespace App\Services\MarketingFinance;

use App\Models\CustomerPayment;
use App\Models\PaymentReceipt;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PaymentReceiptService
{
    public function create(CustomerPayment $customerPayment, array $validated, ?UploadedFile $receiptFile = null): PaymentReceipt
    {
        return DB::transaction(function () use ($customerPayment, $validated, $receiptFile) {
            $transaction = $customerPayment->transactions()
                ->whereKey($validated['payment_transaction_id'])
                ->firstOrFail();

            $filePath = $receiptFile
                ? $receiptFile->store('payment-receipts', 'public')
                : null;

            return PaymentReceipt::create([
                'customer_payment_id' => $customerPayment->id,
                'payment_transaction_id' => $transaction->id,
                'receipt_number' => $validated['receipt_number'],
                'amount' => $validated['amount'],
                'issued_at' => $validated['issued_at'],
                'file_path' => $filePath,
                'generated_by' => Auth::id(),
            ]);
        });
    }

    public function update(CustomerPayment $customerPayment, PaymentReceipt $receipt, array $validated, ?UploadedFile $receiptFile = null): PaymentReceipt
    {
        return DB::transaction(function () use ($customerPayment, $receipt, $validated, $receiptFile) {
            $transaction = $customerPayment->transactions()
                ->whereKey($validated['payment_transaction_id'])
                ->firstOrFail();

            $filePath = $receipt->file_path;

            if ($receiptFile) {
                if ($filePath) {
                    Storage::disk('public')->delete($filePath);
                }

                $filePath = $receiptFile->store('payment-receipts', 'public');
            }

            $receipt->update([
                'payment_transaction_id' => $transaction->id,
                'receipt_number' => $validated['receipt_number'],
                'amount' => $validated['amount'],
                'issued_at' => $validated['issued_at'],
                'file_path' => $filePath,
            ]);

            return $receipt;
        });
    }

    public function delete(PaymentReceipt $receipt): void
    {
        DB::transaction(function () use ($receipt) {
            if ($receipt->file_path) {
                Storage::disk('public')->delete($receipt->file_path);
            }

            $receipt->delete();
        });
    }
}
