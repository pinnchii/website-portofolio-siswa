@extends('admin.layouts.app')
@section('title', 'Teknologi')
@section('judul', 'Teknologi')
@section('subjudul', 'Kelola daftar teknologi yang dipakai pada karya siswa.')

@push('head')
    <link rel="stylesheet" href="{{ asset('css/form-panel.css') }}">
@endpush

@section('content')
    <div class="dua-kolom">
        <form class="kartu-admin" method="POST"
            action="{{ $edit ? route('admin.teknologi.update', $edit->id_teknologi) : route('admin.teknologi.store') }}">
            @csrf
            @if ($edit) @method('PUT') @endif
            <h2 class="judul-kartu">{{ $edit ? 'Edit teknologi' : 'Tambah teknologi' }}</h2>

            <div class="form-susun">
                <div class="isian @error('nama_teknologi') ada-galat @enderror">
                    <label for="nama_teknologi">Nama teknologi</label>
                    <input id="nama_teknologi" name="nama_teknologi"
                        value="{{ old('nama_teknologi', $edit?->nama_teknologi) }}" required maxlength="50"
                        placeholder="Laravel">
                    @error('nama_teknologi')
                    <p class="galat">{{ $message }}</p>@enderror
                </div>
                <div class="isian">
                    <label for="icon">Kode ikon (opsional)</label>
                    <input id="icon" name="icon" value="{{ old('icon', $edit?->icon) }}" maxlength="100"
                        placeholder="laravel, react">
                </div>
                <div class="baris-aksi">
                    <button class="tombol-pink" type="submit">{{ $edit ? 'Simpan' : 'Tambah' }}</button>
                    @if ($edit)<a class="tombol-garis" href="{{ route('admin.teknologi.index') }}">Batal</a>@endif
                </div>
            </div>
        </form>

        <section class="kartu-admin">
            <h2 class="judul-kartu">Daftar teknologi ({{ $items->total() }})</h2>
            @if ($items->isEmpty())
                <div class="kosong">Belum ada teknologi.</div>
            @else
                <div class="tabel-bungkus">
                    <table class="tabel-admin" style="min-width:0">
                        <thead>
                            <tr>
                                <th>Teknologi</th>
                                <th>Dipakai</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $t)
                                <tr>
                                    <td><b>{{ $t->nama_teknologi }}</b></td>
                                    <td>{{ $t->proyek_count }} karya</td>
                                    <td>
                                        <div class="baris-aksi">
                                            <a class="tombol-kecil"
                                                href="{{ route('admin.teknologi.index', ['edit' => $t->id_teknologi]) }}">Edit</a>
                                            <form method="POST" action="{{ route('admin.teknologi.destroy', $t->id_teknologi) }}"
                                                onsubmit="return confirm(@js('Hapus ' . $t->nama_teknologi . '? Teknologi ini juga dilepas dari ' . $t->proyek_count . ' karya.'))">
                                                @csrf @method('DELETE')
                                                <button class="tombol-kecil merah" type="submit">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                {{-- PAGINATION --}}
                @if ($items->hasPages())
                    <div class="teknologi-pagination-wrapper">
                        <span>
                            Menampilkan
                            <strong>{{ $items->firstItem() }}–{{ $items->lastItem() }}</strong>
                            dari <strong>{{ $items->total() }}</strong> teknologi
                        </span>

                        <nav aria-label="Navigasi halaman teknologi">
                            {{-- Sebelumnya --}}
                            @if ($items->onFirstPage())
                                <span class="teknologi-page-disabled">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </span>
                            @else
                                <a href="{{ $items->previousPageUrl() }}" aria-label="Halaman sebelumnya">
                                    <i class="fa-solid fa-chevron-left"></i>
                                </a>
                            @endif

                            {{-- Nomor halaman --}}
                            @foreach ($items->getUrlRange(1, $items->lastPage()) as $page => $url)
                                @if ($page == $items->currentPage())
                                    <span class="teknologi-page-active">{{ $page }}</span>
                                @else
                                    <a href="{{ $url }}">{{ $page }}</a>
                                @endif
                            @endforeach

                            {{-- Berikutnya --}}
                            @if ($items->hasMorePages())
                                <a href="{{ $items->nextPageUrl() }}" aria-label="Halaman berikutnya">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </a>
                            @else
                                <span class="teknologi-page-disabled">
                                    <i class="fa-solid fa-chevron-right"></i>
                                </span>
                            @endif
                        </nav>
                    </div>
                @endif
            @endif
        </section>
    </div>
@endsection