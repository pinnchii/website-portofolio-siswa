<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Favorit;
use App\Models\Komentar;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ProfilController extends Controller
{
    /**
     * Menampilkan halaman Profil Saya.
     */
    public function show(Request $request)
    {
        $saya = $request->user('siswa');

        // Mengambil karya terbaru milik siswa dengan pagination.
        $karya = $saya->proyek()
            ->with('kategori')
            ->withCount([
                'favorit',
                'komentar' => fn($query) => $query->tampil(),
            ])
            ->orderByDesc('tanggal_upload')
            ->paginate(3)
            ->withQueryString();

        // Menghitung seluruh karya milik siswa.
        $totalKarya = $saya->proyek()->count();

        // Menghitung suka yang diterima seluruh karya siswa.
        $totalSuka = Favorit::whereHas('proyek', function ($query) use ($saya) {
            $query->where('id_siswa', $saya->id_siswa);
        })->count();

        // Mengambil aktivitas upload karya.
        $aktivitasUpload = $saya->proyek()
            ->orderByDesc('tanggal_upload')
            ->take(5)
            ->get()
            ->map(function ($proyek) {
                return [
                    'jenis' => 'upload',
                    'judul' => 'Mengunggah karya',
                    'deskripsi' => $proyek->judul_proyek,
                    'waktu' => $proyek->tanggal_upload,
                ];
            });

        // Mengambil aktivitas suka yang diterima.
        $aktivitasSuka = Favorit::whereHas('proyek', function ($query) use ($saya) {
            $query->where('id_siswa', $saya->id_siswa);
        })
            ->with('proyek')
            ->orderByDesc('created_at')
            ->take(5)
            ->get()
            ->map(function ($favorit) {
                return [
                    'jenis' => 'suka',
                    'judul' => 'Mendapatkan suka',
                    'deskripsi' => $favorit->proyek?->judul_proyek ?? 'Karyamu',
                    'waktu' => $favorit->created_at
                        ? Carbon::parse($favorit->created_at)
                        : null,
                ];
            });

        // Mengambil aktivitas komentar yang ditampilkan.
        $aktivitasKomentar = Komentar::tampil()
            ->whereHas('proyek', function ($query) use ($saya) {
                $query->where('id_siswa', $saya->id_siswa);
            })
            ->with(['proyek', 'siswa'])
            ->orderByDesc('tanggal_komentar')
            ->take(5)
            ->get()
            ->map(function ($komentar) {
                return [
                    'jenis' => 'komentar',
                    'judul' => 'Mendapatkan komentar',
                    'deskripsi' => $komentar->penulis
                        . ' pada ' . ($komentar->proyek?->judul_proyek ?? 'karyamu'),
                    'waktu' => $komentar->tanggal_komentar,
                ];
            });

        // Menggabungkan dan mengurutkan aktivitas terbaru.
        $aktivitas = $aktivitasUpload
            ->concat($aktivitasSuka)
            ->concat($aktivitasKomentar)
            ->filter(fn($item) => !empty($item['waktu']))
            ->sortByDesc('waktu')
            ->take(5)
            ->values();

        return view('siswa.profil', compact(
            'saya',
            'karya',
            'totalKarya',
            'totalSuka',
            'aktivitas'
        ));
    }

    /**
     * Menampilkan halaman Edit Profil Saya.
     */
    public function edit(Request $request)
    {
        return view('siswa.edit', [
            'saya' => $request->user('siswa'),
        ]);
    }

    /**
     * Memperbarui profil siswa.
     */
    public function update(Request $request)
    {
        $saya = $request->user('siswa');

        $data = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'kelas' => ['required', 'string', 'max:20'],
            'no_hp' => ['nullable', 'regex:/^[0-9+\-\s]{8,15}$/'],
            'bio' => ['nullable', 'string', 'max:200'],
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password_lama' => ['nullable', 'required_with:password_baru', 'current_password:siswa'],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'kelas.required' => 'Kelas wajib dipilih.',
            'no_hp.regex' => 'Nomor HP hanya boleh angka, + atau -, 8-15 karakter.',
            'foto_profil.image' => 'Foto profil harus berupa gambar.',
            'foto_profil.max' => 'Ukuran foto maksimal 2 MB.',
            'password_lama.required_with' => 'Isi kata sandi lama untuk mengganti kata sandi.',
            'password_lama.current_password' => 'Kata sandi lama tidak cocok.',
            'password_baru.min' => 'Kata sandi baru minimal 8 karakter.',
            'password_baru.confirmed' => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        $saya->fill([
            'nama_lengkap' => $data['nama_lengkap'],
            'kelas' => $data['kelas'],
            'no_hp' => $data['no_hp'] ?? null,
            'bio' => $data['bio'] ?? null,
        ]);

        if ($request->hasFile('foto_profil')) {
            Upload::hapus($saya->foto_profil, 'siswa');
            $saya->foto_profil = Upload::simpan(
                $request->file('foto_profil'),
                'siswa'
            );
        }

        if (!empty($data['password_baru'])) {
            $saya->password = $data['password_baru'];
        }

        $saya->save();

        return redirect()
            ->route('siswa.profil')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
