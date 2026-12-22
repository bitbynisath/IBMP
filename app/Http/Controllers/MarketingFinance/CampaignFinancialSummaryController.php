<?php

namespace App\Http\Controllers\MarketingFinance;

use App\Http\Controllers\Controller;
use App\Models\CampaignFinancialSummary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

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

    public function create()
    {
        return view('marketing_finance.campaign_financial_summaries.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'integer'],
            'total_budget_requested' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'total_budget_approved' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'total_released' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'total_expenses' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'remaining_budget' => ['required', 'numeric', 'min:-999999999999.99', 'max:999999999999.99'],
            'generated_at' => ['nullable', 'date'],
        ]);

        $summary = DB::transaction(function () use ($validated) {
            return CampaignFinancialSummary::create([
                'campaign_id' => $validated['campaign_id'],
                'total_budget_requested' => $validated['total_budget_requested'],
                'total_budget_approved' => $validated['total_budget_approved'],
                'total_released' => $validated['total_released'],
                'total_expenses' => $validated['total_expenses'],
                'remaining_budget' => $validated['remaining_budget'],
                'generated_at' => $validated['generated_at'] ?? now(),
                'generated_by' => Auth::id(),
            ]);
        });

        return redirect()
            ->route('campaign-financial-summaries.show', $summary)
            ->with('success', 'Campaign financial summary created successfully.');
    }

    public function show(CampaignFinancialSummary $campaignFinancialSummary)
    {
        $campaignFinancialSummary->load('generatedBy');

        return view('marketing_finance.campaign_financial_summaries.show', [
            'summary' => $campaignFinancialSummary,
        ]);
    }

    public function edit(CampaignFinancialSummary $campaignFinancialSummary)
    {
        return view('marketing_finance.campaign_financial_summaries.edit', [
            'summary' => $campaignFinancialSummary,
        ]);
    }

    public function update(
        Request $request,
        CampaignFinancialSummary $campaignFinancialSummary
    ) {
        $validated = $request->validate([
            'campaign_id' => ['required', 'integer'],
            'total_budget_requested' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'total_budget_approved' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'total_released' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'total_expenses' => ['required', 'numeric', 'min:0', 'max:999999999999.99'],
            'remaining_budget' => ['required', 'numeric', 'min:-999999999999.99', 'max:999999999999.99'],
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

        return redirect()
            ->route('campaign-financial-summaries.show', $campaignFinancialSummary)
            ->with('success', 'Campaign financial summary updated successfully.');
    }

    public function destroy(CampaignFinancialSummary $campaignFinancialSummary)
    {
        $campaignFinancialSummary->delete();

        return redirect()
            ->route('campaign-financial-summaries.index')
            ->with('success', 'Campaign financial summary deleted successfully.');
    }
}
