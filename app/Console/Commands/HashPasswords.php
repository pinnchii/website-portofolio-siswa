<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Data contoh di SQL menyimpan password siswa sebagai teks biasa ("siswa123")
 * dan hash admin yang tidak valid. Jalankan sekali setelah import SQL:
 *   php artisan portofolio:hash-passwords
 * Hasil: semua siswa -> bcrypt dari password lama, admin -> "admin123".
 */
class HashPasswords extends Command
{
    protected $signature = 'portofolio:hash-passwords';
    protected $description = 'Enkripsi password contoh (siswa & admin) dari file SQL agar bisa dipakai login';

    public function handle(): int
    {
        $valid = fn (string $h) => strlen($h) === 60 && str_starts_with($h, '$2y$');

        foreach (DB::table('tb_siswa')->get() as $s) {
            if (! $valid($s->password)) {
                DB::table('tb_siswa')->where('id_siswa', $s->id_siswa)
                    ->update(['password' => Hash::make($s->password)]);
                $this->line("siswa #{$s->id_siswa} {$s->email}: di-hash");
            }
        }

        foreach (DB::table('tb_admin')->get() as $a) {
            if (! $valid($a->password)) {
                DB::table('tb_admin')->where('id_admin', $a->id_admin)
                    ->update(['password' => Hash::make('admin123')]);
                $this->line("admin #{$a->id_admin} {$a->username}: password di-reset ke admin123");
            }
        }

        $this->info('Selesai. Login siswa: email + siswa123 | Login admin: admin + admin123');

        return self::SUCCESS;
    }
}
