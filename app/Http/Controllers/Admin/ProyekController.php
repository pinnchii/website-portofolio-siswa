<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Proyek;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProyekController extends Controller
{
    public function index(Request $request)
    {
        $proyek = Proyek::with(['siswa', 'kategori'])
            ->when($request->status, fn ($q, $s) => $q->where('status_proyek', $s))
            ->when($request->q, fn ($q, $k) => $q->where(fn ($w) => $w
                ->where('judul_proyek', 'like', "%{$k}%")
                ->orWhereHas('siswa', fn ($s) => $s->where('nama_lengkap', 'like', "%{$k}%"))))
            ->latest('tanggal_upload')->paginate(12)->withQueryString();

        $jumlah = Proyek::selectRaw('status_proyek, COUNT(*) as total')->groupBy('status_proyek')->pluck('total', 'status_proyek');

        return view('admin.proyek.index', compact('proyek', 'jumlah'));
    }

    public function show(int $id)
    {
        $proyek = Proyek::with(['siswa', 'kategori', 'teknologi', 'galeri', 'verifikator'])
            ->withCount('komentar')->findOrFail($id);

        // Semua komentar (termasuk yang disembunyikan) untuk tab Komentar
        $komentar = $proyek->komentar()->with('siswa')->latest('tanggal_komentar')->get();

        return view('admin.proyek.show', compact('proyek', 'komentar'));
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