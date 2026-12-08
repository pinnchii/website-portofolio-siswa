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
    /**
     * Hanya proyek milik siswa yang sedang login.
     */
    private function milik(Request $request, $id): Proyek
    {
        return $request->user('siswa')->proyek()->findOrFail($id);
    }

    /**
     * Aturan validasi tambah dan edit karya.
     */
    private function aturan(bool $baru): array
    {
        return [
            'judul_proyek'     => ['required', 'string', 'max:150'],
            'id_kategori'      => ['required', 'exists:tb_kategori,id_kategori'],
            'deskripsi'        => ['required', 'string', 'min:20', 'max:5000'],
            'thumbnail'        => [$baru ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'link_demo'        => ['nullable', 'url', 'max:255'],
            'link_source_code' => ['nullable', 'url', 'max:255'],
            'teknologi'        => ['nullable', 'array'],
            'teknologi.*'      => ['exists:tb_teknologi,id_teknologi'],
            'galeri'           => ['nullable', 'array', 'max:6'],
            'galeri.*'         => ['image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ];
    }

    /**
     * Pesan validasi.
     */
    private function pesan(): array
    {
        return [
            'judul_proyek.required' => 'Judul karya wajib diisi.',
            'id_kategori.required'  => 'Pilih kategori karya.',
            'deskripsi.required'    => 'Deskripsi wajib diisi.',
            'deskripsi.min'         => 'Deskripsi minimal 20 karakter agar karya mudah dipahami.',
            'thumbnail.required'   => 'Gambar sampul wajib diunggah.',
            'thumbnail.image'      => 'Gambar sampul harus berupa gambar.',
            'thumbnail.max'        => 'Ukuran gambar sampul maksimal 2 MB.',
            'link_demo.url'        => 'Tautan demo harus diawali http:// atau https://.',
            'link_source_code.url' => 'Tautan kode sumber harus diawali http:// atau https://.',
            'galeri.max'           => 'Maksimal 6 gambar galeri sekali unggah.',
            'galeri.*.image'       => 'Semua file galeri harus berupa gambar.',
            'galeri.*.max'         => 'Ukuran tiap gambar galeri maksimal 2 MB.',
        ];
    }

    /**
     * Menyimpan gambar galeri.
     */
    private function simpanGaleri(Request $request, Proyek $proyek): void
    {
        $urutan = (int) Galeri::where('id_proyek', $proyek->id_proyek)
            ->max('urutan');

        foreach ((array) $request->file('galeri') as $file) {
            Galeri::create([
                'id_proyek' => $proyek->id_proyek,
                'nama_file' => Upload::simpan($file, 'galeri'),
                'urutan'    => ++$urutan,
            ]);
        }
    }

    /**
     * Data yang dikirim ke halaman form.
     */
    private function dataForm(Proyek $proyek, bool $edit = false): array
    {
        return [
            'edit'      => $edit,
            'proyek'    => $proyek,
            'kategori'  => Kategori::orderBy('nama_kategori')->get(),
            'teknologi' => Teknologi::orderBy('nama_teknologi')->get(),
            'dipilih'   => $proyek->exists
                ? $proyek->teknologi->pluck('id_teknologi')->all()
                : [],
        ];
    }

    /**
     * Daftar karya milik siswa.
     */
    public function index(Request $request)
    {
        $proyek = $request->user('siswa')->proyek()
            ->with(['kategori', 'teknologi'])
            ->withCount([
                'komentar' => fn ($q) => $q->tampil()
            ])
            ->latest('tanggal_upload')
            ->paginate(10);

        return view('siswa.proyek.index', compact('proyek'));
    }

    /**
     * Form tambah karya.
     */
    public function create()
    {
        return view(
            'siswa.proyek.form',
            $this->dataForm(new Proyek(), false)
        );
    }

    /**
     * Simpan karya baru.
     */
    public function store(Request $request)
    {
        $data = $request->validate(
            $this->aturan(true),
            $this->pesan()
        );

        $proyek = Proyek::create([
            'id_siswa'         => $request->user('siswa')->id_siswa,
            'id_kategori'      => $data['id_kategori'],
            'judul_proyek'     => $data['judul_proyek'],
            'deskripsi'        => $data['deskripsi'],
            'thumbnail'        => Upload::simpan(
                $request->file('thumbnail'),
                'proyek'
            ),
            'link_demo'        => $data['link_demo'] ?? null,
            'link_source_code' => $data['link_source_code'] ?? null,
            'status_proyek'    => \App\Support\Pengaturan::aktif('moderasi_karya') ? 'pending' : 'disetujui',
            'tanggal_upload'   => now(),
        ]);

        $proyek->teknologi()->sync($data['teknologi'] ?? []);

        $this->simpanGaleri($request, $proyek);

        return redirect()
            ->route('siswa.proyek.index')
            ->with('success', 'Karya tersimpan dan menunggu persetujuan admin.');
    }

    /**
     * Form edit karya.
     */
    public function edit(Request $request, $id)
    {
        $proyek = $this->milik($request, $id)
            ->load(['teknologi', 'galeri']);

        return view(
            'siswa.proyek.form',
            $this->dataForm($proyek, true)
        );
    }

    /**
     * Perbarui karya.
     */
    public function update(Request $request, $id)
    {
        $proyek = $this->milik($request, $id);

        $data = $request->validate(
            $this->aturan(false),
            $this->pesan()
        );

        $isi = [
            'id_kategori'          => $data['id_kategori'],
            'judul_proyek'         => $data['judul_proyek'],
            'deskripsi'            => $data['deskripsi'],
            'link_demo'            => $data['link_demo'] ?? null,
            'link_source_code'     => $data['link_source_code'] ?? null,
            'status_proyek'        => \App\Support\Pengaturan::aktif('moderasi_karya') ? 'pending' : 'disetujui',
            'id_admin_verifikator' => null,
            'catatan_verifikasi'   => null,
        ];

        if ($request->hasFile('thumbnail')) {
            Upload::hapus($proyek->thumbnail, 'proyek');

            $isi['thumbnail'] = Upload::simpan(
                $request->file('thumbnail'),
                'proyek'
            );
        }

        $proyek->update($isi);

        $proyek->teknologi()->sync($data['teknologi'] ?? []);

        // Hapus gambar galeri yang dipilih.
        $hapus = (array) $request->input('hapus_galeri', []);

        foreach (
            Galeri::where('id_proyek', $proyek->id_proyek)
                ->whereIn('id_galeri', $hapus)
                ->get() as $g
        ) {
            Upload::hapus($g->nama_file, 'galeri');
            $g->delete();
        }

        // Simpan gambar galeri baru.
        $this->simpanGaleri($request, $proyek);

        return redirect()
            ->route('siswa.proyek.index')
            ->with('success', 'Perubahan tersimpan. Karya akan diperiksa ulang oleh admin.');
    }

    /**
     * Hapus karya.
     */
    public function destroy(Request $request, $id)
    {
        $proyek = $this->milik($request, $id)
            ->load('galeri');

        Upload::hapus($proyek->thumbnail, 'proyek');

        foreach ($proyek->galeri as $g) {
            Upload::hapus($g->nama_file, 'galeri');
        }

        $proyek->delete();

        return redirect()
            ->route('siswa.proyek.index')
            ->with('success', 'Karya berhasil dihapus.');
    }
}
