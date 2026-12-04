<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Models\Task;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalTasks' => Task::count(),
        'pendingTasks' => Task::where('status', 'pending')->count(),
        'inProgressTasks' => Task::where('status', 'in_progress')->count(),
        'completedTasks' => Task::where('status', 'completed')->count(),
        'recentTasks' => Task::with('user')->latest()->take(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index')->middleware('permission:view tasks');
    Route::get('/tasks/data', [TaskController::class, 'data'])->name('tasks.data')->middleware('permission:view tasks');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store')->middleware('permission:add tasks');
    Route::put('/tasks/update', [TaskController::class, 'update'])->name('tasks.update')->middleware('permission:update tasks');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy')
        ->middleware('permission:delete tasks');
});

require __DIR__.'/auth.php';
