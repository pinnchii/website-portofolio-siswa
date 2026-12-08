<?php

use App\Http\Controllers\Siswa\AuthController;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\EksplorasiController;
use App\Http\Controllers\Siswa\ProfilController;
use App\Http\Controllers\Siswa\ProyekController;
use App\Http\Controllers\Siswa\FavoritController;
use App\Http\Controllers\Siswa\ProyekKomentarController;
use App\Http\Controllers\Siswa\PengaturanController;
use Illuminate\Support\Facades\Route;

// ===== BRANCH: siswa =====
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::middleware('guest:siswa')->group(function () {
        Route::get('login', [AuthController::class, 'form'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->middleware('throttle:10,1')->name('login.proses');

        // Registrasi siswa dari branch Aura tetap dipertahankan.
        Route::get('register', [AuthController::class, 'registerForm'])->name('register');
        Route::post('register', [AuthController::class, 'register'])
            ->middleware('throttle:5,1')
            ->name('register.proses');
    });

    Route::middleware('auth:siswa')->group(function () {
        Route::post('logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('dashboard', DashboardController::class)->name('dashboard');
        Route::get('eksplorasi', [EksplorasiController::class, 'index'])
            ->name('eksplorasi');

        Route::get('eksplorasi/{id}', [EksplorasiController::class, 'show'])
            ->whereNumber('id')
            ->name('eksplorasi.detail');

        Route::get('proyek/{id}', [ProyekController::class, 'show'])
            ->whereNumber('id')
            ->name('proyek.show');

        Route::post('proyek/{id}/komentar', [ProyekKomentarController::class, 'store'])
            ->whereNumber('id')
            ->name('proyek.komentar.store');

        Route::post('eksplorasi/{id}/komentar', [ProyekKomentarController::class, 'storeEksplorasi'])
            ->whereNumber('id')
            ->name('eksplorasi.komentar.store');

        Route::resource('proyek', ProyekController::class)
            ->except('show')->parameters(['proyek' => 'id']);

        Route::get('favorit', [FavoritController::class, 'index'])
            ->name('favorit.index');

        // Detail karya dari halaman favorit
        Route::get('favorit/{id}', [FavoritController::class, 'show'])
            ->whereNumber('id')
            ->name('favorit.detail');

        Route::post('favorit/{id}/komentar', [ProyekKomentarController::class, 'storeFavorit'])
            ->whereNumber('id')
            ->name('favorit.komentar.store');

        Route::post('favorit/{id}', [FavoritController::class, 'store'])
            ->whereNumber('id')
            ->name('favorit.store');

        Route::delete('favorit/{id}', [FavoritController::class, 'destroy'])
            ->whereNumber('id')
            ->name('favorit.destroy');

        // Profil Saya
        Route::get('profil', [ProfilController::class, 'show'])->name('profil');

        // Edit Profil Saya
        Route::get('profil/edit', [ProfilController::class, 'edit'])->name('profil.edit');

        // Proses update profil
        Route::put('profil', [ProfilController::class, 'update'])->name('profil.update');

        // Pengaturan Siswa
        Route::get('pengaturan', [PengaturanController::class, 'index'])
            ->name('pengaturan');

        // Proses perubahan password
        Route::put('pengaturan/password', [PengaturanController::class, 'updatePassword'])
            ->name('pengaturan.password.update');

        // Proses penyimpanan preferensi notifikasi
        Route::put('pengaturan/notifikasi', [PengaturanController::class, 'updateNotifikasi'])
            ->name('pengaturan.notifikasi.update');

        // Pengajuan penghapusan akun
        Route::post('pengaturan/hapus-akun', [PengaturanController::class, 'ajukanHapusAkun'])
            ->name('pengaturan.hapus-akun');
    });
});
