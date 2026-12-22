<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\BudgetApproval;
use App\Models\BudgetRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class BudgetApprovalController extends Controller
{
    public function index(BudgetRequest $budgetRequest)
    {
        $approvals = $budgetRequest->approvals()
            ->with('approver')
            ->latest('decided_at')
            ->latest()
            ->get();

        return view('marketing_finance.budget_approvals.index', [
            'budgetRequest' => $budgetRequest,
            'approvals' => $approvals,
        ]);
    }

    public function store(Request $request, BudgetRequest $budgetRequest)
    {
        $validated = $request->validate([
            'level' => ['required', 'integer', Rule::in([1, 2])],
            'decision' => ['required', 'string', 'max:20', Rule::in([
                'Approved',
                'Rejected',
                'Returned',
            ])],
            'approved_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:9999999999999.99',
            ],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $budgetRequest) {
            BudgetApproval::create([
                'budget_request_id' => $budgetRequest->id,
                'level' => $validated['level'],
                'approver_id' => Auth::id(),
                'decision' => $validated['decision'],
                'approved_amount' => $validated['approved_amount'] ?? null,
                'comment' => $validated['comment'] ?? null,
                'decided_at' => now(),
            ]);

            $budgetRequest->update([
                'status' => match ($validated['decision']) {
                    'Approved' => $validated['level'] === 1 ? 'Approved L1' : 'Approved L2',
                    'Rejected' => 'Rejected',
                    'Returned' => 'Submitted',
                },
            ]);
        });

        return redirect()
            ->route('budget-requests.show', $budgetRequest)
            ->with('success', 'Budget approval decision recorded successfully.');
    }

    public function update(Request $request, BudgetApproval $budgetApproval)
    {
        $validated = $request->validate([
            'level' => ['required', 'integer', Rule::in([1, 2])],
            'decision' => ['required', 'string', 'max:20', Rule::in([
                'Approved',
                'Rejected',
                'Returned',
            ])],
            'approved_amount' => [
                'nullable',
                'numeric',
                'min:0.01',
                'max:9999999999999.99',
            ],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($validated, $budgetApproval) {
            $budgetApproval->update([
                'level' => $validated['level'],
                'decision' => $validated['decision'],
                'approved_amount' => $validated['approved_amount'] ?? null,
                'comment' => $validated['comment'] ?? null,
            ]);

            $budgetApproval->budgetRequest->update([
                'status' => match ($validated['decision']) {
                    'Approved' => $validated['level'] === 1 ? 'Approved L1' : 'Approved L2',
                    'Rejected' => 'Rejected',
                    'Returned' => 'Submitted',
                },
            ]);
        });

        return redirect()
            ->route('budget-requests.show', $budgetApproval->budget_request_id)
            ->with('success', 'Budget approval updated successfully.');
    }

    public function destroy(BudgetApproval $budgetApproval)
    {
        $budgetRequestId = $budgetApproval->budget_request_id;

        $budgetApproval->delete();

        return redirect()
            ->route('budget-requests.show', $budgetRequestId)
            ->with('success', 'Budget approval deleted successfully.');
    }
}
