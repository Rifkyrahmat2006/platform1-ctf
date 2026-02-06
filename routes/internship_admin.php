<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Internship\Controllers\Admin\DashboardController;
use App\Modules\Internship\Controllers\Admin\PositionController;
use App\Modules\Internship\Controllers\Admin\ApplicationController;
use App\Modules\Internship\Controllers\Admin\PlacementController;
use App\Modules\Internship\Controllers\Admin\AttendanceController;
use App\Modules\Internship\Controllers\Admin\TaskManagementController;
use App\Modules\Internship\Controllers\Admin\LogbookController;
use App\Modules\Internship\Controllers\Admin\EvaluationController;
use App\Modules\Internship\Controllers\Admin\CertificateController;
use App\Modules\Internship\Controllers\Admin\ReportController;
use App\Modules\Internship\Controllers\Admin\InternshipReasonController;

/*
|--------------------------------------------------------------------------
| Internship Admin Routes
|--------------------------------------------------------------------------
|
| Routes untuk admin internship module
| Require authentication & internship admin role/permissions
|
*/

Route::prefix('admin/internship')->name('internship.admin.')->middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:internship.dashboard.admin')->name('dashboard');

    // Internship Reasons Management
    Route::prefix('reasons')->name('reasons.')->middleware('permission:internship.reasons.view')->group(function () {
        Route::get('/', [InternshipReasonController::class, 'index'])->name('index');
        Route::post('/', [InternshipReasonController::class, 'store'])->middleware('permission:internship.reasons.create')->name('store');
        Route::post('/edit', [InternshipReasonController::class, 'edit'])->name('edit');
        Route::put('/{reason}', [InternshipReasonController::class, 'update'])->middleware('permission:internship.reasons.edit')->name('update');
        Route::delete('/{reason}', [InternshipReasonController::class, 'destroy'])->middleware('permission:internship.reasons.delete')->name('destroy');
    });

    // Positions Management
    Route::prefix('positions')->name('positions.')->middleware('permission:internship.positions.view')->group(function () {
        Route::get('/', [PositionController::class, 'index'])->name('index');
        Route::get('/create', [PositionController::class, 'create'])->middleware('permission:internship.positions.create')->name('create');
        Route::post('/', [PositionController::class, 'store'])->middleware('permission:internship.positions.create')->name('store');
        Route::get('/{position}', [PositionController::class, 'show'])->name('show');
        Route::get('/{position}/edit', [PositionController::class, 'edit'])->middleware('permission:internship.positions.edit')->name('edit');
        Route::put('/{position}', [PositionController::class, 'update'])->middleware('permission:internship.positions.edit')->name('update');
        Route::patch('/{position}/publish', [PositionController::class, 'publish'])->middleware('permission:internship.positions.publish')->name('publish');
        Route::patch('/{position}/close', [PositionController::class, 'close'])->middleware('permission:internship.positions.edit')->name('close');
        Route::delete('/{position}', [PositionController::class, 'destroy'])->middleware('permission:internship.positions.delete')->name('destroy');
    });

    // Applications Management
    Route::prefix('applications')->name('applications.')->middleware('permission:internship.applications.view')->group(function () {
        Route::get('/', [ApplicationController::class, 'index'])->name('index');
        Route::get('/{application}', [ApplicationController::class, 'show'])->name('show');
        Route::patch('/{application}/review', [ApplicationController::class, 'review'])->middleware('permission:internship.applications.review')->name('review');
        Route::patch('/{application}/accept', [ApplicationController::class, 'accept'])->middleware('permission:internship.applications.approve')->name('accept');
        Route::patch('/{application}/reject', [ApplicationController::class, 'reject'])->middleware('permission:internship.applications.reject')->name('reject');
        Route::patch('/{application}/schedule-interview', [ApplicationController::class, 'scheduleInterview'])->middleware('permission:internship.applications.review')->name('schedule-interview');
    });

    // Placements Management
    Route::prefix('placements')->name('placements.')->middleware('permission:internship.placements.view')->group(function () {
        Route::get('/', [PlacementController::class, 'index'])->name('index');
        Route::get('/{placement}', [PlacementController::class, 'show'])->name('show');
        Route::get('/{placement}/edit', [PlacementController::class, 'edit'])->middleware('permission:internship.placements.edit')->name('edit');
        Route::put('/{placement}', [PlacementController::class, 'update'])->middleware('permission:internship.placements.edit')->name('update');
        Route::post('/{placement}/complete', [PlacementController::class, 'complete'])->middleware('permission:internship.placements.edit')->name('complete');
        Route::post('/{placement}/terminate', [PlacementController::class, 'terminate'])->middleware('permission:internship.placements.terminate')->name('terminate');
    });

    // Attendance Management
    Route::prefix('attendances')->name('attendances.')->middleware('permission:internship.attendances.view')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::get('/placement/{placement}', [AttendanceController::class, 'placement'])->name('placement');
        Route::get('/pending-requests', [AttendanceController::class, 'pendingRequests'])->name('pending-requests');
        Route::get('/{placement}', [AttendanceController::class, 'show'])->name('show');
        Route::post('/{attendance}/approve', [AttendanceController::class, 'approve'])->middleware('permission:internship.attendances.approve')->name('approve');
        Route::post('/{attendance}/reject', [AttendanceController::class, 'reject'])->middleware('permission:internship.attendances.approve')->name('reject');
        Route::get('/export/excel', [AttendanceController::class, 'exportExcel'])->middleware('permission:internship.attendances.export')->name('export.excel');
        Route::get('/export/pdf', [AttendanceController::class, 'exportPdf'])->middleware('permission:internship.attendances.export')->name('export.pdf');
    });

    // Task Management
    Route::prefix('tasks')->name('tasks.')->middleware('permission:internship.tasks.view')->group(function () {
        Route::get('/', [TaskManagementController::class, 'index'])->name('index');
        Route::get('/create', [TaskManagementController::class, 'create'])->middleware('permission:internship.tasks.create')->name('create');
        Route::post('/', [TaskManagementController::class, 'store'])->middleware('permission:internship.tasks.create')->name('store');
        Route::get('/{task}', [TaskManagementController::class, 'show'])->name('show');
        Route::get('/{task}/edit', [TaskManagementController::class, 'edit'])->middleware('permission:internship.tasks.edit')->name('edit');
        Route::put('/{task}', [TaskManagementController::class, 'update'])->middleware('permission:internship.tasks.edit')->name('update');
        Route::post('/{task}/review', [TaskManagementController::class, 'review'])->middleware('permission:internship.tasks.review')->name('review');
        Route::delete('/{task}', [TaskManagementController::class, 'destroy'])->middleware('permission:internship.tasks.delete')->name('destroy');
    });

    // Logbook Management
    Route::prefix('logbooks')->name('logbooks.')->middleware('permission:internship.logbooks.view')->group(function () {
        Route::get('/', [LogbookController::class, 'index'])->name('index');
        Route::get('/placement/{placement}', [LogbookController::class, 'placement'])->name('placement');
        Route::get('/{logbook}', [LogbookController::class, 'show'])->name('show');
        Route::post('/{logbook}/approve', [LogbookController::class, 'approve'])->middleware('permission:internship.logbooks.approve')->name('approve');
        Route::post('/{logbook}/request-revision', [LogbookController::class, 'requestRevision'])->middleware('permission:internship.logbooks.review')->name('request-revision');
    });

    // Evaluation Management
    Route::prefix('evaluations')->name('evaluations.')->middleware('permission:internship.evaluations.view')->group(function () {
        Route::get('/', [EvaluationController::class, 'index'])->name('index');
        Route::get('/create', [EvaluationController::class, 'create'])->middleware('permission:internship.evaluations.create')->name('create');
        Route::post('/', [EvaluationController::class, 'store'])->middleware('permission:internship.evaluations.create')->name('store');
        Route::get('/placement/{placement}', [EvaluationController::class, 'placementEvaluations'])->name('placement');
        Route::get('/{evaluation}', [EvaluationController::class, 'show'])->name('show');
        Route::get('/{evaluation}/edit', [EvaluationController::class, 'edit'])->middleware('permission:internship.evaluations.edit')->name('edit');
        Route::put('/{evaluation}', [EvaluationController::class, 'update'])->middleware('permission:internship.evaluations.edit')->name('update');
        Route::post('/{evaluation}/submit', [EvaluationController::class, 'submit'])->middleware('permission:internship.evaluations.submit')->name('submit');
        Route::get('/{evaluation}/pdf', [EvaluationController::class, 'downloadPdf'])->name('download-pdf');
    });

    // Certificate Management
    Route::prefix('certificates')->name('certificates.')->middleware('permission:internship.certificates.view')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('index');
        Route::get('/create', [CertificateController::class, 'create'])->middleware('permission:internship.certificates.create')->name('create');
        Route::post('/', [CertificateController::class, 'store'])->middleware('permission:internship.certificates.create')->name('store');
        Route::get('/{certificate}', [CertificateController::class, 'show'])->name('show');
        Route::post('/{certificate}/send', [CertificateController::class, 'send'])->middleware('permission:internship.certificates.issue')->name('send');
        Route::get('/{certificate}/download', [CertificateController::class, 'download'])->middleware('permission:internship.certificates.download')->name('download');
        Route::get('/{certificate}/preview', [CertificateController::class, 'preview'])->name('preview');
        Route::post('/{certificate}/regenerate', [CertificateController::class, 'regenerate'])->middleware('permission:internship.certificates.create')->name('regenerate');
    });

    // Reports
    Route::prefix('reports')->name('reports.')->middleware('permission:internship.reports.view')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/attendance', [ReportController::class, 'attendance'])->name('attendance');
        Route::get('/performance', [ReportController::class, 'performance'])->name('performance');
        Route::get('/summary', [ReportController::class, 'summary'])->name('summary');
    });
});
