<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $saya = $request->user('siswa');
        $proyek = $saya->proyek();

        // Statistik karya
        $statistik = [
            'total' => (clone $proyek)->count(),
            'disetujui' => (clone $proyek)
                ->where('status_proyek', 'disetujui')->count(),
            'pending' => (clone $proyek)
                ->where('status_proyek', 'pending')->count(),
            'ditolak' => (clone $proyek)
                ->where('status_proyek', 'ditolak')->count(),
        ];

        // Dropdown tahun berdasarkan unggahan pertama siswa
        $tanggalPertama = (clone $proyek)
            ->whereNotNull('tanggal_upload')
            ->min('tanggal_upload');

        $tahunMulai = $tanggalPertama
            ? \Carbon\Carbon::parse($tanggalPertama)->year
            : now()->year;

        // Daftar tahun dari tahun sekarang sampai tahun pertama upload
        $daftarTahun = range(now()->year, $tahunMulai);

        // Tahun yang dipilih melalui dropdown
        $tahun = (int) $request->query('tahun', now()->year);

        // Validasi tahun yang dipilih
        if (!in_array($tahun, $daftarTahun)) {
            $tahun = now()->year;
        }

        // Mengambil jumlah unggahan berdasarkan tahun terpilih
        $unggahanRaw = (clone $proyek)
            ->whereYear('tanggal_upload', $tahun)
            ->selectRaw('MONTH(tanggal_upload) as bulan, COUNT(*) as jumlah')
            ->groupByRaw('MONTH(tanggal_upload)')
            ->pluck('jumlah', 'bulan');

        $namaBulan = [
            1 => 'Jan',
            2 => 'Feb',
            3 => 'Mar',
            4 => 'Apr',
            5 => 'Mei',
            6 => 'Jun',
            7 => 'Jul',
            8 => 'Agu',
            9 => 'Sep',
            10 => 'Okt',
            11 => 'Nov',
            12 => 'Des',
        ];

        $aktivitas = collect();

        foreach ($namaBulan as $nomor => $nama) {
            $aktivitas->push([
                'bulan' => $nama,
                'jumlah' => (int) ($unggahanRaw[$nomor] ?? 0),
            ]);
        }

        $maksAktivitas = max(1, $aktivitas->max('jumlah'));

        // Distribusi kategori karya
        $kategoriStatistik = (clone $proyek)
            ->with('kategori')
            ->get()
            ->groupBy(fn($item) => $item->kategori->nama_kategori ?? 'Lainnya')
            ->map(fn($items, $nama) => [
                'nama' => $nama,
                'jumlah' => $items->count(),
                'persentase' => $statistik['total'] > 0
                    ? round($items->count() / $statistik['total'] * 100)
                    : 0,
            ])
            ->sortByDesc('jumlah')
            ->take(4)
            ->values();

        // Warna diagram kategori
        $warnaKategori = ['#16B8E8', '#A855F7', '#EC4899', '#EAB308'];

        // Lima karya per halaman
        $pencarian = $request->query('search');

        $terbaru = (clone $proyek)
            ->with('kategori')
            ->when($pencarian, function ($query) use ($pencarian) {
                $query->where('judul_proyek', 'like', '%' . $pencarian . '%');
            })
            ->latest('tanggal_upload')
            ->paginate(5)
            ->withQueryString();


        return view('siswa.dashboard', compact(
            'saya',
            'statistik',
            'aktivitas',
            'maksAktivitas',
            'kategoriStatistik',
            'warnaKategori',
            'terbaru',
            'tahun',
            'daftarTahun'
        ));

    }
}
