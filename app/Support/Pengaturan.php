<?php

namespace App\Support;

/**
 * Pengaturan platform (toggle di halaman Pengaturan admin).
 * Disimpan di storage/app/pengaturan.json sehingga tidak perlu mengubah database.
 */
class Pengaturan
{
    public const BAWAAN = [
        'moderasi_karya'    => true,  // karya siswa ditinjau admin sebelum tampil
        'moderasi_komentar' => true,  // komentar & testimoni ditinjau admin sebelum tampil
        'izinkan_komentar'  => true,  // pengunjung boleh mengirim komentar
        'notif_karya_baru'  => true,  // lonceng admin menampilkan karya baru
    ];

    private static ?array $cache = null;

    private static function berkas(): string
    {
        return storage_path('app/pengaturan.json');
    }

    public static function semua(): array
    {
        if (self::$cache !== null) {
            return self::$cache;
        }

        $data = [];
        if (is_file(self::berkas())) {
            $json = json_decode((string) @file_get_contents(self::berkas()), true);
            $data = is_array($json) ? $json : [];
        }

        return self::$cache = array_merge(self::BAWAAN, array_intersect_key($data, self::BAWAAN));
    }

    public static function aktif(string $kunci): bool
    {
        return (bool) (self::semua()[$kunci] ?? false);
    }

    public static function simpan(array $nilai): void
    {
        $baru = [];
        foreach (array_keys(self::BAWAAN) as $kunci) {
            $baru[$kunci] = (bool) ($nilai[$kunci] ?? false);
        }

        if (! is_dir(dirname(self::berkas()))) {
            @mkdir(dirname(self::berkas()), 0775, true);
        }
        file_put_contents(self::berkas(), json_encode($baru, JSON_PRETTY_PRINT), LOCK_EX);
        self::$cache = $baru;
    }
}
