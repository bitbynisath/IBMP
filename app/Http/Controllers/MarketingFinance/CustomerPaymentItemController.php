<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\CustomerPaymentItem;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CustomerPaymentItemController extends Controller
{
    public function index(CustomerPayment $customerPayment)
    {
        $items = $customerPayment->items()
            ->latest()
            ->paginate(15);

        return view('marketing_finance.customer_payment_items.index', [
            'customerPayment' => $customerPayment,
            'items' => $items,
        ]);
    }

    public function store(Request $request, CustomerPayment $customerPayment): JsonResponse
    {
        $validated = $request->validate([
            'item_type' => ['required', 'string', Rule::in(['course', 'treatment', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        CustomerPaymentItem::create([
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

        return response()->json([
            'message' => 'Customer payment item created successfully.',
        ], 201);
    }

    public function show(CustomerPayment $customerPayment, CustomerPaymentItem $customerPaymentItem): JsonResponse|View
    {
        if ($customerPaymentItem->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Customer payment item not found.',
            ], 404);
        }

        $customerPaymentItem->load('customerPayment');

        return view('marketing_finance.customer_payment_items.show', [
            'customerPayment' => $customerPayment,
            'customerPaymentItem' => $customerPaymentItem,
        ]);
    }

    public function update(Request $request, CustomerPayment $customerPayment, CustomerPaymentItem $customerPaymentItem): JsonResponse
    {
        if ($customerPaymentItem->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Customer payment item not found.',
            ], 404);
        }

        $validated = $request->validate([
            'item_type' => ['required', 'string', Rule::in(['course', 'treatment', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        $customerPaymentItem->update([
            'item_type' => $validated['item_type'],
            'item_id' => $validated['item_id'],
            'item_name' => $validated['item_name'],
            'quantity' => $validated['quantity'],
            'unit_price' => $validated['unit_price'],
            'total_price' => $validated['quantity'] * $validated['unit_price'],
            'description' => $validated['description'] ?? null,
        ]);
        $this->syncPaymentTotals($customerPayment);

        return response()->json([
            'message' => 'Customer payment item updated successfully.',
            'id' => $customerPaymentItem->id,
        ]);
    }

    public function destroy(CustomerPayment $customerPayment, CustomerPaymentItem $customerPaymentItem): JsonResponse
    {
        if ($customerPaymentItem->customer_payment_id !== $customerPayment->id) {
            return response()->json([
                'message' => 'Customer payment item not found.',
            ], 404);
        }

        $customerPaymentItem->delete();
        $this->syncPaymentTotals($customerPayment);

        return response()->json([
            'message' => 'Customer payment item deleted successfully.',
            'id' => $customerPaymentItem->id,
        ]);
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
