<?php

namespace App\Http\Controllers;

use App\DataTables\CampaignDataTable;
use App\Models\Campaign;
use App\Models\MarketingPlan;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CampaignController extends Controller
{
    /** @return mixed */
    public function index(CampaignDataTable $dataTable)
    {
        $dataTable = $dataTable->html();

        $counts = [
            'total' => Campaign::count(),
            'active' => Campaign::where('status', 'Active')->count(),
            'completed' => Campaign::where('status', 'Completed')->count(),
            'draft' => Campaign::where('status', 'Draft')->count(),
        ];

        $users = User::orderBy('name')->get(['id', 'name']);
        $marketingPlans = MarketingPlan::orderBy('name')->get(['id', 'name']);

        return view('campaigns.index', compact('dataTable', 'counts', 'users', 'marketingPlans'));
    }

    /** @return JsonResponse */
    public function data(Request $request, CampaignDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:200'],
            'marketing_plan_id' => ['required', 'exists:marketing_plans,id'],
            'objective' => ['required', Rule::in(Campaign::OBJECTIVES)],
            'platform' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'lead_target' => ['nullable', 'integer', 'min:0'],
            'conversion_target' => ['nullable', 'integer', 'min:0'],
            'revenue_target' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'proposed_budget' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'owner_id' => ['required', 'exists:users,id'],
            'status' => ['required', Rule::in(Campaign::STATUSES)],
        ]);

        Campaign::create([
            'marketing_plan_id' => $validated['marketing_plan_id'],
            'name' => $validated['name'],
            'objective' => $validated['objective'],
            'platform' => $validated['platform'] ?? null,
            'language' => $validated['language'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'lead_target' => $validated['lead_target'] ?? null,
            'conversion_target' => $validated['conversion_target'] ?? null,
            'revenue_target' => $validated['revenue_target'] ?? null,
            'proposed_budget' => $validated['proposed_budget'] ?? null,
            'owner_id' => $validated['owner_id'],
            'status' => $validated['status'],
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Campaign created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:campaigns,id'],
            'name' => ['required', 'string', 'max:200'],
            'marketing_plan_id' => ['required', 'exists:marketing_plans,id'],
            'objective' => ['required', Rule::in(Campaign::OBJECTIVES)],
            'platform' => ['nullable', 'string', 'max:100'],
            'language' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'lead_target' => ['nullable', 'integer', 'min:0'],
            'conversion_target' => ['nullable', 'integer', 'min:0'],
            'revenue_target' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'proposed_budget' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'owner_id' => ['required', 'exists:users,id'],
            'status' => ['required', Rule::in(Campaign::STATUSES)],
        ]);

        $campaign = Campaign::findOrFail($validated['id']);

        $campaign->update([
            'marketing_plan_id' => $validated['marketing_plan_id'],
            'name' => $validated['name'],
            'objective' => $validated['objective'],
            'platform' => $validated['platform'] ?? null,
            'language' => $validated['language'] ?? null,
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'lead_target' => $validated['lead_target'] ?? null,
            'conversion_target' => $validated['conversion_target'] ?? null,
            'revenue_target' => $validated['revenue_target'] ?? null,
            'proposed_budget' => $validated['proposed_budget'] ?? null,
            'owner_id' => $validated['owner_id'],
            'status' => $validated['status'],
            'updated_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Campaign updated successfully.',
        ]);
    }

    public function destroy(Campaign $campaign): JsonResponse
    {
        try {
            $campaign->delete();
        } catch (QueryException $e) {
            // Phases, audiences, creatives etc. use restrictOnDelete, so a campaign that has them cannot be deleted.
            return response()->json([
                'message' => 'This campaign cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Campaign deleted successfully.',
        ]);
    }
}
