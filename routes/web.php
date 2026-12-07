<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ComplaintController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FeedbackController;
use App\Http\Controllers\OfficerController;
use App\Http\Controllers\ScheduleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SIDASH (Sistem Informasi Sampah Desa)
|--------------------------------------------------------------------------
*/

// Halaman Beranda Publik & Jadwal Publik 16 RW
Route::get('/', [DashboardController::class, 'landing'])->name('landing');
Route::get('/jadwal', [ScheduleController::class, 'publicIndex'])->name('jadwal.public');

// Otentikasi (Tamu / Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Area Pengguna Terotentikasi
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    /*
    |--------------------------------------------------------------------------
    | Hak Akses Role: WARGA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:warga')->prefix('warga')->name('warga.')->group(function () {
        // Jadwal Pengambilan Sampah 11 RW
        Route::get('/schedules', [ScheduleController::class, 'index'])->name('schedules.index');

        // Form Pengaduan Sampah Belum Diambil & Riwayat Status
        Route::get('/complaints/create', [ComplaintController::class, 'create'])->name('complaints.create');
        Route::post('/complaints', [ComplaintController::class, 'store'])->name('complaints.store');
        Route::get('/complaints/history', [ComplaintController::class, 'myHistory'])->name('complaints.history');
        Route::get('/complaints/{complaint}', [ComplaintController::class, 'show'])->name('complaints.show');
        Route::post('/complaints/{complaint}/feedback', [ComplaintController::class, 'submitFeedback'])->name('complaints.feedback');

        // Kritik dan Saran
        Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
        Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
    });

    /*
    |--------------------------------------------------------------------------
    | Hak Akses Role: ADMIN PENGELOLA DESA
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [ComplaintController::class, 'adminIndex'])->name('dashboard');
        Route::get('/complaints', [ComplaintController::class, 'adminIndex'])->name('complaints.index');
        Route::get('/complaints/{complaint}', [ComplaintController::class, 'adminShow'])->name('complaints.show');

        // Tombol Proses Penugasan Petugas & Trigger WA / Email
        Route::post('/complaints/{complaint}/assign', [ComplaintController::class, 'assignOfficer'])->name('complaints.assign');

        // Jadwal & Kritik Saran Masuk
        Route::get('/schedules', [ScheduleController::class, 'adminIndex'])->name('schedules.index');
        Route::get('/feedbacks', [FeedbackController::class, 'adminIndex'])->name('feedbacks.index');

        // Manajemen Petugas Lapangan (Didaftarkan Khusus oleh Admin Desa)
        Route::get('/officers', [OfficerController::class, 'index'])->name('officers.index');
        Route::get('/officers/create', [OfficerController::class, 'create'])->name('officers.create');
        Route::post('/officers', [OfficerController::class, 'store'])->name('officers.store');
        Route::delete('/officers/{user}', [OfficerController::class, 'destroy'])->name('officers.destroy');
    });

    /*
    |--------------------------------------------------------------------------
    | Hak Akses Role: PETUGAS LAPANGAN / TUKANG SAMPAH
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:petugas')->prefix('petugas')->name('petugas.')->group(function () {
        Route::get('/dashboard', [ComplaintController::class, 'officerIndex'])->name('dashboard');
        Route::get('/tasks', [ComplaintController::class, 'officerIndex'])->name('tasks.index');
        Route::get('/tasks/{complaint}', [ComplaintController::class, 'officerShow'])->name('tasks.show');

        // Tombol Mulai Tangani (Menuju Lokasi) & Selesai + Upload Bukti Foto Bersih
        Route::post('/tasks/{complaint}/start', [ComplaintController::class, 'startTask'])->name('tasks.start');
        Route::post('/tasks/{complaint}/complete', [ComplaintController::class, 'completeTask'])->name('tasks.complete');
    });
});
