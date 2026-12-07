<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Favorit;
use App\Models\Kategori;
use App\Models\Proyek;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritController extends Controller
{
    // Menampilkan daftar karya favorit siswa
    public function index(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        $favoritTable = (new Favorit)->getTable();
        $proyekTable = (new Proyek)->getTable();

        $query = Favorit::query()
            ->where($favoritTable . '.id_siswa', $siswa->id_siswa)
            ->whereHas('proyek', function ($q) use ($request) {

                $q->disetujui();

                // Pencarian judul karya atau nama kreator
                if ($request->filled('cari')) {
                    $cari = $request->cari;

                    $q->where(function ($subQuery) use ($cari) {
                        $subQuery->where('judul_proyek', 'like', "%{$cari}%")
                            ->orWhereHas('siswa', function ($siswaQuery) use ($cari) {
                                $siswaQuery->where('nama_lengkap', 'like', "%{$cari}%");
                            });
                    });
                }

                // Filter kategori
                if ($request->filled('kategori')) {
                    $q->where('id_kategori', $request->kategori);
                }
            })
            ->with([
                'proyek' => function ($q) {
                    $q->with([
                        'siswa',
                        'kategori',
                        'teknologi',
                    ])->withCount([
                                'komentar' => fn($commentQuery) => $commentQuery->tampil(),
                                'favorit',
                            ]);
                },
            ]);

        // Pengurutan berdasarkan tanggal upload proyek
        $urutkan = $request->input('urutkan') === 'terlama'
            ? 'asc'
            : 'desc';

        $tanggalUpload = Proyek::query()
            ->select($proyekTable . '.tanggal_upload')
            ->whereColumn(
                $proyekTable . '.id_proyek',
                $favoritTable . '.id_proyek'
            );

        $query->orderBy($tanggalUpload, $urutkan);

        // Pagination: 6 karya per halaman
        $favorit = $query->paginate(6)->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('siswa.favorit.index', compact(
            'favorit',
            'kategori'
        ));
    }


    // Menampilkan detail karya dari halaman favorit siswa
    public function show($id)
    {
        $siswa = Auth::guard('siswa')->user();

        // Pastikan karya benar-benar tersimpan di favorit siswa
        $favorit = Favorit::where('id_siswa', $siswa->id_siswa)
            ->where('id_proyek', $id)
            ->firstOrFail();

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
            ->findOrFail($favorit->id_proyek);

        $isFavorit = true;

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
        ))->with('asalHalaman', 'favorit');
    }


    // Menambahkan karya ke daftar favorit
    public function store($id)
    {
        $siswa = Auth::guard('siswa')->user();

        $proyek = Proyek::disetujui()
            ->where('id_proyek', $id)
            ->where('id_siswa', '!=', $siswa->id_siswa)
            ->firstOrFail();

        Favorit::firstOrCreate([
            'id_siswa' => $siswa->id_siswa,
            'id_proyek' => $proyek->id_proyek,
        ]);

        return back()->with('success', 'Karya berhasil ditambahkan ke favorit!');
    }

    // Menghapus karya dari daftar favorit
    public function destroy($id)
    {
        $siswa = Auth::guard('siswa')->user();

        Favorit::where('id_siswa', $siswa->id_siswa)
            ->where('id_proyek', $id)
            ->delete();

        return back()->with('success', 'Karya berhasil dihapus dari favorit!');
    }
}