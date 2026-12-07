@echo off
REM Jalankan dari folder root proyek (website-portofolio-siswa). Menghapus file cadangan & file yang sudah tidak dipakai.
del /q "public\css\admin.css.bak" "public\css\admin.css.bak2" 2>nul
del /q "resources\views\admin\dashboard.blade.php.bak" "resources\views\admin\komentar.blade.php.bak" "resources\views\admin\testimoni.blade.php.bak" "resources\views\admin\proyek\index.blade.php.bak" 2>nul
del /q "resources\views\admin\layouts\panel.blade.php" 2>nul
del /q "public\css\panel.css" 2>nul
del /q "resources\views\pengunjung\partials\kartu-proyek.blade.php" 2>nul
echo Selesai. Jalankan: php artisan view:clear
pause
