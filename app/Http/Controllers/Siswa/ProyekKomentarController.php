<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Komentar;
use App\Models\Proyek;
use App\Models\Favorit;
use Illuminate\Http\Request;

class ProyekKomentarController extends Controller
{
    /**
     * Komentar dari halaman Detail Karya Saya.
     */
    public function store(Request $request, $id)
    {
        $siswa = $request->user('siswa');

        // Siswa hanya dapat mengomentari karya miliknya sendiri
        $proyek = $siswa->proyek()->findOrFail($id);

        $data = $request->validate([
            'isi_komentar' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
            'isi_komentar.min' => 'Komentar minimal 3 karakter.',
            'isi_komentar.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        Komentar::create([
            'id_proyek' => $proyek->id_proyek,
            'id_siswa' => $siswa->id_siswa,
            'isi_komentar' => $data['isi_komentar'],
            'status' => 'disembunyikan',
        ]);

        return redirect()
            ->route('siswa.proyek.show', ['id' => $proyek->id_proyek] + $request->query())
            ->with('success', 'Komentar berhasil dikirim dan sedang menunggu persetujuan admin.');
    }

    /**
     * Komentar dari halaman Detail Eksplorasi Karya.
     */
    public function storeEksplorasi(Request $request, $id)
    {
        $siswa = $request->user('siswa');

        // Hanya karya yang sudah disetujui yang dapat dikomentari
        $proyek = Proyek::disetujui()->findOrFail($id);

        $data = $request->validate([
            'isi_komentar' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
            'isi_komentar.min' => 'Komentar minimal 3 karakter.',
            'isi_komentar.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        Komentar::create([
            'id_proyek' => $proyek->id_proyek,
            'id_siswa' => $siswa->id_siswa,
            'isi_komentar' => $data['isi_komentar'],
            'status' => 'disembunyikan',
        ]);

        return redirect()
            ->route('siswa.eksplorasi.detail', ['id' => $proyek->id_proyek])
            ->with('success', 'Komentar berhasil dikirim dan sedang menunggu persetujuan admin.');
    }

    /**
     * Komentar dari halaman Detail Karya Favorit.
     */
    public function storeFavorit(Request $request, $id)
    {
        $siswa = $request->user('siswa');

        // Pastikan karya masih tersimpan di daftar favorit siswa
        $favorit = Favorit::where('id_siswa', $siswa->id_siswa)
            ->where('id_proyek', $id)
            ->firstOrFail();

        $proyek = Proyek::disetujui()
            ->findOrFail($favorit->id_proyek);

        $data = $request->validate([
            'isi_komentar' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'isi_komentar.required' => 'Komentar tidak boleh kosong.',
            'isi_komentar.min' => 'Komentar minimal 3 karakter.',
            'isi_komentar.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        Komentar::create([
            'id_proyek' => $proyek->id_proyek,
            'id_siswa' => $siswa->id_siswa,
            'isi_komentar' => $data['isi_komentar'],
            'status' => 'disembunyikan',
        ]);

        return redirect()
            ->route('siswa.favorit.detail', ['id' => $proyek->id_proyek])
            ->with('success', 'Komentar berhasil dikirim dan sedang menunggu persetujuan admin.');
    }
}