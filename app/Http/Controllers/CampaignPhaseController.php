<?php

namespace App\Http\Controllers;

use App\DataTables\CampaignPhaseDataTable;
use App\Models\Campaign;
use App\Models\CampaignPhase;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CampaignPhaseController extends Controller
{
    public function index(CampaignPhaseDataTable $dataTable): mixed
    {
        $today = now()->toDateString();

        return $dataTable->render('campaign-phases.index', [
            'counts' => [
                'total' => CampaignPhase::count(),
                'current' => CampaignPhase::where('start_date', '<=', $today)->where('end_date', '>=', $today)->count(),
                'upcoming' => CampaignPhase::where('start_date', '>', $today)->count(),
                'completed' => CampaignPhase::where('end_date', '<', $today)->count(),
            ],
            'campaigns' => Campaign::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'phase_type' => ['required', Rule::in(CampaignPhase::PHASE_TYPES)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'target_leads' => ['nullable', 'integer', 'min:0'],
        ]);

        CampaignPhase::create([
            'campaign_id' => $validated['campaign_id'],
            'phase_type' => $validated['phase_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'budget' => $validated['budget'] ?? null,
            'target_leads' => $validated['target_leads'] ?? null,
        ]);

        return response()->json([
            'message' => 'Campaign phase created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:campaign_phases,id'],
            'campaign_id' => ['required', 'exists:campaigns,id'],
            'phase_type' => ['required', Rule::in(CampaignPhase::PHASE_TYPES)],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'budget' => ['nullable', 'numeric', 'min:0', 'max:9999999999999.99'],
            'target_leads' => ['nullable', 'integer', 'min:0'],
        ]);

        $phase = CampaignPhase::findOrFail($validated['id']);

        $phase->update([
            'campaign_id' => $validated['campaign_id'],
            'phase_type' => $validated['phase_type'],
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'budget' => $validated['budget'] ?? null,
            'target_leads' => $validated['target_leads'] ?? null,
        ]);

        return response()->json([
            'message' => 'Campaign phase updated successfully.',
        ]);
    }

    public function destroy(CampaignPhase $campaignPhase): JsonResponse
    {
        try {
            $campaignPhase->delete();
        } catch (QueryException $e) {
            // Creatives use restrictOnDelete, so a phase that has creatives cannot be deleted.
            return response()->json([
                'message' => 'This campaign phase cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Campaign phase deleted successfully.',
        ]);
    }
}
