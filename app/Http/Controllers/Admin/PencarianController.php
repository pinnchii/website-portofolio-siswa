<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\Siswa;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Pencarian cepat di bilah atas admin (karya, siswa, kategori). Mengembalikan JSON. */
class PencarianController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $kata = trim((string) $request->query('q'));

        if (mb_strlen($kata) < 2) {
            return response()->json(['karya' => [], 'siswa' => [], 'kategori' => []]);
        }

        $like  = '%' . addcslashes($kata, '%_\\') . '%';
        $label = ['pending' => 'Review', 'disetujui' => 'Dipublikasi', 'ditolak' => 'Ditolak'];

        $karya = Proyek::with('siswa')
            ->where(fn ($w) => $w->where('judul_proyek', 'like', $like)
                ->orWhereHas('siswa', fn ($s) => $s->where('nama_lengkap', 'like', $like)))
            ->latest('tanggal_upload')->take(5)->get()
            ->map(fn ($p) => [
                'judul' => $p->judul_proyek,
                'meta'  => ($p->siswa->nama_lengkap ?? 'Siswa') . ' · ' . ($label[$p->status_proyek] ?? $p->status_proyek),
                'url'   => route('admin.proyek.show', $p->id_proyek),
            ])->values();

        $siswa = Siswa::where(fn ($w) => $w->where('nama_lengkap', 'like', $like)
                ->orWhere('nis', 'like', $like)->orWhere('email', 'like', $like))
            ->orderBy('nama_lengkap')->take(5)->get()
            ->map(fn ($s) => [
                'judul' => $s->nama_lengkap,
                'meta'  => trim(($s->kelas ?: 'Siswa') . ' · NIS ' . $s->nis),
                'url'   => route('admin.siswa.edit', $s->id_siswa),
            ])->values();

        $kategori = Kategori::where('nama_kategori', 'like', $like)->orderBy('nama_kategori')->take(4)->get()
            ->map(fn ($k) => [
                'judul' => $k->nama_kategori,
                'meta'  => 'Kategori karya',
                'url'   => route('admin.kategori.show', $k->id_kategori),
            ])->values();

        return response()->json(compact('karya', 'siswa', 'kategori'));
    }
}
