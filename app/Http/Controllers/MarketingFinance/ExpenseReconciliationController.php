<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\ExpenseReconciliation;
use App\Models\FinanceRelease;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    public function store(Request $request, FinanceRelease $financeRelease): JsonResponse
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

        $reconciliation = ExpenseReconciliation::create([
            'finance_release_id' => $financeRelease->id,
            'marketing_expense_id' => $validated['marketing_expense_id'],
            'status' => $validated['status'],
            'reconciled_by' => Auth::id(),
            'reconciled_at' => $validated['reconciled_at'] ?? now(),
        ]);
        $this->syncFinanceReleaseStatus($reconciliation->financeRelease);

        return response()->json([
            'message' => 'Expense reconciliation created successfully.',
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

    public function update(Request $request, ExpenseReconciliation $expenseReconciliation): JsonResponse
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

        $oldFinanceRelease = $expenseReconciliation->financeRelease;
        $expenseReconciliation->update([
            'finance_release_id' => $validated['finance_release_id'],
            'marketing_expense_id' => $validated['marketing_expense_id'],
            'status' => $validated['status'],
            'reconciled_at' => $validated['reconciled_at'] ?? $expenseReconciliation->reconciled_at,
        ]);
        $this->syncFinanceReleaseStatus($oldFinanceRelease);
        $this->syncFinanceReleaseStatus($expenseReconciliation->financeRelease);

        return response()->json([
            'message' => 'Expense reconciliation updated successfully.',
            'id' => $expenseReconciliation->id,
        ]);
    }

    public function destroy(ExpenseReconciliation $expenseReconciliation): JsonResponse
    {
        $financeRelease = $expenseReconciliation->financeRelease;
        $expenseReconciliation->delete();
        if ($financeRelease) {
            $this->syncFinanceReleaseStatus($financeRelease);
        }

        return response()->json([
            'message' => 'Expense reconciliation deleted successfully.',
            'id' => $expenseReconciliation->id,
        ]);
    }

    private function syncFinanceReleaseStatus(FinanceRelease $financeRelease): void
    {
        $financeRelease->update([
            'reconciliation_status' => $financeRelease->expenseReconciliations()->exists()
                ? 'Reconciled'
                : 'Pending',
        ]);
    }
}
