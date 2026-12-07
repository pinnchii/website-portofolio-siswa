@extends('siswa.layouts.panel')
@section('title', 'Profil saya')
@section('judul', 'Profil Saya')
@section('subjudul', 'Atur data diri yang tampil di halaman profil publikmu.')

@php
    $g = fn ($f) => $errors->has($f) ? 'ada-galat' : '';
@endphp

@section('content')
<form class="kartu-admin form-kartu" method="POST" enctype="multipart/form-data" action="{{ route('siswa.profil.update') }}">
    @csrf @method('PUT')

    <div class="form-susun">
        <div class="foto-baris">
            <span class="fp-avatar besar">@if ($saya->foto_url)<img id="prev-foto" src="{{ $saya->foto_url }}" alt="">@else{{ $saya->inisial }}@endif</span>
            <div class="isian {{ $g('foto_profil') }}" style="flex:1;min-width:220px">
                <label for="foto_profil">Foto profil</label>
                <input id="foto_profil" type="file" name="foto_profil" accept="image/png,image/jpeg,image/webp">
                <p class="bantuan">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                @error('foto_profil')<p class="galat">{{ $message }}</p>@enderror
            </div>
        </div>

        <div class="form-grid">
            <div class="isian"><label>NIS</label><input value="{{ $saya->nis }}" disabled></div>
            <div class="isian"><label>Email</label><input value="{{ $saya->email }}" disabled></div>
        </div>

        <div class="isian {{ $g('nama_lengkap') }}">
            <label for="nama_lengkap">Nama lengkap</label>
            <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $saya->nama_lengkap) }}" required maxlength="100">
            @error('nama_lengkap')<p class="galat">{{ $message }}</p>@enderror
        </div>

        <div class="isian {{ $g('no_hp') }}">
            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp" value="{{ old('no_hp', $saya->no_hp) }}" inputmode="tel">
            <p class="bantuan">Tidak ditampilkan di halaman publik.</p>
            @error('no_hp')<p class="galat">{{ $message }}</p>@enderror
        </div>

        <div class="isian {{ $g('bio') }}">
            <label for="bio">Bio singkat</label>
            <textarea id="bio" name="bio" maxlength="500" placeholder="Ceritakan sedikit tentang dirimu dan keahlianmu.">{{ old('bio', $saya->bio) }}</textarea>
            @error('bio')<p class="galat">{{ $message }}</p>@enderror
        </div>

        <h2 class="judul-seksi">Ganti kata sandi</h2>
        <p class="bantuan">Kosongkan jika tidak ingin mengganti.</p>

        <div class="isian {{ $g('password_lama') }}">
            <label for="password_lama">Kata sandi lama</label>
            <input id="password_lama" type="password" name="password_lama" autocomplete="current-password">
            @error('password_lama')<p class="galat">{{ $message }}</p>@enderror
        </div>
        <div class="form-grid">
            <div class="isian {{ $g('password_baru') }}">
                <label for="password_baru">Kata sandi baru</label>
                <input id="password_baru" type="password" name="password_baru" autocomplete="new-password">
                @error('password_baru')<p class="galat">{{ $message }}</p>@enderror
            </div>
            <div class="isian">
                <label for="password_baru_confirmation">Ulangi kata sandi baru</label>
                <input id="password_baru_confirmation" type="password" name="password_baru_confirmation" autocomplete="new-password">
            </div>
        </div>

        <div class="baris-aksi">
            <button class="tombol-pink" type="submit">Simpan profil</button>
            <a class="tombol-garis" href="{{ route('siswa.dashboard') }}">Batal</a>
        </div>
    </div>
</form>
@endsection
