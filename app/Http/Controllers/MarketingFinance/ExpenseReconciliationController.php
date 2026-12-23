<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\ExpenseReconciliation;
use App\Models\FinanceRelease;
use App\Services\MarketingFinance\ExpenseReconciliationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ExpenseReconciliationController extends Controller
{
    public function index(FinanceRelease $financeRelease)
    {
        $reconciliations = $financeRelease->expenseReconciliations()
            ->with(['marketingExpense', 'reconciledBy', 'discrepancies'])
            ->latest('reconciled_at')
            ->latest()
            ->paginate(15);

        return view('marketing_finance.expense_reconciliations.index', [
            'financeRelease' => $financeRelease,
            'reconciliations' => $reconciliations,
        ]);
    }

    public function store(
        Request $request,
        FinanceRelease $financeRelease,
        ExpenseReconciliationService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'marketing_expense_id' => [
                'required',
                'integer',
                'exists:marketing_expenses,id',
            ],
            'status' => ['required', 'string', 'max:20', Rule::in([
                'Matched',
                'Disputed',
            ])],
            'reconciled_at' => ['nullable', 'date'],
        ]);

        $reconciliation = $service->create($financeRelease, $validated);

        return response()->json([
            'message' => 'Expense reconciliation created successfully.',
            'id' => $reconciliation->id,
        ], 201);
    }

    public function show(ExpenseReconciliation $expenseReconciliation)
    {
        $expenseReconciliation->load([
            'financeRelease',
            'marketingExpense',
            'reconciledBy',
            'discrepancies',
        ]);

        return view('marketing_finance.expense_reconciliations.show', [
            'expenseReconciliation' => $expenseReconciliation,
        ]);
    }

    public function update(
        Request $request,
        ExpenseReconciliation $expenseReconciliation,
        ExpenseReconciliationService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'finance_release_id' => [
                'required',
                'integer',
                'exists:finance_releases,id',
            ],
            'marketing_expense_id' => [
                'required',
                'integer',
                'exists:marketing_expenses,id',
            ],
            'status' => ['required', 'string', 'max:20', Rule::in([
                'Matched',
                'Disputed',
            ])],
            'reconciled_at' => ['nullable', 'date'],
        ]);

        $service->update($expenseReconciliation, $validated);

        return response()->json([
            'message' => 'Expense reconciliation updated successfully.',
            'id' => $expenseReconciliation->id,
        ]);
    }

    public function destroy(
        ExpenseReconciliation $expenseReconciliation,
        ExpenseReconciliationService $service
    ): JsonResponse
    {
        $service->delete($expenseReconciliation);

        return response()->json([
            'message' => 'Expense reconciliation deleted successfully.',
            'id' => $expenseReconciliation->id,
        ]);
    }

}
