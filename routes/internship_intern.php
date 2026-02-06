<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Internship\Controllers\Intern\DashboardController;
use App\Modules\Internship\Controllers\Intern\ApplicationController;
use App\Modules\Internship\Controllers\Intern\AttendanceController;
use App\Modules\Internship\Controllers\Intern\TaskController;
use App\Modules\Internship\Controllers\Intern\LogbookController;
use App\Modules\Internship\Controllers\Intern\EvaluationController;
use App\Modules\Internship\Controllers\Intern\CertificateController;

/*
|--------------------------------------------------------------------------
| Internship Intern Routes
|--------------------------------------------------------------------------
|
| Routes untuk peserta magang (intern)
| Require authentication & intern role
|
*/

Route::prefix('intern')->name('internship.intern.')->middleware(['auth'])->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('permission:internship.dashboard.intern')->name('dashboard');
    Route::get('/can-check-in', [DashboardController::class, 'canCheckIn'])->name('can-check-in');

    // Application
    Route::prefix('applications')->name('applications.')->middleware('permission:internship.applications.view-own')->group(function () {
        Route::get('/', [ApplicationController::class, 'index'])->name('index');
        Route::get('/positions', [ApplicationController::class, 'positions'])->middleware('permission:internship.positions.view')->name('positions');
        Route::get('/positions/{position}', [ApplicationController::class, 'showPosition'])->name('show-position');
        Route::get('/apply/{position}', [ApplicationController::class, 'create'])->middleware('permission:internship.applications.submit')->name('create');
        Route::post('/apply/{position}', [ApplicationController::class, 'apply'])->middleware('permission:internship.applications.submit')->name('apply');
        Route::get('/{application}', [ApplicationController::class, 'show'])->name('show');
        Route::post('/{application}/withdraw', [ApplicationController::class, 'withdraw'])->name('withdraw');
    });

    // Attendance
    Route::prefix('attendances')->name('attendances.')->middleware('permission:internship.attendances.view-own')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('index');
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->middleware('permission:internship.attendances.checkin')->name('check-in');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->middleware('permission:internship.attendances.checkout')->name('check-out');
        Route::get('/request-leave', [AttendanceController::class, 'requestLeaveForm'])->name('request-leave.form');
        Route::post('/request-leave', [AttendanceController::class, 'requestLeave'])->name('request-leave');
        Route::get('/history', [AttendanceController::class, 'history'])->name('history');
        Route::get('/export', [AttendanceController::class, 'export'])->name('export');
    });

    // Tasks
    Route::prefix('tasks')->name('tasks.')->middleware('permission:internship.tasks.view-own')->group(function () {
        Route::get('/', [TaskController::class, 'index'])->name('index');
        Route::get('/{task}', [TaskController::class, 'show'])->name('show');
        Route::post('/{task}/start', [TaskController::class, 'start'])->name('start');
        Route::post('/{task}/submit', [TaskController::class, 'submit'])->middleware('permission:internship.tasks.submit')->name('submit');
        Route::get('/{task}/download-submission', [TaskController::class, 'downloadSubmission'])->name('download-submission');
    });

    // Logbooks
    Route::prefix('logbooks')->name('logbooks.')->middleware('permission:internship.logbooks.view-own')->group(function () {
        Route::get('/', [LogbookController::class, 'index'])->name('index');
        Route::get('/create', [LogbookController::class, 'create'])->middleware('permission:internship.logbooks.create')->name('create');
        Route::post('/', [LogbookController::class, 'store'])->middleware('permission:internship.logbooks.create')->name('store');
        Route::get('/{logbook}', [LogbookController::class, 'show'])->name('show');
        Route::get('/{logbook}/edit', [LogbookController::class, 'edit'])->middleware('permission:internship.logbooks.edit')->name('edit');
        Route::put('/{logbook}', [LogbookController::class, 'update'])->middleware('permission:internship.logbooks.edit')->name('update');
        Route::post('/{logbook}/submit', [LogbookController::class, 'submit'])->middleware('permission:internship.logbooks.submit')->name('submit');
        Route::delete('/{logbook}', [LogbookController::class, 'destroy'])->middleware('permission:internship.logbooks.delete')->name('destroy');
        Route::get('/export/pdf', [LogbookController::class, 'exportPdf'])->name('export.pdf');
    });

    // Evaluations
    Route::prefix('evaluations')->name('evaluations.')->middleware('permission:internship.evaluations.view-own')->group(function () {
        Route::get('/', [EvaluationController::class, 'index'])->name('index');
        Route::get('/{evaluation}', [EvaluationController::class, 'show'])->name('show');
        Route::get('/{evaluation}/download', [EvaluationController::class, 'download'])->name('download');
    });

    // Certificates
    Route::prefix('certificates')->name('certificates.')->middleware('permission:internship.certificates.view-own')->group(function () {
        Route::get('/', [CertificateController::class, 'index'])->name('index');
        Route::get('/{certificate}', [CertificateController::class, 'show'])->name('show');
        Route::get('/{certificate}/download', [CertificateController::class, 'download'])->middleware('permission:internship.certificates.download')->name('download');
    });
});
