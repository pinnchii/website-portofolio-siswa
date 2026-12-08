@extends('admin.layouts.app')
@section('title', 'Pengaturan')
@section('judul', 'Pengaturan')
@section('subjudul', 'Kelola pengaturan sesuai kebutuhan Anda.')

@php
    $g = fn ($f) => $errors->has($f) ? 'ada-galat' : '';
    $ikonLog = [
        'unggah'   => ['ik-pink',  '<path d="M7 18a4 4 0 0 1-.6-7.96A6 6 0 0 1 18 9a4.5 4.5 0 0 1 .5 9H7z"/><path d="M12 17v-5M9.5 14.5L12 12l2.5 2.5"/>'],
        'komentar' => ['ik-ungu',  '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>'],
        'siswa'    => ['ik-biru',  '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>'],
        'bintang'  => ['ik-kuning','<path d="M12 3l2.6 5.6 6 .7-4.5 4.1 1.2 6-5.3-3-5.3 3 1.2-6L3.4 9.3l6-.7z"/>'],
    ];
    $toggle = [
        ['moderasi_karya',    'Moderasi Karya Otomatis',   'Tinjau karya siswa sebelum tampil di galeri publik.'],
        ['moderasi_komentar', 'Moderasi Komentar Otomatis','Tinjau komentar dan testimoni sebelum tampil di galeri publik.'],
        ['izinkan_komentar',  'Izinkan Komentar Pengunjung','Pengunjung dapat memberikan ulasan pada karya.'],
        ['notif_karya_baru',  'Notifikasi Karya Baru',     'Tampilkan pemberitahuan di lonceng saat siswa mengunggah karya.'],
    ];
    $svgMata = '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>';
@endphp

@section('content')
<form method="POST" action="{{ route('admin.pengaturan.update') }}" enctype="multipart/form-data" class="pengaturan-form" novalidate>
    @csrf @method('PUT')

    <div class="pg-grid muncul">
        {{-- ================= Profil akun ================= --}}
        <section class="kartu-admin">
            <div class="pg-kepala">
                <span class="kf-ikon"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
                <div><h3>Profil Akun Admin</h3><p>Kelola informasi dasar akun Anda.</p></div>
            </div>

            <div class="pg-avatar-baris">
                <div class="pg-avatar">
                    <span class="lingkar" id="pgLingkar">
                        @if ($admin->foto_url)<img src="{{ $admin->foto_url }}" alt="Foto {{ $admin->nama_lengkap }}">@else{{ $admin->inisial }}@endif
                    </span>
                    <label class="pg-kamera" for="foto" title="Ganti foto"><svg viewBox="0 0 24 24"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg></label>
                </div>
                <div class="pg-aksi-foto">
                    <label class="tombol-kecil-pink" for="foto"><svg viewBox="0 0 24 24"><path d="M12 16V4M7 9l5-5 5 5M4 20h16"/></svg>Unggah Foto</label>
                    <input id="foto" type="file" name="foto" accept="image/png,image/jpeg,image/webp">
                    <button type="button" class="tombol-kecil-garis" id="hapusFotoTombol" @unless ($admin->foto_url) hidden @endunless>Hapus</button>
                    <input type="checkbox" name="hapus_foto" value="1" id="hapusFoto" hidden>
                    <p class="bantuan">JPG, PNG, atau WebP. Maksimal 2 MB.</p>
                    @error('foto')<p class="galat">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="form-grid">
                <div class="isian {{ $g('nama_lengkap') }}">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $admin->nama_lengkap) }}" required maxlength="100">
                    @error('nama_lengkap')<p class="galat">{{ $message }}</p>@enderror
                </div>
                <div class="isian {{ $g('email') }}">
                    <label for="email">Email Admin</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $admin->email) }}" required maxlength="100">
                    @error('email')<p class="galat">{{ $message }}</p>@enderror
                </div>
                <div class="isian isian-kunci">
                    <label for="peran">Peran / Jabatan</label>
                    <input id="peran" value="{{ $admin->peran_label }}" disabled>
                    <span class="lencana-kunci">Tetap</span>
                </div>
                <div class="isian">
                    <label for="gabung">Tanggal Bergabung</label>
                    <input id="gabung" value="{{ $admin->created_at ? \Illuminate\Support\Carbon::parse($admin->created_at)->translatedFormat('j F Y') : '-' }}" disabled>
                </div>
            </div>
        </section>

        {{-- ================= Preferensi ================= --}}
        <section class="kartu-admin">
            <div class="pg-kepala">
                <span class="kf-ikon"><svg viewBox="0 0 24 24"><path d="M4 6h10M18 6h2M4 12h4M12 12h8M4 18h12M20 18h0"/><circle cx="16" cy="6" r="2"/><circle cx="10" cy="12" r="2"/><circle cx="18" cy="18" r="2"/></svg></span>
                <div><h3>Preferensi Platform &amp; Kurasi</h3><p>Atur cara karya dan komentar ditampilkan.</p></div>
            </div>
            @foreach ($toggle as $t)
                <div class="toggle-baris">
                    <div><b id="lbl-{{ $t[0] }}">{{ $t[1] }}</b><small>{{ $t[2] }}</small></div>
                    <label class="sakelar">
                        <input type="checkbox" name="{{ $t[0] }}" value="1" role="switch" aria-labelledby="lbl-{{ $t[0] }}" @checked(old($t[0], $pref[$t[0]] ?? false))>
                        <span class="geser"></span>
                    </label>
                </div>
            @endforeach
        </section>
    </div>

    <div class="pg-grid muncul" style="--d:1; grid-template-columns: minmax(0,1.5fr) minmax(0,1fr); margin-top:20px">
        {{-- ================= Log aktivitas ================= --}}
        <section class="kartu-admin">
            <div class="pg-kepala">
                <span class="kf-ikon"><svg viewBox="0 0 24 24"><path d="M3 12h4l3-8 4 16 3-8h4"/></svg></span>
                <div><h3>Log Aktivitas <span class="lencana" style="margin-left:6px">Terbaru</span></h3><p>Aktivitas terakhir di platform Projects Studio.</p></div>
                <a class="lihat" href="{{ route('admin.proyek.index') }}">Lihat Semua →</a>
            </div>
            @if ($log->isEmpty())
                <p class="kosong">Belum ada aktivitas.</p>
            @else
                <ul class="log-daftar">
                    @foreach ($log as $l)
                        @php [$kelasIkon, $svgIkon] = $ikonLog[$l['ikon']]; @endphp
                        <li><a class="log-item" href="{{ $l['url'] }}">
                            <span class="notif-ikon {{ $kelasIkon }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $svgIkon !!}</svg></span>
                            <span class="log-isi"><b>{{ $l['judul'] }}</b><small>{{ $l['teks'] }}</small></span>
                            <span class="log-waktu">{{ $l['waktu']->diffForHumans() }} <i></i></span>
                        </a></li>
                    @endforeach
                </ul>
            @endif
        </section>

        {{-- ================= Keamanan ================= --}}
        <section class="kartu-admin">
            <div class="pg-kepala">
                <span class="kf-ikon"><svg viewBox="0 0 24 24"><rect x="4" y="11" width="16" height="10" rx="3"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg></span>
                <div><h3>Keamanan &amp; Kata Sandi</h3><p>Perbarui kata sandi berkala untuk perlindungan akun.</p></div>
            </div>
            <div class="form-susun">
                @foreach ([['password_lama', 'Kata Sandi Saat Ini', '••••••••••••', 'current-password'], ['password_baru', 'Kata Sandi Baru', 'Minimal 8 karakter unik', 'new-password'], ['password_baru_confirmation', 'Konfirmasi Kata Sandi Baru', 'Ulangi kata sandi baru', 'new-password']] as $f)
                    <div class="isian isian-mata {{ $g($f[0]) }}">
                        <label for="{{ $f[0] }}">{{ $f[1] }}</label>
                        <input id="{{ $f[0] }}" type="password" name="{{ $f[0] }}" placeholder="{{ $f[2] }}" autocomplete="{{ $f[3] }}">
                        <button type="button" class="mata" data-mata="#{{ $f[0] }}" aria-label="Tampilkan atau sembunyikan kata sandi"><svg viewBox="0 0 24 24">{!! $svgMata !!}</svg></button>
                        @error($f[0])<p class="galat">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                <p class="bantuan">Kosongkan ketiga kolom ini jika tidak ingin mengganti kata sandi.</p>
            </div>
        </section>
    </div>

    <div class="pg-bar">
        <a class="tombol-garis" href="{{ route('admin.dashboard') }}">Batal</a>
        <button type="submit" class="tombol-pink"><svg viewBox="0 0 24 24"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2zM17 21v-8H7v8M7 3v5h8"/></svg>Simpan Perubahan</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    /* Tampilkan / sembunyikan kata sandi */
    document.querySelectorAll('[data-mata]').forEach(function (b) {
        b.addEventListener('click', function () {
            var i = document.querySelector(b.dataset.mata);
            i.type = i.type === 'password' ? 'text' : 'password';
            b.style.color = i.type === 'text' ? 'var(--pink)' : '';
        });
    });

    /* Pratinjau foto + tombol Hapus */
    var foto = document.getElementById('foto'), lingkar = document.getElementById('pgLingkar');
    var hapusTombol = document.getElementById('hapusFotoTombol'), hapusCek = document.getElementById('hapusFoto');
    var awal = lingkar.innerHTML;
    foto.addEventListener('change', function () {
        var f = foto.files[0]; if (!f) return;
        if (f.size > 2 * 1024 * 1024) { alert('Ukuran foto maksimal 2 MB.'); foto.value = ''; return; }
        lingkar.innerHTML = ''; var img = document.createElement('img'); img.alt = 'Pratinjau foto'; img.src = URL.createObjectURL(f); lingkar.appendChild(img);
        hapusCek.checked = false; hapusTombol.hidden = false;
    });
    hapusTombol.addEventListener('click', function () {
        foto.value = ''; hapusCek.checked = true;
        lingkar.textContent = @json($admin->inisial); hapusTombol.hidden = true;
    });
})();
</script>
@endpush
