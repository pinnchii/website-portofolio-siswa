@extends('admin.layouts.panel')
@php($edit = $siswa->exists)
@section('title', $edit ? 'Edit siswa' : 'Tambah siswa')

@section('content')
<div class="page-head">
    <h1>{{ $edit ? 'Edit siswa' : 'Tambah siswa' }}</h1>
    <a class="btn btn-outline" href="{{ route('admin.siswa.index') }}">Kembali</a>
</div>

<form class="card form-card" method="POST" action="{{ $edit ? route('admin.siswa.update', $siswa->id_siswa) : route('admin.siswa.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    <div class="grid grid-2">
        <div class="field"><label for="nis">NIS</label><input class="input" id="nis" name="nis" value="{{ old('nis', $siswa->nis) }}" required maxlength="20"></div>
        <div class="field"><label for="nama_lengkap">Nama lengkap</label><input class="input" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}" required maxlength="100"></div>
    </div>
    <div class="grid grid-2">
        <div class="field"><label for="email">Email (untuk login)</label><input class="input" id="email" type="email" name="email" value="{{ old('email', $siswa->email) }}" required maxlength="100"></div>
        <div class="field">
            <label for="password">Kata sandi {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
            <input class="input" id="password" type="password" name="password" autocomplete="new-password" @required(! $edit)>
            <p class="help">Minimal 8 karakter.</p>
        </div>
    </div>
    <div class="grid grid-2">
        <div class="field"><label for="kelas">Kelas</label><input class="input" id="kelas" name="kelas" value="{{ old('kelas', $siswa->kelas) }}" placeholder="XII RPL 1" required maxlength="20"></div>
        <div class="field"><label for="jurusan">Jurusan</label><input class="input" id="jurusan" name="jurusan" value="{{ old('jurusan', $siswa->jurusan) }}" required maxlength="50"></div>
    </div>
    <div class="grid grid-2">
        <div class="field"><label for="angkatan">Angkatan</label><input class="input" id="angkatan" name="angkatan" value="{{ old('angkatan', $siswa->angkatan) }}" inputmode="numeric" maxlength="4" required></div>
        <div class="field"><label for="no_hp">Nomor HP</label><input class="input" id="no_hp" name="no_hp" value="{{ old('no_hp', $siswa->no_hp) }}" inputmode="tel"></div>
    </div>
    <div class="field"><label for="bio">Bio</label><textarea class="textarea" id="bio" name="bio" maxlength="500">{{ old('bio', $siswa->bio) }}</textarea></div>
    <div class="field">
        <label for="status_akun">Status akun</label>
        <select class="select" id="status_akun" name="status_akun">
            @foreach (['aktif', 'nonaktif'] as $st)<option value="{{ $st }}" @selected(old('status_akun', $siswa->status_akun) === $st)>{{ ucfirst($st) }}</option>@endforeach
        </select>
        <p class="help">Akun nonaktif tidak bisa masuk dan profilnya tidak tampil di website.</p>
    </div>
    <button class="btn btn-primary" type="submit">{{ $edit ? 'Simpan perubahan' : 'Tambah siswa' }}</button>
</form>
@endsection
