<?php

namespace App\Http\Controllers\Pengunjung;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Models\Proyek;
use App\Models\Testimoni;
use App\Support\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApresiasiController extends Controller
{
    public function komentar(Request $request, Proyek $proyek)
    {
        abort_unless($proyek->status_proyek === 'disetujui', 404);

        if (! Pengaturan::aktif('izinkan_komentar')) {
            return back()->with('error', 'Komentar sedang dinonaktifkan oleh admin.');
        }

        $siswa = Auth::guard('siswa')->user(); // null jika pengunjung umum

        $data = $request->validate([
            'nama_pengunjung'  => [$siswa ? 'nullable' : 'required', 'string', 'max:100'],
            'email_pengunjung' => [$siswa ? 'nullable' : 'required', 'email', 'max:100'],
            'isi_komentar'     => ['required', 'string', 'min:3', 'max:1000'],
        ], [
            'nama_pengunjung.required'  => 'Nama wajib diisi.',
            'email_pengunjung.required' => 'Email wajib diisi.',
            'email_pengunjung.email'    => 'Format email belum benar.',
            'isi_komentar.required'     => 'Komentar tidak boleh kosong.',
            'isi_komentar.min'          => 'Komentar minimal 3 karakter.',
        ]);

        $moderasi = Pengaturan::aktif('moderasi_komentar');

        Komentar::create([
            'id_proyek'        => $proyek->id_proyek,
            'id_siswa'         => $siswa?->id_siswa,
            'nama_pengunjung'  => $siswa ? null : $data['nama_pengunjung'],
            'email_pengunjung' => $siswa ? null : $data['email_pengunjung'],
            'isi_komentar'     => $data['isi_komentar'],
            'status'           => $moderasi ? 'disembunyikan' : 'tampil',
        ]);

        return redirect(route('proyek.show', $proyek).'#komentar')->with('success', $moderasi
            ? 'Komentar terkirim dan akan tampil setelah ditinjau admin. Terima kasih!'
            : 'Komentar terkirim. Terima kasih sudah mengapresiasi karya ini!');
    }

    public function testimoni(Request $request)
    {
        $siswa = Auth::guard('siswa')->user();

        $data = $request->validate([
            'nama'          => [$siswa ? 'nullable' : 'required', 'string', 'max:100'],
            'isi_testimoni' => ['required', 'string', 'min:5', 'max:500'],
            'rating'        => ['required', 'integer', 'between:1,5'],
        ], [
            'nama.required'          => 'Nama wajib diisi.',
            'isi_testimoni.required' => 'Testimoni tidak boleh kosong.',
            'rating.required'        => 'Pilih rating 1 sampai 5.',
        ]);

        $moderasi = Pengaturan::aktif('moderasi_komentar');

        Testimoni::create([
            'id_siswa'      => $siswa?->id_siswa,
            'nama'          => $siswa?->nama_lengkap ?? $data['nama'],
            'isi_testimoni' => $data['isi_testimoni'],
            'rating'        => $data['rating'],
            'status'        => $moderasi ? 'disembunyikan' : 'tampil',
        ]);

        return redirect(route('home').'#ulasan')->with('success', $moderasi
            ? 'Testimoni terkirim dan akan tampil setelah disetujui admin. Terima kasih!'
            : 'Testimoni terkirim. Terima kasih!');    }
}
