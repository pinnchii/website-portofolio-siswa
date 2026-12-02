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

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), ['nama_kategori.unique' => 'Nama kategori sudah ada.']);
        $data['created_by'] = $request->user('admin')->id_admin;
        Kategori::create($data);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = Kategori::findOrFail($id);
        $kategori->update($request->validate($this->aturan($id), ['nama_kategori.unique' => 'Nama kategori sudah ada.']));

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori diperbarui.');
    }

    public function destroy($id)
    {
        $kategori = Kategori::withCount('proyek')->findOrFail($id);

        if ($kategori->proyek_count > 0) {
            return back()->with('error', "Kategori masih dipakai {$kategori->proyek_count} karya. Pindahkan karyanya dulu.");
        }
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori dihapus.');
    }
}
