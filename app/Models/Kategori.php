<?php

namespace App\Models;

use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Kategori extends Model
{
    protected $table = 'tb_kategori';
    protected $primaryKey = 'id_kategori';
    protected $guarded = [];
    public $timestamps = false;

    /** Warna tema bawaan (dipilih berdasarkan nama bila kolom `warna` belum ada/kosong). */
    public const PALET = ['#ec4899', '#8b5cf6', '#38bdf8', '#10b981', '#f59e0b', '#f43f5e'];

    public function proyek()
    {
        return $this->hasMany(Proyek::class, 'id_kategori', 'id_kategori');
    }

    /**
     * URL gambar kategori. Urutan pencarian:
     * 1) gambar yang diunggah lewat form admin (public/uploads/kategori/{icon})
     * 2) file manual di public/img/kategori/{slug-nama}.png|webp|jpg|jpeg|svg
     */
    public function getGambarUrlAttribute(): ?string
    {
        if ($url = Upload::url($this->icon, 'kategori')) {
            return $url;
        }

        $slug = Str::slug($this->nama_kategori);
        foreach (['png', 'webp', 'jpg', 'jpeg', 'svg'] as $ext) {
            if (is_file(public_path("img/kategori/{$slug}.{$ext}"))) {
                return asset("img/kategori/{$slug}.{$ext}");
            }
        }

        return null;
    }

    public function getWarnaTemaAttribute(): string
    {
        $warna = $this->attributes['warna'] ?? null;
        if ($warna && preg_match('/^#[0-9a-fA-F]{6}$/', $warna)) {
            return $warna;
        }

        return self::PALET[crc32($this->nama_kategori) % count(self::PALET)];
    }
}
