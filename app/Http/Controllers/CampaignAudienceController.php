<?php

namespace App\Http\Controllers;

use App\DataTables\CampaignAudienceDataTable;
use App\Models\Campaign;
use App\Models\CampaignAudience;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CampaignAudienceController extends Controller
{
    public function index(CampaignAudienceDataTable $dataTable): mixed
    {
        // Audiences per type: one grouped query.
        $byType = CampaignAudience::query()
            ->selectRaw('type, COUNT(*) as total')
            ->groupBy('type')
            ->pluck('total', 'type');

        return $dataTable->render('campaign-audiences.index', [
            'counts' => [
                'total' => (int) $byType->sum(),
                'primary' => (int) ($byType['Primary'] ?? 0),
                'secondary' => (int) ($byType['Secondary'] ?? 0),
                'campaigns' => CampaignAudience::distinct()->count('campaign_id'),
            ],
            'campaigns' => Campaign::orderBy('name')->get(['id', 'name']),
        ]);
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

        $audience = CampaignAudience::findOrFail($validated['id']);

        $audience->update([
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
        try {
            $campaignAudience->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'This campaign audience cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Campaign audience deleted successfully.',
        ]);
    }
}
