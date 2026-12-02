<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    private function aturan($id = null): array
    {
        return [
            'nis'          => ['required', 'string', 'max:20', Rule::unique('tb_siswa', 'nis')->ignore($id, 'id_siswa')],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => ['required', 'email', 'max:100', Rule::unique('tb_siswa', 'email')->ignore($id, 'id_siswa')],
            'password'     => [$id ? 'nullable' : 'required', 'string', 'min:8'],
            'kelas'        => ['required', 'string', 'max:20'],
            'jurusan'      => ['required', 'string', 'max:50'],
            'angkatan'     => ['required', 'digits:4'],
            'no_hp'        => ['nullable', 'regex:/^[0-9+\-\s]{8,15}$/'],
            'bio'          => ['nullable', 'string', 'max:500'],
            'status_akun'  => ['required', Rule::in(['aktif', 'nonaktif'])],
        ];
    }

    private function pesan(): array
    {
        return [
            'nis.required'          => 'NIS wajib diisi.',
            'nis.unique'            => 'NIS sudah terdaftar.',
            'email.unique'          => 'Email sudah dipakai siswa lain.',
            'password.required'     => 'Kata sandi awal wajib diisi.',
            'password.min'          => 'Kata sandi minimal 8 karakter.',
            'angkatan.digits'       => 'Angkatan harus 4 digit, contoh 2024.',
            'no_hp.regex'           => 'Nomor HP hanya boleh angka, + atau -, 8-15 karakter.',
        ];
    }

    public function index(Request $request)
    {
        $siswa = Siswa::withCount('proyek')
            ->when($request->q, fn ($q, $k) => $q->where(fn ($w) => $w
                ->where('nama_lengkap', 'like', "%{$k}%")
                ->orWhere('nis', 'like', "%{$k}%")
                ->orWhere('email', 'like', "%{$k}%")))
            ->when($request->status, fn ($q, $s) => $q->where('status_akun', $s))
            ->orderBy('nama_lengkap')->paginate(12)->withQueryString();

        return view('admin.siswa.index', compact('siswa'));
    }

    public function create()
    {
        return view('admin.siswa.form', ['siswa' => new Siswa(['jurusan' => 'RPL', 'status_akun' => 'aktif', 'angkatan' => date('Y')])]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(), $this->pesan());
        $data['role'] = 'siswa';
        Siswa::create($data);

        return redirect()->route('admin.siswa.index')->with('success', 'Akun siswa ditambahkan.');
    }

    public function edit($id)
    {
        return view('admin.siswa.form', ['siswa' => Siswa::findOrFail($id)]);
    }

    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $data = $request->validate($this->aturan($id), $this->pesan());

        if (empty($data['password'])) {
            unset($data['password']); // kosong = tidak mengganti kata sandi
        }
        $siswa->update($data);

        return redirect()->route('admin.siswa.index')->with('success', 'Data siswa diperbarui.');
    }

    public function destroy($id)
    {
        $siswa = Siswa::with('proyek.galeri')->findOrFail($id);

        foreach ($siswa->proyek as $p) {
            Upload::hapus($p->thumbnail, 'proyek');
            foreach ($p->galeri as $g) {
                Upload::hapus($g->nama_file, 'galeri');
            }
        }
        Upload::hapus($siswa->foto_profil, 'siswa');
        $siswa->delete(); // proyek milik siswa ikut terhapus (ON DELETE CASCADE)

        return redirect()->route('admin.siswa.index')->with('success', 'Akun siswa beserta karyanya dihapus.');
    }
}
