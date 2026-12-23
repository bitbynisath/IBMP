<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\MarketingExpense;
use App\Services\MarketingFinance\MarketingExpenseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MarketingExpenseController extends Controller
{
    public function index()
    {
        $expenses = MarketingExpense::query()
            ->with(['recorder', 'receiptAttachment', 'reconciliations'])
            ->latest('spent_on')
            ->latest()
            ->paginate(15);

        return view('marketing_finance.marketing_expenses.index', [
            'expenses' => $expenses,
        ]);
    }

    public function store(
        Request $request,
        MarketingExpenseService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'category' => ['required', 'string', 'max:20', Rule::in([
                'Ad Spend',
                'Boosting',
                'Printing',
                'Production',
                'Influencer',
                'Other',
            ])],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'spent_on' => ['required', 'date'],
            'receipt_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $expense = $service->create(
            $validated,
            $request->file('receipt_attachment')
        );

        return response()->json([
            'message' => 'Marketing expense created successfully.',
            'id' => $expense->id,
        ], 201);
    }

    public function show(MarketingExpense $marketingExpense)
    {
        $marketingExpense->load([
            'recorder',
            'receiptAttachment',
            'reconciliations.financeRelease',
            'reconciliations.reconciledBy',
        ]);

        return view('marketing_finance.marketing_expenses.show', [
            'marketingExpense' => $marketingExpense,
        ]);
    }

    public function update(
        Request $request,
        MarketingExpense $marketingExpense,
        MarketingExpenseService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'category' => ['required', 'string', 'max:20', Rule::in([
                'Ad Spend',
                'Boosting',
                'Printing',
                'Production',
                'Influencer',
                'Other',
            ])],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'spent_on' => ['required', 'date'],
            'receipt_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ]);

        $service->update(
            $marketingExpense,
            $validated,
            $request->file('receipt_attachment')
        );

        return response()->json([
            'message' => 'Marketing expense updated successfully.',
            'id' => $marketingExpense->id,
        ]);
    }

    public function destroy(
        MarketingExpense $marketingExpense,
        MarketingExpenseService $service
    ): JsonResponse
    {
        $service->delete($marketingExpense);

        return response()->json([
            'message' => 'Marketing expense deleted successfully.',
            'id' => $marketingExpense->id,
        ]);
    }

}
