<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeAssignmentDataTable;
use App\Models\Creative;
use App\Models\CreativeAssignment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CreativeAssignmentController extends Controller
{
    public function index(CreativeAssignmentDataTable $dataTable): mixed
    {
        // Assignments per status: one grouped query.
        $byStatus = CreativeAssignment::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return $dataTable->render('creative-assignments.index', [
            'counts' => [
                'total' => (int) $byStatus->sum(),
                'pending' => (int) ($byStatus['Pending'] ?? 0),
                'in_progress' => (int) ($byStatus['In Progress'] ?? 0),
                'done' => (int) ($byStatus['Done'] ?? 0),
            ],
            'creatives' => Creative::orderBy('title')->get(['id', 'title']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'creative_id' => ['required', 'exists:creatives,id'],
            'assignee_id' => ['required', 'exists:users,id'],
            'role' => ['required', Rule::in(CreativeAssignment::ROLES)],
            'request_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:request_date'],
            'status' => ['required', Rule::in(CreativeAssignment::STATUSES)],
        ]);

        CreativeAssignment::create([
            'creative_id' => $validated['creative_id'],
            'assignee_id' => $validated['assignee_id'],
            'role' => $validated['role'],
            'request_date' => $validated['request_date'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Creative assignment created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:creative_assignments,id'],
            'creative_id' => ['required', 'exists:creatives,id'],
            'assignee_id' => ['required', 'exists:users,id'],
            'role' => ['required', Rule::in(CreativeAssignment::ROLES)],
            'request_date' => ['required', 'date'],
            'due_date' => ['nullable', 'date', 'after_or_equal:request_date'],
            'status' => ['required', Rule::in(CreativeAssignment::STATUSES)],
        ]);

        $assignment = CreativeAssignment::findOrFail($validated['id']);

        $assignment->update([
            'creative_id' => $validated['creative_id'],
            'assignee_id' => $validated['assignee_id'],
            'role' => $validated['role'],
            'request_date' => $validated['request_date'],
            'due_date' => $validated['due_date'] ?? null,
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Creative assignment updated successfully.',
        ]);
    }

    public function destroy(CreativeAssignment $creativeAssignment): JsonResponse
    {
        try {
            $creativeAssignment->delete();
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'This creative assignment cannot be deleted because other records are linked to it.',
            ], 422);
        }

        return response()->json([
            'message' => 'Creative assignment deleted successfully.',
        ]);
    }
}
