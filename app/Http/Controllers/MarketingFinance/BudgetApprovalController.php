<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\BudgetApproval;
use App\Models\BudgetRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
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

    public function store(Request $request, BudgetRequest $budgetRequest): JsonResponse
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

        BudgetApproval::create([
            'budget_request_id' => $budgetRequest->id,
            'level' => $validated['level'],
            'approver_id' => Auth::id(),
            'decision' => $validated['decision'],
            'approved_amount' => $validated['approved_amount'] ?? null,
            'comment' => $validated['comment'] ?? null,
            'decided_at' => now(),
        ]);

        return response()->json([
            'message' => 'Budget approval created successfully.',
        ], 201);
    }

    public function update(Request $request, BudgetApproval $budgetApproval): JsonResponse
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

        $budgetApproval->update([
            'level' => $validated['level'],
            'decision' => $validated['decision'],
            'approved_amount' => $validated['approved_amount'] ?? null,
            'comment' => $validated['comment'] ?? null,
        ]);

        return response()->json([
            'message' => 'Budget approval updated successfully.',
        ]);
    }

    public function destroy(BudgetApproval $budgetApproval): JsonResponse
    {
        $budgetApproval->delete();

        return response()->json([
            'message' => 'Budget approval deleted successfully.',
        ]);
    }
}
