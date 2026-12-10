<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PersonController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\Auth\LoginController;

// Halaman utama: login jika belum masuk
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }

    return redirect()->route('login');
});

// Login dan Logout
Route::get('/login', [LoginController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [LoginController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [LoginController::class, 'logout'])
    ->name('logout');

// Halaman aplikasi hanya bisa dibuka setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Data Mahasiswa dan Pegawai
    Route::resource('people', PersonController::class);

    // Data Presensi
    Route::get('/attendances', [AttendanceController::class, 'index'])
        ->name('attendances.index');

    Route::get('/attendances/create', [AttendanceController::class, 'create'])
        ->name('attendances.create');

    Route::post('/attendances', [AttendanceController::class, 'store'])
        ->name('attendances.store');

    // Jadwal
    Route::resource('schedules', ScheduleController::class);

    Route::get('/schedules/{id}/qr', [ScheduleController::class, 'showQr'])
        ->name('schedules.qr');

    // Izin dan Sakit
    Route::resource('leave-requests', LeaveRequestController::class);

    // Rekap Presensi
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');
});