@extends('siswa.layouts.panel')

@section('title', 'Karya Favorit')

@section('page-heading', 'Karya Favorit')

@section('page-description', 'Kumpulan karya yang kamu simpan sebagai favorit.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/eksplorasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/proyek.css') }}">
@endsection

@section('content')

    <div class="explore-page">


        {{-- SEARCH DAN FILTER --}}
        <form action="{{ route('siswa.favorit.index') }}" method="GET" class="explore-filter">

            {{-- SEARCH --}}
            <div class="explore-search">
                <span class="search-icon">⌕</span>

                <input type="text" name="cari" placeholder="Cari karya..." value="{{ request('cari') }}">
            </div>

            {{-- FILTER CONTROLS --}}
            <div class="explore-filter-controls">

                {{-- KATEGORI --}}
                <select name="kategori" aria-label="Filter kategori">
                    <option value="">Semua Kategori</option>

                    @foreach ($kategori as $kat)
                        <option value="{{ $kat->id_kategori }}" @selected(request('kategori') == $kat->id_kategori)>
                            {{ $kat->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                {{-- URUTAN --}}
                <select name="urutkan" aria-label="Urutkan karya">
                    <option value="terbaru" @selected(request('urutkan', 'terbaru') === 'terbaru')>
                        Terbaru
                    </option>

                    <option value="terlama" @selected(request('urutkan') === 'terlama')>
                        Terlama
                    </option>
                </select>

                {{-- BUTTON CARI --}}
                <button type="submit" class="explore-search-button">
                    Cari
                </button>

                {{-- RESET --}}
                @if (
                        request()->filled('cari') ||
                        request()->filled('kategori') ||
                        request('urutkan') === 'terlama'
                    )
                    <a href="{{ route('siswa.favorit.index') }}" class="explore-reset">
                        Reset
                    </a>
                @endif

            </div>
        </form>


        {{-- GRID KARYA FAVORIT --}}
        <div class="explore-grid">

            @forelse ($favorit as $item)

                @php
                    $proyek = $item->proyek;
                @endphp

                @if ($proyek)

                    <article class="explore-card">

                        {{-- KATEGORI --}}
                        <div class="explore-card-top">
                            <span class="explore-category">
                                {{ $proyek->kategori->nama_kategori ?? 'Umum' }}
                            </span>

                            <a href="{{ route('siswa.favorit.detail', $proyek->id_proyek) }}" class="explore-detail-link"
                                aria-label="Lihat karya {{ $proyek->judul_proyek }}">
                                ↗
                            </a>
                        </div>

                        {{-- THUMBNAIL --}}
                        <div class="explore-thumbnail">
                            <img src="{{ $proyek->thumbnail_url }}" alt="{{ $proyek->judul_proyek }}" loading="lazy">
                        </div>

                        {{-- INFORMASI KARYA --}}
                        <div class="explore-card-body">

                            <h3 title="{{ $proyek->judul_proyek }}">
                                {{ $proyek->judul_proyek }}
                            </h3>

                            <p class="explore-description">
                                {{ Str::limit($proyek->deskripsi, 100) }}
                            </p>

                            {{-- TEKNOLOGI --}}
                            @if ($proyek->teknologi->isNotEmpty())
                                <div class="explore-tech-list">

                                    @foreach ($proyek->teknologi->take(3) as $tech)
                                        <span class="explore-tech">
                                            {{ $tech->nama_teknologi }}
                                        </span>
                                    @endforeach

                                    @if ($proyek->teknologi->count() > 3)
                                        <span class="explore-tech explore-tech-more">
                                            +{{ $proyek->teknologi->count() - 3 }}
                                        </span>
                                    @endif

                                </div>
                            @endif

                            {{-- PEMBUAT DAN STATISTIK --}}
                            <div class="explore-card-footer">

                                <div class="explore-owner">

                                    @if ($proyek->siswa && $proyek->siswa->foto_url)
                                        <img src="{{ $proyek->siswa->foto_url }}" alt="{{ $proyek->siswa->nama_lengkap }}"
                                            class="explore-avatar">
                                    @else
                                        <div class="explore-avatar">
                                            {{ $proyek->siswa->inisial ?? 'S' }}
                                        </div>
                                    @endif

                                    <div class="explore-owner-info">
                                        <span class="explore-owner-name">
                                            {{ $proyek->siswa->nama_lengkap ?? 'Siswa' }}
                                        </span>

                                        <small>
                                            {{ $proyek->siswa->kelas ?? '-' }}
                                            ·
                                            {{ $proyek->siswa->jurusan ?? 'RPL' }}
                                        </small>
                                    </div>

                                </div>

                                <div class="explore-stats">

                                    <span title="Jumlah favorit" class="explore-stat-item">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                                        </svg>
                                        {{ $proyek->favorit_count }}
                                    </span>

                                    <span title="Jumlah tayangan" class="explore-stat-item">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                            <circle cx="12" cy="12" r="3" />
                                        </svg>
                                        {{ $proyek->jumlah_view ?? 0 }}
                                    </span>

                                    <span title="Jumlah komentar" class="explore-stat-item">
                                        <svg viewBox="0 0 24 24" aria-hidden="true">
                                            <path
                                                d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" />
                                        </svg>
                                        {{ $proyek->komentar_count }}
                                    </span>

                                </div>

                            </div>

                            {{-- HAPUS DARI FAVORIT --}}
                            <div class="explore-favorite">
                                <form action="{{ route('siswa.favorit.destroy', $proyek->id_proyek) }}" method="POST"
                                    onsubmit="return confirm('Hapus karya ini dari favorit?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="favorite-action-btn active">
                                        ♡ Hapus dari Favorit
                                    </button>
                                </form>
                            </div>

                        </div>

                    </article>

                @endif

            @empty

                <div class="explore-empty">
                    <div class="explore-empty-icon">♡</div>
                    <h3>Belum Ada Karya Favorit</h3>
                    <p>
                        Kamu belum menyimpan karya apa pun ke daftar favorit.
                    </p>
                    <a href="{{ route('siswa.eksplorasi') }}">
                        Jelajahi Karya
                    </a>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if ($favorit->total() > 0)

            @php
                $favorit->appends(request()->except('page'));
            @endphp

            <div class="explore-pagination-wrapper">

                {{-- INFORMASI JUMLAH KARYA --}}
                <span class="explore-pagination-info">
                    Menampilkan {{ $favorit->firstItem() ?? 0 }}
                    dari {{ $favorit->total() }} karya
                </span>

                {{-- TOMBOL PAGINATION --}}
                <div class="explore-pagination-links">

                    {{-- HALAMAN SEBELUMNYA --}}
                    @if ($favorit->onFirstPage())
                        <span class="explore-page-link explore-page-arrow is-disabled" aria-disabled="true">«</span>
                    @else
                        <a href="{{ $favorit->previousPageUrl() }}" class="explore-page-link explore-page-arrow"
                            aria-label="Halaman sebelumnya">«</a>
                    @endif

                    {{-- NOMOR HALAMAN --}}
                    @for ($page = 1; $page <= $favorit->lastPage(); $page++)

                        @if ($page == $favorit->currentPage())
                            <span class="explore-page-link is-active" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $favorit->url($page) }}" class="explore-page-link" aria-label="Halaman {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif

                    @endfor

                    {{-- HALAMAN BERIKUTNYA --}}
                    @if ($favorit->hasMorePages())
                        <a href="{{ $favorit->nextPageUrl() }}" class="explore-page-link explore-page-arrow"
                            aria-label="Halaman berikutnya">»</a>
                    @else
                        <span class="explore-page-link explore-page-arrow is-disabled" aria-disabled="true">»</span>
                    @endif

                </div>
            </div>

        @endif

@endsection