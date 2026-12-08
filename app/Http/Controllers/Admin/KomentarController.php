<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    /**
     * Menampilkan daftar komentar admin.
     */
    public function index(Request $request)
    {
        // Statistik komentar
        $statistik = [
            'total' => Komentar::count(),

            'tampil' => Komentar::where('status', 'tampil')->count(),

            'disembunyikan' => Komentar::where('status', 'disembunyikan')->count(),

            'hari_ini' => Komentar::whereDate(
                'tanggal_komentar',
                today()
            )->count(),
        ];

        // Daftar komentar
        $komentar = Komentar::with(['proyek', 'siswa'])
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->status);
            })
            ->when($request->filled('q'), function ($query) use ($request) {
                $cari = $request->q;

                $query->where(function ($q) use ($cari) {
                    $q->where('penulis', 'like', "%{$cari}%")
                        ->orWhere('isi_komentar', 'like', "%{$cari}%")
                        ->orWhere('email_pengunjung', 'like', "%{$cari}%")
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

        return view('admin.komentar', compact(
            'komentar',
            'statistik'
        ));
    }

    /**
     * Detail komentar.
     */
    public function show($id)
    {
        $komentar = Komentar::with(['proyek', 'siswa'])
            ->findOrFail($id);

        return view('admin.komentar-show', compact('komentar'));
    }

    /**
     * Mengubah status komentar.
     */
    public function toggle($id)
    {
        $k = Komentar::findOrFail($id);

        $statusBaru = $k->status === 'tampil'
            ? 'disembunyikan'
            : 'tampil';

        $k->update([
            'status' => $statusBaru
        ]);

        return back()->with(
            'success',
            $statusBaru === 'tampil'
                ? 'Komentar berhasil dipublikasikan kembali.'
                : 'Komentar berhasil disembunyikan.'
        );
    }

    /**
     * Menghapus komentar.
     */
    public function destroy($id)
    {
        Komentar::findOrFail($id)->delete();

        return redirect()
            ->route('admin.komentar.index')
            ->with('success', 'Komentar berhasil dihapus.');
    }
}
