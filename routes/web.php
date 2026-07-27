<?php

use App\Http\Controllers\BahanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RekomendasiMenuController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman Welcome / Login redirect
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| Dashboard — Semua Role (redirect sesuai role)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

/*
|--------------------------------------------------------------------------
| 1. AREA ADMIN — Kelola User
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::prefix('users')->name('users.')->group(function () {
            Route::get('/',          [UserController::class, 'index'])->name('index');
            Route::post('/',         [UserController::class, 'store'])->name('store');
            Route::patch('/{user}',  [UserController::class, 'update'])->name('update');
            Route::delete('/{user}', [UserController::class, 'destroy'])->name('destroy');
            Route::patch('/{user}/reset-password', [UserController::class, 'resetPassword'])->name('resetPassword');
        });
    });

/*
|--------------------------------------------------------------------------
| 2. AREA PENGELOLA BAHAN — Kelola Bahan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Pengelola Bahan'])
    ->prefix('pengelola-bahan')
    ->name('pengelola-bahan.')
    ->group(function () {
        Route::prefix('bahans')->name('bahans.')->group(function () {
            Route::get('/',           [BahanController::class, 'index'])->name('index');
            Route::post('/',          [BahanController::class, 'store'])->name('store');
            Route::patch('/{bahan}',  [BahanController::class, 'update'])->name('update');
            Route::delete('/{bahan}', [BahanController::class, 'destroy'])->name('destroy');
        });
    });

/*
|--------------------------------------------------------------------------
| 3. AREA AHLI GIZI — Rekomendasi Menu (Kombinasi Bahan)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:ahli gizi'])
    ->prefix('ahli-gizi')
    ->name('ahli-gizi.')
    ->group(function () {
        Route::prefix('rekomendasi')->name('rekomendasi.')->group(function () {
            Route::get('/',                            [RekomendasiMenuController::class, 'index'])->name('index');
            Route::get('/create',                      [RekomendasiMenuController::class, 'create'])->name('create');
            Route::post('/',                           [RekomendasiMenuController::class, 'store'])->name('store');
            Route::get('/{rekomendasi}',               [RekomendasiMenuController::class, 'show'])->name('show');
        });
    });

/*
|--------------------------------------------------------------------------
| 4. AREA CDP — Verifikasi Awal + Riwayat
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:CDP'])
    ->prefix('cdp')
    ->name('cdp.')
    ->group(function () {
        // Verifikasi Rekomendasi (pending)
        Route::prefix('rekomendasi')->name('rekomendasi.')->group(function () {
            Route::get('/',                                        [RekomendasiMenuController::class, 'indexCdp'])->name('index');
            Route::get('/{rekomendasi}',                          [RekomendasiMenuController::class, 'show'])->name('show');
            Route::post('/{rekomendasi}/verifikasi',              [RekomendasiMenuController::class, 'verifikasiCdp'])->name('verifikasi');
        });

        // Riwayat verifikasi CDP
        Route::prefix('riwayat')->name('riwayat.')->group(function () {
            Route::get('/', [RekomendasiMenuController::class, 'riwayatCdp'])->name('index');
        });
    });

/*
|--------------------------------------------------------------------------
| 5. AREA KEPALA SPPG — Verifikasi Lanjutan
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:Kepala SPPG'])
    ->prefix('kepala-sppg')
    ->name('kepala-sppg.')
    ->group(function () {
        Route::prefix('rekomendasi')->name('rekomendasi.')->group(function () {
            Route::get('/',                                    [RekomendasiMenuController::class, 'indexSppg'])->name('index');
            Route::get('/{rekomendasi}',                      [RekomendasiMenuController::class, 'show'])->name('show');
            Route::post('/{rekomendasi}/verifikasi',          [RekomendasiMenuController::class, 'verifikasiSppg'])->name('verifikasi');
        });
    });

/*
|--------------------------------------------------------------------------
| Profile (User umum yang sudah login)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/profile/modal', [ProfileController::class, 'modalUpdate'])->name('profile.modal-update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
