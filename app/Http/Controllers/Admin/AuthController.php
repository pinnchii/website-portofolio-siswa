<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function form()
    {
        return view('admin.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $email = trim($request->input('email'));
        $password = $request->input('password');

        // Cari akun admin berdasarkan email yang dikirim dari browser.
        $admin = Admin::where('email', $email)->first();

        // Periksa kecocokan password tanpa mencatat password asli.
        $passwordCocok = $admin
            ? Hash::check($password, $admin->password)
            : false;

        // Catat hasil pemeriksaan untuk mengetahui penyebab kegagalan.
        Log::info('PEMERIKSAAN LOGIN ADMIN', [
            'email_diterima' => $email,
            'akun_ditemukan' => $admin !== null,
            'password_cocok' => $passwordCocok,
            'database' => config('database.connections.mysql.database'),
        ]);

        if (Auth::guard('admin')->attempt([
            'email' => $email,
            'password' => $password,
        ])) {
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard');
        }

        Log::warning('LOGIN ADMIN GAGAL', [
            'email' => $email,
            'akun_ditemukan' => $admin !== null,
            'password_cocok' => $passwordCocok,
        ]);

        return back()
            ->withErrors([
                'email' => 'Email atau kata sandi salah.',
            ])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
