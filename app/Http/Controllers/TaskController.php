<?php

namespace App\Http\Controllers;

use App\DataTables\TaskDataTable;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class TaskController extends Controller
{
    /** @return mixed */
    public function index(TaskDataTable $dataTable)
    {
        $dataTable = $dataTable->html();

        return view('tasks.index', compact('dataTable'));
    }

    /** @return JsonResponse */
    public function data(Request $request, TaskDataTable $dataTable): JsonResponse
    {
        return $dataTable->ajax();
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $imageName = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $imagePath = public_path('Images/tasks');

            File::ensureDirectoryExists($imagePath);
            $image->move($imagePath, $imageName);
        }

        Task::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image' => $imageName,
            'status' => $validated['status'],
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Task created successfully.',
        ], 201);
    }

    public function update(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['required', 'exists:tasks,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'status' => ['required', 'in:pending,in_progress,completed'],
        ]);

        $task = Task::findOrFail($validated['id']);

        if ($request->hasFile('image')) {
            if ($task->image) {
                $oldImage = public_path('Images/tasks/'.basename($task->image));

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $image = $request->file('image');
            $imageName = time().'_'.Str::random(10).'.'.$image->getClientOriginalExtension();
            $imagePath = public_path('Images/tasks');

            File::ensureDirectoryExists($imagePath);
            $image->move($imagePath, $imageName);
            $validated['image'] = $imageName;
        }

        $task->update([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image' => $validated['image'] ?? $task->image,
            'status' => $validated['status'],
        ]);

        return response()->json([
            'message' => 'Task updated successfully.',
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        $task->delete();

        if ($task->image) {
            $imagePath = public_path('Images/tasks/'.basename($task->image));

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        return response()->json([
            'message' => 'Task deleted successfully.',
        ]);
    }
}
