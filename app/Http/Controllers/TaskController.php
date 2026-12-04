<?php

namespace App\Http\Controllers;

use App\DataTables\TaskDataTable;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TaskController extends Controller
{
    public function index(TaskDataTable $dataTable): \Illuminate\View\View
    {
        return view('tasks.index', [
            'dataTable' => $dataTable->html(),
        ]);
    }

    public function data(TaskDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $validated['user_id'] = Auth::id();

        Task::create($validated);

        return response()->json(['message' => 'Task created successfully.']);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:tasks,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task = Task::findOrFail($validated['id']);
        $task->update($validated);

        return response()->json(['message' => 'Task updated successfully.']);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        return response()->json(['message' => 'Task deleted successfully.']);
    }
}
