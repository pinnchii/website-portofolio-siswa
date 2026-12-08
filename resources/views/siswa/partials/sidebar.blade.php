
<aside class="sidebar siswa-sidebar" id="sidebar" aria-label="Menu siswa">

    <!-- Logo -->
    <a class="brand siswa-brand" href="{{ route('siswa.dashboard') }}">
        <span class="brand-mark siswa-brand-mark">P</span>
        <span>Projects Studio</span>
    </a>

<!-- Menu Sidebar -->

<!-- 1. Dasbor -->
<a
    class="side-link siswa-link {{ request()->routeIs('siswa.dashboard') ? 'active' : '' }}"
    href="{{ route('siswa.dashboard') }}"
    data-page-dashboard
>
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="m3 10 9-7 9 7"/>
            <path d="M5 9v11h14V9"/>
            <path d="M9 20v-6h6v6"/>
        </svg>
    </span>
    <span>Dasbor</span>
</a>

<!-- 2. Eksplorasi Karya -->
<a class="side-link siswa-link {{ request()->routeIs('siswa.eksplorasi*') ? 'active' : '' }}"
   href="{{ route('siswa.eksplorasi') }}"
   data-page-explore
   >
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="m15.5 8.5-2.2 4.8-4.8 2.2 2.2-4.8z"/>
        </svg>
    </span>
    <span>Eksplorasi Karya</span>
</a>

<!-- 3. Karya Saya -->
<a
    class="side-link siswa-link {{ request()->routeIs('siswa.proyek.*') && !(request()->routeIs('siswa.proyek.show') && request('asal') === 'profil') ? 'active' : '' }}"
    href="{{ route('siswa.proyek.index') }}"
    data-page-myworks
>
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="8" height="8" rx="2"/>
            <rect x="13" y="3" width="8" height="8" rx="2"/>
            <rect x="3" y="13" width="8" height="8" rx="2"/>
            <rect x="13" y="13" width="8" height="8" rx="2"/>
        </svg>
    </span>
    <span>Karya Saya</span>
</a>

<!-- 4. Karya Favorit -->
<a
    class="side-link siswa-link {{ request()->routeIs('siswa.favorit.*') ? 'active' : '' }}"
    href="{{ route('siswa.favorit.index') }}"
    data-page-favorites
>
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <path d="M20.8 8.8c0 4.2-8.8 10-8.8 10s-8.8-5.8-8.8-10a4.7 4.7 0 0 1 8.8-2.3 4.7 4.7 0 0 1 8.8 2.3Z"/>
        </svg>
    </span>
    <span>Karya Favorit</span>
</a>


<!-- 5. Profil Saya -->
<a
    class="side-link siswa-link {{ request()->routeIs('siswa.profil', 'siswa.profil.*') || (request()->routeIs('siswa.proyek.show') && request('asal') === 'profil') ? 'active' : '' }}"
    href="{{ route('siswa.profil') }}"
    data-page-profile
>
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="3" width="16" height="18" rx="4"/>
            <circle cx="12" cy="9" r="3"/>
            <path d="M7.5 18a4.5 4.5 0 0 1 9 0"/>
        </svg>
    </span>
    <span>Profil Saya</span>
</a>

<!-- 6. Pengaturan -->
<a
    class="side-link siswa-link {{ request()->routeIs('siswa.pengaturan') ? 'active' : '' }}"
    href="{{ route('siswa.pengaturan') }}"
    data-page-settings
>
    <span class="menu-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="3"/>
            <path d="m19.4 15 .1.1a1.7 1.7 0 0 1-2.4 2.4l-.1-.1a1.7 1.7 0 0 0-2.9 1.2v.2a1.7 1.7 0 0 1-3.4 0v-.2a1.7 1.7 0 0 0-2.9-1.2l-.1.1a1.7 1.7 0 0 1-2.4-2.4l.1-.1a1.7 1.7 0 0 0-1.2-2.9H4a1.7 1.7 0 0 1 0-3.4h.2a1.7 1.7 0 0 0 1.2-2.9l-.1-.1a1.7 1.7 0 0 1 2.4-2.4l.1.1a1.7 1.7 0 0 0 2.9-1.2V2a1.7 1.7 0 0 1 3.4 0v.2a1.7 1.7 0 0 0 2.9 1.2l.1-.1a1.7 1.7 0 0 1 2.4 2.4l-.1.1a1.7 1.7 0 0 0 1.2 2.9h.2a1.7 1.7 0 0 1 0 3.4h-.2a1.7 1.7 0 0 0-1.2 2.9Z"/>
        </svg>
    </span>
    <span>Pengaturan</span>
</a>

<!-- Footer Sidebar -->
    <div class="siswa-side-foot">

        <!-- Menu Keluar -->
        <form action="{{ route('siswa.logout') }}" method="POST">
            @csrf

            <button type="submit" class="side-link siswa-link siswa-logout">
                <span class="menu-icon">
                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round" stroke-linejoin="round">
                        <path d="M10 17l5-5-5-5"/>
                        <path d="M15 12H3"/>
                        <path d="M12 3h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/>
                    </svg>
                </span>

                <span>Keluar Akun</span>
            </button>
        </form>

    </div>
</aside>
