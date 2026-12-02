<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Support\Upload;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('siswa.profil', ['saya' => $request->user('siswa')]);
    }

    public function update(Request $request)
    {
        $saya = $request->user('siswa');

        $data = $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'no_hp'         => ['nullable', 'regex:/^[0-9+\-\s]{8,15}$/'],
            'bio'           => ['nullable', 'string', 'max:500'],
            'foto_profil'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'password_lama' => ['nullable', 'required_with:password_baru', 'current_password:siswa'],
            'password_baru' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'nama_lengkap.required'      => 'Nama lengkap wajib diisi.',
            'no_hp.regex'                => 'Nomor HP hanya boleh angka, + atau -, 8-15 karakter.',
            'foto_profil.image'          => 'Foto profil harus berupa gambar.',
            'foto_profil.max'            => 'Ukuran foto maksimal 2 MB.',
            'password_lama.required_with' => 'Isi kata sandi lama untuk mengganti kata sandi.',
            'password_lama.current_password' => 'Kata sandi lama tidak cocok.',
            'password_baru.min'          => 'Kata sandi baru minimal 8 karakter.',
            'password_baru.confirmed'    => 'Konfirmasi kata sandi baru tidak sama.',
        ]);

        $saya->fill([
            'nama_lengkap' => $data['nama_lengkap'],
            'no_hp'        => $data['no_hp'] ?? null,
            'bio'          => $data['bio'] ?? null,
        ]);

        if ($request->hasFile('foto_profil')) {
            Upload::hapus($saya->foto_profil, 'siswa');
            $saya->foto_profil = Upload::simpan($request->file('foto_profil'), 'siswa');
        }
        if (! empty($data['password_baru'])) {
            $saya->password = $data['password_baru']; // di-hash otomatis oleh cast
        }
        $saya->save();

        return back()->with('success', 'Profil diperbarui.');
    }
}
