<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use Illuminate\Http\Request;

class KomentarController extends Controller
{
    public function index(Request $request)
    {
        $komentar = Komentar::with(['proyek', 'siswa'])
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal_komentar')->paginate(15)->withQueryString();

        return view('admin.komentar', compact('komentar'));
    }
public function toggle($id)
{
    $k = Komentar::findOrFail($id);

    $statusBaru = $k->status === 'tampil'
        ? 'pending'
        : 'tampil';

    $k->update(['status' => $statusBaru]);

    return back()->with(
        'success',
        $statusBaru === 'tampil'
            ? 'Komentar ditampilkan.'
            : 'Komentar disembunyikan.'
    );
}
    public function destroy($id)
    {
        Komentar::findOrFail($id)->delete();

        return back()->with('success', 'Komentar dihapus.');
    }
}
