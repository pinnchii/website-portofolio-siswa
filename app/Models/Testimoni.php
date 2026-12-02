<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimoni extends Model
{
    protected $table = 'tb_testimoni';
    protected $primaryKey = 'id_testimoni';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['tanggal' => 'datetime'];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa', 'id_siswa');
    }

    public function scopeTampil($q)
    {
        return $q->where('status', 'tampil');
    }
}
