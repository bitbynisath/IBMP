<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CampaignFinancialSummary;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

    public function store(Request $request): JsonResponse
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

        CampaignFinancialSummary::create([
            'campaign_id' => $validated['campaign_id'],
            'total_budget_requested' => $validated['total_budget_requested'],
            'total_budget_approved' => $validated['total_budget_approved'],
            'total_released' => $validated['total_released'],
            'total_expenses' => $validated['total_expenses'],
            'remaining_budget' => $validated['remaining_budget'],
            'generated_at' => $validated['generated_at'] ?? now(),
            'generated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Campaign financial summary created successfully.',
        ], 201);
    }

    public function show(CampaignFinancialSummary $campaignFinancialSummary)
    {
        $campaignFinancialSummary->load('generatedBy');

        return view('marketing_finance.campaign_financial_summaries.show', [
            'summary' => $campaignFinancialSummary,
        ]);
    }

    public function update(Request $request, CampaignFinancialSummary $campaignFinancialSummary): JsonResponse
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

        $campaignFinancialSummary->update([
            'campaign_id' => $validated['campaign_id'],
            'total_budget_requested' => $validated['total_budget_requested'],
            'total_budget_approved' => $validated['total_budget_approved'],
            'total_released' => $validated['total_released'],
            'total_expenses' => $validated['total_expenses'],
            'remaining_budget' => $validated['remaining_budget'],
            'generated_at' => $validated['generated_at'] ?? $campaignFinancialSummary->generated_at,
        ]);

        return response()->json([
            'message' => 'Campaign financial summary updated successfully.',
            'id' => $campaignFinancialSummary->id,
        ]);
    }

    public function destroy(CampaignFinancialSummary $campaignFinancialSummary): JsonResponse
    {
        $campaignFinancialSummary->delete();

        return response()->json([
            'message' => 'Campaign financial summary deleted successfully.',
            'id' => $campaignFinancialSummary->id,
        ]);
    }
}
