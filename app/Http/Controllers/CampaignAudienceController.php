<?php

namespace App\Http\Controllers;

use App\DataTables\CampaignAudienceDataTable;
use App\Models\Campaign;
use App\Models\CampaignAudience;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CampaignAudienceController extends Controller
{
    /** @return mixed */
    public function index(CampaignAudienceDataTable $dataTable)
    {
        $dataTable = $dataTable->html();
        $campaigns = Campaign::orderBy('name')->get(['id', 'name']);

        return view('campaign-audiences.index', compact('dataTable', 'campaigns'));
    }

    /** @return JsonResponse */
    public function data(Request $request, CampaignAudienceDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'type' => ['required', Rule::in(CampaignAudience::TYPES)],
            'description' => ['required', 'string', 'max:200'],
            'eligibility' => ['nullable', 'string', 'max:200'],
            'age_min' => ['nullable', 'integer', 'min:0', 'max:120'],
            'age_max' => ['nullable', 'integer', 'min:0', 'max:120', Rule::when($request->filled('age_min'), 'gte:age_min')],
        ]);

        CampaignAudience::create([
            'campaign_id' => $validated['campaign_id'],
            'type' => $validated['type'],
            'description' => $validated['description'],
            'eligibility' => $validated['eligibility'] ?? null,
            'age_min' => $validated['age_min'] ?? null,
            'age_max' => $validated['age_max'] ?? null,
        ]);

        return response()->json([
            'message' => 'Campaign audience created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:campaign_audiences,id'],
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'type' => ['required', Rule::in(CampaignAudience::TYPES)],
            'description' => ['required', 'string', 'max:200'],
            'eligibility' => ['nullable', 'string', 'max:200'],
            'age_min' => ['nullable', 'integer', 'min:0', 'max:120'],
            'age_max' => ['nullable', 'integer', 'min:0', 'max:120', Rule::when($request->filled('age_min'), 'gte:age_min')],
        ]);

        $campaignAudience = CampaignAudience::findOrFail($validated['id']);

        $campaignAudience->update([
            'campaign_id' => $validated['campaign_id'],
            'type' => $validated['type'],
            'description' => $validated['description'],
            'eligibility' => $validated['eligibility'] ?? null,
            'age_min' => $validated['age_min'] ?? null,
            'age_max' => $validated['age_max'] ?? null,
        ]);

        return response()->json([
            'message' => 'Campaign audience updated successfully.',
        ]);
    }

    public function destroy(CampaignAudience $campaignAudience): JsonResponse
    {
        $campaignAudience->delete();

        return response()->json([
            'message' => 'Campaign audience deleted successfully.',
        ]);
    }
}
