<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;

// ==================================================
// HALAMAN PUBLIK (BISA DIAKSES TANPA LOGIN)
// ==================================================

// Halaman utama
Route::get('/catalog', [ReportController::class, 'index'])
    ->name('home');

// Detail laporan
Route::get('/reports/{id}', [ReportController::class, 'show'])
    ->whereNumber('id')
    ->name('reports.show');


// ==================================================
// HALAMAN PENGUNJUNG (BELUM LOGIN)
// ==================================================

Route::middleware('guest')->group(function () {

    // Halaman registrasi
    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    // Proses registrasi
    Route::post('/register', [AuthController::class, 'register']);

    // Halaman login
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'login']);
});


// ==================================================
// HALAMAN PENGGUNA YANG SUDAH LOGIN
// ==================================================

Route::middleware('auth')->group(function () {

    // Dashboard pengguna
    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    // Melihat laporan milik sendiri
    Route::get('/my-reports', [ReportController::class, 'myReports'])
        ->name('reports.my');

    // Formulir membuat laporan
    Route::get('/reports/create', [ReportController::class, 'create'])
        ->name('reports.create');

    // Menyimpan laporan
    Route::post('/reports', [ReportController::class, 'store'])
        ->name('reports.store');

    // Formulir mengajukan klaim
    Route::get('/reports/{report_id}/claim', [ClaimController::class, 'create'])
        ->name('claims.create');

    // Menyimpan klaim
    Route::post('/reports/{report_id}/claim', [ClaimController::class, 'store'])
        ->name('claims.store');

    // Riwayat aktivitas pengguna
    Route::get('/history', [HistoryController::class, 'index'])
        ->name('history.index');

    // Melihat profil pengguna
    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    // Formulir edit profil pengguna
    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    // Menyimpan perubahan profil pengguna
    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');


    // ==================================================
    // HALAMAN KHUSUS ADMIN
    // ==================================================

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {

        // Dashboard admin
        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        // Melihat profil admin
        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile.show');

        // Formulir edit profil admin
        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        // Menyimpan perubahan profil admin
        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        // Pencarian data admin
        Route::get('/search', [AdminController::class, 'search'])
            ->name('search');

        // Mengelola laporan
        Route::get('/reports', [AdminController::class, 'reports'])
            ->name('reports');

        // Menyetujui laporan
        Route::post('/reports/{id}/approve', [AdminController::class, 'approveReport'])
            ->name('reports.approve');

        // Menolak laporan
        Route::post('/reports/{id}/reject', [AdminController::class, 'rejectReport'])
            ->name('reports.reject');

        // Mengelola klaim
        Route::get('/claims', [AdminController::class, 'claims'])
            ->name('claims');

        // Menyetujui klaim
        Route::post('/claims/{id}/approve', [AdminController::class, 'approveClaim'])
            ->name('claims.approve');

        // Menolak klaim
        Route::post('/claims/{id}/reject', [AdminController::class, 'rejectClaim'])
            ->name('claims.reject');

        // Mengelola pengguna
        Route::get('/users', [AdminController::class, 'users'])
            ->name('users');

        // Formulir edit pengguna
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])
            ->name('users.edit');

        // Menyimpan perubahan data pengguna
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])
            ->name('users.update');

        // Menghapus pengguna
        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])
            ->name('users.delete');
    });
});
