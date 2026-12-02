<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StatistikView extends Model
{
    protected $table = 'tb_statistik_view';
    protected $primaryKey = 'id_log';
    protected $guarded = [];
    public $timestamps = false;
    protected $casts = ['tanggal_akses' => 'datetime'];
}
