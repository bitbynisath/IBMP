<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BusinessItemController;
use App\Http\Controllers\MyTaskController;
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

    // Business Item Routes

    Route::get('/business-items', [BusinessItemController::class, 'index'])
        ->name('business-items.index')
        ->middleware('permission:view business items');

    Route::get('/business-items/data', [BusinessItemController::class, 'data'])
        ->name('business-items.data')
        ->middleware('permission:view business items');

    Route::get('/business-items/create', [BusinessItemController::class, 'create'])
        ->name('business-items.create')
        ->middleware('permission:add business items');

    Route::post('/business-items', [BusinessItemController::class, 'store'])
        ->name('business-items.store')
        ->middleware('permission:add business items');

    Route::get('/business-items/{businessItem}', [BusinessItemController::class, 'show'])
        ->name('business-items.show')
        ->middleware('permission:view business items');

    Route::get('/business-items/{businessItem}/edit', [BusinessItemController::class, 'edit'])
        ->name('business-items.edit')
        ->middleware('permission:update business items');

    Route::put('/business-items/{businessItem}', [BusinessItemController::class, 'update'])
        ->name('business-items.update')
        ->middleware('permission:update business items');

    Route::delete('/business-items/{businessItem}', [BusinessItemController::class, 'destroy'])
        ->name('business-items.destroy')
        ->middleware('permission:delete business items');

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

    Route::get('/my-tasks', [MyTaskController::class, 'index'])->name('my-tasks.index')->middleware('permission:view tasks');
    Route::post('/my-tasks', [MyTaskController::class, 'store'])->name('my-tasks.store')->middleware('permission:add tasks');
    Route::put('/my-tasks/update', [MyTaskController::class, 'update'])->name('my-tasks.update')->middleware('permission:update tasks');
    Route::delete('/my-tasks/{task}', [MyTaskController::class, 'destroy'])
        ->name('my-tasks.destroy')
        ->middleware('permission:delete tasks');
    // "Undo" after delete: whoever may delete a task may restore it.
    Route::post('/my-tasks/{task}/restore', [MyTaskController::class, 'restore'])
        ->name('my-tasks.restore')
        ->withTrashed()
        ->middleware('permission:delete tasks');
});

require __DIR__.'/auth.php';
