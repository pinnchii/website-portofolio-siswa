<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ROUTE UTAMA  (milik branch main - jangan diubah)
|--------------------------------------------------------------------------
| Setiap role punya file route sendiri di branch masing-masing:
|   routes/pengunjung.php  -> branch pengunjung
|   routes/siswa.php       -> branch siswa
|   routes/admin.php       -> branch admin
| File yang belum ada otomatis dilewati, jadi tidak ada konflik antar branch.
*/
foreach (['pengunjung', 'siswa', 'admin'] as $peran) {
    $file = __DIR__."/{$peran}.php";
    if (file_exists($file)) {
        require $file;
    }
}

if (! file_exists(__DIR__.'/pengunjung.php')) {
    Route::get('/', fn () => 'websiteportokarya_5 - backend inti aktif. Merge branch pengunjung untuk halaman publik.');
}
