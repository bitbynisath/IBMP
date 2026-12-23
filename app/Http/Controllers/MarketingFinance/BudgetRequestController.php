<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\BudgetRequest;
use App\Services\MarketingFinance\BudgetRequestService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BudgetRequestController extends Controller
{
    public function index()
    {
        $budgetRequests = BudgetRequest::query()
            ->with(['requester', 'quotationAttachment'])
            ->latest()
            ->paginate(15);

        return view('marketing_finance.budget_requests.index', [
            'budgetRequests' => $budgetRequests,
        ]);
    }

    public function store(Request $request, BudgetRequestService $service): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'budget_type' => ['required', 'string', 'max:30', Rule::in([
                'Media',
                'Creative Production',
                'Testing',
                'Influencer',
                'Other',
            ])],
            'requested_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'purpose' => ['required', 'string', 'max:255'],
            'date_required' => ['required', 'date'],
            'quotation_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:10240'],
            'status' => ['nullable', 'string', 'max:20', Rule::in([
                'Draft',
                'Submitted',
                'Approved L1',
                'Approved L2',
                'Rejected',
                'Released',
            ])],
        ]);

        $budgetRequest = $service->create(
            $validated,
            $request->file('quotation_attachment')
        );

        return response()->json([
            'message' => 'Budget request created successfully.',
            'id' => $budgetRequest->id,
        ], 201);
    }

    public function show(BudgetRequest $budgetRequest)
    {
        $budgetRequest->load([
            'requester',
            'quotationAttachment',
            'approvals.approver',
            'financeReleases',
        ]);

        return view('marketing_finance.budget_requests.show', [
            'budgetRequest' => $budgetRequest,
        ]);
    }

    public function update(
        Request $request,
        BudgetRequest $budgetRequest,
        BudgetRequestService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['nullable', 'integer'],
            'budget_type' => ['required', 'string', 'max:30', Rule::in([
                'Media',
                'Creative Production',
                'Testing',
                'Influencer',
                'Other',
            ])],
            'requested_amount' => ['required', 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'currency' => ['required', 'string', 'size:3', Rule::in(['LKR', 'USD'])],
            'purpose' => ['required', 'string', 'max:255'],
            'date_required' => ['required', 'date'],
            'quotation_attachment' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,doc,docx,xls,xlsx', 'max:10240'],
            'status' => ['required', 'string', 'max:20', Rule::in([
                'Draft',
                'Submitted',
                'Approved L1',
                'Approved L2',
                'Rejected',
                'Released',
            ])],
        ]);

        $service->update(
            $budgetRequest,
            $validated,
            $request->file('quotation_attachment')
        );

        return response()->json([
            'message' => 'Budget request updated successfully.',
            'id' => $budgetRequest->id,
        ]);
    }

    public function destroy(
        BudgetRequest $budgetRequest,
        BudgetRequestService $service
    ): JsonResponse
    {
        $service->delete($budgetRequest);

        return response()->json([
            'message' => 'Budget request deleted successfully.',
            'id' => $budgetRequest->id,
        ]);
    }

}
