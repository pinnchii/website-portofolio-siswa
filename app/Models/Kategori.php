<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'tb_kategori';
    protected $primaryKey = 'id_kategori';
    protected $guarded = [];
    public const UPDATED_AT = null;

    public function proyek()
    {
        return $this->hasMany(Proyek::class, 'id_kategori', 'id_kategori');
    }
}
