<?php

namespace App\Http\Controllers;

use App\DataTables\AdDataTable;
use App\Models\Ad;
use App\Models\CreativeVersion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class AdController extends Controller
{
    /** @return mixed */
    public function index(AdDataTable $dataTable)
    {
        $dataTable = $dataTable->html();
        $creativeVersions = CreativeVersion::with('creative:id,title')->orderBy('creative_id')->orderBy('version_no')->get(['id', 'creative_id', 'version_no']);

        return view('ads.index', compact('dataTable', 'creativeVersions'));
    }

    /** @return JsonResponse */
    public function data(Request $request, AdDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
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
        $ad->delete();

        return response()->json([
            'message' => 'Ad deleted successfully.',
        ]);
    }
}
