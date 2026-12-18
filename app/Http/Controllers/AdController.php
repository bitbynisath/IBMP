<?php

namespace App\Http\Controllers;

use App\DataTables\AdDataTable;
use App\Models\Ad;
use App\Models\CreativeVersion;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdController extends Controller
{
    public function index(AdDataTable $dataTable): mixed
    {
        // Ads per status: one grouped query.
        $byStatus = Ad::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $dataTable->render('ads.index', [
            'counts' => [
                'total' => (int) $byStatus->sum(),
                'active' => (int) ($byStatus['Active'] ?? 0),
                'paused' => (int) ($byStatus['Paused'] ?? 0),
                'draft' => (int) ($byStatus['Draft'] ?? 0),
            ],
            'creativeVersions' => CreativeVersion::with('creative:id,title')->orderBy('creative_id')->orderBy('version_no')->get(['id', 'creative_id', 'version_no']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'creative_version_id' => ['required', 'exists:creative_versions,id'],
            'type' => ['required', Rule::in(Ad::TYPES)],
            'platform' => ['required', Rule::in(Ad::PLATFORMS)],
            'ad_ref' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(Ad::STATUSES)],
        ]);

        // An ad saved as Active is launched now by the logged-in user.
        $isActive = $validated['status'] === 'Active';

        Ad::create([
            'creative_version_id' => $validated['creative_version_id'],
            'type' => $validated['type'],
            'platform' => $validated['platform'],
            'ad_ref' => $validated['ad_ref'] ?? null,
            'status' => $validated['status'],
            'launched_at' => $isActive ? now() : null,
            'launched_by' => $isActive ? Auth::id() : null,
        ]);

        return response()->json([
            'message' => 'Ad created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:ads,id'],
            'creative_version_id' => ['required', 'exists:creative_versions,id'],
            'type' => ['required', Rule::in(Ad::TYPES)],
            'platform' => ['required', Rule::in(Ad::PLATFORMS)],
            'ad_ref' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(Ad::STATUSES)],
        ]);

        $ad = Ad::findOrFail($validated['id']);

        // The first time an ad becomes Active, record when and by whom it was launched.
        $launchesNow = $validated['status'] === 'Active' && $ad->launched_at === null;

        $ad->update([
            'creative_version_id' => $validated['creative_version_id'],
            'type' => $validated['type'],
            'platform' => $validated['platform'],
            'ad_ref' => $validated['ad_ref'] ?? null,
            'status' => $validated['status'],
            'launched_at' => $launchesNow ? now() : $ad->launched_at,
            'launched_by' => $launchesNow ? Auth::id() : $ad->launched_by,
        ]);

        return response()->json([
            'message' => 'Ad updated successfully.',
        ]);
    }

    public function destroy(Ad $ad): JsonResponse
    {
        try {
            $ad->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'This ad cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Ad deleted successfully.',
        ]);
    }
}
