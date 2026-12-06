<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\Siswa;

class DashboardController extends Controller
{
    public function __invoke()
    {
        // STATISTIK UTAMA
        $statistik = [
            'pengguna' => Siswa::count(),
            'proyek' => Proyek::count(),
            'pending' => Proyek::where(
                'status_proyek',
                'pending'
            )->count(),
            'diproses' => Proyek::whereIn(
                'status_proyek',
                ['disetujui', 'ditolak']
            )->count(),
        ];

        // AKTIVITAS KARYA 12 BULAN
        $mulai = now()->copy()
            ->subMonths(11)
            ->startOfMonth();

        $sampai = now()->copy()->endOfMonth();

        $unggahanPerBulan = Proyek::query()
            ->selectRaw(
                "DATE_FORMAT(tanggal_upload, '%Y-%m') as bulan"
            )
            ->selectRaw('COUNT(*) as total')
            ->whereBetween('tanggal_upload', [
                $mulai,
                $sampai
            ])
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $aktivitas = collect(range(11, 0))
            ->map(function ($jarak) use ($unggahanPerBulan) {
                $tanggal = now()->copy()->subMonths($jarak);

                $key = $tanggal->format('Y-m');

                return [
                    'label' => $tanggal->translatedFormat('M'),
                    'total' => (int) (
                        $unggahanPerBulan[$key] ?? 0
                    ),
                ];
            })
            ->values();

        // KATEGORI KARYA
        $perKategori = Kategori::withCount('proyek')
            ->orderByDesc('proyek_count')
            ->take(5)
            ->get();

        // KARYA TERBARU
        $karyaTerbaru = Proyek::with([
            'siswa',
            'kategori'
        ])
            ->latest('tanggal_upload')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact(
            'statistik',
            'aktivitas',
            'perKategori',
            'karyaTerbaru'
        ));
    }
}
