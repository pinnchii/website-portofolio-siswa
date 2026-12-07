<?php

namespace App\Models;

use App\Support\Upload;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Siswa extends Authenticatable
{
    protected $table = 'tb_siswa';
    protected $primaryKey = 'id_siswa';
    protected $guarded = [];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];

    public function getRememberTokenName()
    {
        return '';
    }

    public function proyek()
    {
        return $this->hasMany(Proyek::class, 'id_siswa', 'id_siswa');
    }

    public function testimoni()
    {
        return $this->hasMany(Testimoni::class, 'id_siswa', 'id_siswa');
    }

    public function getFotoUrlAttribute(): ?string
    {
        return Upload::url($this->foto_profil, 'siswa');
    }

    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim($this->nama_lengkap));

        return strtoupper(mb_substr($kata[0] ?? '', 0, 1) . mb_substr($kata[1] ?? '', 0, 1));
    }

    public function favorit()
    {
        return $this->hasMany(Favorit::class, 'id_siswa', 'id_siswa');
    }
}
