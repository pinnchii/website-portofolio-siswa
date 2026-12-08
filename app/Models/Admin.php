<?php

namespace App\Models;

use App\Support\Upload;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'tb_admin';

    protected $primaryKey = 'id_admin';

    public $timestamps = false;

    protected $guarded = [];

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'password' => 'hashed',
    ];

    public function getAuthPasswordName()
    {
        return 'password';
    }

    public function getRememberTokenName()
    {
        return '';
    }

    public function getFotoUrlAttribute(): ?string
    {
        return Upload::url($this->foto, 'admin');
    }

    public function getInisialAttribute(): string
    {
        $kata = preg_split('/\s+/', trim((string) $this->nama_lengkap));

        return strtoupper(mb_substr($kata[0] ?? 'A', 0, 1) . mb_substr($kata[1] ?? '', 0, 1));
    }

    public function getPeranLabelAttribute(): string
    {
        return $this->role === 'superadmin' ? 'Super Admin' : 'Admin';
    }
}
