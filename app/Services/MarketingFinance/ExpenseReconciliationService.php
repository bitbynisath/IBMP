<?php

namespace App\Services\MarketingFinance;

use App\Models\ExpenseReconciliation;
use App\Models\FinanceRelease;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExpenseReconciliationService
{
    public function create(FinanceRelease $financeRelease, array $validated): ExpenseReconciliation
    {
        return DB::transaction(function () use ($financeRelease, $validated) {
            $reconciliation = ExpenseReconciliation::create([
                'finance_release_id' => $financeRelease->id,
                'marketing_expense_id' => $validated['marketing_expense_id'],
                'status' => $validated['status'],
                'reconciled_by' => Auth::id(),
                'reconciled_at' => $validated['reconciled_at'] ?? now(),
            ]);

            $this->syncFinanceReleaseStatus($reconciliation->financeRelease);

            return $reconciliation;
        });
    }

    public function update(ExpenseReconciliation $reconciliation, array $validated): ExpenseReconciliation
    {
        return DB::transaction(function () use ($reconciliation, $validated) {
            $oldFinanceRelease = $reconciliation->financeRelease;

            $reconciliation->update([
                'finance_release_id' => $validated['finance_release_id'],
                'marketing_expense_id' => $validated['marketing_expense_id'],
                'status' => $validated['status'],
                'reconciled_at' => $validated['reconciled_at'] ?? $reconciliation->reconciled_at,
            ]);

            $this->syncFinanceReleaseStatus($oldFinanceRelease);
            $this->syncFinanceReleaseStatus($reconciliation->financeRelease);

            return $reconciliation;
        });
    }

    public function delete(ExpenseReconciliation $reconciliation): void
    {
        DB::transaction(function () use ($reconciliation) {
            $financeRelease = $reconciliation->financeRelease;
            $reconciliation->delete();

            if ($financeRelease) {
                $this->syncFinanceReleaseStatus($financeRelease);
            }
        });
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
