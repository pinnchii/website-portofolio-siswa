<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Galeri;
use App\Models\Kategori;
use App\Models\Proyek;
use App\Models\Teknologi;
use App\Support\Upload;
use Illuminate\Http\Request;

class ProyekController extends Controller
{
    /** Hanya proyek milik siswa yang sedang login (mencegah edit karya orang lain). */
    private function milik(Request $request, $id): Proyek
    {
        return $request->user('siswa')->proyek()->findOrFail($id);
    }

    private function aturan(bool $baru): array
    {
        return [
            'judul_proyek' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:tb_kategori,id_kategori'],
            'deskripsi' => ['required', 'string', 'min:20', 'max:5000'],

            'thumbnail' => [
                $baru ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'link_demo' => ['nullable', 'url', 'max:255'],
            'link_source_code' => ['nullable', 'url', 'max:255'],

            // Teknologi hanya boleh berasal dari database
            'teknologi' => ['nullable', 'array'],
            'teknologi.*' => [
                'integer',
                'distinct',
                'exists:tb_teknologi,id_teknologi',
            ],

            'galeri' => ['nullable', 'array', 'max:6'],
            'galeri.*' => [
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];
    }

    private function pesan(): array
    {
        return [
            'judul_proyek.required' => 'Judul karya wajib diisi.',
            'judul_proyek.max' => 'Judul karya maksimal 150 karakter.',

            'id_kategori.required' => 'Pilih kategori karya.',
            'id_kategori.exists' => 'Kategori yang dipilih tidak tersedia.',

            'deskripsi.required' => 'Deskripsi wajib diisi.',
            'deskripsi.min' => 'Deskripsi minimal 20 karakter agar karya mudah dipahami.',
            'deskripsi.max' => 'Deskripsi maksimal 5.000 karakter.',

            'thumbnail.required' => 'Gambar sampul wajib diunggah.',
            'thumbnail.image' => 'Gambar sampul harus berupa gambar.',
            'thumbnail.mimes' => 'Format gambar sampul harus JPG, PNG, atau WebP.',
            'thumbnail.max' => 'Ukuran gambar sampul maksimal 2 MB.',
            'link_demo.url' => 'Tautan demo harus diawali http:// atau https://.',
            'link_source_code.url' => 'Tautan kode sumber harus diawali http:// atau https://.',

            'teknologi.array' => 'Format pilihan teknologi tidak valid.',
            'teknologi.*.integer' => 'Pilihan teknologi tidak valid.',
            'teknologi.*.distinct' => 'Teknologi tidak boleh dipilih berulang.',
            'teknologi.*.exists' => 'Teknologi yang dipilih tidak tersedia.',

            'galeri.max' => 'Maksimal 6 gambar galeri sekali unggah.',
            'galeri.*.image' => 'Semua file galeri harus berupa gambar.',
            'galeri.*.mimes' => 'Format gambar galeri harus JPG, PNG, atau WebP.',
            'galeri.*.max' => 'Ukuran tiap gambar galeri maksimal 2 MB.',
        ];
    }

    private function simpanGaleri(Request $request, Proyek $proyek): void
    {
        $urutan = (int) Galeri::where('id_proyek', $proyek->id_proyek)->max('urutan');

        foreach ((array) $request->file('galeri') as $file) {
            Galeri::create([
                'id_proyek' => $proyek->id_proyek,
                'nama_file' => Upload::simpan($file, 'galeri'),
                'urutan' => ++$urutan,
            ]);
        }
    }

    private function dataForm(Proyek $proyek, bool $edit = false): array
    {
        return [
            'edit' => $edit,
            'proyek' => $proyek,
            'kategori' => Kategori::orderBy('nama_kategori')->get(),
            'teknologi' => Teknologi::orderBy('nama_teknologi')->get(),
            'dipilih' => $proyek->exists ? $proyek->teknologi->pluck('id_teknologi')->all() : [],
        ];
    }

    public function index(Request $request)
    {
        $siswa = $request->user('siswa');

        // Data dasar seluruh karya milik siswa
        $semuaKarya = $siswa->proyek();

        // Statistik seluruh karya, tidak terpengaruh filter
        $statistik = [
            'total' => (clone $semuaKarya)->count(),

            'review' => (clone $semuaKarya)
                ->where('status_proyek', 'pending')
                ->count(),

            'publikasi' => (clone $semuaKarya)
                ->where('status_proyek', 'disetujui')
                ->count(),

            'ditolak' => (clone $semuaKarya)
                ->where('status_proyek', 'ditolak')
                ->count(),
        ];

        // Query untuk daftar karya
        $query = $siswa->proyek()
            ->with(['kategori', 'teknologi', 'siswa'])
            ->withCount([
                'komentar' => fn($q) => $q->tampil(),
                'favorit',
            ]);

        // Pencarian judul karya
        if ($request->filled('cari')) {
            $cari = $request->cari;

            $query->where('judul_proyek', 'like', "%{$cari}%");
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        // Filter status
        if (in_array($request->status, ['pending', 'disetujui', 'ditolak'])) {
            $query->where('status_proyek', $request->status);
        }

        // Sorting
        if ($request->input('urutkan') === 'terlama') {
            $query->orderBy('tanggal_upload', 'asc');
        } else {
            $query->orderBy('tanggal_upload', 'desc');
        }

        // Maksimal 8 karya per halaman
        $proyek = $query->paginate(8)->withQueryString();

        $kategori = Kategori::orderBy('nama_kategori')->get();

        return view('siswa.proyek.index', compact(
            'proyek',
            'kategori',
            'statistik'
        ));
    }

    public function show(Request $request, $id)
    {
        // Pastikan karya merupakan milik siswa yang sedang login
        $proyek = $this->milik($request, $id);

        // Ambil seluruh informasi yang dibutuhkan halaman detail
        $proyek->load([
            'siswa',
            'kategori',
            'teknologi',
            'galeri',
        ]);

        // Ambil jumlah apresiasi dan komentar yang tampil
        $proyek->loadCount([
            'favorit',
            'komentar' => fn($q) => $q->tampil(),
        ]);

        $komentar = $proyek->komentar()
            ->tampil()
            ->with('siswa')
            ->orderBy('tanggal_komentar', 'desc')
            ->get();

        // Tentukan asal halaman
        $asalHalaman = $request->query('asal') === 'profil'
            ? 'profil'
            : 'karya';

        return view('siswa.proyek.detail', compact(
            'proyek',
            'komentar',
            'asalHalaman'
        ));
    }

    public function create()
    {
        return view('siswa.proyek.form', $this->dataForm(new Proyek(), false));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan(true), $this->pesan());

        $proyek = Proyek::create([
            'id_siswa' => $request->user('siswa')->id_siswa,
            'id_kategori' => $data['id_kategori'],
            'judul_proyek' => $data['judul_proyek'],
            'deskripsi' => $data['deskripsi'],
            'thumbnail' => Upload::simpan(
                $request->file('thumbnail'),
                'proyek'
            ),
            'link_demo' => $data['link_demo'] ?? null,
            'link_source_code' => $data['link_source_code'] ?? null,
            'status_proyek' => \App\Support\Pengaturan::aktif('moderasi_karya') ? 'pending' : 'disetujui',
            'tanggal_upload' => now(),
        ]);

        $proyek->teknologi()->sync($data['teknologi'] ?? []);
        $this->simpanGaleri($request, $proyek);

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Karya tersimpan dan menunggu persetujuan admin.');
    }

    public function edit(Request $request, $id)
    {
        return view('siswa.proyek.form', $this->dataForm(
            $this->milik($request, $id)->load(['teknologi', 'galeri']),
            true
        ));
    }

    public function update(Request $request, $id)
    {
        $proyek = $this->milik($request, $id);
        $data = $request->validate($this->aturan(false), $this->pesan());

        $isi = [
            'id_kategori' => $data['id_kategori'],
            'judul_proyek' => $data['judul_proyek'],
            'deskripsi' => $data['deskripsi'],
            'link_demo' => $data['link_demo'] ?? null,
            'link_source_code' => $data['link_source_code'] ?? null,

            // Ikuti pengaturan moderasi karya aplikasi.
            'status_proyek' => \App\Support\Pengaturan::aktif('moderasi_karya') ? 'pending' : 'disetujui',
            'id_admin_verifikator' => null,
            'catatan_verifikasi' => null,
        ];

        if ($request->hasFile('thumbnail')) {
            Upload::hapus($proyek->thumbnail, 'proyek');
            $isi['thumbnail'] = Upload::simpan($request->file('thumbnail'), 'proyek');
        }

        $proyek->update($isi);
        $proyek->teknologi()->sync($data['teknologi'] ?? []);

        $hapus = (array) $request->input('hapus_galeri', []);
        foreach (Galeri::where('id_proyek', $proyek->id_proyek)->whereIn('id_galeri', $hapus)->get() as $g) {
            Upload::hapus($g->nama_file, 'galeri');
            $g->delete();
        }
        $this->simpanGaleri($request, $proyek);

        return redirect()->route('siswa.proyek.index')
            ->with('success', 'Perubahan tersimpan. Karya akan diperiksa ulang oleh admin.');
    }

    public function destroy(Request $request, $id)
    {
        $proyek = $this->milik($request, $id)->load('galeri');

        Upload::hapus($proyek->thumbnail, 'proyek');
        foreach ($proyek->galeri as $g) {
            Upload::hapus($g->nama_file, 'galeri');
        }
        $proyek->delete(); // galeri, komentar, statistik, relasi teknologi ikut terhapus (ON DELETE CASCADE)

        return redirect()->route('siswa.proyek.index')->with('success', 'Karya dihapus.');
    }
}
