<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $table = 'tb_admin';
    protected $primaryKey = 'id_admin';
    protected $guarded = [];
    protected $hidden = ['password'];
    protected $casts = ['password' => 'hashed'];

    // Tabel tidak punya kolom remember_token
    public function getRememberTokenName()
    {
        return '';
    }
}
