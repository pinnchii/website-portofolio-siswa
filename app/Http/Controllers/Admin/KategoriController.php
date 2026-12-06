<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private function aturan($id = null): array
    {
        return [
            'nama_kategori' => ['required', 'string', 'max:50', Rule::unique('tb_kategori', 'nama_kategori')->ignore($id, 'id_kategori')],
            'deskripsi'     => ['nullable', 'string', 'max:500'],
            'icon'          => ['nullable', 'string', 'max:100'],
        ];
    }

    public function index(Request $request)
    {
        return view('admin.kategori', [
            'items' => Kategori::withCount('proyek')->orderBy('nama_kategori')->get(),
            'edit'  => $request->filled('edit') ? Kategori::find($request->edit) : null,
        ]);
    }

    // Detail kategori: banner info + daftar karya pada kategori ini
    public function show(Request $request, int $id)
    {
        $kategori = Kategori::withCount('proyek')->findOrFail($id);

        $proyek = $kategori->proyek()->with('siswa')
            ->when(in_array($request->status, ['pending', 'disetujui', 'ditolak'], true),
                fn ($q) => $q->where('status_proyek', $request->status))
            ->when(
                $request->urut === 'populer',
                fn ($q) => $q->orderByDesc('jumlah_view'),
                fn ($q) => $q->orderByDesc('tanggal_upload')
            )
            ->paginate(8)->withQueryString();

        $statistik = [
            'karya'   => $kategori->proyek_count,
            'siswa'   => $kategori->proyek()->distinct()->count('id_siswa'),
            'dilihat' => (int) $kategori->proyek()->sum('jumlah_view'),
        ];

        return view('admin.kategori-show', compact('kategori', 'proyek', 'statistik'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), ['nama_kategori.unique' => 'Nama kategori sudah ada.']);
        $data['created_by'] = $request->user('admin')->id_admin;
        Kategori::create($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, int $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->validate($this->aturan($id), ['nama_kategori.unique' => 'Nama kategori sudah ada.']));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy(int $id)
    {
        $kategori = Kategori::withCount('proyek')->findOrFail($id);

        if ($kategori->proyek_count > 0) {
            return back()->with('error', "Kategori masih dipakai {$kategori->proyek_count} karya. Pindahkan karyanya dulu.");
        }
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
    }
}