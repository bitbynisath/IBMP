<?php

namespace App\Http\Controllers;

use App\DataTables\CreativeAssignmentDataTable;
use App\Models\Creative;
use App\Models\CreativeAssignment;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CreativeAssignmentController extends Controller
{
    /** @return mixed */
    public function index(CreativeAssignmentDataTable $dataTable)
    {
        $dataTable = $dataTable->html();
        $creatives = Creative::orderBy('title')->get(['id', 'title']);
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('creative-assignments.index', compact('dataTable', 'creatives', 'users'));
    }

    /** @return JsonResponse */
    public function data(Request $request, CreativeAssignmentDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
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

        $creativeAssignment = CreativeAssignment::findOrFail($validated['id']);

        $creativeAssignment->update([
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
        $creativeAssignment->delete();

        return response()->json([
            'message' => 'Creative assignment deleted successfully.',
        ]);
    }
}
