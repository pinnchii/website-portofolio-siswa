<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimoni;
use Illuminate\Http\Request;

class TestimoniController extends Controller
{
    public function index(Request $request)
    {
        $testimoni = Testimoni::with('siswa')
            ->when($request->status, fn ($q, $s) => $q->where('status', $s))
            ->latest('tanggal')->paginate(15)->withQueryString();

        return view('admin.testimoni', compact('testimoni'));
    }
public function toggle($id)
{
    $t = Testimoni::findOrFail($id);

    $statusBaru = $t->status === 'tampil'
        ? 'disembunyikan'
        : 'tampil';

    $t->update(['status' => $statusBaru]);

    return back()->with(
        'success',
        $statusBaru === 'tampil'
            ? 'Testimoni ditampilkan.'
            : 'Testimoni disembunyikan.'
    );
}
    public function destroy($id)
    {
        Testimoni::findOrFail($id)->delete();

        return back()->with('success', 'Testimoni dihapus.');
    }
}
