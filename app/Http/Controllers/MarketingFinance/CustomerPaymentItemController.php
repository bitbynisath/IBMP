<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CustomerPayment;
use App\Models\CustomerPaymentItem;
use App\Services\MarketingFinance\CustomerPaymentItemService;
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

    public function store(
        Request $request,
        CustomerPayment $customerPayment,
        CustomerPaymentItemService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'item_type' => ['required', 'string', Rule::in(['course', 'treatment', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        $item = $service->create($customerPayment, $validated);

        return response()->json([
            'message' => 'Customer payment item created successfully.',
            'id' => $item->id,
        ], 201);
    }

    public function show(
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem,
        CustomerPaymentItemService $service
    ): JsonResponse {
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

    public function update(
        Request $request,
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem
    ): JsonResponse {
        abort_unless(
            $customerPaymentItem->customer_payment_id === $customerPayment->id,
            404
        );

        $validated = $request->validate([
            'item_type' => ['required', 'string', Rule::in(['course', 'treatment', 'service'])],
            'item_id' => ['required', 'integer', 'min:1'],
            'item_name' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0.01', 'max:9999999999.99'],
            'description' => ['nullable', 'string'],
        ]);

        $service->update($customerPayment, $customerPaymentItem, $validated);

        return response()->json([
            'message' => 'Customer payment item updated successfully.',
            'id' => $customerPaymentItem->id,
        ]);
    }

    public function destroy(
        CustomerPayment $customerPayment,
        CustomerPaymentItem $customerPaymentItem,
        CustomerPaymentItemService $service
    ): JsonResponse {
        abort_unless(
            $customerPaymentItem->customer_payment_id === $customerPayment->id,
            404
        );

        $service->delete($customerPayment, $customerPaymentItem);

        return response()->json([
            'message' => 'Customer payment item deleted successfully.',
            'id' => $customerPaymentItem->id,
        ]);
    }

}
