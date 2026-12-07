<?php

namespace App\Http\Controllers;

use App\DataTables\MyTaskDataTable;
use App\Models\MyTask;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class MyTaskController extends Controller
{
    public function index(MyTaskDataTable $dataTable): mixed
    {
        // Counts are only built for the page itself, not for the table's AJAX calls.
        return $dataTable->render('my-tasks.index', fn () => [
            'counts' => $this->counts(),
        ]);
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

        $task = MyTask::create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'image' => $imageName,
            'status' => $validated['status'],
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Task created successfully.',
            'id' => $task->id,
            'status' => $task->status,
            'counts' => $this->counts(),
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

        $task = MyTask::findOrFail($validated['id']);
        $oldStatus = $task->status;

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
            'id' => $task->id,
            'old_status' => $oldStatus,
            'status' => $task->status,
            'counts' => $this->counts(),
        ]);
    }

    public function destroy(MyTask $task): JsonResponse
    {
        // Soft delete: the image is kept so "Undo" can restore the task completely.
        $task->delete();

        return response()->json([
            'message' => 'Task deleted successfully.',
            'id' => $task->id,
            'status' => $task->status,
            'counts' => $this->counts(),
        ]);
    }

    public function restore(MyTask $task): JsonResponse
    {
        $task->restore();

        return response()->json([
            'message' => 'Task restored.',
            'id' => $task->id,
            'status' => $task->status,
            'counts' => $this->counts(),
        ]);
    }

    /**
     * Status counts for the page counters and the sidebar badge.
     *
     * @return array<string, int>
     */
    protected function counts(): array
    {
        $byStatus = MyTask::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'total' => (int) $byStatus->sum(),
            'pending' => (int) ($byStatus['pending'] ?? 0),
            'in_progress' => (int) ($byStatus['in_progress'] ?? 0),
            'completed' => (int) ($byStatus['completed'] ?? 0),
            // Same rule as the sidebar badge: open tasks the current user created.
            'open_tasks' => MyTask::where('user_id', Auth::id())
                ->whereIn('status', ['pending', 'in_progress'])
                ->count(),
        ];
    }
}
