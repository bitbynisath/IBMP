<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CampaignFinancialSummary;
use App\Services\MarketingFinance\CampaignFinancialSummaryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CampaignFinancialSummaryController extends Controller
{
    public function index()
    {
        $summaries = CampaignFinancialSummary::query()
            ->with('generatedBy')
            ->latest('generated_at')
            ->latest()
            ->paginate(15);

        return view('marketing_finance.campaign_financial_summaries.index', [
            'summaries' => $summaries,
        ]);
    }

    public function store(
        Request $request,
        CampaignFinancialSummaryService $service
    ): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'integer'],
            'total_budget_requested' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_budget_approved' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_released' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_expenses' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'remaining_budget' => ['required', 'numeric', 'min:-9999999999.99', 'max:9999999999.99'],
            'generated_at' => ['nullable', 'date'],
        ]);

        $summary = $service->create($validated);

        return response()->json([
            'message' => 'Campaign financial summary created successfully.',
            'id' => $summary->id,
        ], 201);
    }

    public function show(CampaignFinancialSummary $campaignFinancialSummary)
    {
        $campaignFinancialSummary->load('generatedBy');

        return view('marketing_finance.campaign_financial_summaries.show', [
            'summary' => $campaignFinancialSummary,
        ]);
    }

    public function update(
        Request $request,
        CampaignFinancialSummary $campaignFinancialSummary,
        CampaignFinancialSummaryService $service
    ): JsonResponse {
        $validated = $request->validate([
            'campaign_id' => ['required', 'integer'],
            'total_budget_requested' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_budget_approved' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_released' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'total_expenses' => ['required', 'numeric', 'min:0', 'max:9999999999.99'],
            'remaining_budget' => ['required', 'numeric', 'min:-9999999999.99', 'max:9999999999.99'],
            'generated_at' => ['nullable', 'date'],
        ]);

        $service->update($campaignFinancialSummary, $validated);

        return response()->json([
            'message' => 'Campaign financial summary updated successfully.',
            'id' => $campaignFinancialSummary->id,
        ]);
    }

    public function destroy(
        CampaignFinancialSummary $campaignFinancialSummary,
        CampaignFinancialSummaryService $service
    ): JsonResponse
    {
        $service->delete($campaignFinancialSummary);

        return response()->json([
            'message' => 'Campaign financial summary deleted successfully.',
            'id' => $campaignFinancialSummary->id,
        ]);
    }
}
