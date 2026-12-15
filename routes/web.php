<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ConfirmationController;

// server utama akan diarah ke page login
Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->role === 'admin'
            ? redirect()->route('admin.dashboard')
            : redirect()->route('dashboard');
    }

    return redirect()->route('login');
})->name('root');

// ==================================================
// HALAMAN PUBLIK
// ==================================================

Route::get('/catalog', [ReportController::class, 'index'])
    ->name('home');

Route::get('/reports/{id}', [ReportController::class, 'show'])
    ->whereNumber('id')
    ->name('reports.show');

// ==================================================
// HALAMAN PENGUNJUNG
// ==================================================

Route::middleware('guest')->group(function () {

    Route::get('/register', function () {
        return view('auth.register');
    })->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// ==================================================
// LOGOUT (ADMIN DAN USER)
// ==================================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==================================================
// HALAMAN KHUSUS USER
// ==================================================

Route::middleware(['auth', 'role:user'])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard.index');
    })->name('dashboard');

    Route::get('/my-reports', [ReportController::class, 'myReports'])
        ->name('reports.my');

    Route::get('/reports/create', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/reports', [ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/reports/{report_id}/claim', [ClaimController::class, 'create'])
        ->name('claims.create');

    Route::post('/reports/{report_id}/claim', [ClaimController::class, 'store'])
        ->name('claims.store');

    Route::get('/history', [HistoryController::class, 'index'])
        ->name('history.index');

    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('profile.show');

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::get('/reports/{report_id}/confirmation', [ConfirmationController::class, 'create'])
        ->name('confirmations.create');

    Route::post('/reports/{report_id}/confirmation', [ConfirmationController::class, 'store'])
        ->name('confirmations.store');
});

// ==================================================
// HALAMAN KHUSUS ADMIN
// ==================================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [AdminController::class, 'index'])
            ->name('dashboard');

        Route::get('/profile', [ProfileController::class, 'show'])
            ->name('profile.show');

        Route::get('/profile/edit', [ProfileController::class, 'edit'])
            ->name('profile.edit');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

        Route::get('/search', [AdminController::class, 'search'])
            ->name('search');

        Route::get('/reports', [AdminController::class, 'reports'])
            ->name('reports');

        Route::get('/reports/create', [AdminController::class, 'createReport'])->name('reports.create');

        Route::post('/reports', [AdminController::class, 'storeReport'])->name('reports.store');

        Route::post('/reports/{id}/approve', [AdminController::class, 'approveReport'])
            ->name('reports.approve');

        Route::post('/reports/{id}/reject', [AdminController::class, 'rejectReport'])
            ->name('reports.reject');

        Route::get('/claims', [AdminController::class, 'claims'])
            ->name('claims');

        Route::get('/confirmations', [AdminController::class, 'confirmations'])
            ->name('confirmations');

        // VERIFIKASI KONFIRMASI
        Route::patch('/confirmations/{id}/approve', [AdminController::class, 'approveConfirmation'])
            ->name('confirmations.approve');

        Route::patch('/confirmations/{id}/reject', [AdminController::class, 'rejectConfirmation'])
            ->name('confirmations.reject');

        Route::post('/claims/{id}/approve', [AdminController::class, 'approveClaim'])
            ->name('claims.approve');

        Route::post('/claims/{id}/reject', [AdminController::class, 'rejectClaim'])
            ->name('claims.reject');

        Route::get('/users', [AdminController::class, 'users'])
            ->name('users');

        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])
            ->name('users.edit');

        Route::put('/users/{id}', [AdminController::class, 'updateUser'])
            ->name('users.update');

        Route::delete('/users/{id}', [AdminController::class, 'deleteUser'])
            ->name('users.delete');

    });
