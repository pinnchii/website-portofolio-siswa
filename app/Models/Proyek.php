<?php

namespace App\Models;

use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;

class Proyek extends Model
{
    protected $table = 'tb_proyek';
    protected $primaryKey = 'id_proyek';
    protected $guarded = [];
    protected $casts = ['tanggal_upload' => 'datetime', 'jumlah_view' => 'integer'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function verifikator()
    {
        return $this->belongsTo(Admin::class, 'id_admin_verifikator', 'id_admin');
    }

    public function galeri()
    {
        return $this->hasMany(Galeri::class, 'id_proyek', 'id_proyek')->orderBy('urutan');
    }

    public function teknologi()
    {
        return $this->belongsToMany(Teknologi::class, 'tb_proyek_teknologi', 'id_proyek', 'id_teknologi');
    }

    public function komentar()
    {
        return $this->hasMany(Komentar::class, 'id_proyek', 'id_proyek');
    }

    public function statistik()
    {
        return $this->hasMany(StatistikView::class, 'id_proyek', 'id_proyek');
    }

    public function scopeDisetujui($q)
    {
        return $q->where('status_proyek', 'disetujui');
    }

    public function getThumbnailUrlAttribute(): string
    {
        return Upload::url($this->thumbnail, 'proyek') ?? asset('img/placeholder.svg');
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'id_proyek', 'id_proyek');
    }
}
