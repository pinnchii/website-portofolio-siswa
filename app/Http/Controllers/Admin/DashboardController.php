<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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

        // ===== AKTIVITAS KARYA BERDASARKAN TAHUN =====
        $admin = Auth::guard('admin')->user();

        $tahunSekarang = (int) now()->year;

        $tahunMulai = $admin && $admin->created_at
            ? (int) date('Y', strtotime($admin->created_at))
            : $tahunSekarang;

        $daftarTahun = range($tahunMulai, $tahunSekarang);

        $tahunDiminta = filter_var(
            $request->query('tahun'),
            FILTER_VALIDATE_INT
        );

        $tahunDipilih = is_int($tahunDiminta)
            && in_array($tahunDiminta, $daftarTahun, true)
                ? $tahunDiminta
                : $tahunSekarang;

        $unggahanPerBulan = Proyek::query()
            ->selectRaw("DATE_FORMAT(tanggal_upload, '%m') as bulan")
            ->selectRaw('COUNT(*) as total')
            ->whereYear('tanggal_upload', $tahunDipilih)
            ->groupBy('bulan')
            ->pluck('total', 'bulan');

        $aktivitas = collect(range(1, 12))->map(function ($bulan) use ($unggahanPerBulan, $tahunDipilih) {
            $tanggal = now()->copy()->setDate($tahunDipilih, $bulan, 1);

            return [
                'label' => $tanggal->translatedFormat('M'),
                'penuh' => $tanggal->translatedFormat('F Y'),
                'total' => (int) ($unggahanPerBulan[sprintf('%02d', $bulan)] ?? 0),
            ];
        })->values();

        // ===== STATISTIK KATEGORI =====
        $perKategori = Kategori::withCount('proyek')
            ->orderByDesc('proyek_count')
            ->orderBy('nama_kategori')
            ->take(5)
            ->get();

        // ===== KARYA TERBARU =====
        $periodeDipilih = in_array($request->periode, ['minggu', 'bulan', 'tahun'], true)
            ? $request->periode
            : 'semua';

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
            'periodeDipilih',
            'daftarTahun',
            'tahunDipilih'
        ));
    }
}