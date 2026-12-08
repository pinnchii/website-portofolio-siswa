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
        <span class="search-icon">Γîò</span>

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
                <div class="stat-icon stat-pink">Γûº</div>
            </div>

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Perlu DiReview</span>
                    <strong>{{ $statistik['review'] }}</strong>
                </div>
                <div class="stat-icon stat-orange">Γù╖</div>
            </div>

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Dipublikasi</span>
                    <strong>{{ $statistik['publikasi'] }}</strong>
                </div>
                <div class="stat-icon stat-green">Γ£ô</div>
            </div>

            <div class="proyek-stat-item">
                <div class="stat-info">
                    <span>Ditolak</span>
                    <strong>{{ $statistik['ditolak'] }}</strong>
                </div>
                <div class="stat-icon stat-red">├ù</div>
            </div>

        </div>


        {{-- UPLOAD ACTION --}}
        <div class="proyek-upload-strip">
            <p>Bagikan proyek atau desain terbaru Anda ke portofolio.</p>

            <a href="{{ route('siswa.proyek.create') }}" class="btn-upload-proyek">
                <span>∩╝ï</span> Upload Karya
            </a>
        </div>


        {{-- GRID KARYA --}}
        @if ($proyek->isEmpty())

            <div class="proyek-empty">
                <div class="empty-icon">Γ£ª</div>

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
                    <a href="{{ route('siswa.proyek.create') }}">∩╝ï Upload Karya</a>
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
                                <span>ΓÖÑ</span>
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
                                        {{ optional($p->siswa)->jurusan ? '┬╖ ' . $p->siswa->jurusan : '' }}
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
            <span class="page-link page-arrow is-disabled"
                  aria-disabled="true">┬½</span>
        @else
            <a href="{{ $proyek->previousPageUrl() }}"
               class="page-link page-arrow"
               aria-label="Halaman sebelumnya">┬½</a>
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
               class="page-link page-arrow"
               aria-label="Halaman berikutnya">┬╗</a>
        @else
            <span class="page-link page-arrow is-disabled"
                  aria-disabled="true">┬╗</span>
        @endif

    </div>
</div>

        @endif

    </div>
@endsection
