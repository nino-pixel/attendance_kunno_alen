<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Student routes
    Route::prefix('students')->group(function () {
        Route::get('/bulk-upload', [StudentController::class, 'bulkUpload'])->name('students.bulkUpload');
        Route::get('/download-template', [StudentController::class, 'downloadTemplate'])->name('students.downloadTemplate');
        Route::post('/bulk-store', [StudentController::class, 'bulkStore'])->name('students.bulkStore');
        Route::get('/download-bulk', [StudentController::class, 'downloadBulk'])->name('students.download-bulk');
        Route::get('/{student}/download-qr', [StudentController::class, 'downloadQR'])->name('students.download-qr');
        Route::get('/{student}/attendance', [StudentController::class, 'attendance'])->name('students.attendance');
        Route::get('/{student}/download-attendance', [StudentController::class, 'downloadAttendance'])->name('students.download-attendance');
        Route::post('/confirm-duplicate', [StudentController::class, 'confirmDuplicateName'])->name('students.confirmDuplicateName');
    });
    Route::resource('students', StudentController::class);

    // Schedule routes
    Route::prefix('schedules')->group(function () {
        Route::get('/', [ScheduleController::class, 'index'])->name('schedules.index');
        Route::get('/create', [ScheduleController::class, 'create'])->name('schedules.create');
        Route::post('/', [ScheduleController::class, 'store'])->name('schedules.store');
        Route::get('/{schedule}/edit', [ScheduleController::class, 'edit'])->name('schedules.edit');
        Route::get('/{schedule}/data', [ScheduleController::class, 'getData'])->name('schedules.data');
        Route::put('/{schedule}', [ScheduleController::class, 'update'])->name('schedules.update');
        Route::delete('/{schedule}', [ScheduleController::class, 'destroy'])->name('schedules.destroy');
        Route::post('/bulk-status', [ScheduleController::class, 'bulkStatus'])->name('schedules.bulk-status');
        Route::post('/bulk-delete', [ScheduleController::class, 'bulkDelete'])->name('schedules.bulk-delete');
    });

    // Attendance routes
    Route::prefix('attendance')->group(function () {
        Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::get('/scan', [AttendanceController::class, 'scanInputPage'])->name('attendance.scan');
        Route::post('/scan', [AttendanceController::class, 'scanInput'])->name('attendance.scanInput');
        Route::get('/create', [AttendanceController::class, 'create'])->name('attendance.create');
        Route::post('/', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('/{attendance}', [AttendanceController::class, 'show'])->name('attendance.show');
        Route::get('/{attendance}/edit', [AttendanceController::class, 'edit'])->name('attendance.edit');
        Route::put('/{attendance}', [AttendanceController::class, 'update'])->name('attendance.update');
        Route::delete('/{attendance}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
        Route::get('/download/report', [AttendanceController::class, 'downloadReport'])->name('attendance.downloadReport');
        Route::get('/download/excel', [AttendanceController::class, 'downloadExcel'])->name('attendance.downloadExcel');
    });

    // Dashboard routes
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/scan-attendance', [AttendanceController::class, 'scanInputPage'])->name('dashboard.scan-attendance');
    Route::post('/dashboard/scan-attendance', [AttendanceController::class, 'scanInput'])->name('attendance.scanInput');
});

require __DIR__.'/auth.php';
