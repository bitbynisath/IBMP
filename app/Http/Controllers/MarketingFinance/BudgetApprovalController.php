<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\BudgetApproval;
use App\Models\BudgetRequest;
use App\Services\MarketingFinance\BudgetApprovalService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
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

    public function store(
        Request $request,
        BudgetRequest $budgetRequest,
        BudgetApprovalService $service
    ): JsonResponse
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

        $approval = $service->create($budgetRequest, $validated);

        return response()->json([
            'message' => 'Budget approval decision recorded successfully.',
            'id' => $approval->id,
        ], 201);
    }

    public function update(
        Request $request,
        BudgetApproval $budgetApproval,
        BudgetApprovalService $service
    ): JsonResponse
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

        $service->update($budgetApproval, $validated);

        return response()->json([
            'message' => 'Budget approval updated successfully.',
            'id' => $budgetApproval->id,
        ]);
    }

    public function destroy(
        BudgetApproval $budgetApproval,
        BudgetApprovalService $service
    ): JsonResponse
    {
        $service->delete($budgetApproval);

        return response()->json([
            'message' => 'Budget approval deleted successfully.',
            'id' => $budgetApproval->id,
        ]);
    }
}
