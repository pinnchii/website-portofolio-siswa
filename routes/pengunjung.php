<?php

use App\Http\Controllers\Pengunjung\ApresiasiController;
use App\Http\Controllers\Pengunjung\GaleriController;
use App\Http\Controllers\Pengunjung\HomeController;
use App\Http\Controllers\Pengunjung\ProfilController;
use Illuminate\Support\Facades\Route;

// ===== BRANCH: pengunjung =====
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/karya', [GaleriController::class, 'index'])->name('galeri.index');
Route::get('/karya/{proyek}', [GaleriController::class, 'show'])->name('proyek.show');
Route::post('/karya/{proyek}/komentar', [ApresiasiController::class, 'komentar'])
    ->middleware('throttle:5,1')->name('komentar.store');

Route::get('/siswa-rpl', [ProfilController::class, 'index'])->name('profil.index');
Route::get('/siswa-rpl/{siswa}', [ProfilController::class, 'show'])->name('profil.show');

Route::post('/testimoni', [ApresiasiController::class, 'testimoni'])
    ->middleware('throttle:3,1')->name('testimoni.store');
