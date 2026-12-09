<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function index(Request $request)
    {
        $statistik = [
            'total' => Komentar::count(),

            'tampil' => Komentar::where('status', 'tampil')->count(),

            // Status ditolak ditampilkan sebagai komentar yang tidak dipublikasikan
            'disembunyikan' => Komentar::where('status', 'ditolak')->count(),

            'hari_ini' => Komentar::whereDate(
                'tanggal_komentar',
                today()
            )->count(),
        ];

        $komentar = Komentar::with(['proyek', 'siswa'])
            ->when(
                in_array($request->status, ['pending', 'tampil', 'ditolak'], true),
                function ($query) use ($request) {
                    $query->where('status', $request->status);
                }
            )
            ->when($request->filled('q'), function ($query) use ($request) {
                $cari = trim($request->q);

                $query->where(function ($q) use ($cari) {
                    $q->where('nama_pengunjung', 'like', "%{$cari}%")
                        ->orWhere('email_pengunjung', 'like', "%{$cari}%")
                        ->orWhere('isi_komentar', 'like', "%{$cari}%")

                        ->orWhereHas('siswa', function ($siswa) use ($cari) {
                            $siswa->where(
                                'nama_lengkap',
                                'like',
                                "%{$cari}%"
                            );
                        })

                        ->orWhereHas('proyek', function ($proyek) use ($cari) {
                            $proyek->where(
                                'judul_proyek',
                                'like',
                                "%{$cari}%"
                            );
                        });
                });
            })
            ->latest('tanggal_komentar')
            ->paginate(8)
            ->withQueryString();

        return view('admin.komentar', compact('komentar', 'statistik'));
    }

    public function show($id)
    {
        $komentar = Komentar::with(['proyek', 'siswa'])
            ->findOrFail($id);

        return view('admin.komentar-show', compact('komentar'));
    }

    public function toggle($id)
    {
        $komentar = Komentar::findOrFail($id);

        // Komentar yang tampil dapat ditolak.
        // Komentar pending atau ditolak dapat dipublikasikan.
        $statusBaru = $komentar->status === 'tampil'
            ? 'ditolak'
            : 'tampil';

        $komentar->update([
            'status' => $statusBaru,
        ]);

        return back()->with(
            'success',
            $statusBaru === 'tampil'
                ? 'Komentar berhasil dipublikasikan.'
                : 'Komentar berhasil ditolak dan tidak ditampilkan.'
        );
    }

    public function destroy($id)
    {
        Komentar::findOrFail($id)->delete();

        return redirect()
            ->route('admin.komentar.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}
