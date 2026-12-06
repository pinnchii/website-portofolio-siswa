<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('siswa.auth.login');
    }

    public function registerForm()
    {
        return view('siswa.auth.register');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::guard('siswa')->attempt(
            $kredensial + ['status_akun' => 'aktif']
        )) {
            $request->session()->regenerate();

            return redirect()->intended(route('siswa.dashboard'));
        }

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi salah, atau akun sedang nonaktif.',
            ])
            ->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'nis' => ['required', 'string', 'max:20', 'unique:tb_siswa,nis'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:tb_siswa,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nis.required' => 'NIS wajib diisi.',
            'nis.unique' => 'NIS sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sama.',
        ]);

        $siswa = Siswa::create([
            'nis' => $data['nis'],
            'nama_lengkap' => $data['nama_lengkap'],
            'email' => $data['email'],
            'password' => $data['password'],
            'status_akun' => 'aktif',
        ]);

        Auth::guard('siswa')->login($siswa);

        $request->session()->regenerate();

        return redirect()
            ->route('siswa.dashboard')
            ->with('success', 'Pendaftaran berhasil. Selamat datang!');
    }

    public function logout(Request $request)
    {
        Auth::guard('siswa')->logout();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}