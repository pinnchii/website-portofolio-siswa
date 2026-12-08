<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\Siswa;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        // ===== STATISTIK UTAMA =====
        $statistik = [
            'pengguna' => Siswa::count(),
            'proyek'   => Proyek::count(),
            'pending'  => Proyek::where('status_proyek', 'pending')->count(),
            'diproses' => Proyek::whereIn('status_proyek', ['disetujui', 'ditolak'])->count(),
        ];

        // ===== AKTIVITAS KARYA 12 BULAN =====
        $mulai  = now()->copy()->subMonths(11)->startOfMonth();
        $sampai = now()->copy()->endOfMonth();

        $unggahanPerBulan = Proyek::query()
            ->selectRaw("DATE_FORMAT(tanggal_upload, '%Y-%m') as bulan")
            ->selectRaw('COUNT(*) as total')
            ->whereBetween('tanggal_upload', [$mulai, $sampai])
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $aktivitas = collect(range(11, 0))->map(function ($jarak) use ($unggahanPerBulan) {
            $tanggal = now()->copy()->subMonths($jarak);

            return [
                'label' => $tanggal->translatedFormat('M'),
                'penuh' => $tanggal->translatedFormat('F Y'),
                'total' => (int) ($unggahanPerBulan[$tanggal->format('Y-m')] ?? 0),
            ];
        })->values();

        // ===== STATISTIK KATEGORI (cincin) =====
        $perKategori = Kategori::withCount('proyek')
            ->orderByDesc('proyek_count')
            ->orderBy('nama_kategori')
            ->take(5)
            ->get();

        // ===== KARYA TERBARU (filter periode + 5 per halaman) =====
        $periodeDipilih = in_array($request->periode, ['minggu', 'bulan', 'tahun'], true) ? $request->periode : 'semua';
        $dari = match ($periodeDipilih) {
            'minggu' => now()->startOfWeek(),
            'bulan'  => now()->startOfMonth(),
            'tahun'  => now()->startOfYear(),
            default  => null,
        };

        $karyaTerbaru = Proyek::with(['siswa', 'kategori'])
            ->when($dari, fn ($q) => $q->where('tanggal_upload', '>=', $dari))
            ->latest('tanggal_upload')
            ->paginate(5)
            ->withQueryString()
            ->fragment('karya-terbaru');

        return view('admin.dashboard', compact(
            'statistik',
            'aktivitas',
            'perKategori',
            'karyaTerbaru',
            'periodeDipilih'
        ));
    }
}
