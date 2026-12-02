<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $saya = $request->user('siswa');
        $idProyek = $saya->proyek()->pluck('id_proyek');

        $statistik = [
            'proyek'   => $idProyek->count(),
            'view'     => (int) $saya->proyek()->sum('jumlah_view'),
            'komentar' => Komentar::tampil()->whereIn('id_proyek', $idProyek)->count(),
            'pending'  => $saya->proyek()->where('status_proyek', 'pending')->count(),
        ];

        $terbaru = $saya->proyek()->with('kategori')->latest('tanggal_upload')->take(5)->get();

        $komentar = Komentar::tampil()->whereIn('id_proyek', $idProyek)
            ->with(['proyek', 'siswa'])->latest('tanggal_komentar')->take(5)->get();

        return view('siswa.dashboard', compact('saya', 'statistik', 'terbaru', 'komentar'));
    }
}
