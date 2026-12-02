<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\StatistikView;
use App\Models\Teknologi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GaleriController extends Controller
{
    public function index(Request $request)
    {
        $proyek = Proyek::with(['siswa', 'kategori', 'teknologi'])->disetujui()
            ->when($request->q, function ($q, $kata) {
                $q->where(function ($w) use ($kata) {
                    $w->where('judul_proyek', 'like', "%{$kata}%")
                      ->orWhere('deskripsi', 'like', "%{$kata}%")
                      ->orWhereHas('siswa', fn ($s) => $s->where('nama_lengkap', 'like', "%{$kata}%"));
                });
            })
            ->when($request->kategori, fn ($q, $k) => $q->where('id_kategori', $k))
            ->when($request->teknologi, fn ($q, $t) => $q->whereHas(
                'teknologi', fn ($x) => $x->where('tb_teknologi.id_teknologi', $t)
            ))
            ->when(
                $request->urut === 'populer',
                fn ($q) => $q->orderByDesc('jumlah_view'),
                fn ($q) => $q->orderByDesc('tanggal_upload')
            )
            ->paginate(9)->withQueryString();

        return view('pengunjung.galeri', [
            'proyek'    => $proyek,
            'kategori'  => Kategori::orderBy('nama_kategori')->get(),
            'teknologi' => Teknologi::orderBy('nama_teknologi')->get(),
        ]);
    }

    public function show(Request $request, Proyek $proyek)
    {
        abort_unless($proyek->status_proyek === 'disetujui', 404);

        // Catat kunjungan sekali per sesi browser
        $kunci = "dilihat.{$proyek->id_proyek}";
        if (! $request->session()->has($kunci)) {
            StatistikView::create([
                'id_proyek'  => $proyek->id_proyek,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 250, ''),
            ]);
            $proyek->increment('jumlah_view');
            $request->session()->put($kunci, true);
        }

        $proyek->load(['siswa', 'kategori', 'teknologi', 'galeri']);

        $komentar = $proyek->komentar()->tampil()->with('siswa')
            ->latest('tanggal_komentar')->get();

        $terkait = Proyek::with(['siswa', 'kategori', 'teknologi'])->disetujui()
            ->where('id_kategori', $proyek->id_kategori)
            ->where('id_proyek', '!=', $proyek->id_proyek)
            ->inRandomOrder()->take(3)->get();

        return view('pengunjung.proyek', compact('proyek', 'komentar', 'terkait'));
    }
}
