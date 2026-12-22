<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MyTaskController;
use App\Http\Controllers\OrganizationController;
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

    Route::get('/organizations', [OrganizationController::class, 'index'])
        ->name('organizations.index')
        ->middleware('permission:view organizations');
    Route::get('/organizations/next-code', [OrganizationController::class, 'nextCode'])
        ->name('organizations.next-code')
        ->middleware('permission:add organizations');
    Route::get('/organizations/{organization}', [OrganizationController::class, 'show'])
        ->name('organizations.show')
        ->middleware('permission:update organizations');
    Route::post('/organizations', [OrganizationController::class, 'store'])
        ->name('organizations.store')
        ->middleware('permission:add organizations');
    Route::put('/organizations/update', [OrganizationController::class, 'update'])
        ->name('organizations.update')
        ->middleware('permission:update organizations');
    Route::put('/organizations/{organization}/deactivate', [OrganizationController::class, 'deactivate'])
        ->name('organizations.deactivate')
        ->middleware('permission:deactivate organizations');
    Route::put('/organizations/{organization}/reactivate', [OrganizationController::class, 'reactivate'])
        ->name('organizations.reactivate')
        ->middleware('permission:reactivate organizations');
});

require __DIR__.'/auth.php';
