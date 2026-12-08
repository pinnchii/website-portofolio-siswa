<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Favorit;
use App\Models\Kategori;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EksplorasiController extends Controller
{
    public function index(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        $query = Proyek::disetujui()
            ->with(['siswa', 'kategori', 'teknologi'])
            ->withCount([
                'komentar' => fn($q) => $q->tampil(),
                'favorit',
            ]);

        // Pencarian judul karya atau nama siswa
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where(function ($q) use ($cari) {
                $q->where('judul_proyek', 'like', "%{$cari}%")
                    ->orWhereHas('siswa', function ($siswaQuery) use ($cari) {
                        $siswaQuery->where(
                            'nama_lengkap',
                            'like',
                            "%{$cari}%"
                        );
                    });
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // Pengurutan karya
        if ($request->input('urutkan') === 'terlama') {
            $query->orderBy('tanggal_upload', 'asc');
        } else {
            $query->orderBy('tanggal_upload', 'desc');
        }

        // Maksimal 6 karya per halaman
        $proyek = $query
            ->paginate(6)
            ->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        // Daftar karya yang sudah difavoritkan siswa login
        $favoritIds = Favorit::where('id_siswa', $siswa->id_siswa)
            ->pluck('id_proyek')
            ->toArray();

        return view('siswa.eksplorasi.index', compact(
            'proyek',
            'kategori',
            'favoritIds',
            'siswa'
        ));
    }

    public function show($id)
    {
        $siswa = Auth::guard('siswa')->user();

        $proyek = Proyek::disetujui()
            ->with([
                'siswa',
                'kategori',
                'teknologi',
                'galeri',
            ])
            ->withCount([
                'komentar' => fn($q) => $q->tampil(),
                'favorit',
            ])
            ->findOrFail($id);

        $isFavorit = Favorit::where('id_siswa', $siswa->id_siswa)
            ->where('id_proyek', $proyek->id_proyek)
            ->exists();

        $komentar = $proyek->komentar()
            ->tampil()
            ->with('siswa')
            ->orderBy('tanggal_komentar', 'desc')
            ->get();

        return view('siswa.eksplorasi.detail', compact(
            'proyek',
            'siswa',
            'isFavorit',
            'komentar'
        ));
    }
}