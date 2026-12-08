<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Models\Proyek;
use App\Models\Siswa;
use App\Models\Testimoni;
use App\Support\Pengaturan;
use App\Support\Upload;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PengaturanController extends Controller
{
    public function index(Request $request)
    {
        // Log aktivitas: gabungan kejadian terbaru dari data asli
        $log = collect();
        Proyek::with('siswa')->latest('tanggal_upload')->take(3)->get()->each(fn ($p) => $log->push([
            'ikon' => 'unggah', 'judul' => ($p->siswa->nama_lengkap ?? 'Siswa') . ' mengunggah karya',
            'teks' => $p->judul_proyek, 'waktu' => $p->tanggal_upload, 'url' => route('admin.proyek.show', $p->id_proyek),
        ]));
        Komentar::with('proyek')->latest('tanggal_komentar')->take(3)->get()->each(fn ($k) => $log->push([
            'ikon' => 'komentar', 'judul' => $k->penulis . ' memberikan komentar',
            'teks' => $k->proyek->judul_proyek ?? 'Karya', 'waktu' => $k->tanggal_komentar, 'url' => route('admin.komentar.index'),
        ]));
        Siswa::whereNotNull('created_at')->latest('created_at')->take(2)->get()->each(fn ($s) => $log->push([
            'ikon' => 'siswa', 'judul' => $s->nama_lengkap . ' bergabung',
            'teks' => $s->kelas ?: 'Siswa baru', 'waktu' => $s->created_at, 'url' => route('admin.siswa.edit', $s->id_siswa),
        ]));
        Testimoni::latest('tanggal')->take(2)->get()->each(fn ($t) => $log->push([
            'ikon' => 'bintang', 'judul' => $t->nama . ' mengirim testimoni',
            'teks' => 'Rating ' . $t->rating . '/5', 'waktu' => $t->tanggal, 'url' => route('admin.testimoni.index'),
        ]));

        return view('admin.pengaturan', [
            'admin' => $request->user('admin'),
            'pref'  => Pengaturan::semua(),
            'log'   => $log->filter(fn ($l) => $l['waktu'])->sortByDesc('waktu')->take(4)->values(),
        ]);
    }

    public function update(Request $request)
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'nama_lengkap'          => ['required', 'string', 'max:100'],
            'email'                 => ['required', 'email', 'max:100'],
            'foto'                  => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'password_lama'         => ['nullable', 'required_with:password_baru'],
            'password_baru'         => ['nullable', 'min:8', 'confirmed'],
        ], [
            'nama_lengkap.required'       => 'Nama lengkap wajib diisi.',
            'email.required'              => 'Email wajib diisi.',
            'email.email'                 => 'Format email belum benar.',
            'foto.image'                  => 'File harus berupa gambar.',
            'foto.max'                    => 'Ukuran foto maksimal 2 MB.',
            'password_lama.required_with' => 'Isi kata sandi saat ini untuk mengganti kata sandi.',
            'password_baru.min'           => 'Kata sandi baru minimal 8 karakter.',
            'password_baru.confirmed'     => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        if (! empty($data['password_baru'])) {
            if (! Hash::check($data['password_lama'], $admin->password)) {
                return back()->withErrors(['password_lama' => 'Kata sandi saat ini tidak sesuai.'])->withInput();
            }
            $admin->password = $data['password_baru']; // di-hash otomatis oleh cast model
        }

        if ($request->hasFile('foto')) {
            Upload::hapus($admin->foto, 'admin');
            $admin->foto = Upload::simpan($request->file('foto'), 'admin');
        } elseif ($request->boolean('hapus_foto')) {
            Upload::hapus($admin->foto, 'admin');
            $admin->foto = null;
        }

        $admin->nama_lengkap = $data['nama_lengkap'];
        $admin->email = $data['email'];
        $admin->save();

        Pengaturan::simpan([
            'moderasi_karya'    => $request->boolean('moderasi_karya'),
            'moderasi_komentar' => $request->boolean('moderasi_komentar'),
            'izinkan_komentar'  => $request->boolean('izinkan_komentar'),
            'notif_karya_baru'  => $request->boolean('notif_karya_baru'),
        ]);

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
