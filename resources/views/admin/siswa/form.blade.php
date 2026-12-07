
@extends('admin.layouts.app')

@php($edit = isset($siswa) && $siswa->exists)

@section('title', $edit ? 'Edit siswa' : 'Tambah siswa')
@section('judul', $edit ? 'Edit Siswa' : 'Tambah Siswa')
@section('subjudul', $edit ? 'Perbarui data akun ' . $siswa->nama_lengkap . '.' : 'Buat akun baru untuk siswa RPL.')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/form-panel.css') }}">
@endpush

@section('content')
<form class="kartu-admin form-kartu" method="POST"
      action="{{ $edit ? route('admin.siswa.update', $siswa->id_siswa) : route('admin.siswa.store') }}">
    @csrf

    @if ($edit)
        @method('PUT')
    @endif

    <div class="form-grid">

        {{-- NIS --}}
        <div class="isian {{ $errors->has('nis') ? 'ada-galat' : '' }}">
            <label for="nis">NIS</label>
            <input id="nis" name="nis"
                   value="{{ old('nis', $siswa->nis) }}"
                   required maxlength="20">
            @error('nis')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nama lengkap --}}
        <div class="isian {{ $errors->has('nama_lengkap') ? 'ada-galat' : '' }}">
            <label for="nama_lengkap">Nama lengkap</label>
            <input id="nama_lengkap" name="nama_lengkap"
                   value="{{ old('nama_lengkap', $siswa->nama_lengkap) }}"
                   required maxlength="100">
            @error('nama_lengkap')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Email --}}
        <div class="isian {{ $errors->has('email') ? 'ada-galat' : '' }}">
            <label for="email">Email (untuk login)</label>
            <input id="email" type="email" name="email"
                   value="{{ old('email', $siswa->email) }}"
                   required maxlength="100">
            @error('email')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Password --}}
        <div class="isian {{ $errors->has('password') ? 'ada-galat' : '' }}">
            <label for="password">
                Kata sandi {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}
            </label>
            <input id="password" type="password" name="password"
                   autocomplete="new-password"
                   @required(! $edit)>
            <p class="bantuan">Minimal 8 karakter.</p>
            @error('password')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kelas --}}
        <div class="isian {{ $errors->has('kelas') ? 'ada-galat' : '' }}">
            <label for="kelas">Kelas</label>
            <input id="kelas" name="kelas"
                   value="{{ old('kelas', $siswa->kelas) }}"
                   placeholder="XII RPL 1"
                   required maxlength="20">
            @error('kelas')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Jurusan --}}
        <div class="isian {{ $errors->has('jurusan') ? 'ada-galat' : '' }}">
            <label for="jurusan">Jurusan</label>
            <input id="jurusan" name="jurusan"
                   value="{{ old('jurusan', $siswa->jurusan) }}"
                   required maxlength="50">
            @error('jurusan')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Angkatan --}}
        <div class="isian {{ $errors->has('angkatan') ? 'ada-galat' : '' }}">
            <label for="angkatan">Angkatan</label>
            <input id="angkatan" name="angkatan"
                   value="{{ old('angkatan', $siswa->angkatan) }}"
                   inputmode="numeric" maxlength="4" required>
            @error('angkatan')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Nomor HP --}}
        <div class="isian {{ $errors->has('no_hp') ? 'ada-galat' : '' }}">
            <label for="no_hp">Nomor HP</label>
            <input id="no_hp" name="no_hp"
                   value="{{ old('no_hp', $siswa->no_hp) }}"
                   inputmode="tel">
            @error('no_hp')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Bio --}}
        <div class="isian penuh {{ $errors->has('bio') ? 'ada-galat' : '' }}">
            <label for="bio">Bio</label>
            <textarea id="bio" name="bio" maxlength="500">{{ old('bio', $siswa->bio) }}</textarea>
            @error('bio')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Status akun --}}
        <div class="isian penuh {{ $errors->has('status_akun') ? 'ada-galat' : '' }}">
            <label for="status_akun">Status akun</label>
            <select id="status_akun" name="status_akun">
                @foreach (['aktif', 'nonaktif'] as $st)
                    <option value="{{ $st }}"
                        @selected(old('status_akun', $siswa->status_akun) === $st)>
                        {{ ucfirst($st) }}
                    </option>
                @endforeach
            </select>
            <p class="bantuan">
                Akun nonaktif tidak bisa masuk dan profilnya tidak tampil di website.
            </p>
            @error('status_akun')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <div class="baris-aksi" style="margin-top:22px">
        <button class="tombol-pink" type="submit">
            {{ $edit ? 'Simpan perubahan' : 'Tambah siswa' }}
        </button>

        <a class="tombol-garis" href="{{ route('admin.siswa.index') }}">
            Batal
        </a>
    </div>
</form>
@endsection
