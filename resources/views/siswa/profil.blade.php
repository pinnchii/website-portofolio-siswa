@extends('siswa.layouts.panel')

@section('title', 'Profil Saya')

@section('page-heading', 'Profil Saya')
@section('page-description', 'Lihat informasi profil, karya, dan aktivitas akunmu.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}?v=2">
@endsection

@section('content')

    @php
        $tanggalBergabung = $saya->created_at
            ? \Carbon\Carbon::parse($saya->created_at)->translatedFormat('d F Y')
            : '-';

        $statusAkun = $saya->status_akun ?? 'nonaktif';
    @endphp

    <div class="profile-page">

        {{-- =========================
        KARTU PROFIL UTAMA
        ========================== --}}
        <section class="profile-hero">

            <div class="profile-hero-main">

                <div class="profile-avatar-large">
                    @if ($saya->foto_url)
                        <img src="{{ $saya->foto_url }}" alt="Foto {{ $saya->nama_lengkap }}">
                    @else
                        <span>{{ $saya->inisial }}</span>
                    @endif
                </div>

                <div class="profile-identity">
                    <div class="profile-name-row">
                        <h2>{{ $saya->nama_lengkap }}</h2>
                        <span class="profile-role-badge">Siswa</span>
                    </div>

                    <p class="profile-bio">
                        {{ $saya->bio ?: 'Belum ada bio. Yuk, ceritakan sedikit tentang dirimu!' }}
                    </p>

                    <div class="profile-identity-meta">
                        <span>
                            <i class="profile-meta-dot"></i>
                            {{ $saya->kelas }} - {{ $saya->jurusan }}
                        </span>
                    </div>
                </div>

            </div>

            <div class="profile-hero-actions">
                <span class="profile-status {{ $statusAkun === 'aktif' ? 'is-active' : 'is-inactive' }}">
                    <span></span>
                    {{ ucfirst($statusAkun) }}
                </span>

                <a href="{{ route('siswa.profil.edit') }}" class="profile-edit-btn">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m14 5 5 5M4 20l4.5-1 11-11a2.1 2.1 0 0 0-3-3l-11 11L4 20Z" stroke="currentColor"
                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                    Edit Profil
                </a>
            </div>

        </section>


        {{-- =========================
        STATISTIK PROFIL
        ========================== --}}
        <section class="profile-statistics">

            <div class="profile-stat-item">
                <span class="profile-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <rect x="3.5" y="5" width="17" height="16" rx="2" stroke="currentColor" stroke-width="1.8" />
                        <path d="M7.5 3v4M16.5 3v4M3.5 10h17" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" />
                    </svg>
                </span>
                <div>
                    <p>Tanggal Bergabung</p>
                    <strong>{{ $tanggalBergabung }}</strong>
                </div>
            </div>

            <div class="profile-stat-item">
                <span class="profile-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m2.5 9 9.5-5 9.5 5-9.5 5-9.5-5Z" stroke="currentColor" stroke-width="1.8"
                            stroke-linejoin="round" />
                        <path d="M6.5 11.2v5.1c3.5 2.5 7.5 2.5 11 0v-5.1M21.5 9v6" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" />
                    </svg>
                </span>

                <div>
                    <p>Kelas</p>
                    <strong>{{ $saya->kelas }}</strong>
                </div>
            </div>

            <div class="profile-stat-item">
                <span class="profile-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="M6 3.5h8l4 4v13H6a2 2 0 0 1-2-2v-13a2 2 0 0 1 2-2Z" stroke="currentColor"
                            stroke-width="1.8" stroke-linejoin="round" />
                        <path d="M14 3.5v5h5M8 13h8M8 17h8" stroke="currentColor" stroke-width="1.8"
                            stroke-linecap="round" />
                    </svg>
                </span>
                <div>
                    <p>Total Karya</p>
                    <strong>{{ number_format($totalKarya) }}</strong>
                </div>
            </div>

            <div class="profile-stat-item">
                <span class="profile-stat-icon">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path
                            d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                            stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <div>
                    <p>Total Suka</p>
                    <strong>{{ number_format($totalSuka) }}</strong>
                </div>
            </div>

        </section>


        {{-- =========================
        KARYA DAN AKTIVITAS
        ========================== --}}
        <div class="profile-content-grid">

            {{-- KOLOM KARYA --}}
            <section class="profile-work-section">

                <div class="profile-section-heading">
                    <div class="profile-work-heading-content">
    <div class="profile-work-heading-title">
        <span class="profile-work-heading-icon">
            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M3.5 7.5a2 2 0 0 1 2-2h5l2 2h6a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2h-13a2 2 0 0 1-2-2v-11Z"
                    stroke="currentColor" stroke-width="1.7"
                    stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M3.5 10h17"
                    stroke="currentColor" stroke-width="1.7"
                    stroke-linecap="round"/>
            </svg>
        </span>

        <h3>Karya yang Dimiliki</h3>
    </div>

    <p>Kumpulan karya yang telah kamu buat.</p>
</div>

                    <a href="{{ route('siswa.proyek.index') }}" class="profile-see-all">
                        Lihat Semua
                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>

                @if ($karya->isNotEmpty())

                    <div class="profile-work-grid">

                        @foreach ($karya as $proyek)

                            @php
                                $statusLabel = match ($proyek->status_proyek) {
                                    'pending' => 'Menunggu Review',
                                    'disetujui' => 'Dipublikasikan',
                                    'ditolak' => 'Ditolak',
                                    default => 'Tidak Diketahui',
                                };

                                $statusClass = match ($proyek->status_proyek) {
                                    'pending' => 'review',
                                    'disetujui' => 'published',
                                    'ditolak' => 'rejected',
                                    default => '',
                                };

                                $detailUrl = route('siswa.proyek.show', [
                                    'id' => $proyek->id_proyek,
                                    'asal' => 'profil',
                                ]);
                            @endphp

                            <article class="profile-work-card">

                                {{-- THUMBNAIL --}}
                                <div class="profile-work-image">

                                    <a href="{{ $detailUrl }}">
                                        <img src="{{ $proyek->thumbnail_url }}" alt="{{ $proyek->judul_proyek }}">
                                    </a>

                                    <span class="profile-category">
                                        {{ strtoupper($proyek->kategori?->nama_kategori ?? 'KARYA') }}
                                    </span>

                                    <div class="profile-work-likes">
                                        <span>
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path
                                                    d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </span>
                                        <span>{{ number_format($proyek->favorit_count ?? 0, 0, ',', '.') }}</span>
                                    </div>

                                </div>

                                {{-- INFORMASI KARYA --}}
                                <div class="profile-work-body">

                                    <h4>
                                        {{ $proyek->judul_proyek }}
                                    </h4>

                                    <p class="profile-work-description">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($proyek->deskripsi), 85) }}
                                    </p>

                                    {{-- STATISTIK KARYA --}}
                                    <div class="profile-work-stats">

                                        {{-- DILIHAT --}}
                                        <div class="profile-work-stat">
                                            <span class="stat-icon" title="Dilihat">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                            </span>
                                            <strong>{{ number_format($proyek->jumlah_view ?? 0, 0, ',', '.') }}</strong>
                                        </div>

                                        {{-- SUKA --}}
                                        <div class="profile-work-stat">
                                            <span class="stat-icon" title="Suka">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path
                                                        d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z" />
                                                </svg>
                                            </span>
                                            <strong>{{ number_format($proyek->favorit_count ?? 0, 0, ',', '.') }}</strong>
                                        </div>

                                        {{-- KOMENTAR --}}
                                        <div class="profile-work-stat">
                                            <span class="stat-icon" title="Komentar">
                                                <svg viewBox="0 0 24 24" aria-hidden="true">
                                                    <path
                                                        d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z" />
                                                </svg>
                                            </span>
                                            <strong>{{ number_format($proyek->komentar_count ?? 0, 0, ',', '.') }}</strong>
                                        </div>

                                    </div>

                                    {{-- TANGGAL DAN STATUS --}}
                                    <div class="profile-work-footer">

                                        <span class="profile-work-date">
                                            {{ optional($proyek->tanggal_upload)->format('d M Y') }}
                                        </span>

                                        <span class="profile-project-status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </div>

                                    {{-- TOMBOL DETAIL --}}
                                    <a href="{{ $detailUrl }}" class="profile-work-detail-btn">
                                        <span>Lihat Detail</span>

                                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                                            <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>

                    {{-- PAGINATION KARYA --}}
                    <div class="profile-work-pagination">

                        <span class="pagination-info">
                            Menampilkan {{ $karya->firstItem() ?? 0 }}
                            dari {{ $karya->total() }} karya
                        </span>

                        <div class="pagination-links">

                            {{-- HALAMAN SEBELUMNYA --}}
                            @if ($karya->onFirstPage())
                                <span class="profile-page-link profile-page-arrow is-disabled" aria-disabled="true">«</span>
                            @else
                                <a href="{{ $karya->previousPageUrl() }}" class="profile-page-link profile-page-arrow"
                                    aria-label="Halaman sebelumnya">«</a>
                            @endif

                            {{-- NOMOR HALAMAN --}}
                            @for ($page = 1; $page <= $karya->lastPage(); $page++)
                                @if ($page == $karya->currentPage())
                                    <span class="profile-page-link is-active" aria-current="page">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $karya->url($page) }}" class="profile-page-link" aria-label="Halaman {{ $page }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endfor

                            {{-- HALAMAN BERIKUTNYA --}}
                            @if ($karya->hasMorePages())
                                <a href="{{ $karya->nextPageUrl() }}" class="profile-page-link profile-page-arrow"
                                    aria-label="Halaman berikutnya">»</a>
                            @else
                                <span class="profile-page-link profile-page-arrow is-disabled" aria-disabled="true">»</span>
                            @endif

                        </div>
                    </div>

                @endif

            </section>


            {{-- KOLOM AKTIVITAS --}}
            <aside class="profile-activity-section">

                <div class="profile-activity-heading">
    <div class="profile-activity-heading-content">

        <div class="profile-activity-title">
            <span class="profile-activity-heading-icon">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <circle cx="12" cy="12" r="9"
                        stroke="currentColor" stroke-width="1.8"/>
                    <path d="M12 7v5l3 2"
                        stroke="currentColor" stroke-width="1.8"
                        stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>

            <h3>Aktivitas Terbaru</h3>
        </div>

        <p>Yuk, lihat perjalanan dan aktivitas terakhirmu di Projects Studio.</p>

    </div>
</div>

                @if ($aktivitas->isNotEmpty())

                    <div class="profile-activity-list">

                        @foreach ($aktivitas as $index => $item)

                            @php
                                $activityIcons = [
                                    'upload' => 'ΓåÑ',
                                    'suka' => 'ΓÖí',
                                    'komentar' => 'Γûñ',
                                ];

                                $activityClasses = [
                                    'upload' => 'upload',
                                    'suka' => 'like',
                                    'komentar' => 'comment',
                                ];

                                $activityDescriptions = [
                                    'upload' => 'Kamu telah menambahkan karya baru ke koleksi portofoliomu.',
                                    'suka' => 'Kamu telah memberikan apresiasi pada sebuah karya.',
                                    'komentar' => 'Kamu telah berpartisipasi melalui komentar pada karya.',
                                ];

                                $jenisAktivitas = $item['jenis'] ?? 'upload';
                            @endphp

                            <article class="profile-activity-item">

                                <div class="profile-activity-timeline">
                                    <span class="profile-activity-icon {{ $activityClasses[$jenisAktivitas] ?? 'upload' }}">
                                        @if ($jenisAktivitas === 'upload')
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path d="M12 16V4m-5 5 5-5 5 5M4 16v4h16v-4" stroke="currentColor" stroke-width="1.8"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        @elseif ($jenisAktivitas === 'suka')
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path
                                                    d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.7l-1.1-1.1a5.5 5.5 0 0 0-7.8 7.8l1.1 1.1L12 21l7.8-7.5 1.1-1.1a5.5 5.5 0 0 0-.1-7.8Z"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        @else
                                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                                <path
                                                    d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8A8.5 8.5 0 0 1 8.7 3.9a8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"
                                                    stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        @endif
                                    </span>
                                </div>

                                <div class="profile-activity-card">

                                    <div class="profile-activity-card-top">
                                        <span class="profile-activity-type">
                                            {{ ucfirst($jenisAktivitas) }}
                                        </span>

                                        @if ($index === 0)
                                            <span class="profile-activity-latest">Terbaru</span>
                                        @endif
                                    </div>

                                    <strong>{{ $item['judul'] }}</strong>

                                    <p>
                                        {{ $item['deskripsi'] ?: ($activityDescriptions[$jenisAktivitas] ?? 'Kamu memiliki aktivitas baru di Projects Studio.') }}
                                    </p>

                                    <div class="profile-activity-time">
                                        <svg viewBox="0 0 16 16" fill="none" aria-hidden="true">
                                            <circle cx="8" cy="8" r="5.5" stroke="currentColor" stroke-width="1.5" />
                                        </svg>
                                        {{ \Carbon\Carbon::parse($item['waktu'])->diffForHumans() }}
                                    </div>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <div class="profile-empty-activity">
                        <span class="profile-empty-activity-icon">
                            <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7" />
                                <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </span>
                        <h4>Belum Ada Aktivitas</h4>
                        <p>
                            Aktivitasmu akan muncul di sini saat kamu mulai mengunggah,
                            menyukai, atau memberikan komentar pada karya.
                        </p>
                    </div>

                @endif

            </aside>

        </div>

    </div>

@endsection