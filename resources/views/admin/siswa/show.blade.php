
@extends('admin.layouts.app')

@section('title', 'Detail Profil Siswa')
@section('judul', 'Detail Profil Siswa')
@section('subjudul', 'Informasi lengkap siswa, karya yang diunggah, dan aktivitas komentar.')

@section('content')

<section class="halaman-detail-siswa">

    {{-- KEMBALI --}}
    <a href="{{ route('admin.siswa.index') }}"
       class="detail-siswa-kembali">
        <i class="fa-solid fa-arrow-left"></i>
        Kembali ke Profil Siswa
    </a>

    {{-- PROFIL UTAMA --}}
    <div class="detail-profil-card">

        <div class="detail-profil-identitas">

            <div class="detail-avatar-wrapper">

                @if($siswa->foto_url)
                    <img
                        src="{{ $siswa->foto_url }}"
                        alt="{{ $siswa->nama_lengkap }}"
                        class="detail-avatar"
                    >
                @else
                    <div class="detail-avatar detail-avatar-inisial">
                        {{ $siswa->inisial }}
                    </div>
                @endif

            </div>

            <div class="detail-profil-nama">

                <h2>{{ $siswa->nama_lengkap }}</h2>

                <p>
                    {{ $siswa->jurusan ?: 'Jurusan belum diatur' }}
                    @if($siswa->kelas)
                        <span>•</span> {{ $siswa->kelas }}
                    @endif
                </p>

                <div class="detail-status">

                    @if($siswa->status_akun === 'aktif')
                        <span class="siswa-badge aktif">
                            <i></i> Aktif
                        </span>
                    @else
                        <span class="siswa-badge nonaktif">
                            <i></i> Nonaktif
                        </span>
                    @endif

                </div>

            </div>

        </div>

        {{-- INFORMASI IDENTITAS --}}
        <div class="detail-identitas-grid">

            <div class="detail-info-item">
                <span><i class="fa-solid fa-id-card"></i> NIS</span>
                <strong>{{ $siswa->nis }}</strong>
            </div>

            <div class="detail-info-item">
                <span><i class="fa-regular fa-envelope"></i> Email</span>
                <strong>{{ $siswa->email }}</strong>
            </div>

            <div class="detail-info-item">
                <span><i class="fa-solid fa-phone"></i> Nomor HP</span>
                <strong>{{ $siswa->no_hp ?: '-' }}</strong>
            </div>

            <div class="detail-info-item">
                <span><i class="fa-solid fa-graduation-cap"></i> Angkatan</span>
                <strong>{{ $siswa->angkatan ?: '-' }}</strong>
            </div>

            <div class="detail-info-item">
                <span><i class="fa-solid fa-school"></i> Kelas</span>
                <strong>{{ $siswa->kelas ?: '-' }}</strong>
            </div>

            <div class="detail-info-item">
                <span><i class="fa-solid fa-code"></i> Jurusan</span>
                <strong>{{ $siswa->jurusan ?: '-' }}</strong>
            </div>

        </div>

        {{-- BIO --}}
        @if($siswa->bio)

            <div class="detail-bio">
                <span>Tentang Siswa</span>
                <p>{{ $siswa->bio }}</p>
            </div>

        @endif

    </div>

    {{-- STATISTIK KARYA --}}
    <div class="detail-statistik">

        <div class="detail-stat-item">
            <span>Total Karya</span>
            <strong>{{ $jumlahProyek }}</strong>
            <i class="fa-regular fa-folder-open"></i>
        </div>

        <div class="detail-stat-item">
            <span>Disetujui</span>
            <strong>{{ $proyekDisetujui }}</strong>
            <i class="fa-solid fa-circle-check hijau"></i>
        </div>

        <div class="detail-stat-item">
            <span>Menunggu Verifikasi</span>
            <strong>{{ $proyekPending }}</strong>
            <i class="fa-regular fa-clock kuning"></i>
        </div>

        <div class="detail-stat-item">
            <span>Ditolak</span>
            <strong>{{ $proyekDitolak }}</strong>
            <i class="fa-solid fa-circle-xmark merah"></i>
        </div>

    </div>

    {{-- PANEL KARYA DAN KOMENTAR --}}
    <div class="detail-content-grid">

        {{-- KARYA YANG DIUNGGAH --}}
        <div class="detail-panel">

            <div class="detail-panel-header">

                <div>
                    <h3>Karya Terbaru</h3>
                    <p>Daftar karya yang diunggah oleh siswa.</p>
                </div>

                <span class="detail-jumlah">
                    {{ $jumlahProyek }} Karya
                </span>

            </div>

            @if($karyaTerbaru->isEmpty())

                <div class="detail-kosong">
                    <i class="fa-regular fa-folder-open"></i>
                    <p>Siswa belum mengunggah karya.</p>
                </div>

            @else

                <div class="detail-karya-list">

                    @foreach($karyaTerbaru as $proyek)

                        <div class="detail-karya-card">

                            {{-- THUMBNAIL --}}
                            <div class="detail-karya-thumbnail">

                                <img
                                    src="{{ $proyek->thumbnail_url }}"
                                    alt="{{ $proyek->judul_proyek }}"
                                >

                            </div>

                            {{-- INFORMASI KARYA --}}
                            <div class="detail-karya-info">

                                <h4>{{ $proyek->judul_proyek }}</h4>

                                <span class="detail-karya-kategori">
                                    {{ $proyek->kategori?->nama_kategori ?? 'Tanpa Kategori' }}
                                </span>

                                <div class="detail-karya-meta">

                                    <span>
                                        <i class="fa-regular fa-eye"></i>
                                        {{ $proyek->jumlah_view }} Dilihat
                                    </span>

                                    <span>
                                        <i class="fa-regular fa-comments"></i>
                                        {{ $proyek->komentar_count }} Komentar
                                    </span>

                                </div>

                                <div class="detail-teknologi">

                                    @foreach($proyek->teknologi->take(3) as $teknologi)
                                        <span>
                                            {{ $teknologi->nama_teknologi }}
                                        </span>
                                    @endforeach

                                </div>

                            </div>

                            {{-- STATUS KARYA --}}
                            <div class="detail-karya-status">

                                @if($proyek->status_proyek === 'disetujui')

                                    <span class="status-karya disetujui">
                                        Disetujui
                                    </span>

                                @elseif($proyek->status_proyek === 'pending')

                                    <span class="status-karya pending">
                                        Pending
                                    </span>

                                @else

                                    <span class="status-karya ditolak">
                                        Ditolak
                                    </span>

                                @endif

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

        {{-- KOMENTAR TERBARU --}}
        <div class="detail-panel">

            <div class="detail-panel-header">

                <div>
                    <h3>Komentar Terbaru</h3>
                    <p>Aktivitas komentar pada karya siswa.</p>
                </div>

                <span class="detail-jumlah">
                    {{ $komentar->count() }} Terbaru
                </span>

            </div>

            @if($komentar->isEmpty())

                <div class="detail-kosong">
                    <i class="fa-regular fa-comments"></i>
                    <p>Belum ada komentar pada karya siswa.</p>
                </div>

            @else

                <div class="detail-komentar-list">

                    @foreach($komentar as $item)

                        <div class="detail-komentar-item">

                            <div class="detail-komentar-icon">
                                <i class="fa-regular fa-comment-dots"></i>
                            </div>

                            <div class="detail-komentar-info">

                                <div class="detail-komentar-header">

                                    <strong>{{ $item->penulis }}</strong>

                                    @if($item->status === 'tampil')
                                        <span class="komentar-label tampil">
                                            Tampil
                                        </span>
                                    @elseif($item->status === 'pending')
                                        <span class="komentar-label pending">
                                            Pending
                                        </span>
                                    @else
                                        <span class="komentar-label ditolak">
                                            Ditolak
                                        </span>
                                    @endif

                                </div>

                                <p>{{ $item->isi_komentar }}</p>

                                <small>
                                    {{ $item->proyek?->judul_proyek ?? 'Karya tidak tersedia' }}
                                </small>

                                <time>
                                    {{ $item->tanggal_komentar?->translatedFormat('d M Y, H:i') }}
                                </time>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</section>

@endsection