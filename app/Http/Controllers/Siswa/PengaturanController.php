<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\PreferensiNotifikasi;
use App\Models\PengajuanHapusAkun;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class PengaturanController extends Controller
{
    /**
     * Menampilkan halaman Pengaturan siswa.
     */
    public function index()
    {
        $siswa = auth('siswa')->user();

        $preferensi = PreferensiNotifikasi::firstOrCreate(
            ['id_siswa' => $siswa->id_siswa]
        );

        $pengajuan = PengajuanHapusAkun::where(
            'id_siswa',
            $siswa->id_siswa
        )->first();

        return view('siswa.pengaturan.index', compact(
            'preferensi',
            'pengajuan'
        ));
    }

    /**
     * Memproses perubahan password siswa.
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_lama' => ['required', 'current_password:siswa'],

            'password_baru' => [
                'required',
                'confirmed',
                'different:password_lama',
                Password::min(8),
            ],
        ], [
            'password_lama.required' => 'Password lama wajib diisi.',
            'password_lama.current_password' => 'Password lama yang kamu masukkan salah.',
            'password_baru.required' => 'Password baru wajib diisi.',
            'password_baru.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password_baru.different' => 'Password baru harus berbeda dari password lama.',
            'password_baru.min' => 'Password baru minimal 8 karakter.',
        ]);

        $siswa = auth('siswa')->user();

        $siswa->password = $request->password_baru;
        $siswa->save();

        return redirect()
            ->route('siswa.pengaturan')
            ->with('success', 'Password berhasil diperbarui.');
    }


    /**
     * Menyimpan preferensi notifikasi siswa.
     */
    public function updateNotifikasi(Request $request)
    {
        $request->validate([
            'komentar_karya' => ['sometimes', 'boolean'],
            'apresiasi_karya' => ['sometimes', 'boolean'],
            'status_publikasi' => ['sometimes', 'boolean'],
            'informasi_revisi' => ['sometimes', 'boolean'],
        ]);

        $siswa = auth('siswa')->user();

        PreferensiNotifikasi::updateOrCreate(
            ['id_siswa' => $siswa->id_siswa],
            [
                'komentar_karya' => $request->boolean('komentar_karya'),
                'apresiasi_karya' => $request->boolean('apresiasi_karya'),
                'status_publikasi' => $request->boolean('status_publikasi'),
                'informasi_revisi' => $request->boolean('informasi_revisi'),
            ]
        );

        return redirect()
            ->route('siswa.pengaturan')
            ->with('success', 'Preferensi notifikasi berhasil disimpan.');
    }


    /**
     * Mengirim pengajuan penghapusan akun.
     */
    public function ajukanHapusAkun(Request $request)
    {
        $request->validate([
            'alasan' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'alasan.required' => 'Alasan penghapusan akun wajib diisi.',
            'alasan.min' => 'Alasan minimal 10 karakter.',
            'alasan.max' => 'Alasan maksimal 1000 karakter.',
        ]);

        $siswa = auth('siswa')->user();

        $pengajuan = PengajuanHapusAkun::where(
            'id_siswa',
            $siswa->id_siswa
        )->first();

        if ($pengajuan && $pengajuan->status_pengajuan === 'pending') {
            throw ValidationException::withMessages([
                'alasan' => 'Pengajuan penghapusan akun kamu masih menunggu keputusan admin.',
            ]);
        }

        if ($pengajuan) {
            $pengajuan->update([
                'alasan' => $request->alasan,
                'status_pengajuan' => 'pending',
                'id_admin' => null,
                'catatan_admin' => null,
                'tanggal_pengajuan' => now(),
                'tanggal_diproses' => null,
            ]);
        } else {
            PengajuanHapusAkun::create([
                'id_siswa' => $siswa->id_siswa,
                'alasan' => $request->alasan,
                'status_pengajuan' => 'pending',
                'tanggal_pengajuan' => now(),
            ]);
        }

        return redirect()
            ->route('siswa.pengaturan')
            ->with('success', 'Pengajuan penghapusan akun berhasil dikirim. Akun kamu tetap aktif selama menunggu keputusan admin.');
    }


}
