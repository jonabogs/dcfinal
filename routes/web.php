<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ShiftController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Landing Page
Route::get('/', fn() => inertia('Welcome'))->name('home');

// Authenticated routes
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Report routes
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/export/pdf', [ReportController::class, 'exportPdf'])->name('reports.export.pdf');
    Route::get('/reports/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');
    Route::get('/reports/api/data', [ReportController::class, 'apiData'])->name('reports.api.data');

    // Admin-only routes
    Route::middleware('role:admin')->group(function () {
        Route::get('/staff-management', [StaffManagementController::class, 'index'])->name('staff.management');
        Route::post('/staff-management', [StaffManagementController::class, 'store'])->name('staff.management.store');
        Route::put('/staff-management/{employee}', [StaffManagementController::class, 'update'])->name('staff.management.update');
        Route::delete('/staff-management/{employee}', [StaffManagementController::class, 'destroy'])->name('staff.management.destroy');
        Route::get('/staff-management/stats', [StaffManagementController::class, 'getStats'])->name('staff.management.stats');
        
        Route::resource('employees', EmployeeController::class);
        Route::resource('shifts', ShiftController::class);
        Route::resource('schedules', ScheduleController::class);
    });

    // Staff can view schedules (read-only)
    Route::middleware('role:staff')->group(function () {
        Route::get('/my-schedules', [ScheduleController::class, 'index'])->name('my-schedules');
    });
});

require __DIR__ . '/auth.php';
