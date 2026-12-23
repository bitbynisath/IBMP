<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Models\FinanceRelease;
use App\Services\MarketingFinance\FinanceReleaseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FinanceReleaseController extends Controller
{
    public function index(BudgetRequest $budgetRequest)
    {
        $releases = $budgetRequest->financeReleases()
            ->with(['financeOfficer', 'proofAttachment'])
            ->latest('release_date')
            ->latest()
            ->get();

        return view('marketing_finance.finance_releases.index', [
            'budgetRequest' => $budgetRequest,
            'releases' => $releases,
        ]);
    }

    public function store(
        Request $request,
        BudgetRequest $budgetRequest,
        FinanceReleaseService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'released_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'release_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:20', Rule::in([
                'Bank Transfer',
                'Cheque',
                'Cash',
                'Card',
            ])],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'proof_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:255'],
            'reconciliation_status' => ['required', 'string', 'max:20', Rule::in([
                'Pending',
                'Reconciled',
            ])],
        ]);

        $release = $service->create(
            $budgetRequest,
            $validated,
            $request->file('proof_attachment')
        );

        return response()->json([
            'message' => 'Finance release created successfully.',
            'id' => $release->id,
        ], 201);
    }

    public function show(FinanceRelease $financeRelease)
    {
        $financeRelease->load([
            'budgetRequest',
            'proofAttachment',
            'financeOfficer',
            'expenseReconciliations',
        ]);

        return view('marketing_finance.finance_releases.show', [
            'financeRelease' => $financeRelease,
        ]);
    }

    public function update(
        Request $request,
        FinanceRelease $financeRelease,
        FinanceReleaseService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'released_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'release_date' => ['required', 'date'],
            'payment_method' => ['required', 'string', 'max:20', Rule::in([
                'Bank Transfer',
                'Cheque',
                'Cash',
                'Card',
            ])],
            'reference_no' => ['nullable', 'string', 'max:100'],
            'proof_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
            'notes' => ['nullable', 'string', 'max:255'],
            'reconciliation_status' => ['required', 'string', 'max:20', Rule::in([
                'Pending',
                'Reconciled',
            ])],
        ]);

        $service->update(
            $financeRelease,
            $validated,
            $request->file('proof_attachment')
        );

        return response()->json([
            'message' => 'Finance release updated successfully.',
            'id' => $financeRelease->id,
        ]);
    }

    public function destroy(
        FinanceRelease $financeRelease,
        FinanceReleaseService $service
    ): JsonResponse
    {
        $service->delete($financeRelease);

        return response()->json([
            'message' => 'Finance release deleted successfully.',
            'id' => $financeRelease->id,
        ]);
    }

}
