<?php

use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HistoricalBenchmarkController;
use App\Http\Controllers\MarketingPlanController;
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

    Route::prefix('organizations')->group(function () {
        Route::get('/', [OrganizationController::class, 'index'])->name('organizations.index')->middleware('permission:view organizations');
        Route::get('/next-code', [OrganizationController::class, 'nextCode'])->name('organizations.next-code')->middleware('permission:add organizations');
        Route::post('/', [OrganizationController::class, 'store'])->name('organizations.store')->middleware('permission:add organizations');
        Route::put('/update', [OrganizationController::class, 'update'])->name('organizations.update')->middleware('permission:update organizations');
        Route::put('/{organization}/deactivate', [OrganizationController::class, 'deactivate'])->name('organizations.deactivate')->middleware('permission:deactivate organizations');
        Route::put('/{organization}/reactivate', [OrganizationController::class, 'reactivate'])->name('organizations.reactivate')->middleware('permission:reactivate organizations');
    });

    Route::prefix('business-units')->group(function () {
        Route::get('/', [BusinessUnitController::class, 'index'])->name('business-units.index')->middleware('permission:view business units');
        Route::get('/next-code', [BusinessUnitController::class, 'nextCode'])->name('business-units.next-code')->middleware('permission:add business units');
        Route::get('/heads', [BusinessUnitController::class, 'heads'])->name('business-units.heads')->middleware('permission:add business units|update business units');
        Route::post('/', [BusinessUnitController::class, 'store'])->name('business-units.store')->middleware('permission:add business units');
        Route::put('/update', [BusinessUnitController::class, 'update'])->name('business-units.update')->middleware('permission:update business units');
        Route::put('/{businessUnit}/deactivate', [BusinessUnitController::class, 'deactivate'])->name('business-units.deactivate')->middleware('permission:deactivate business units');
        Route::put('/{businessUnit}/reactivate', [BusinessUnitController::class, 'reactivate'])->name('business-units.reactivate')->middleware('permission:reactivate business units');
    });

    // Marketing Planning: Marketing Plans
    Route::prefix('marketing-plans')->group(function () {
        Route::get('/', [MarketingPlanController::class, 'index'])->name('marketing-plans.index')->middleware('permission:view marketing plans');
        Route::get('/benchmarks', [MarketingPlanController::class, 'benchmarks'])->name('marketing-plans.benchmarks')->middleware('permission:view marketing plans');
        Route::post('/', [MarketingPlanController::class, 'store'])->name('marketing-plans.store')->middleware('permission:add marketing plans');
        Route::put('/update', [MarketingPlanController::class, 'update'])->name('marketing-plans.update')->middleware('permission:update marketing plans');
        Route::get('/{marketingPlan}', [MarketingPlanController::class, 'show'])->name('marketing-plans.show')->middleware('permission:view marketing plans')->whereNumber('marketingPlan');
        Route::post('/{marketingPlan}/submit', [MarketingPlanController::class, 'submit'])->name('marketing-plans.submit')->middleware('permission:update marketing plans')->whereNumber('marketingPlan');
        Route::post('/{marketingPlan}/approve', [MarketingPlanController::class, 'approve'])->name('marketing-plans.approve')->middleware('permission:approve marketing plans')->whereNumber('marketingPlan');
        Route::post('/{marketingPlan}/reject', [MarketingPlanController::class, 'reject'])->name('marketing-plans.reject')->middleware('permission:approve marketing plans')->whereNumber('marketingPlan');
        Route::post('/{marketingPlan}/activate', [MarketingPlanController::class, 'activate'])->name('marketing-plans.activate')->middleware('permission:update marketing plans')->whereNumber('marketingPlan');
        Route::post('/{marketingPlan}/close', [MarketingPlanController::class, 'close'])->name('marketing-plans.close')->middleware('permission:update marketing plans')->whereNumber('marketingPlan');
        Route::delete('/{marketingPlan}', [MarketingPlanController::class, 'destroy'])->name('marketing-plans.destroy')->middleware('permission:delete marketing plans')->whereNumber('marketingPlan');
    });

    // Marketing Planning: Historical Benchmarks
    Route::prefix('historical-benchmarks')->group(function () {
        Route::get('/', [HistoricalBenchmarkController::class, 'index'])->name('historical-benchmarks.index')->middleware('permission:view historical benchmarks');
        Route::post('/', [HistoricalBenchmarkController::class, 'store'])->name('historical-benchmarks.store')->middleware('permission:add historical benchmarks');
        Route::put('/update', [HistoricalBenchmarkController::class, 'update'])->name('historical-benchmarks.update')->middleware('permission:update historical benchmarks');
        Route::delete('/{historicalBenchmark}', [HistoricalBenchmarkController::class, 'destroy'])->name('historical-benchmarks.destroy')->middleware('permission:delete historical benchmarks')->whereNumber('historicalBenchmark');
    });
});

require __DIR__.'/auth.php';
