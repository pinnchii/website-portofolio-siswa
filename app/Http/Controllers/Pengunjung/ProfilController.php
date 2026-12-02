<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index(Request $request)
    {
        $siswa = Siswa::where('status_akun', 'aktif')
            ->withCount(['proyek' => fn ($q) => $q->disetujui()])
            ->when($request->q, fn ($q, $k) => $q->where('nama_lengkap', 'like', "%{$k}%"))
            ->orderBy('nama_lengkap')->paginate(12)->withQueryString();

        return view('pengunjung.profil-index', compact('siswa'));
    }

    public function show(Siswa $siswa)
    {
        abort_unless($siswa->status_akun === 'aktif', 404);

        $proyek = $siswa->proyek()->with(['kategori', 'teknologi'])->disetujui()
            ->latest('tanggal_upload')->get();

        return view('pengunjung.profil-show', compact('siswa', 'proyek'));
    }
}
