<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function form()
    {
        return view('siswa.auth.login');
    }

    public function login(Request $request)
    {
        $kredensial = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email belum benar.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (Auth::guard('siswa')->attempt($kredensial + ['status_akun' => 'aktif'])) {
            $request->session()->regenerate();

            return redirect()->intended(route('siswa.dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau kata sandi salah, atau akun sedang nonaktif.'])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::guard('siswa')->logout();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
