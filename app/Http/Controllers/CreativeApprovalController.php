<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeApprovalDataTable;
use App\Models\CreativeApproval;
use App\Models\CreativeVersion;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreativeApprovalController extends Controller
{
    /** @return mixed */
    public function index(CreativeApprovalDataTable $dataTable)
    {
        $dataTable = $dataTable->html();
        $creativeVersions = CreativeVersion::with('creative:id,title')->orderBy('creative_id')->orderBy('version_no')->get(['id', 'creative_id', 'version_no']);

        return view('creative-approvals.index', compact('dataTable', 'creativeVersions'));
    }

    /** @return JsonResponse */
    public function data(Request $request, CreativeApprovalDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'creative_version_id' => ['required', 'exists:creative_versions,id'],
            'decision' => ['required', Rule::in(CreativeApproval::DECISIONS)],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        CreativeApproval::create([
            'creative_version_id' => $validated['creative_version_id'],
            'approver_id' => Auth::id(),
            'decision' => $validated['decision'],
            'comment' => $validated['comment'] ?? null,
            'decided_at' => now(),
        ]);

        return response()->json([
            'message' => 'Creative approval created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:creative_approvals,id'],
            'creative_version_id' => ['required', 'exists:creative_versions,id'],
            'decision' => ['required', Rule::in(CreativeApproval::DECISIONS)],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $creativeApproval = CreativeApproval::findOrFail($validated['id']);

        $creativeApproval->update([
            'creative_version_id' => $validated['creative_version_id'],
            'decision' => $validated['decision'],
            'comment' => $validated['comment'] ?? null,
            'decided_at' => $creativeApproval->decision !== $validated['decision'] ? now() : $creativeApproval->decided_at,
        ]);

        return response()->json([
            'message' => 'Creative approval updated successfully.',
        ]);
    }

    public function destroy(CreativeApproval $creativeApproval): JsonResponse
    {
        $creativeApproval->delete();

        return response()->json([
            'message' => 'Creative approval deleted successfully.',
        ]);
    }
}
