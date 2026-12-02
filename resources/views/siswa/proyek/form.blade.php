@extends('siswa.layouts.panel')
@php($edit = $proyek->exists)
@section('title', $edit ? 'Edit karya' : 'Tambah karya')

@section('content')
<div class="page-head">
    <h1>{{ $edit ? 'Edit karya' : 'Tambah karya' }}</h1>
    <a class="btn btn-outline" href="{{ route('siswa.proyek.index') }}">Kembali</a>
</div>

<form class="card form-card" method="POST" enctype="multipart/form-data"
      action="{{ $edit ? route('siswa.proyek.update', $proyek->id_proyek) : route('siswa.proyek.store') }}">
    @csrf
    @if ($edit) @method('PUT') @endif

    @if ($edit && $proyek->status_proyek !== 'pending')
        <div class="alert alert-error">Setelah disimpan, karya ini akan diperiksa ulang oleh admin dan sementara tidak tampil di website.</div>
    @endif

    <div class="field">
        <label for="judul_proyek">Judul karya</label>
        <input class="input" id="judul_proyek" name="judul_proyek" value="{{ old('judul_proyek', $proyek->judul_proyek) }}" required maxlength="150">
    </div>

    <div class="field">
        <label for="id_kategori">Kategori</label>
        <select class="select" id="id_kategori" name="id_kategori" required>
            <option value="">Pilih kategori</option>
            @foreach ($kategori as $k)
                <option value="{{ $k->id_kategori }}" @selected(old('id_kategori', $proyek->id_kategori) == $k->id_kategori)>{{ $k->nama_kategori }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="deskripsi">Deskripsi</label>
        <textarea class="textarea" id="deskripsi" name="deskripsi" required maxlength="5000">{{ old('deskripsi', $proyek->deskripsi) }}</textarea>
        <p class="help">Jelaskan fungsi karya, masalah yang diselesaikan, dan fitur utamanya.</p>
    </div>

    <div class="field">
        <span class="label">Teknologi yang digunakan</span>
        <div class="checks">
            @foreach ($teknologi as $t)
                <label class="check">
                    <input type="checkbox" name="teknologi[]" value="{{ $t->id_teknologi }}" @checked(in_array($t->id_teknologi, old('teknologi', $dipilih)))>
                    {{ $t->nama_teknologi }}
                </label>
            @endforeach
        </div>
    </div>

    <div class="field">
        <label for="thumbnail">Gambar sampul {{ $edit ? '(kosongkan jika tidak diganti)' : '' }}</label>
        <input class="input" id="thumbnail" type="file" name="thumbnail" accept="image/png,image/jpeg,image/webp" data-preview="#prev-thumb" @required(! $edit)>
        <p class="help">JPG, PNG, atau WebP. Maksimal 2 MB. Disarankan rasio 16:10.</p>
        <img id="prev-thumb" class="preview" src="{{ $edit ? $proyek->thumbnail_url : '' }}" alt="Pratinjau sampul" @if (! $edit) hidden @endif>
    </div>

    <div class="field">
        <label for="galeri">Gambar galeri tambahan</label>
        <input class="input" id="galeri" type="file" name="galeri[]" accept="image/png,image/jpeg,image/webp" multiple>
        <p class="help">Maksimal 6 gambar sekali unggah, masing-masing 2 MB.</p>
        @if ($edit && $proyek->galeri->isNotEmpty())
            <div class="checks mt-1">
                @foreach ($proyek->galeri as $g)
                    <label class="check"><img class="thumb-sm" src="{{ $g->url }}" alt=""><input type="checkbox" name="hapus_galeri[]" value="{{ $g->id_galeri }}"> Hapus</label>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid grid-2">
        <div class="field">
            <label for="link_demo">Tautan demo</label>
            <input class="input" id="link_demo" type="url" name="link_demo" value="{{ old('link_demo', $proyek->link_demo) }}" placeholder="https://">
        </div>
        <div class="field">
            <label for="link_source_code">Tautan kode sumber</label>
            <input class="input" id="link_source_code" type="url" name="link_source_code" value="{{ old('link_source_code', $proyek->link_source_code) }}" placeholder="https://github.com/...">
        </div>
    </div>

    <button class="btn btn-primary" type="submit">{{ $edit ? 'Simpan perubahan' : 'Unggah karya' }}</button>
</form>
@endsection
