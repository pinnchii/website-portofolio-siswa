{{--
    Footer gaya landing (Figma) untuk halaman pengunjung selain beranda.
    Pakai: @include('pengunjung.partials.landing-footer')
--}}
@php
    $beranda = route('home');
    $linkMasuk = Route::has('siswa.login') ? route('siswa.login') : $beranda;
@endphp
<footer class="footer">
    <div class="footer-cta reveal">
        <div>
            <h2>Wujudkan &amp; Pamerkan Karya<br>Terbaik Siswa.</h2>
            <p>Platform terintegrasi untuk eksplorasi dan apresiasi karya siswa.</p>
        </div>
        <div class="cta-email">
            <span>Tetap Terhubung dengan Kami!</span>
            <form id="formEmail">
                <input type="email" placeholder="Masukkan email Anda" aria-label="Email" required>
                <button type="submit">Kirim</button>
            </form>
        </div>
    </div>

    <div class="garis-hatch"></div>

    <div class="footer-kolom reveal">
        <div>
            <h4>Informasi Kontak</h4>
            <div class="kontak-item">
                <span class="ikon-bulat"><svg viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg></span>
                projectsstudio@gmail.com
            </div>
            <div class="kontak-item">
                <span class="ikon-bulat"><svg viewBox="0 0 24 24"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></span>
                +62 812-3456-7890
            </div>
        </div>
        <div>
            <h4>Tentang</h4>
            <a href="{{ $beranda }}#tentang">Tentang Platform</a>
            <a href="{{ $beranda }}#tentang">Penilaian dan Validasi</a>
        </div>
        <div>
            <h4>Karya &amp; Galeri</h4>
            <a href="{{ route('galeri.index') }}">Semua Karya</a>
            <a href="{{ route('profil.index') }}">Profil Siswa</a>
        </div>
        <div>
            <h4>Ikuti Kami</h4>
            {{-- Ganti URL dengan akun sosial media Projects Studio --}}
            <div class="sosial">
                <a href="https://instagram.com/" target="_blank" rel="noopener" aria-label="Instagram">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6"/></svg>
                </a>
                <a href="https://youtube.com/" target="_blank" rel="noopener" aria-label="YouTube">
                    <svg viewBox="0 0 24 24"><rect x="2" y="5" width="20" height="14" rx="4"/><path d="M10 9l5 3-5 3z"/></svg>
                </a>
                <a href="https://linkedin.com/" target="_blank" rel="noopener" aria-label="LinkedIn">
                    <svg viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="3"/><path d="M8 11v5M8 8v.01M12 16v-5M12 13a2.5 2.5 0 0 1 5 0v3"/></svg>
                </a>
            </div>
        </div>
    </div>

    <div class="garis-hatch"></div>

    <div class="footer-bawah">
        <span>&copy; {{ date('Y') }} Projects Studio · Kelompok 5 XII RPL</span>
        <nav>
            @if (Route::has('admin.login'))<a href="{{ route('admin.login') }}">Admin</a>@endif
            <a href="{{ $linkMasuk }}">Masuk Siswa</a>
        </nav>
    </div>
</footer>