<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreferensiNotifikasi extends Model
{
    protected $table = 'tb_preferensi_notifikasi';

    protected $primaryKey = 'id_preferensi';

    protected $fillable = [
        'id_siswa',
        'komentar_karya',
        'apresiasi_karya',
        'status_publikasi',
        'informasi_revisi',
    ];

    protected $casts = [
        'komentar_karya' => 'boolean',
        'apresiasi_karya' => 'boolean',
        'status_publikasi' => 'boolean',
        'informasi_revisi' => 'boolean',
    ];

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(
            Siswa::class,
            'id_siswa',
            'id_siswa'
        );
    }
}