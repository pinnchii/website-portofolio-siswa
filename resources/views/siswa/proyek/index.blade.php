@extends('siswa.layouts.panel')

@section('title', 'Karya Saya')

@section('page-heading', 'Karya Saya')
@section('page-description', 'Kelola dan pantau semua karya yang telah kamu unggah.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/eksplorasi.css') }}">
    <link rel="stylesheet" href="{{ asset('css/proyek.css') }}">
@endsection

@section('content')
    <div class="proyek-page">

        {{-- SEARCH DAN FILTER --}}
<form action="{{ route('siswa.proyek.index') }}"
      method="GET"
      class="explore-filter proyek-filter-bar">

    {{-- INPUT PENCARIAN --}}
    <div class="explore-search">
        <span class="search-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none">
        <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/>
        <path d="M16 16L21 21" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
</span>

        <input
            type="text"
            name="cari"
            placeholder="Cari karya..."
            value="{{ request('cari') }}"
        >
    </div>

    {{-- FILTER CONTROLS --}}
    <div class="explore-filter-controls">

        {{-- KATEGORI --}}
        <select name="kategori" aria-label="Filter kategori">
            <option value="">Semua Kategori</option>

            @foreach ($kategori as $kat)
                <option
                    value="{{ $kat->id_kategori }}"
                    @selected(request('kategori') == $kat->id_kategori)
                >
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>

        {{-- STATUS --}}
        <select name="status" aria-label="Filter status">
            <option value="">Semua Status</option>
            <option value="disetujui" @selected(request('status') === 'disetujui')>
                Publikasi
            </option>
            <option value="pending" @selected(request('status') === 'pending')>
                Review
            </option>
            <option value="ditolak" @selected(request('status') === 'ditolak')>
                Ditolak
            </option>
        </select>

        {{-- PENGURUTAN --}}
        <select name="urutkan" aria-label="Urutkan karya">
            <option value="terbaru" @selected(request('urutkan', 'terbaru') === 'terbaru')>
                Terbaru
            </option>
            <option value="terlama" @selected(request('urutkan') === 'terlama')>
                Terlama
            </option>
        </select>

        {{-- TOMBOL CARI --}}
        <button type="submit" class="explore-search-button">
            Cari
        </button>

        {{-- RESET --}}
        @if (
            request()->filled('cari') ||
            request()->filled('kategori') ||
            request()->filled('status') ||
            request('urutkan') === 'terlama'
        )
            <a href="{{ route('siswa.proyek.index') }}" class="explore-reset">
                Reset
            </a>
        @endif

    </div>
</form>


        {{-- STATISTIK KARYA --}}
        <div class="proyek-statistics">

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Total Karya</span>
                    <strong>{{ $statistik['total'] }}</strong>
                </div>
                <div class="stat-icon stat-pink">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <rect x="4" y="4" width="16" height="16" rx="3" stroke="currentColor" stroke-width="1.8"/>
        <path d="M8 9H16M8 13H16M8 17H13" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
</div>
            </div>

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Perlu DiReview</span>
                    <strong>{{ $statistik['review'] }}</strong>
                </div>
                <div class="stat-icon stat-orange">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
        <path d="M12 7V12L15 14" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</div>
            </div>

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Dipublikasi</span>
                    <strong>{{ $statistik['publikasi'] }}</strong>
                </div>
                <div class="stat-icon stat-green">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
        <path d="M8 12.5L10.5 15L16 9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
    </svg>
</div>
            </div>

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Ditolak</span>
                    <strong>{{ $statistik['ditolak'] }}</strong>
                </div>
                <div class="stat-icon stat-red">
    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/>
        <path d="M9 9L15 15M15 9L9 15" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
    </svg>
</div>
            </div>

        </div>


        {{-- UPLOAD ACTION --}}
        <div class="proyek-upload-strip">
            <p>Bagikan proyek atau desain terbaru Anda ke portofolio.</p>

            <a href="{{ route('siswa.proyek.create') }}" class="btn-upload-proyek">
    <span class="upload-icon" aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none">
        <path d="M12 16V4M7 9L12 4L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M5 15V19C5 19.55 5.45 20 6 20H18C18.55 20 19 19.55 19 19V15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
</span>
Upload Karya
</a>
        </div>


        {{-- GRID KARYA --}}
        @if ($proyek->isEmpty())

            <div class="proyek-empty">
                <div class="empty-icon" aria-hidden="true">
    <svg viewBox="0 0 48 48" fill="none">
        <path d="M7 13C7 11.9 7.9 11 9 11H20L24 15H39C40.1 15 41 15.9 41 17V36C41 37.1 40.1 38 39 38H9C7.9 38 7 37.1 7 36V13Z" stroke="currentColor" stroke-width="2.5" stroke-linejoin="round"/>
        <path d="M7 20H41" stroke="currentColor" stroke-width="2.5"/>
    </svg>
</div>

                @if (
    request()->filled('cari') ||
    request()->filled('kategori') ||
    request()->filled('status') ||
    request('urutkan') === 'terlama'
)
                    <h3>Karya tidak ditemukan</h3>
                    <p>Coba ubah kata kunci atau filter pencarianmu.</p>
                    <a href="{{ route('siswa.proyek.index') }}">Reset Filter</a>
                @else
                    <h3>Belum ada karya</h3>
                    <p>Yuk, unggah karya pertamamu dan mulai bangun portofolio!</p>
                    <a href="{{ route('siswa.proyek.create') }}">
    <svg class="upload-icon" viewBox="0 0 24 24" fill="none" aria-hidden="true">
        <path d="M12 16V4M7 9L12 4L17 9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M5 15V19C5 19.55 5.45 20 6 20H18C18.55 20 19 19.55 19 19V15" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
    </svg>
    Upload Karya
</a>
                @endif
            </div>

        @else

            <div class="proyek-grid">

                @foreach ($proyek as $p)
                    <article class="proyek-card">

                        {{-- THUMBNAIL --}}
                        <div class="proyek-thumbnail">

                            <img src="{{ $p->thumbnail_url }}" alt="{{ $p->judul_proyek }}">

                            <span class="proyek-category">
                                {{ strtoupper($p->kategori->nama_kategori ?? 'KARYA') }}
                            </span>

                            <div class="proyek-favorite">
                                <span aria-hidden="true">
    <svg viewBox="0 0 24 24" fill="none">
        <path d="M20.8 8.8C20.8 13.2 12 19 12 19S3.2 13.2 3.2 8.8C3.2 5.5 7.2 3.5 12 8C16.8 3.5 20.8 5.5 20.8 8.8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
    </svg>
</span>
                                <span>{{ number_format($p->favorit_count, 0, ',', '.') }}</span>
                            </div>

                        </div>


                        {{-- INFORMASI KARYA --}}
                        <div class="proyek-card-body">

                            <h3 class="proyek-title">
                                {{ $p->judul_proyek }}
                            </h3>

                            <p class="proyek-description">
                                {{ \Illuminate\Support\Str::limit($p->deskripsi, 85) }}
                            </p>


                            {{-- INFORMASI PEMILIK --}}
                            <div class="proyek-creator">
                                <div class="creator-avatar">
                                    {{ optional($p->siswa)->inisial ?? 'S' }}
                                </div>

                                <div class="creator-info">
                                    <strong>
                                        {{ optional($p->siswa)->nama_lengkap ?? 'Siswa' }}
                                    </strong>

                                    <span>
                                        {{ optional($p->siswa)->kelas ?? '' }}
                                        {{ optional($p->siswa)->jurusan ? '· ' . $p->siswa->jurusan : '' }}
                                    </span>
                                </div>
                            </div>


                            {{-- TANGGAL DAN STATUS --}}
                            <div class="proyek-card-footer">

                                <span class="proyek-date">
                                    {{ optional($p->tanggal_upload)->format('d M Y') }}
                                </span>

                                @if ($p->status_proyek === 'disetujui')
                                    <span class="proyek-status status-published">
                                        Publikasi
                                    </span>
                                @elseif ($p->status_proyek === 'pending')
                                    <span class="proyek-status status-review">
                                        Review
                                    </span>
                                @else
                                    <span class="proyek-status status-rejected">
                                        Ditolak
                                    </span>
                                @endif

                            </div>


                            {{-- CATATAN PENOLAKAN --}}
                            @if ($p->status_proyek === 'ditolak' && $p->catatan_verifikasi)
                                <div class="proyek-rejection-note">
                                    Catatan: {{ $p->catatan_verifikasi }}
                                </div>
                            @endif


                            {{-- AKSI KARYA --}}
                            <div class="proyek-card-actions">

                                {{-- DETAIL KARYA SAYA --}}
                                <a href="{{ route('siswa.proyek.show', ['id' => $p->id_proyek] + request()->query()) }}"
                                    class="action-detail">
                                    Detail
                                </a>


                                {{-- EDIT --}}
                                <a href="{{ route('siswa.proyek.edit', $p->id_proyek) }}" class="action-edit">
                                    Edit
                                </a>

                                {{-- HAPUS --}}
                                <form method="POST" action="{{ route('siswa.proyek.destroy', $p->id_proyek) }}"
                                    data-confirm="Hapus karya &quot;{{ $p->judul_proyek }}&quot;? Tindakan ini tidak bisa dibatalkan.">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="action-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </div>
                    </article>
                @endforeach

            </div>


            {{-- PAGINATION --}}
<div class="proyek-pagination">

    <span class="pagination-info">
        Menampilkan {{ $proyek->firstItem() ?? 0 }}
        dari {{ $proyek->total() }} karya
    </span>

    @php
        $proyek->appends(request()->except('page'));
    @endphp

    <div class="pagination-links">

        {{-- HALAMAN SEBELUMNYA --}}
        @if ($proyek->onFirstPage())
    <span class="page-link page-arrow is-disabled" aria-disabled="true">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </span>
@else
    <a href="{{ $proyek->previousPageUrl() }}" class="page-link page-arrow" aria-label="Halaman sebelumnya">
        <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
            <path d="M15 18L9 12L15 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </a>
@endif

        {{-- NOMOR HALAMAN --}}
        @for ($page = 1; $page <= $proyek->lastPage(); $page++)
            @if ($page == $proyek->currentPage())
                <span class="page-link is-active"
                      aria-current="page">{{ $page }}</span>
            @else
                <a href="{{ $proyek->url($page) }}"
                   class="page-link"
                   aria-label="Halaman {{ $page }}">
                    {{ $page }}
                </a>
            @endif
        @endfor

        {{-- HALAMAN BERIKUTNYA --}}
        @if ($proyek->hasMorePages())
            <a href="{{ $proyek->nextPageUrl() }}"
               class="page-link page-arrow" aria-label="Halaman berikutnya">
               <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
</a>
        @else
            <span class="page-link page-arrow is-disabled" aria-disabled="true">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
    <path d="M9 18L15 12L9 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
            </span>
        @endif

    </div>
</div>

        @endif

    </div>
@endsection
