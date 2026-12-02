@extends('siswa.layouts.panel')
@section('title', 'Profil saya')

@section('content')
<div class="page-head"><h1>Profil saya</h1></div>

<form class="card form-card" method="POST" enctype="multipart/form-data" action="{{ route('siswa.profil.update') }}">
    @csrf @method('PUT')

    <div class="flex mb-2">
        <span class="avatar avatar-lg">@if ($saya->foto_url)<img id="prev-foto" src="{{ $saya->foto_url }}" alt="">@else{{ $saya->inisial }}@endif</span>
        <div>
            <label class="label" for="foto_profil">Foto profil</label>
            <input id="foto_profil" type="file" name="foto_profil" accept="image/png,image/jpeg,image/webp">
            <p class="help">Maksimal 2 MB.</p>
        </div>
    </div>

    <div class="grid grid-2">
        <div class="field"><label>NIS</label><input class="input" value="{{ $saya->nis }}" disabled></div>
        <div class="field"><label>Email</label><input class="input" value="{{ $saya->email }}" disabled></div>
    </div>
    <div class="field">
        <label for="nama_lengkap">Nama lengkap</label>
        <input class="input" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $saya->nama_lengkap) }}" required maxlength="100">
    </div>
    <div class="field">
        <label for="no_hp">Nomor HP</label>
        <input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp', $saya->no_hp) }}" inputmode="tel">
        <p class="help">Tidak ditampilkan di halaman publik.</p>
    </div>
    <div class="field">
        <label for="bio">Bio singkat</label>
        <textarea class="textarea" id="bio" name="bio" maxlength="500">{{ old('bio', $saya->bio) }}</textarea>
    </div>

    <h3 class="mt-3">Ganti kata sandi</h3>
    <p class="muted small">Kosongkan jika tidak ingin mengganti.</p>
    <div class="field"><label for="password_lama">Kata sandi lama</label><input class="input" id="password_lama" type="password" name="password_lama" autocomplete="current-password"></div>
    <div class="grid grid-2">
        <div class="field"><label for="password_baru">Kata sandi baru</label><input class="input" id="password_baru" type="password" name="password_baru" autocomplete="new-password"></div>
        <div class="field"><label for="password_baru_confirmation">Ulangi kata sandi baru</label><input class="input" id="password_baru_confirmation" type="password" name="password_baru_confirmation" autocomplete="new-password"></div>
    </div>

    <button class="btn btn-primary" type="submit">Simpan profil</button>
</form>
@endsection
