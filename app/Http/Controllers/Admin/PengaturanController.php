<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PengaturanController extends Controller
{
    public function index(Request $request)
    {
        return view('admin.pengaturan', ['admin' => $request->user('admin')]);
    }

    public function update(Request $request)
    {
        $admin = $request->user('admin');

        $data = $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'username'      => ['required', 'alpha_dash', 'max:50', Rule::unique('tb_admin', 'username')->ignore($admin->id_admin, 'id_admin')],
            'email'         => ['nullable', 'email', 'max:100'],
            'password_lama' => ['nullable', 'required_with:password_baru'],
            'password_baru' => ['nullable', 'min:8', 'confirmed'],
        ], [
            'password_lama.required_with' => 'Isi kata sandi lama untuk mengganti kata sandi.',
            'password_baru.confirmed'     => 'Konfirmasi kata sandi baru tidak sama.',
            'username.unique'             => 'Username sudah dipakai admin lain.',
        ]);

        if (! empty($data['password_baru'])) {
            if (! Hash::check($data['password_lama'], $admin->password)) {
                return back()->withErrors(['password_lama' => 'Kata sandi lama tidak sesuai.'])->withInput();
            }
            $admin->password = $data['password_baru']; // otomatis di-hash oleh cast model
        }

        $admin->nama_lengkap = $data['nama_lengkap'];
        $admin->username     = $data['username'];
        $admin->email        = $data['email'] ?? null;
        $admin->save();

        return redirect()->route('admin.pengaturan')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
