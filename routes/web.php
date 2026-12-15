<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MarketingPlanController;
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

    // Marketing Planning: Marketing Plans
    Route::get('/marketing-plans', [MarketingPlanController::class, 'index'])->name('marketing-plans.index')->middleware('permission:view marketing plans');
    Route::get('/marketing-plans/data', [MarketingPlanController::class, 'data'])->name('marketing-plans.data')->middleware('permission:view marketing plans');
    Route::get('/marketing-plans/benchmarks', [MarketingPlanController::class, 'benchmarks'])->name('marketing-plans.benchmarks')->middleware('permission:view marketing plans');
    Route::post('/marketing-plans', [MarketingPlanController::class, 'store'])->name('marketing-plans.store')->middleware('permission:add marketing plans');
    Route::put('/marketing-plans/update', [MarketingPlanController::class, 'update'])->name('marketing-plans.update')->middleware('permission:update marketing plans');
    Route::get('/marketing-plans/{marketingPlan}', [MarketingPlanController::class, 'show'])->name('marketing-plans.show')->whereNumber('marketingPlan')->middleware('permission:view marketing plans');
    Route::post('/marketing-plans/{marketingPlan}/submit', [MarketingPlanController::class, 'submit'])->name('marketing-plans.submit')->whereNumber('marketingPlan')->middleware('permission:update marketing plans');
    Route::post('/marketing-plans/{marketingPlan}/review', [MarketingPlanController::class, 'review'])->name('marketing-plans.review')->whereNumber('marketingPlan')->middleware('permission:approve marketing plans');
    Route::post('/marketing-plans/{marketingPlan}/activate', [MarketingPlanController::class, 'activate'])->name('marketing-plans.activate')->whereNumber('marketingPlan')->middleware('permission:update marketing plans');
    Route::post('/marketing-plans/{marketingPlan}/close', [MarketingPlanController::class, 'close'])->name('marketing-plans.close')->whereNumber('marketingPlan')->middleware('permission:update marketing plans');
    Route::delete('/marketing-plans/{marketingPlan}', [MarketingPlanController::class, 'destroy'])->name('marketing-plans.destroy')->whereNumber('marketingPlan')->middleware('permission:delete marketing plans');
});

require __DIR__.'/auth.php';
