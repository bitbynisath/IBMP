<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeApprovalDataTable;
use App\Models\CreativeApproval;
use App\Models\CreativeVersion;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CreativeApprovalController extends Controller
{
    public function index(CreativeApprovalDataTable $dataTable): mixed
    {
        // Approvals per decision: one grouped query.
        $byDecision = CreativeApproval::query()
            ->selectRaw('decision, COUNT(*) as total')
            ->groupBy('decision')
            ->pluck('total', 'decision');

        return $dataTable->render('creative-approvals.index', [
            'counts' => [
                'total' => (int) $byDecision->sum(),
                'approved' => (int) ($byDecision['Approved'] ?? 0),
                'changes_requested' => (int) ($byDecision['Changes Requested'] ?? 0),
                'rejected' => (int) ($byDecision['Rejected'] ?? 0),
            ],
            'creativeVersions' => CreativeVersion::with('creative:id,title')->orderBy('creative_id')->orderBy('version_no')->get(['id', 'creative_id', 'version_no']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'creative_version_id' => ['required', 'exists:creative_versions,id'],
            'decision' => ['required', Rule::in(CreativeApproval::DECISIONS)],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        // The logged-in user is the approver, and the decision is made now.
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

        $approval = CreativeApproval::findOrFail($validated['id']);

        $approval->update([
            'creative_version_id' => $validated['creative_version_id'],
            'decision' => $validated['decision'],
            'comment' => $validated['comment'] ?? null,
            // A changed decision gets a new decision time.
            'decided_at' => $approval->decision !== $validated['decision'] ? now() : $approval->decided_at,
        ]);

        return response()->json([
            'message' => 'Creative approval updated successfully.',
        ]);
    }

    public function destroy(CreativeApproval $creativeApproval): JsonResponse
    {
        try {
            $creativeApproval->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'This creative approval cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Creative approval deleted successfully.',
        ]);
    }
}
