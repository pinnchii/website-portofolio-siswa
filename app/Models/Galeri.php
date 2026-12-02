<?php

namespace App\Models;

use App\Support\Upload;
use Illuminate\Database\Eloquent\Model;

class Galeri extends Model
{
    protected $table = 'tb_galeri';
    protected $primaryKey = 'id_galeri';
    protected $guarded = [];
    public const UPDATED_AT = null;

    public function getUrlAttribute(): string
    {
        return Upload::url($this->nama_file, 'galeri') ?? asset('img/placeholder.svg');
    }
}
