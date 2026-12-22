<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\ExpenseReconciliation;
use App\Models\FinanceRelease;
use App\Models\MarketingExpense;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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

    public function create(FinanceRelease $financeRelease)
    {
        return view('marketing_finance.expense_reconciliations.create', [
            'financeRelease' => $financeRelease,
            'marketingExpenses' => MarketingExpense::query()
                ->latest('spent_on')
                ->get(),
        ]);
    }

    public function store(Request $request, FinanceRelease $financeRelease)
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

        DB::transaction(function () use ($validated, $financeRelease) {
            $reconciliation = ExpenseReconciliation::create([
                'finance_release_id' => $financeRelease->id,
                'marketing_expense_id' => $validated['marketing_expense_id'],
                'status' => $validated['status'],
                'reconciled_by' => Auth::id(),
                'reconciled_at' => $validated['reconciled_at'] ?? now(),
            ]);

            $this->syncFinanceReleaseStatus($reconciliation->financeRelease);
        });

        return redirect()
            ->route('finance-releases.show', $financeRelease)
            ->with('success', 'Expense reconciliation created successfully.');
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

    public function edit(ExpenseReconciliation $expenseReconciliation)
    {
        $expenseReconciliation->load([
            'financeRelease',
            'marketingExpense',
        ]);

        return view('marketing_finance.expense_reconciliations.edit', [
            'expenseReconciliation' => $expenseReconciliation,
            'marketingExpenses' => MarketingExpense::query()
                ->latest('spent_on')
                ->get(),
        ]);
    }

    public function update(Request $request, ExpenseReconciliation $expenseReconciliation)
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

        DB::transaction(function () use ($validated, $expenseReconciliation) {
            $oldFinanceRelease = $expenseReconciliation->financeRelease;

            $expenseReconciliation->update([
                'finance_release_id' => $validated['finance_release_id'],
                'marketing_expense_id' => $validated['marketing_expense_id'],
                'status' => $validated['status'],
                'reconciled_at' => $validated['reconciled_at'] ?? $expenseReconciliation->reconciled_at,
            ]);

            $this->syncFinanceReleaseStatus($oldFinanceRelease);
            $this->syncFinanceReleaseStatus($expenseReconciliation->financeRelease);
        });

        return redirect()
            ->route('expense-reconciliations.show', $expenseReconciliation)
            ->with('success', 'Expense reconciliation updated successfully.');
    }

    public function destroy(ExpenseReconciliation $expenseReconciliation)
    {
        DB::transaction(function () use ($expenseReconciliation) {
            $financeRelease = $expenseReconciliation->financeRelease;

            $expenseReconciliation->delete();

            if ($financeRelease) {
                $financeRelease->update([
                    'reconciliation_status' => $financeRelease->expenseReconciliations()->exists()
                        ? 'Reconciled'
                        : 'Pending',
                ]);
            }
        });

        return redirect()
            ->route('finance-releases.show', $expenseReconciliation->finance_release_id)
            ->with('success', 'Expense reconciliation deleted successfully.');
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
