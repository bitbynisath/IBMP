<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoricalBenchmarkController;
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
    Route::get('/marketing-plans', [MarketingPlanController::class, 'index'])->middleware('permission:view marketing plan')->name('marketing-plans.index');
    Route::get('/marketing-plans/data', [MarketingPlanController::class, 'data'])->middleware('permission:view marketing plan')->name('marketing-plans.data');
    Route::get('/marketing-plans/benchmarks', [MarketingPlanController::class, 'benchmarks'])->middleware('permission:view marketing plan')->name('marketing-plans.benchmarks');
    Route::post('/marketing-plans', [MarketingPlanController::class, 'store'])->middleware('permission:add marketing plan')->name('marketing-plans.store');
    Route::put('/marketing-plans/update', [MarketingPlanController::class, 'update'])->middleware('permission:update marketing plan')->name('marketing-plans.update');
    Route::get('/marketing-plans/{marketingPlan}', [MarketingPlanController::class, 'show'])->middleware('permission:view marketing plan')->name('marketing-plans.show')->whereNumber('marketingPlan');
    Route::post('/marketing-plans/{marketingPlan}/submit', [MarketingPlanController::class, 'submit'])->middleware('permission:update marketing plan')->name('marketing-plans.submit')->whereNumber('marketingPlan');
    Route::post('/marketing-plans/{marketingPlan}/approve', [MarketingPlanController::class, 'approve'])->middleware('permission:approve marketing plan')->name('marketing-plans.approve')->whereNumber('marketingPlan');
    Route::post('/marketing-plans/{marketingPlan}/reject', [MarketingPlanController::class, 'reject'])->middleware('permission:approve marketing plan')->name('marketing-plans.reject')->whereNumber('marketingPlan');
    Route::post('/marketing-plans/{marketingPlan}/activate', [MarketingPlanController::class, 'activate'])->middleware('permission:update marketing plan')->name('marketing-plans.activate')->whereNumber('marketingPlan');
    Route::post('/marketing-plans/{marketingPlan}/close', [MarketingPlanController::class, 'close'])->middleware('permission:update marketing plan')->name('marketing-plans.close')->whereNumber('marketingPlan');
    Route::delete('/marketing-plans/{marketingPlan}', [MarketingPlanController::class, 'destroy'])->middleware('permission:delete marketing plan')->name('marketing-plans.destroy')->whereNumber('marketingPlan');

    // Marketing Planning: Historical Benchmarks
    Route::get('/historical-benchmarks', [HistoricalBenchmarkController::class, 'index'])->middleware('permission:view historical benchmark')->name('historical-benchmarks.index');
    Route::get('/historical-benchmarks/data', [HistoricalBenchmarkController::class, 'data'])->middleware('permission:view historical benchmark')->name('historical-benchmarks.data');
    Route::post('/historical-benchmarks', [HistoricalBenchmarkController::class, 'store'])->middleware('permission:add historical benchmark')->name('historical-benchmarks.store');
    Route::put('/historical-benchmarks/update', [HistoricalBenchmarkController::class, 'update'])->middleware('permission:update historical benchmark')->name('historical-benchmarks.update');
    Route::delete('/historical-benchmarks/{historicalBenchmark}', [HistoricalBenchmarkController::class, 'destroy'])->middleware('permission:delete historical benchmark')->name('historical-benchmarks.destroy')->whereNumber('historicalBenchmark');
});

require __DIR__.'/auth.php';
