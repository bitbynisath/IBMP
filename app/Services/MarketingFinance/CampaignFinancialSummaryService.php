<?php

namespace App\Services\MarketingFinance;

use App\Models\CampaignFinancialSummary;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CampaignFinancialSummaryService
{
    public function create(array $validated): CampaignFinancialSummary
    {
        return DB::transaction(function () use ($validated) {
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
    }

    public function update(CampaignFinancialSummary $summary, array $validated): CampaignFinancialSummary
    {
        return DB::transaction(function () use ($summary, $validated) {
            $summary->update([
                'campaign_id' => $validated['campaign_id'],
                'total_budget_requested' => $validated['total_budget_requested'],
                'total_budget_approved' => $validated['total_budget_approved'],
                'total_released' => $validated['total_released'],
                'total_expenses' => $validated['total_expenses'],
                'remaining_budget' => $validated['remaining_budget'],
                'generated_at' => $validated['generated_at'] ?? $summary->generated_at,
            ]);

            return $summary;
        });
    }

    public function delete(CampaignFinancialSummary $summary): void
    {
        DB::transaction(function () use ($summary) {
            $summary->delete();
        });
    }
}
