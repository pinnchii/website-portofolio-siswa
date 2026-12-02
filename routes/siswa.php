<?php

use App\Http\Controllers\Siswa\AuthController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\ProyekController;
use Illuminate\Support\Facades\Route;

// ===== BRANCH: siswa =====
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::middleware('guest:siswa')->group(function () {
        Route::get('login', [AuthController::class, 'form'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');
    });

    Route::middleware('auth:siswa')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', DashboardController::class)->name('dashboard');

        Route::resource('proyek', ProyekController::class)
            ->except('show')->parameters(['proyek' => 'id']);

        Route::get('profil', [ProfilController::class, 'edit'])->name('profil');
        Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');
    });
});
