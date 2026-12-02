<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * Helper upload sederhana. File disimpan di public/uploads/{folder}
 * sehingga tidak perlu `php artisan storage:link`.
 */
class Upload
{
    public static function simpan(UploadedFile $file, string $folder): string
    {
        $nama = Str::uuid().'.'.($file->extension() ?: 'jpg');
        $file->move(public_path("uploads/{$folder}"), $nama);

        return $nama;
    }

    public static function hapus(?string $nama, string $folder): void
    {
        if ($nama && is_file($path = public_path("uploads/{$folder}/{$nama}"))) {
            @unlink($path);
        }
    }

    public static function url(?string $nama, string $folder): ?string
    {
        return ($nama && is_file(public_path("uploads/{$folder}/{$nama}")))
            ? asset("uploads/{$folder}/{$nama}")
            : null;
    }
}
