<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Models\Komentar;
use App\Models\Proyek;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $kata = trim((string) $request->q);
        $like = '%' . addcslashes($kata, '%_\\') . '%';

        $proyek = Proyek::with(['siswa', 'kategori'])
            ->when($request->filled('kategori'), fn ($q) => $q->where('id_kategori', (int) $request->kategori))
            ->when(in_array($request->status, ['pending', 'disetujui', 'ditolak'], true),
                fn ($q) => $q->where('status_proyek', $request->status))
            ->when($kata !== '', fn ($q) => $q->where(fn ($w) => $w
                ->where('judul_proyek', 'like', $like)
                ->orWhereHas('siswa', fn ($s) => $s->where('nama_lengkap', 'like', $like))))
            ->when($request->urut === 'populer', fn ($q) => $q->orderByDesc('jumlah_view'))
            ->when($request->urut === 'terlama', fn ($q) => $q->orderBy('tanggal_upload'))
            ->when(! in_array($request->urut, ['populer', 'terlama'], true), fn ($q) => $q->orderByDesc('tanggal_upload'))
            ->orderByDesc('id_proyek')
            ->paginate(8)->withQueryString();

        $jumlah = Proyek::selectRaw('status_proyek, COUNT(*) as total')->groupBy('status_proyek')->pluck('total', 'status_proyek');
        $kategori = Kategori::orderBy('nama_kategori')->get(['id_kategori', 'nama_kategori']);

        return view('admin.proyek.index', compact('proyek', 'jumlah', 'kategori'));
    }

    public function show(int $id)
    {
        $proyek = Proyek::with(['siswa', 'kategori', 'teknologi', 'galeri', 'verifikator'])
            ->withCount('komentar')->findOrFail($id);

        // Gambar utama + galeri, dipakai penampil gambar di halaman detail
        $gambar = collect([['url' => $proyek->thumbnail_url, 'ket' => $proyek->judul_proyek]])
            ->merge($proyek->galeri->map(fn ($g) => ['url' => $g->url, 'ket' => $g->keterangan ?: $proyek->judul_proyek]))
            ->filter(fn ($g) => $g['url'])->values();

        // Semua komentar (termasuk yang disembunyikan) untuk tab Komentar
        $komentar = $proyek->komentar()->with('siswa')->latest('tanggal_komentar')->get();

        return view('admin.proyek.show', compact('proyek', 'komentar', 'gambar'));
    }

    // Admin menulis komentar / catatan pengulas pada sebuah karya
    public function komentar(Request $request, int $id)
    {
        $proyek = Proyek::findOrFail($id);

        $data = $request->validate([
            'isi_komentar' => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
            'isi_komentar.min'      => 'Komentar minimal 3 karakter.',
        ]);

        Komentar::create([
            'id_proyek'        => $proyek->id_proyek,
            'nama_pengunjung'  => 'Admin',
            'email_pengunjung' => 'admin@internal',
            'isi_komentar'     => $data['isi_komentar'],
            'status'           => 'tampil',
        ]);

        return redirect(route('admin.proyek.show', $id) . '#komentar')->with('success', 'Komentar terkirim.');
    }

    public function verifikasi(Request $request, int $id)
    {
        $proyek = Proyek::findOrFail($id);

        $data = $request->validate([
            'status_proyek'      => ['required', Rule::in(['pending', 'disetujui', 'ditolak'])],
            'catatan_verifikasi' => [Rule::requiredIf($request->status_proyek === 'ditolak'), 'nullable', 'string', 'max:255'],
        ], [
            'catatan_verifikasi.required' => 'Isi catatan agar siswa tahu apa yang perlu diperbaiki.',
        ]);

        $catatan = $data['catatan_verifikasi'] ?? null;
        if ($data['status_proyek'] === 'disetujui' && ! $catatan) {
            $catatan = 'Proyek telah diverifikasi oleh admin.';
        }

        $proyek->update([
            'status_proyek'        => $data['status_proyek'],
            'catatan_verifikasi'   => $catatan,
            'id_admin_verifikator' => $data['status_proyek'] === 'pending' ? null : $request->user('admin')->id_admin,
        ]);

        $tujuan = $request->boolean('dari_dasbor')
            ? redirect()->route('admin.dashboard')
            : redirect()->route('admin.proyek.show', $id);

        return $tujuan->with('success', 'Status karya diperbarui.');
    }

    public function destroy(Request $request, int $id)
    {
        $proyek = Proyek::with('galeri')->findOrFail($id);

        Upload::hapus($proyek->thumbnail, 'proyek');
        foreach ($proyek->galeri as $g) {
            Upload::hapus($g->nama_file, 'galeri');
        }
        $proyek->delete();

        $tujuan = $request->boolean('dari_dasbor')
            ? redirect()->route('admin.dashboard')
            : redirect()->route('admin.proyek.index');

        return $tujuan->with('success', 'Karya dihapus.');
    }
}