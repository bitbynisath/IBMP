<?php

namespace App\Services\MarketingFinance;

use App\Models\CustomerPayment;
use App\Models\CustomerPaymentItem;
use Illuminate\Support\Facades\DB;

class CustomerPaymentItemService
{
    public function create(CustomerPayment $customerPayment, array $validated): CustomerPaymentItem
    {
        return DB::transaction(function () use ($customerPayment, $validated) {
            $item = CustomerPaymentItem::create([
                'customer_payment_id' => $customerPayment->id,
                'item_type' => $validated['item_type'],
                'item_id' => $validated['item_id'],
                'item_name' => $validated['item_name'],
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['unit_price'],
                'total_price' => $validated['quantity'] * $validated['unit_price'],
                'description' => $validated['description'] ?? null,
            ]);

            $this->syncPaymentTotals($customerPayment);

            return $item;
        });
    }

    public function update(CustomerPayment $customerPayment, CustomerPaymentItem $item, array $validated): CustomerPaymentItem
    {
        return DB::transaction(function () use ($customerPayment, $item, $validated) {
            $item->update([
                'item_type' => $validated['item_type'],
                'item_id' => $validated['item_id'],
                'item_name' => $validated['item_name'],
                'quantity' => $validated['quantity'],
                'unit_price' => $validated['unit_price'],
                'total_price' => $validated['quantity'] * $validated['unit_price'],
                'description' => $validated['description'] ?? null,
            ]);

            $this->syncPaymentTotals($customerPayment);

            return $item;
        });
    }

    public function delete(CustomerPayment $customerPayment, CustomerPaymentItem $item): void
    {
        DB::transaction(function () use ($customerPayment, $item) {
            $item->delete();
            $this->syncPaymentTotals($customerPayment);
        });
    }

    private function syncPaymentTotals(CustomerPayment $customerPayment): void
    {
        $totalAmount = (float) $customerPayment->items()->sum('total_price');
        $paidAmount = min((float) $customerPayment->paid_amount, $totalAmount);

        $customerPayment->update([
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'balance_amount' => $totalAmount - $paidAmount,
            'payment_status' => $customerPayment->payment_status === 'cancelled'
                ? 'cancelled'
                : ($paidAmount >= $totalAmount
                    ? 'paid'
                    : ($paidAmount > 0 ? 'partially_paid' : 'pending')),
        ]);
    }
}
