@extends('siswa.layouts.panel')

@php($edit = $proyek->exists)

@section('title', $edit ? 'Edit karya' : 'Tambah karya')
@section('judul', $edit ? 'Edit Karya' : 'Tambah Karya')
@section('subjudul', $edit ? 'Perbarui informasi karyamu.' : 'Isi detail karya yang ingin kamu tampilkan di Projects Studio.')

@section('content')
<form class="kartu-admin form-kartu" method="POST" enctype="multipart/form-data"
      action="{{ $edit ? route('siswa.proyek.update', $proyek->id_proyek) : route('siswa.proyek.store') }}">
    @csrf

    @if ($edit)
        @method('PUT')
    @endif

    <div class="form-susun">

        @if ($edit && $proyek->status_proyek !== 'pending')
            <div class="info-box">
                Setelah disimpan, karya ini akan diperiksa ulang oleh admin dan sementara tidak tampil di website.
            </div>
        @endif

        @if ($edit && $proyek->status_proyek === 'ditolak' && $proyek->catatan_verifikasi)
            <div class="info-box merah">
                Catatan admin: {{ $proyek->catatan_verifikasi }}
            </div>
        @endif

        {{-- Judul karya --}}
        <div class="isian {{ $errors->has('judul_proyek') ? 'ada-galat' : '' }}">
            <label for="judul_proyek">Judul karya</label>
            <input id="judul_proyek" name="judul_proyek"
                   value="{{ old('judul_proyek', $proyek->judul_proyek) }}"
                   required maxlength="150"
                   placeholder="Contoh: EduKasir — Aplikasi Kasir Sekolah">

            @error('judul_proyek')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Kategori --}}
        <div class="isian {{ $errors->has('id_kategori') ? 'ada-galat' : '' }}">
            <label for="id_kategori">Kategori</label>
            <select id="id_kategori" name="id_kategori" required>
                <option value="">Pilih kategori</option>

                @foreach ($kategori as $k)
                    <option value="{{ $k->id_kategori }}"
                        @selected(old('id_kategori', $proyek->id_kategori) == $k->id_kategori)>
                        {{ $k->nama_kategori }}
                    </option>
                @endforeach
            </select>

            @error('id_kategori')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Deskripsi --}}
        <div class="isian {{ $errors->has('deskripsi') ? 'ada-galat' : '' }}">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" required maxlength="5000"
                      style="min-height:160px">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>

            <p class="bantuan">
                Jelaskan fungsi karya, masalah yang diselesaikan, dan fitur utamanya (minimal 20 karakter).
            </p>

            @error('deskripsi')
                <p class="galat">{{ $message }}</p>
            @enderror
        </div>

        {{-- Teknologi --}}
        <div class="isian">
            <label>Teknologi yang digunakan</label>

            <div class="cek-daftar">
                @foreach ($teknologi as $t)
                    <label class="cek">
                        <input type="checkbox" name="teknologi[]"
                               value="{{ $t->id_teknologi }}"
                               @checked(in_array($t->id_teknologi, old('teknologi', $dipilih)))>
                        {{ $t->nama_teknologi }}
                    </label>
                @endforeach
            </div>
        </div>

        {{-- Thumbnail --}}
        <div class="isian {{ $errors->has('thumbnail') ? 'ada-galat' : '' }}">
            <label for="thumbnail">
                Gambar sampul {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}
            </label>

            <input id="thumbnail" type="file" name="thumbnail"
                   accept="image/png,image/jpeg,image/webp"
                   data-preview="#prev-thumb"
                   @required(! $edit)>

            <p class="bantuan">
                JPG, PNG, atau WebP. Maksimal 2 MB. Disarankan rasio 16:10.
            </p>

            @error('thumbnail')
                <p class="galat">{{ $message }}</p>
            @enderror

            <img id="prev-thumb" class="pratinjau"
                 src="{{ $edit ? $proyek->thumbnail_url : '' }}"
                 alt="Pratinjau sampul"
                 @if (! $edit) hidden @endif>
        </div>

        {{-- Galeri tambahan --}}
        <div class="isian {{ $errors->has('galeri') || $errors->has('galeri.*') ? 'ada-galat' : '' }}">
            <label for="galeri">Gambar galeri tambahan</label>

            <input id="galeri" type="file" name="galeri[]"
                   accept="image/png,image/jpeg,image/webp" multiple>

            <p class="bantuan">
                Maksimal 6 gambar sekali unggah, masing-masing 2 MB.
            </p>

            @error('galeri')
                <p class="galat">{{ $message }}</p>
            @enderror

            @if ($edit && $proyek->galeri->isNotEmpty())
                <div class="galeri-edit">
                    @foreach ($proyek->galeri as $gambar)
                        <label>
                            <img src="{{ $gambar->url }}" alt="">
                            <span>
                                <input type="checkbox" name="hapus_galeri[]"
                                       value="{{ $gambar->id_galeri }}">
                                Hapus
                            </span>
                        </label>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Tautan --}}
        <div class="form-grid">

            <div class="isian {{ $errors->has('link_demo') ? 'ada-galat' : '' }}">
                <label for="link_demo">Tautan demo</label>

                <input id="link_demo" type="url" name="link_demo"
                       value="{{ old('link_demo', $proyek->link_demo) }}"
                       placeholder="https://">

                @error('link_demo')
                    <p class="galat">{{ $message }}</p>
                @enderror
            </div>

            <div class="isian {{ $errors->has('link_source_code') ? 'ada-galat' : '' }}">
                <label for="link_source_code">Tautan kode sumber</label>

                <input id="link_source_code" type="url" name="link_source_code"
                       value="{{ old('link_source_code', $proyek->link_source_code) }}"
                       placeholder="https://github.com/...">

                @error('link_source_code')
                    <p class="galat">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Tombol aksi --}}
        <div class="baris-aksi">
            <button class="tombol-pink" type="submit">
                {{ $edit ? 'Simpan perubahan' : 'Unggah karya' }}
            </button>

            <a class="tombol-garis" href="{{ route('siswa.proyek.index') }}">
                Batal
            </a>
        </div>

    </div>
</form>
@endsection
