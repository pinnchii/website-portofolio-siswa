<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title') · Projects Studio</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <!-- CSS Utama -->
    <link rel="stylesheet" href="{{ asset('css/base.css') }}">

    <!-- CSS Panel Bersama -->
    <link rel="stylesheet" href="{{ asset('css/panel.css') }}">

    <!-- CSS Khusus Siswa -->
    <link rel="stylesheet" href="{{ asset('css/siswa.css') }}">

    {{-- Header bersama untuk seluruh halaman siswa --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard-header.css') }}">

    {{-- Toast Notifications --}}
    <link rel="stylesheet" href="{{ asset('css/toast.css') }}">

    @yield('page-styles')
</head>

<body class="panel siswa-panel">

    <!-- Navbar Mobile -->
    <div class="topbar-mobile siswa-mobile-header">

        <a class="brand" href="{{ route('siswa.dashboard') }}">
            <span class="brand-mark">P</span>
            Projects Studio
        </a>

        <button class="btn btn-outline btn-sm" type="button" data-toggle="#sidebar,#scrim" aria-controls="sidebar"
            aria-expanded="false">
            Γÿ░
        </button>

    </div>

    <!-- Overlay Sidebar Mobile -->
    <div class="scrim" id="scrim" data-toggle="#sidebar,#scrim">
    </div>


    <div class="panel-shell siswa-shell">

        <!-- SIDEBAR -->
        @include('siswa.partials.sidebar')


        <!-- KONTEN UTAMA -->
        <main class="main siswa-main">

            @php
                $siswaLogin = auth('siswa')->user();
                $namaSiswa = $siswaLogin?->nama_lengkap ?? 'Siswa';
            @endphp

            {{-- HEADER GLOBAL SISWA --}}
            <div class="dashboard-heading">
                <div>
                    <h1>@yield('page-heading', 'Dashboard')</h1>
                    <p>@yield('page-description', 'Selamat datang di Projects Studio!')</p>
                </div>

                {{-- HEADER ACTIONS --}}
                <div class="dashboard-header-actions">

                    {{-- FORM SEARCH --}}
                    <form action="{{ route('siswa.dashboard') }}" method="GET" class="dashboard-search-form"
                        id="searchForm">

                        <button type="button" class="header-icon-btn search-toggle-btn" id="searchToggle"
                            aria-label="Pencarian" aria-expanded="false" aria-controls="searchInput">

                            <svg viewBox="0 0 24 24" fill="none">
                                <circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="1.7" />
                                <path d="m16 16 4 4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                            </svg>
                        </button>

                        <input type="search" id="searchInput" name="search" placeholder="Cari judul karya..."
                            value="{{ request('search') }}" aria-label="Cari judul karya">

                        <input type="hidden" name="tahun" value="{{ request('tahun', now()->year) }}">

                    </form>

                    <div class="notification-wrapper">
                        <button type="button" class="header-icon-btn notification-btn" id="notificationToggle"
                            aria-label="Notifikasi" aria-expanded="false">
                            <svg viewBox="0 0 24 24" fill="none">
                                <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9" stroke="currentColor"
                                    stroke-width="1.6" stroke-linecap="round" />
                                <path d="M10 21h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
                            </svg>
                            <span class="notification-dot" id="notificationDot"></span>
                        </button>

                        {{-- POPUP NOTIFIKASI --}}
                        <div class="notification-popup" id="notificationPopup">

                            <div class="notification-popup-header">
                                <div class="notification-heading">
                                    <span class="notification-heading-icon">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M18 9a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"
                                                stroke="currentColor" stroke-width="1.7" stroke-linecap="round" />
                                            <path d="M10 21h4" stroke="currentColor" stroke-width="1.7"
                                                stroke-linecap="round" />
                                        </svg>
                                    </span>

                                    <h3>Notifikasi</h3>
                                    <span class="notification-count" id="notificationCount">3 Baru</span>
                                </div>

                                <button type="button" class="mark-all-read" id="markAllRead">
                                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                                        <path d="M5 12.5L10 17L19 7" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <span>Tandai Semua Dibaca</span>
                                </button>
                            </div>

                            {{-- FILTER NOTIFIKASI --}}
                            <div class="notification-tabs">
                                <button type="button" class="notification-tab active" data-filter="all">Semua</button>
                                <button type="button" class="notification-tab" data-filter="activity">Aktivitas</button>
                                <button type="button" class="notification-tab" data-filter="comment">Komentar</button>
                                <button type="button" class="notification-tab" data-filter="system">Sistem</button>
                            </div>

                            {{-- DAFTAR NOTIFIKASI --}}
                            <div class="notification-list" id="notificationList">

                                <div class="notification-item unread" data-category="activity">
                                    <span class="notification-item-icon pink">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M12 16V4m0 0L7 9m5-5 5 5M5 14v5h14v-5" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </span>

                                    <div class="notification-item-content">
                                        <div class="notification-item-title">
                                            <strong>Status karya diperbarui</strong>
                                            <span class="notification-new">Baru</span>
                                        </div>
                                        <p>Karya kamu telah mendapatkan pembaruan status.</p>
                                        <small class="notification-time">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="12" cy="12" r="2" fill="currentColor" />
                                            </svg>
                                            Baru saja
                                        </small>
                                    </div>

                                    <button type="button" class="notification-more" aria-label="Tandai sudah dibaca"
                                        title="Tandai sudah dibaca">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M5 12.5L10 17L19 7" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="notification-item unread" data-category="comment">
                                    <span class="notification-item-icon purple">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M4 5h16v12H9l-5 4V5Z" stroke="currentColor" stroke-width="1.8"
                                                stroke-linejoin="round" />
                                            <path d="M8 9h8M8 13h5" stroke="currentColor" stroke-width="1.8"
                                                stroke-linecap="round" />
                                        </svg>
                                    </span>

                                    <div class="notification-item-content">
                                        <div class="notification-item-title">
                                            <strong>Komentar baru</strong>
                                            <span class="notification-new">Baru</span>
                                        </div>
                                        <p>Ada komentar baru pada salah satu karya kamu.</p>
                                        <small class="notification-time">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="12" cy="12" r="2" fill="currentColor" />
                                            </svg>
                                            Baru saja
                                        </small>
                                    </div>

                                    <button type="button" class="notification-more" aria-label="Tandai sudah dibaca"
                                        title="Tandai sudah dibaca">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M5 12.5L10 17L19 7" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="notification-item unread" data-category="system">
                                    <span class="notification-item-icon yellow">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8" />
                                            <path d="M12 7v6m0 4h.01" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" />
                                        </svg>
                                    </span>

                                    <div class="notification-item-content">
                                        <div class="notification-item-title">
                                            <strong>Informasi sistem</strong>
                                            <span class="notification-new">Baru</span>
                                        </div>
                                        <p>Pastikan informasi profil dan karya kamu selalu diperbarui.</p>
                                        <small class="notification-time">
                                            <svg viewBox="0 0 24 24" aria-hidden="true">
                                                <circle cx="12" cy="12" r="2" fill="currentColor" />
                                            </svg>
                                            Baru saja
                                        </small>
                                    </div>

                                    <button type="button" class="notification-more" aria-label="Tandai sudah dibaca"
                                        title="Tandai sudah dibaca">
                                        <svg viewBox="0 0 24 24" fill="none">
                                            <path d="M5 12.5L10 17L19 7" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" />
                                        </svg>
                                    </button>
                                </div>

                                <div class="notification-empty" id="notificationEmpty" hidden>
                                    Tidak ada notifikasi pada kategori ini.
                                </div>
                            </div>

                            <div class="notification-popup-footer">
                                <span>
                                    Lihat Semua Notifikasi
                                    <svg viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12h14m-6-6 6 6-6 6" fill="none" stroke="currentColor"
                                            stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                            </div>
                        </div>
                    </div>

                    <a href="{{ route('siswa.profil') }}" class="dashboard-profile">
                        <span class="profile-avatar">
                            {{ strtoupper(substr($namaSiswa, 0, 1)) }}
                        </span>
                        <span class="profile-info">
                            <strong>{{ str($namaSiswa)->before(' ') }}</strong>
                            <small>Siswa</small>
                        </span>
                    </a>

                </div>
            </div>

            {{-- FLASH MESSAGE --}}
            @include('partials.flash')

            {{-- ISI HALAMAN --}}
            @yield('content')

        </main>

    </div>


    <!-- JavaScript Utama -->
    <script src="{{ asset('js/base.js') }}"></script>
    <script src="{{ asset('js/student-topbar.js') }}"></script>

</body>

</html>