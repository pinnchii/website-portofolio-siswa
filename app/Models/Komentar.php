<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Komentar extends Model
{
    protected $table = 'tb_komentar';
    protected $primaryKey = 'id_komentar';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['tanggal_komentar' => 'datetime'];

    public function proyek()
    {
        return $this->belongsTo(Proyek::class, 'id_proyek', 'id_proyek');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function scopeTampil($q)
    {
        return $q->where('status', 'tampil');
    }

    // Nama penulis: siswa (jika login) atau pengunjung umum
    public function getPenulisAttribute(): string
    {
        return $this->siswa?->nama_lengkap ?? $this->nama_pengunjung ?? 'Pengunjung';
    }

    // Komentar yang ditulis admin dari halaman detail karya
    public function getDariAdminAttribute(): bool
    {
        return $this->email_pengunjung === 'admin@internal';
    }
}
