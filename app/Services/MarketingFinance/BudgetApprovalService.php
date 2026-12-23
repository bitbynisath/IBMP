<?php

namespace App\Services\MarketingFinance;

use App\Models\BudgetApproval;
use App\Models\BudgetRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BudgetApprovalService
{
    public function create(BudgetRequest $budgetRequest, array $validated): BudgetApproval
    {
        return DB::transaction(function () use ($budgetRequest, $validated) {
            $approval = BudgetApproval::create([
                'budget_request_id' => $budgetRequest->id,
                'level' => $validated['level'],
                'approver_id' => Auth::id(),
                'decision' => $validated['decision'],
                'approved_amount' => $validated['approved_amount'] ?? null,
                'comment' => $validated['comment'] ?? null,
                'decided_at' => now(),
            ]);

            $budgetRequest->update([
                'status' => $this->resolveBudgetRequestStatus($validated),
            ]);

            return $approval;
        });
    }

    public function update(BudgetApproval $approval, array $validated): BudgetApproval
    {
        return DB::transaction(function () use ($approval, $validated) {
            $approval->update([
                'level' => $validated['level'],
                'decision' => $validated['decision'],
                'approved_amount' => $validated['approved_amount'] ?? null,
                'comment' => $validated['comment'] ?? null,
            ]);

            $approval->budgetRequest->update([
                'status' => $this->resolveBudgetRequestStatus($validated),
            ]);

            return $approval;
        });
    }

    public function delete(BudgetApproval $approval): void
    {
        DB::transaction(function () use ($approval) {
            $approval->delete();
        });
    }

    private function resolveBudgetRequestStatus(array $validated): string
    {
        return match ($validated['decision']) {
            'Approved' => $validated['level'] === 1 ? 'Approved L1' : 'Approved L2',
            'Rejected' => 'Rejected',
            'Returned' => 'Submitted',
        };
    }
}
