<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class KategoriController extends Controller
{
    private function aturan($id = null): array
    {
        return [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('tb_kategori', 'nama_kategori')
                    ->ignore($id, 'id_kategori')
            ],
            'deskripsi' => ['nullable', 'string', 'max:200'],
            'gambar' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'warna' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ];
    }

    private function pesan(): array
    {
        return [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.unique' => 'Nama kategori sudah ada.',
            'gambar.image' => 'File harus berupa gambar.',
            'gambar.mimes' => 'Gambar harus berformat PNG, JPG, atau WebP.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'warna.regex' => 'Warna tema tidak valid.',
        ];
    }

    // Daftar kategori + pencarian
    public function index(Request $request)
    {
        $kata = trim((string) $request->q);

        $items = Kategori::withCount('proyek')
            ->when(
                $kata !== '',
                fn ($q) => $q->where(
                    'nama_kategori',
                    'like',
                    '%' . addcslashes($kata, '%_\\') . '%'
                )
            )
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.kategori', compact('items', 'kata'));
    }

    // Form tambah kategori
    public function create()
    {
        return view('admin.kategori-form', [
            'kategori' => new Kategori()
        ]);
    }

    // Form edit kategori
    public function edit(int $id)
    {
        return view('admin.kategori-form', [
            'kategori' => Kategori::withCount('proyek')->findOrFail($id)
        ]);
    }

    // Detail kategori dan karya
    public function show(Request $request, int $id)
    {
        $kategori = Kategori::withCount('proyek')->findOrFail($id);

        $urut = in_array($request->urut, ['terbaik', 'populer'], true)
            ? $request->urut
            : 'terbaru';

        $proyek = $kategori->proyek()
            ->with(['siswa', 'kategori'])
            ->withCount('komentar')
            ->when(
                in_array($request->status, ['pending', 'disetujui', 'ditolak'], true),
                fn ($q) => $q->where('status_proyek', $request->status)
            )
            ->when(
                $urut === 'populer',
                fn ($q) => $q->orderByDesc('jumlah_view')
            )
            ->when(
                $urut === 'terbaik',
                fn ($q) => $q->orderByDesc('komentar_count')
                    ->orderByDesc('jumlah_view')
            )
            ->when(
                $urut === 'terbaru',
                fn ($q) => $q->orderByDesc('tanggal_upload')
            )
            ->orderByDesc('id_proyek')
            ->paginate(8)
            ->withQueryString();

        $statistik = [
            'karya' => $kategori->proyek_count,
            'siswa' => $kategori->proyek()->distinct()->count('id_siswa'),
            'dilihat' => (int) $kategori->proyek()->sum('jumlah_view'),
        ];

        return view(
            'admin.kategori-show',
            compact('kategori', 'proyek', 'statistik', 'urut')
        );
    }

    // Simpan kategori baru
    public function store(Request $request)
    {
        $data = $request->validate(
            $this->aturan(),
            $this->pesan()
        );

        $baru = [
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ];

        // Upload gambar kategori
        if ($request->hasFile('gambar')) {
            $baru['icon'] = Upload::simpan(
                $request->file('gambar'),
                'kategori'
            );
        }

        // Simpan warna jika kolom tersedia
        if (
            !empty($data['warna']) &&
            Schema::hasColumn('tb_kategori', 'warna')
        ) {
            $baru['warna'] = $data['warna'];
        }

        // Tidak menggunakan created_by karena kolom tersebut
        // memang tidak tersedia di tabel tb_kategori
        Kategori::create($baru);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Perbarui kategori
    public function update(Request $request, int $id)
    {
        $kategori = Kategori::findOrFail($id);

        $data = $request->validate(
            $this->aturan($id),
            $this->pesan()
        );

        $ubah = [
            'nama_kategori' => $data['nama_kategori'],
            'deskripsi' => $data['deskripsi'] ?? null,
        ];

        // Ganti gambar kategori
        if ($request->hasFile('gambar')) {
            Upload::hapus($kategori->icon, 'kategori');

            $ubah['icon'] = Upload::simpan(
                $request->file('gambar'),
                'kategori'
            );
        } elseif ($request->boolean('hapus_gambar')) {
            Upload::hapus($kategori->icon, 'kategori');
            $ubah['icon'] = null;
        }

        // Perbarui warna jika kolom tersedia
        if (
            !empty($data['warna']) &&
            Schema::hasColumn('tb_kategori', 'warna')
        ) {
            $ubah['warna'] = $data['warna'];
        }

        $kategori->update($ubah);

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Perubahan kategori disimpan.');
    }

    // Hapus kategori
    public function destroy(int $id)
    {
        $kategori = Kategori::withCount('proyek')->findOrFail($id);

        // Cegah penghapusan kategori yang masih digunakan
        if ($kategori->proyek_count > 0) {
            return back()->with(
                'error',
                "Kategori \"{$kategori->nama_kategori}\" masih dipakai {$kategori->proyek_count} karya. Pindahkan karyanya ke kategori lain dulu."
            );
        }

        Upload::hapus($kategori->icon, 'kategori');

        $kategori->delete();

        return redirect()
            ->route('admin.kategori.index')
            ->with('success', 'Kategori dihapus.');
    }
}
