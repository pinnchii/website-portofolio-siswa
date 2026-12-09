<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Komentar;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    /**
     * HALAMAN DAFTAR PROFIL SISWA
     */
    public function index(Request $request)
    {
        $totalSiswa = Siswa::count();

        $siswaAktif = Siswa::where('status_akun', 'aktif')->count();

        $siswaNonaktif = Siswa::where('status_akun', 'nonaktif')->count();

        $siswa = Siswa::withCount('proyek')
            ->when($request->filled('q'), function ($query) use ($request) {
                $keyword = $request->q;

                $query->where(function ($q) use ($keyword) {
                    $q->where('nama_lengkap', 'like', "%{$keyword}%")
                        ->orWhere('nis', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%")
                        ->orWhere('kelas', 'like', "%{$keyword}%")
                        ->orWhere('jurusan', 'like', "%{$keyword}%");
                });
            })
            ->when(
                in_array($request->status, ['aktif', 'nonaktif']),
                fn($query) => $query->where(
                    'status_akun',
                    $request->status
                )
            )
            ->orderBy('nama_lengkap')
            ->paginate(8)
            ->withQueryString();

        return view('admin.siswa.index', compact(
            'siswa',
            'totalSiswa',
            'siswaAktif',
            'siswaNonaktif'
        ));
    }

    /**
     * HALAMAN DETAIL PROFIL SISWA
     */

    public function show($id)
    {
        $siswa = Siswa::with([
            'proyek' => function ($query) {
                $query->with([
                    'kategori',
                    'teknologi'
                ])->withCount('komentar')
                    ->latest('tanggal_upload');
            }
        ])->findOrFail($id);

        // Statistik tetap menghitung seluruh karya siswa
        $jumlahProyek = $siswa->proyek->count();

        $proyekDisetujui = $siswa->proyek
            ->where('status_proyek', 'disetujui')->count();

        $proyekPending = $siswa->proyek
            ->where('status_proyek', 'pending')->count();

        $proyekDitolak = $siswa->proyek
            ->where('status_proyek', 'ditolak')->count();

        // Hanya 5 karya terbaru yang ditampilkan
        $karyaTerbaru = $siswa->proyek->take(5);

        $idProyek = $siswa->proyek->pluck('id_proyek');

        // Hanya 4 komentar terbaru
        $komentar = Komentar::with([
            'proyek',
            'siswa'
        ])
            ->whereIn('id_proyek', $idProyek)
            ->latest('tanggal_komentar')
            ->take(4)
            ->get();

        return view('admin.siswa.show', compact(
            'siswa',
            'jumlahProyek',
            'proyekDisetujui',
            'proyekPending',
            'proyekDitolak',
            'karyaTerbaru',
            'komentar'
        ));
    }


    /**
     * ATURAN VALIDASI
     */
    private function aturan($id = null): array
    {
        return [
            'nis' => [
                'required',
                'string',
                'max:20',
                Rule::unique('tb_siswa', 'nis')->ignore($id, 'id_siswa')
            ],

            'nama_lengkap' => [
                'required',
                'string',
                'max:100'
            ],

            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('tb_siswa', 'email')->ignore($id, 'id_siswa')
            ],

            'password' => [
                $id ? 'nullable' : 'required',
                'string',
                'min:8'
            ],

            'kelas' => [
                'required',
                'string',
                'max:20'
            ],

            'jurusan' => [
                'required',
                'string',
                'max:50'
            ],

            'angkatan' => [
                'required',
                'digits:4'
            ],

            'no_hp' => [
                'nullable',
                'regex:/^[0-9+\-\s]{8,15}$/'
            ],

            'bio' => [
                'nullable',
                'string',
                'max:500'
            ],

            'status_akun' => [
                'required',
                Rule::in(['aktif', 'nonaktif'])
            ],
        ];
    }

    /**
     * PESAN VALIDASI
     */
    private function pesan(): array
    {
        return [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'email.unique' => 'Email sudah dipakai siswa lain.',
            'password.required' => 'Kata sandi awal wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'angkatan.digits' => 'Angkatan harus 4 digit.',
            'no_hp.regex' => 'Nomor HP tidak valid.',
        ];
    }

    /**
     * FORM TAMBAH SISWA
     */
    public function create()
    {
        return view('admin.siswa.form', [
            'siswa' => new Siswa([
                'jurusan' => 'RPL',
                'status_akun' => 'aktif',
                'angkatan' => date('Y')
            ])
        ]);
    }

    /**
     * SIMPAN SISWA
     */
    public function store(Request $request)
    {
        $data = $request->validate(
            $this->aturan(),
            $this->pesan()
        );

        Siswa::create($data);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Akun siswa berhasil ditambahkan.');
    }

    /**
     * FORM EDIT SISWA
     */
    public function edit($id)
    {
        return view('admin.siswa.form', [
            'siswa' => Siswa::findOrFail($id)
        ]);
    }

    /**
     * UPDATE SISWA
     */
    public function update(Request $request, $id)
    {
        $siswa = Siswa::findOrFail($id);

        $data = $request->validate(
            $this->aturan($id),
            $this->pesan()
        );

        if (empty($data['password'])) {
            unset($data['password']);
        }

        $siswa->update($data);

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Data siswa berhasil diperbarui.');
    }

    /**
     * HAPUS SISWA
     */
    public function destroy($id)
    {
        $siswa = Siswa::with('proyek.galeri')
            ->findOrFail($id);

        foreach ($siswa->proyek as $proyek) {
            Upload::hapus($proyek->thumbnail, 'proyek');

            foreach ($proyek->galeri as $galeri) {
                Upload::hapus($galeri->nama_file, 'galeri');
            }
        }

        Upload::hapus($siswa->foto_profil, 'siswa');

        $siswa->delete();

        return redirect()
            ->route('admin.siswa.index')
            ->with('success', 'Akun siswa beserta karyanya berhasil dihapus.');
    }
}