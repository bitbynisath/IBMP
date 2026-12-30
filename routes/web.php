<?php

use App\Http\Controllers\BusinessUnitController;
use App\Http\Controllers\AdController;
use App\Http\Controllers\CampaignAudienceController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\CampaignPhaseController;
use App\Http\Controllers\CreativeApprovalController;
use App\Http\Controllers\CreativeAssignmentController;
use App\Http\Controllers\CreativeController;
use App\Http\Controllers\CreativeVersionController;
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

    // Campaigns
    Route::get('/campaigns', [CampaignController::class, 'index'])->name('campaigns.index')->middleware('permission:view campaigns');
    Route::post('/campaigns', [CampaignController::class, 'store'])->name('campaigns.store')->middleware('permission:add campaigns');
    Route::put('/campaigns/update', [CampaignController::class, 'update'])->name('campaigns.update')->middleware('permission:update campaigns');
    Route::delete('/campaigns/{campaign}', [CampaignController::class, 'destroy'])
        ->name('campaigns.destroy')
        ->middleware('permission:delete campaigns');

    // Campaign Audiences
    Route::get('/campaign-audiences', [CampaignAudienceController::class, 'index'])->name('campaign-audiences.index')->middleware('permission:view campaign audiences');
    Route::post('/campaign-audiences', [CampaignAudienceController::class, 'store'])->name('campaign-audiences.store')->middleware('permission:add campaign audiences');
    Route::put('/campaign-audiences/update', [CampaignAudienceController::class, 'update'])->name('campaign-audiences.update')->middleware('permission:update campaign audiences');
    Route::delete('/campaign-audiences/{campaignAudience}', [CampaignAudienceController::class, 'destroy'])
        ->name('campaign-audiences.destroy')
        ->middleware('permission:delete campaign audiences');

    // Campaign Phases
    Route::get('/campaign-phases', [CampaignPhaseController::class, 'index'])->name('campaign-phases.index')->middleware('permission:view campaign phases');
    Route::post('/campaign-phases', [CampaignPhaseController::class, 'store'])->name('campaign-phases.store')->middleware('permission:add campaign phases');
    Route::put('/campaign-phases/update', [CampaignPhaseController::class, 'update'])->name('campaign-phases.update')->middleware('permission:update campaign phases');
    Route::delete('/campaign-phases/{campaignPhase}', [CampaignPhaseController::class, 'destroy'])
        ->name('campaign-phases.destroy')
        ->middleware('permission:delete campaign phases');

    // Creatives
    Route::get('/creatives', [CreativeController::class, 'index'])->name('creatives.index')->middleware('permission:view creatives');
    Route::post('/creatives', [CreativeController::class, 'store'])->name('creatives.store')->middleware('permission:add creatives');
    Route::put('/creatives/update', [CreativeController::class, 'update'])->name('creatives.update')->middleware('permission:update creatives');
    Route::delete('/creatives/{creative}', [CreativeController::class, 'destroy'])
        ->name('creatives.destroy')
        ->middleware('permission:delete creatives');

    // Creative Versions
    Route::get('/creative-versions', [CreativeVersionController::class, 'index'])->name('creative-versions.index')->middleware('permission:view creative versions');
    Route::post('/creative-versions', [CreativeVersionController::class, 'store'])->name('creative-versions.store')->middleware('permission:add creative versions');
    Route::put('/creative-versions/update', [CreativeVersionController::class, 'update'])->name('creative-versions.update')->middleware('permission:update creative versions');
    Route::delete('/creative-versions/{creativeVersion}', [CreativeVersionController::class, 'destroy'])
        ->name('creative-versions.destroy')
        ->middleware('permission:delete creative versions');

    // Creative Assignments
    Route::get('/creative-assignments', [CreativeAssignmentController::class, 'index'])->name('creative-assignments.index')->middleware('permission:view creative assignments');
    Route::post('/creative-assignments', [CreativeAssignmentController::class, 'store'])->name('creative-assignments.store')->middleware('permission:add creative assignments');
    Route::put('/creative-assignments/update', [CreativeAssignmentController::class, 'update'])->name('creative-assignments.update')->middleware('permission:update creative assignments');
    Route::delete('/creative-assignments/{creativeAssignment}', [CreativeAssignmentController::class, 'destroy'])
        ->name('creative-assignments.destroy')
        ->middleware('permission:delete creative assignments');

    // Creative Approvals
    Route::get('/creative-approvals', [CreativeApprovalController::class, 'index'])->name('creative-approvals.index')->middleware('permission:view creative approvals');
    Route::post('/creative-approvals', [CreativeApprovalController::class, 'store'])->name('creative-approvals.store')->middleware('permission:add creative approvals');
    Route::put('/creative-approvals/update', [CreativeApprovalController::class, 'update'])->name('creative-approvals.update')->middleware('permission:update creative approvals');
    Route::delete('/creative-approvals/{creativeApproval}', [CreativeApprovalController::class, 'destroy'])
        ->name('creative-approvals.destroy')
        ->middleware('permission:delete creative approvals');

    // Ads
    Route::get('/ads', [AdController::class, 'index'])->name('ads.index')->middleware('permission:view ads');
    Route::post('/ads', [AdController::class, 'store'])->name('ads.store')->middleware('permission:add ads');
    Route::put('/ads/update', [AdController::class, 'update'])->name('ads.update')->middleware('permission:update ads');
    Route::delete('/ads/{ad}', [AdController::class, 'destroy'])
        ->name('ads.destroy')
        ->middleware('permission:delete ads');
});

require __DIR__.'/auth.php';
