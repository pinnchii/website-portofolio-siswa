<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\Proyek;
use App\Models\Siswa;
use App\Models\StatistikView;
use App\Models\Testimoni;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $statistik = [
            'siswa'     => Siswa::count(),
            'proyek'    => Proyek::count(),
            'pending'   => Proyek::where('status_proyek', 'pending')->count(),
            'komentar'  => Komentar::count(),
            'testimoni' => Testimoni::count(),
            'view'      => (int) Proyek::sum('jumlah_view'),
        ];

        $menunggu = Proyek::with(['siswa', 'kategori'])->where('status_proyek', 'pending')
            ->latest('tanggal_upload')->take(5)->get();

        $populer = Proyek::with('siswa')->disetujui()->orderByDesc('jumlah_view')->take(5)->get();

        $perKategori = Kategori::withCount('proyek')->orderByDesc('proyek_count')->get();

        // Kunjungan 7 hari terakhir
        $harian = StatistikView::selectRaw('DATE(tanggal_akses) as hari, COUNT(*) as total')
            ->where('tanggal_akses', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('hari')->pluck('total', 'hari');

        $grafik = collect(range(6, 0))->map(fn ($i) => [
            'label' => now()->subDays($i)->format('d/m'),
            'total' => (int) ($harian[now()->subDays($i)->toDateString()] ?? 0),
        ]);

        return view('admin.dashboard', compact('statistik', 'menunggu', 'populer', 'perKategori', 'grafik'));
    }
}
