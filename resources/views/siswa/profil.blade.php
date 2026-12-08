@extends('siswa.layouts.panel')

@section('title', 'Profil Saya')

@section('page-heading', 'Profil Saya')
@section('page-description', 'Lihat informasi profil, karya, dan aktivitas akunmu.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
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
                            {{ $saya->kelas }} ┬╖ {{ $saya->jurusan }}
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
                    <span>Γ£Ä</span>
                    Edit Profil
                </a>
            </div>

        </section>


        {{-- =========================
        STATISTIK PROFIL
        ========================== --}}
        <section class="profile-statistics">

            <div class="profile-stat-item">
                <span class="profile-stat-icon">Γûª</span>
                <div>
                    <p>Tanggal Bergabung</p>
                    <strong>{{ $tanggalBergabung }}</strong>
                </div>
            </div>

            <div class="profile-stat-item">
                <span class="profile-stat-icon">Γîé</span>
                <div>
                    <p>Kelas</p>
                    <strong>{{ $saya->kelas }}</strong>
                </div>
            </div>

            <div class="profile-stat-item">
                <span class="profile-stat-icon">Γûñ</span>
                <div>
                    <p>Total Karya</p>
                    <strong>{{ number_format($totalKarya) }}</strong>
                </div>
            </div>

            <div class="profile-stat-item">
                <span class="profile-stat-icon">ΓÖí</span>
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
                    <div>
                        <h3>Karya yang Dimiliki</h3>
                        <p>Kumpulan karya yang telah kamu buat.</p>
                    </div>

                    <a href="{{ route('siswa.proyek.index') }}" class="profile-see-all">
                        Lihat Semua ΓåÆ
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
                                        <span>ΓÖÑ</span>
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
                                            Γù╖ {{ optional($proyek->tanggal_upload)->format('d M Y') }}
                                        </span>

                                        <span class="profile-project-status {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>

                                    </div>

                                    {{-- TOMBOL DETAIL --}}
                                    <a href="{{ $detailUrl }}" class="profile-work-detail-btn">
                                        Lihat Detail ΓåÆ
                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>

                    {{-- PAGINATION KARYA --}}
                    <div class="profile-work-pagination">

                        <span class="pagination-info">
                            Menampilkan
                            {{ $karya->firstItem() ?? 0 }}
                            dari
                            {{ $karya->total() }}
                            karya
                        </span>

                        <div class="pagination-links">

                            {{-- HALAMAN PERTAMA --}}
                            @if ($karya->currentPage() > 1)
                                <a href="{{ $karya->url(1) }}" aria-label="Halaman pertama">
                                    ┬½
                                </a>
                            @else
                                <span class="disabled">┬½</span>
                            @endif

                            {{-- NOMOR HALAMAN --}}
                            @foreach ($karya->getUrlRange(1, $karya->lastPage()) as $page => $url)
                                @if ($page == $karya->currentPage())
                                    <span class="active" aria-current="page">
                                        {{ $page }}
                                    </span>
                                @else
                                    <a href="{{ $url }}">
                                        {{ $page }}
                                    </a>
                                @endif
                            @endforeach

                            {{-- HALAMAN TERAKHIR --}}
                            @if ($karya->currentPage() < $karya->lastPage())
                                <a href="{{ $karya->url($karya->lastPage()) }}" aria-label="Halaman terakhir">
                                    ┬╗
                                </a>
                            @else
                                <span class="disabled">┬╗</span>
                            @endif

                        </div>
                    </div>

                @endif

            </section>


            {{-- KOLOM AKTIVITAS --}}
            <aside class="profile-activity-section">

                <div class="profile-activity-heading">
                    <div>
                        <div class="profile-activity-title">
                            <span class="profile-activity-heading-icon">Γ£ª</span>
                            <h3>Aktivitas Terbaru</h3>
                        </div>
                        <p>Yuk, lihat perjalanan dan aktivitas terakhirmu di Projects Studio.</p>
                    </div>

                    <span class="profile-activity-count">
                        {{ $aktivitas->count() }} Aktivitas
                    </span>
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
                                        {{ $activityIcons[$jenisAktivitas] ?? 'ΓÇó' }}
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
                                        <span>Γù╖</span>
                                        {{ \Carbon\Carbon::parse($item['waktu'])->diffForHumans() }}
                                    </div>

                                </div>

                            </article>

                        @endforeach

                    </div>

                @else

                    <div class="profile-empty-activity">
                        <span class="profile-empty-activity-icon">Γù╖</span>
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
