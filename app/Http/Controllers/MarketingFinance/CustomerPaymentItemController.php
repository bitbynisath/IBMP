<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\CustomerPaymentItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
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

    public function create(CustomerPayment $customerPayment)
    {
        return view('marketing_finance.customer_payment_items.create', [
            'customerPayment' => $customerPayment,
        ]);
    }

    public function store(Request $request, CustomerPayment $customerPayment)
    {
        $validated = $request->validate([
            'item_type' => ['required', 'string', Rule::in(['course', 'treatment', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $customerPayment) {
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
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Customer payment item created successfully.');
    }

    public function show(
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem
    ) {
        abort_unless(
            $customerPaymentItem->customer_payment_id === $customerPayment->id,
            404
        );

        $customerPaymentItem->load('customerPayment');

        return view('marketing_finance.customer_payment_items.show', [
            'customerPayment' => $customerPayment,
            'customerPaymentItem' => $customerPaymentItem,
        ]);
    }

    public function edit(
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem
    ) {
        abort_unless(
            $customerPaymentItem->customer_payment_id === $customerPayment->id,
            404
        );

        return view('marketing_finance.customer_payment_items.edit', [
            'customerPayment' => $customerPayment,
            'customerPaymentItem' => $customerPaymentItem,
        ]);
    }

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem
    ) {
        abort_unless(
            $customerPaymentItem->customer_payment_id === $customerPayment->id,
            404
        );

        $validated = $request->validate([
            'item_type' => ['required', 'string', Rule::in(['course', 'treatment', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01', 'max:999999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated, $customerPayment, $customerPaymentItem) {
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
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Customer payment item updated successfully.');
    }

    public function destroy(
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem
    ) {
        abort_unless(
            $customerPaymentItem->customer_payment_id === $customerPayment->id,
            404
        );

        DB::transaction(function () use ($customerPayment, $customerPaymentItem) {
            $customerPaymentItem->delete();
            $this->syncPaymentTotals($customerPayment);
        });

        return redirect()
            ->route('customer-payments.show', $customerPayment)
            ->with('success', 'Customer payment item deleted successfully.');
    }

    private function syncPaymentTotals(CustomerPayment $customerPayment): void
    {
        $totalAmount = $customerPayment->items()->sum('total_price');
        $paidAmount = min((float) $customerPayment->paid_amount, (float) $totalAmount);

        $customerPayment->update([
            'total_amount' => $totalAmount,
            'paid_amount' => $paidAmount,
            'balance_amount' => $totalAmount - $paidAmount,
        ]);
    }
}
