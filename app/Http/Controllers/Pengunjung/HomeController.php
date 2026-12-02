<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\Siswa;
use App\Models\Testimoni;

class HomeController extends Controller
{
    public function index()
    {
        $terbaru = Proyek::with(['siswa', 'kategori', 'teknologi'])
            ->disetujui()->latest('tanggal_upload')->take(6)->get();

        $statistik = [
            'karya'    => Proyek::disetujui()->count(),
            'siswa'    => Siswa::where('status_akun', 'aktif')->count(),
            'kategori' => Kategori::count(),
            'dilihat'  => (int) Proyek::disetujui()->sum('jumlah_view'),
        ];

        $kategori = Kategori::withCount(['proyek' => fn ($q) => $q->disetujui()])
            ->orderBy('nama_kategori')->get();

        $testimoni = Testimoni::tampil()->latest('tanggal')->take(3)->get();

        return view('pengunjung.home', compact('terbaru', 'statistik', 'kategori', 'testimoni'));
    }
}
