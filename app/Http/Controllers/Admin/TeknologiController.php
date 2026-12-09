<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Teknologi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TeknologiController extends Controller
{
    private function aturan($id = null): array
    {
        return [
            'nama_teknologi' => ['required', 'string', 'max:50', Rule::unique('tb_teknologi', 'nama_teknologi')->ignore($id, 'id_teknologi')],
            'icon' => ['nullable', 'string', 'max:100'],
        ];
    }

    public function index(Request $request)
    {
        $query = Teknologi::withCount('proyek')
            ->orderBy('nama_teknologi');

        if ($request->filled('q')) {
            $query->where('nama_teknologi', 'like', '%' . $request->q . '%');
        }

        return view('admin.teknologi', [
            'items' => $query->paginate(5)->withQueryString(),
            'edit' => $request->filled('edit')
                ? Teknologi::find($request->edit)
                : null,
        ]);
    }

    public function store(Request $request)
    {
        Teknologi::create($request->validate($this->aturan(), ['nama_teknologi.unique' => 'Teknologi sudah ada.']));

        return redirect()->route('admin.teknologi.index')->with('success', 'Teknologi ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        Teknologi::findOrFail($id)->update($request->validate($this->aturan($id), ['nama_teknologi.unique' => 'Teknologi sudah ada.']));

        return redirect()->route('admin.teknologi.index')->with('success', 'Teknologi diperbarui.');
    }

    public function destroy($id)
    {
        Teknologi::findOrFail($id)->delete(); // tautan ke karya ikut terhapus (ON DELETE CASCADE)

        return redirect()->route('admin.teknologi.index')->with('success', 'Teknologi dihapus.');
    }
}
