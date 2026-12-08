<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\KomentarController;
use App\Http\Controllers\Admin\PencarianController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\ProyekController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TeknologiController;
use App\Http\Controllers\Admin\TestimoniController;
use Illuminate\Support\Facades\Route;

// ===== BRANCH: admin =====
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AuthController::class, 'form'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::get('cari', PencarianController::class)->name('cari');
        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
        Route::put('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        Route::resource('siswa', SiswaController::class)->except('show')->parameters(['siswa' => 'id']);

        Route::get('proyek', [ProyekController::class, 'index'])->name('proyek.index');
        Route::get('proyek/{id}', [ProyekController::class, 'show'])->name('proyek.show');
        Route::post('proyek/{id}/verifikasi', [ProyekController::class, 'verifikasi'])->name('proyek.verifikasi');
        Route::delete('proyek/{id}', [ProyekController::class, 'destroy'])->name('proyek.destroy');

        Route::resource('kategori', KategoriController::class)
            ->only(['index', 'show', 'store', 'update', 'destroy'])->parameters(['kategori' => 'id']);
        Route::resource('teknologi', TeknologiController::class)
            ->only(['index', 'store', 'update', 'destroy'])->parameters(['teknologi' => 'id']);

        Route::get('komentar', [KomentarController::class, 'index'])->name('komentar.index');
        Route::patch('komentar/{id}', [KomentarController::class, 'toggle'])->name('komentar.toggle');
        Route::delete('komentar/{id}', [KomentarController::class, 'destroy'])->name('komentar.destroy');

        Route::get('testimoni', [TestimoniController::class, 'index'])->name('testimoni.index');
        Route::patch('testimoni/{id}', [TestimoniController::class, 'toggle'])->name('testimoni.toggle');
        Route::delete('testimoni/{id}', [TestimoniController::class, 'destroy'])->name('testimoni.destroy');
    });
});