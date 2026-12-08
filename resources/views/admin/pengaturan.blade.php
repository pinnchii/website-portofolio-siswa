@extends('admin.layouts.app')
@section('title', 'Pengaturan')
@section('judul', 'Pengaturan')
@section('subjudul', 'Kelola profil dan keamanan akun admin.')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/form-panel.css') }}">
@endpush

@php
    $g = fn ($f) => $errors->has($f) ? 'ada-galat' : '';
    $inisial = strtoupper(collect(preg_split('/\s+/', trim($admin->nama_lengkap)))->take(2)->map(fn ($w) => mb_substr($w, 0, 1))->implode(''));
@endphp

@section('content')
<form class="pengaturan muncul" method="POST" action="{{ route('admin.pengaturan.update') }}">
    @csrf @method('PUT')

    <section class="kartu-admin">
        <div class="kepala-bagian"><div><h2>Profil Admin</h2><p>Data ini tampil di pojok kanan atas panel.</p></div></div>

        <div class="profil-baris">
            <span class="fp-avatar besar">{{ $inisial }}</span>
            <div>
                <b class="profil-nama">{{ $admin->nama_lengkap }}</b>
                <span class="bantuan">Terakhir diperbarui{{ $admin->updated_at ? \Carbon\Carbon::parse($admin->updated_at)->diffForHumans() : 'belum pernah' }}</span>
            </div>
        </div>

        <div class="form-grid">
            <div class="isian {{ $g('nama_lengkap') }}">
                <label for="nama_lengkap">Nama lengkap</label>
                <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $admin->nama_lengkap) }}" required maxlength="100">
                @error('nama_lengkap')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <div class="isian {{ $g('username') }}">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username', $admin->username) }}" required maxlength="50" autocomplete="username">
                @error('username')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <div class="isian penuh {{ $g('email') }}">
                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" maxlength="100" placeholder="admin@sekolah.sch.id">
                @error('email')<p class="galat">{{ $message }}</p>@enderror
            </div>
        </div>
    </section>

    <section class="kartu-admin">
        <div class="kepala-bagian"><div><h2>Keamanan</h2><p>Kosongkan jika tidak ingin mengganti kata sandi.</p></div></div>

        <div class="form-susun">
            <div class="isian {{ $g('password_lama') }}">
                <label for="password_lama">Kata sandi lama</label>
                <input id="password_lama" type="password" name="password_lama" autocomplete="current-password">
                @error('password_lama')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <div class="form-grid">
                <div class="isian {{ $g('password_baru') }}">
                    <label for="password_baru">Kata sandi baru</label>
                    <input id="password_baru" type="password" name="password_baru" autocomplete="new-password">
                    <p class="bantuan">Minimal 8 karakter.</p>
                    @error('password_baru')<p class="galat">{{ $message }}</p>@enderror
                </div>
                <div class="isian">
                    <label for="password_baru_confirmation">Ulangi kata sandi baru</label>
                    <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" autocomplete="new-password">
                </div>
            </div>
        </div>
    </section>

    <div class="baris-aksi">
        <button class="tombol-pink" type="submit">Simpan Pengaturan</button>
        <a class="tombol-garis" href="{{ route('admin.dashboard') }}">Batal</a>
    </div>
</form>
@endsection
