<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeDataTable;
use App\Models\Campaign;
use App\Models\CampaignPhase;
use App\Models\Creative;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreativeController extends Controller
{
    /** @return mixed */
    public function index(CreativeDataTable $dataTable)
    {
        $dataTable = $dataTable->html();

        $counts = [
            'total' => Creative::count(),
            'in_progress' => Creative::where('status', 'In Progress')->count(),
            'submitted' => Creative::where('status', 'Submitted')->count(),
            'approved' => Creative::where('status', 'Approved')->count(),
        ];

        $campaigns = Campaign::orderBy('name')->get(['id', 'name']);
        $campaignPhases = CampaignPhase::orderBy('start_date')->get(['id', 'campaign_id', 'phase_type', 'start_date', 'end_date']);

        return view('creatives.index', compact('dataTable', 'counts', 'campaigns', 'campaignPhases'));
    }

    /** @return JsonResponse */
    public function data(Request $request, CreativeDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate($this->rules($request));

        Creative::create([
            'campaign_id' => $validated['campaign_id'],
            'campaign_phase_id' => $validated['campaign_phase_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'status' => $validated['status'],
            'created_by' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Creative created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:creatives,id'],
            ...$this->rules($request),
        ]);

        $creative = Creative::findOrFail($validated['id']);

        $creative->update([
            'campaign_id' => $validated['campaign_id'],
            'campaign_phase_id' => $validated['campaign_phase_id'] ?? null,
            'type' => $validated['type'],
            'title' => $validated['title'],
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Creative updated successfully.',
        ]);
    }

    public function destroy(Creative $creative): JsonResponse
    {
        try {
            $creative->delete();
        } catch (QueryException $e) {
            // Versions, assignments and approvals may restrict deletion of a creative that has them.
            return response()->json([
                'message' => 'This creative cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Creative deleted successfully.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function rules(Request $request): array
    {
        return [
            'campaign_id' => ['required', 'exists:campaigns,id'],
            // The phase must belong to the selected campaign.
            'campaign_phase_id' => [
                'nullable',
                Rule::exists('campaign_phases', 'id')->where('campaign_id', $request->input('campaign_id')),
            ],
            'type' => ['required', Rule::in(Creative::TYPES)],
            'title' => ['required', 'string', 'max:200'],
            'status' => ['required', Rule::in(Creative::STATUSES)],
        ];
    }
}
