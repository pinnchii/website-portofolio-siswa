
<?php

use App\Http\Controllers\Siswa\AuthController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\ProyekController;
use Illuminate\Support\Facades\Route;

// ===== BRANCH: SISWA =====
Route::prefix('siswa')->name('siswa.')->group(function () {

    // Pengunjung yang belum login
    Route::middleware('guest:siswa')->group(function () {

        Route::get('login', [AuthController::class, 'form'])
            ->name('login');

        Route::post('login', [AuthController::class, 'login'])
            ->middleware('throttle:10,1')
            ->name('login.proses');

        Route::get('register', [AuthController::class, 'registerForm'])
            ->name('register');

        Route::post('register', [AuthController::class, 'register'])
            ->middleware('throttle:5,1')
            ->name('register.proses');
    });

    // Siswa yang sudah login
    Route::middleware('auth:siswa')->group(function () {

        Route::post('logout', [AuthController::class, 'logout'])
            ->name('logout');

        Route::get('dashboard', DashboardController::class)
            ->name('dashboard');

        Route::resource('proyek', ProyekController::class)
            ->except('show')
            ->parameters(['proyek' => 'id']);

        Route::get('profil', [ProfilController::class, 'edit'])
            ->name('profil');

        Route::put('profil', [ProfilController::class, 'update'])
            ->name('profil.update');
    });
});