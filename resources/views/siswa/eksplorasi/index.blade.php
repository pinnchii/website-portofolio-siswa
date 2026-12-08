@extends('siswa.layouts.panel')

@section('title', 'Eksplorasi Karya')

@section('page-heading', 'Eksplorasi Karya')

@section('page-description', 'Temukan berbagai karya kreatif dari siswa lainnya.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/eksplorasi.css') }}">
@endsection

@section('content')

    <div class="explore-page">

        {{-- SEARCH DAN FILTER --}}
        <form action="{{ route('siswa.eksplorasi') }}" method="GET" class="explore-filter">

            <div class="explore-search">
                <span class="search-icon">⌕</span>

                <input type="text" name="cari" placeholder="Cari karya..." value="{{ request('cari') }}">
            </div>

            <div class="explore-filter-controls">

                <select name="kategori" aria-label="Filter kategori">
                    <option value="">Semua Kategori</option>

                    @foreach ($kategori as $itemKategori)
                        <option value="{{ $itemKategori->id_kategori }}"
                            @selected(request('kategori') == $itemKategori->id_kategori)>
                            {{ $itemKategori->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <select name="urutkan" aria-label="Urutkan karya">
                    <option value="terbaru" @selected(request('urutkan', 'terbaru') === 'terbaru')>
                        Terbaru
                    </option>

                    <option value="terlama" @selected(request('urutkan') === 'terlama')>
                        Terlama
                    </option>
                </select>

                <button type="submit" class="explore-search-button">
                    Cari
                </button>

                @if(
                        request()->filled('cari') ||
                        request()->filled('kategori') ||
                        request()->filled('urutkan')
                    )
                    <a href="{{ route('siswa.eksplorasi') }}" class="explore-reset">
                        Reset
                    </a>
                @endif

            </div>
        </form>


        {{-- GRID KARYA --}}
        <div class="explore-grid">

            @forelse ($proyek as $item)

                <article class="explore-card">

                    {{-- KATEGORI --}}
                    <div class="explore-card-top">
                        <span class="explore-category">
                            {{ $item->kategori->nama_kategori ?? 'Umum' }}
                        </span>

                        @if($item->link_demo)
                            <a href="{{ route('siswa.eksplorasi.detail', $item->id_proyek) }}" class="explore-detail-link"
                                aria-label="Lihat karya {{ $item->judul_proyek }}">
                                ↗
                            </a>
                        @else
                            <span class="explore-detail-link disabled">↗</span>
                        @endif
                    </div>

                    {{-- THUMBNAIL --}}
                    <div class="explore-thumbnail">
                        <img src="{{ $item->thumbnail_url }}" alt="{{ $item->judul_proyek }}" loading="lazy">
                    </div>

                    {{-- INFORMASI KARYA --}}
                    <div class="explore-card-body">

                        <h3 title="{{ $item->judul_proyek }}">
                            {{ $item->judul_proyek }}
                        </h3>

                        <p class="explore-description">
                            {{ Str::limit($item->deskripsi, 100) }}
                        </p>

                        {{-- TEKNOLOGI --}}
                        @if($item->teknologi->isNotEmpty())
                            <div class="explore-tech-list">
                                @foreach($item->teknologi->take(3) as $tech)
                                    <span class="explore-tech">
                                        {{ $tech->nama_teknologi }}
                                    </span>
                                @endforeach

                                @if($item->teknologi->count() > 3)
                                    <span class="explore-tech explore-tech-more">
                                        +{{ $item->teknologi->count() - 3 }}
                                    </span>
                                @endif
                            </div>
                        @endif

                        {{-- PEMBUAT DAN STATISTIK --}}
                        <div class="explore-card-footer">

                            <div class="explore-owner">

                                @if($item->siswa && $item->siswa->foto_url)
                                    <img src="{{ $item->siswa->foto_url }}" alt="{{ $item->siswa->nama_lengkap }}"
                                        class="explore-avatar">
                                @else
                                    <div class="explore-avatar">
                                        {{ $item->siswa->inisial ?? 'S' }}
                                    </div>
                                @endif

                                <div class="explore-owner-info">
                                    <span class="explore-owner-name">
                                        {{ $item->siswa->nama_lengkap ?? 'Siswa' }}
                                    </span>

                                    <small>
                                        {{ $item->siswa->kelas ?? '-' }}
                                        ·
                                        {{ $item->siswa->jurusan ?? 'RPL' }}
                                    </small>
                                </div>

                            </div>


                            <div class="explore-stats">

                                <span title="Jumlah favorit" class="explore-stat-item">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                                    </svg>
                                    {{ $item->favorit_count }}
                                </span>

                                <span title="Jumlah tayangan" class="explore-stat-item">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    {{ $item->jumlah_view ?? 0 }}
                                </span>

                                <span title="Jumlah komentar" class="explore-stat-item">
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path
                                            d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" />
                                    </svg>
                                    {{ $item->komentar_count }}
                                </span>

                            </div>


                        </div>

                        {{-- FAVORIT --}}
                        @if(
                                $item->siswa &&
                                $item->id_siswa != $siswa->id_siswa
                            )

                            <div class="explore-favorite">

                                @if(in_array($item->id_proyek, $favoritIds))

                                    <form action="{{ route('siswa.favorit.destroy', $item->id_proyek) }}" method="POST">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="favorite-action-btn active">
                                            ♡ Hapus dari Favorit
                                        </button>
                                    </form>

                                @else

                                    <form action="{{ route('siswa.favorit.store', $item->id_proyek) }}" method="POST">
                                        @csrf

                                        <button type="submit" class="favorite-action-btn">
                                            ♡ Tambah ke Favorit
                                        </button>
                                    </form>

                                @endif

                            </div>

                        @endif

                    </div>
                </article>

            @empty

                <div class="explore-empty">
                    <div class="explore-empty-icon">⌕</div>
                    <h3>Karya belum ditemukan</h3>
                    <p>
                        Coba gunakan kata kunci atau kategori yang berbeda.
                    </p>
                    <a href="{{ route('siswa.eksplorasi') }}">
                        Lihat semua karya
                    </a>
                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($proyek->total() > 0)
            <div class="explore-pagination-wrapper">

                {{-- INFORMASI JUMLAH KARYA --}}
                <span class="explore-pagination-info">
                    Menampilkan {{ $proyek->firstItem() ?? 0 }}
                    dari {{ $proyek->total() }} karya
                </span>

                {{-- NAVIGASI HALAMAN --}}
                <div class="explore-pagination-links">

                    {{-- HALAMAN SEBELUMNYA --}}
                    @if($proyek->onFirstPage())
                        <span class="explore-page-link explore-page-arrow is-disabled" aria-disabled="true">
                            «
                        </span>
                    @else
                        <a href="{{ $proyek->appends(request()->except('page'))->url($proyek->currentPage() - 1) }}"
                            class="explore-page-link explore-page-arrow" aria-label="Halaman sebelumnya">
                            «
                        </a>
                    @endif

                    {{-- NOMOR HALAMAN --}}
                    @for($page = 1; $page <= $proyek->lastPage(); $page++)
                        @if($page == $proyek->currentPage())
                            <span class="explore-page-link is-active" aria-current="page">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $proyek->appends(request()->except('page'))->url($page) }}" class="explore-page-link"
                                aria-label="Halaman {{ $page }}">
                                {{ $page }}
                            </a>
                        @endif
                    @endfor

                    {{-- HALAMAN BERIKUTNYA --}}
                    @if($proyek->hasMorePages())
                        <a href="{{ $proyek->appends(request()->except('page'))->url($proyek->currentPage() + 1) }}"
                            class="explore-page-link explore-page-arrow" aria-label="Halaman berikutnya">
                            »
                        </a>
                    @else
                        <span class="explore-page-link explore-page-arrow is-disabled" aria-disabled="true">
                            »
                        </span>
                    @endif

                </div>
            </div>
        @endif

@endsection