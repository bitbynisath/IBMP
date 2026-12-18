<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeVersionDataTable;
use App\Models\Creative;
use App\Models\CreativeVersion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreativeVersionController extends Controller
{
    /** @return mixed */
    public function index(CreativeVersionDataTable $dataTable)
    {
        $dataTable = $dataTable->html();
        $creatives = Creative::orderBy('title')->get(['id', 'title']);

        return view('creative-versions.index', compact('dataTable', 'creatives'));
    }

    /** @return JsonResponse */
    public function data(Request $request, CreativeVersionDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'creative_id' => ['required', 'exists:creatives,id'],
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

        $creativeVersion = CreativeVersion::findOrFail($validated['id']);

        $creativeVersion->update([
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
        $creativeVersion->delete();

        return response()->json([
            'message' => 'Creative version deleted successfully.',
        ]);
    }
}
