<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeVersionDataTable;
use App\Models\Creative;
use App\Models\CreativeVersion;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreativeVersionController extends Controller
{
    public function index(CreativeVersionDataTable $dataTable): mixed
    {
        return $dataTable->render('creative-versions.index', [
            'counts' => [
                'total' => CreativeVersion::count(),
                'submitted' => CreativeVersion::whereNotNull('submitted_at')->count(),
                'not_submitted' => CreativeVersion::whereNull('submitted_at')->count(),
                'creatives' => CreativeVersion::distinct()->count('creative_id'),
            ],
            'creatives' => Creative::orderBy('title')->get(['id', 'title']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'creative_id' => ['required', 'exists:creatives,id'],
            // A version number can only be used once per creative.
            'version_no' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('creative_versions')->where('creative_id', $request->input('creative_id')),
            ],
            'submitted_at' => ['nullable', 'date'],
        ]);

        CreativeVersion::create([
            'creative_id' => $validated['creative_id'],
            'version_no' => $validated['version_no'],
            'submitted_by' => Auth::id(),
            'submitted_at' => $validated['submitted_at'] ?? null,
        ]);

        return response()->json([
            'message' => 'Creative version created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:creative_versions,id'],
            'creative_id' => ['required', 'exists:creatives,id'],
            'version_no' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('creative_versions')->where('creative_id', $request->input('creative_id'))->ignore($request->input('id')),
            ],
            'submitted_at' => ['nullable', 'date'],
        ]);

        $version = CreativeVersion::findOrFail($validated['id']);

        $version->update([
            'creative_id' => $validated['creative_id'],
            'version_no' => $validated['version_no'],
            'submitted_at' => $validated['submitted_at'] ?? null,
        ]);

        return response()->json([
            'message' => 'Creative version updated successfully.',
        ]);
    }

    public function destroy(CreativeVersion $creativeVersion): JsonResponse
    {
        try {
            $creativeVersion->delete();
        } catch (QueryException $e) {
            // Approvals and ads use restrictOnDelete, so a version that has them cannot be deleted.
            return response()->json([
                'message' => 'This creative version cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Creative version deleted successfully.',
        ]);
    }
}
