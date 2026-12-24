<?php

use App\Http\Controllers\BusinessUnitController;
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

    Route::get('/business-units', [BusinessUnitController::class, 'index'])
        ->name('business-units.index')
        ->middleware('permission:view business units');
    Route::get('/business-units/next-code', [BusinessUnitController::class, 'nextCode'])
        ->name('business-units.next-code')
        ->middleware('permission:add business units');
    Route::get('/business-units/heads', [BusinessUnitController::class, 'heads'])
        ->name('business-units.heads')
        ->middleware('permission:add business units|update business units');
    Route::post('/business-units', [BusinessUnitController::class, 'store'])
        ->name('business-units.store')
        ->middleware('permission:add business units');
    Route::put('/business-units/update', [BusinessUnitController::class, 'update'])
        ->name('business-units.update')
        ->middleware('permission:update business units');
    Route::put('/business-units/{businessUnit}/deactivate', [BusinessUnitController::class, 'deactivate'])
        ->name('business-units.deactivate')
        ->middleware('permission:deactivate business units');
    Route::put('/business-units/{businessUnit}/reactivate', [BusinessUnitController::class, 'reactivate'])
        ->name('business-units.reactivate')
        ->middleware('permission:reactivate business units');
});

require __DIR__.'/auth.php';
