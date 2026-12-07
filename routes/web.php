<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index')->middleware('permission:view tasks');
    Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store')->middleware('permission:add tasks');
    Route::put('/tasks/update', [TaskController::class, 'update'])->name('tasks.update')->middleware('permission:update tasks');
    Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
        ->name('tasks.destroy')
        ->middleware('permission:delete tasks');
    // "Undo" after delete: whoever may delete a task may restore it.
    Route::post('/tasks/{task}/restore', [TaskController::class, 'restore'])
        ->name('tasks.restore')
        ->withTrashed()
        ->middleware('permission:delete tasks');
});

require __DIR__.'/auth.php';
