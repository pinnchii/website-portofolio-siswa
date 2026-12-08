
@extends('siswa.layouts.panel')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/detail-eksplorasi.css') }}">
@endsection

@section('title', ($asalHalaman ?? '') === 'favorit' ? 'Detail Karya Favorit' : 'Detail Eksplorasi Karya')

@section('page-heading', ($asalHalaman ?? '') === 'favorit' ? 'Detail Karya Favorit' : 'Detail Eksplorasi Karya')

@section('page-description')
    {{ ($asalHalaman ?? '') === 'favorit'
        ? 'Lihat detail karya yang sudah kamu simpan sebagai favorit.'
        : 'Temukan inspirasi karya, serta berikan apresiasi atau masukan.' }}
@endsection

@section('content')

@php
    $pembuat = $proyek->siswa;

    // Membuka tab komentar setelah pengiriman atau validasi gagal
    $komentarAktif = session()->has('success') || $errors->has('isi_komentar');

    // Thumbnail utama dan seluruh gambar galeri
    $gambarKarya = collect([
        (object) ['url' => $proyek->thumbnail_url]
    ])->concat($proyek->galeri)->values();

    $gambarPertama = $gambarKarya->first();
@endphp

<div class="detail-explore-page">

    {{-- KEMBALI KE EKSPLORASI --}}
    <a href="{{ ($asalHalaman ?? '') === 'favorit'
    ? route('siswa.favorit.index')
    : route('siswa.eksplorasi') }}"
    class="detail-back-link">

    <span>←</span>

    {{ ($asalHalaman ?? '') === 'favorit'
        ? 'Kembali ke Karya Favorit'
        : 'Kembali ke Eksplorasi Karya' }}
    </a>

    {{-- AREA ATAS: GALERI DAN INFORMASI --}}
    <div class="detail-top-grid">

        {{-- KOLOM KIRI: GALERI --}}
        <section class="detail-gallery-card">

            <div class="detail-gallery-main">

                <img
                    src="{{ $gambarPertama->url }}"
                    alt="{{ $proyek->judul_proyek }}"
                    class="detail-main-image"
                    id="detailMainImage"
                >

                <span class="detail-slide-counter" id="detailSlideCounter">
                    1 / {{ $gambarKarya->count() }}
                </span>

            </div>

            <div class="detail-gallery-caption">
                <div>
                    <span class="detail-gallery-label">PRATINJAU KARYA</span>
                    <h2>{{ $proyek->judul_proyek }}</h2>
                </div>
            </div>

            {{-- THUMBNAIL --}}
            <div class="detail-thumbnail-wrapper">

                <button
                    type="button"
                    class="detail-gallery-arrow"
                    id="detailPrev"
                    aria-label="Gambar sebelumnya"
                    {{ $gambarKarya->count() <= 1 ? 'disabled' : '' }}
                >
                    ←
                </button>

                <div class="detail-thumbnail-list" id="detailThumbnailList">

                    @foreach($gambarKarya as $index => $gambar)
                        <button
                            type="button"
                            class="detail-thumbnail {{ $index === 0 ? 'active' : '' }}"
                            data-gallery-index="{{ $index }}"
                            data-gallery-src="{{ $gambar->url }}"
                            aria-label="Lihat gambar {{ $index + 1 }}"
                            aria-pressed="{{ $index === 0 ? 'true' : 'false' }}"
                        >
                            <img
                                src="{{ $gambar->url }}"
                                alt="Thumbnail {{ $index + 1 }}"
                            >
                        </button>
                    @endforeach

                </div>

                <button
                    type="button"
                    class="detail-gallery-arrow"
                    id="detailNext"
                    aria-label="Gambar berikutnya"
                    {{ $gambarKarya->count() <= 1 ? 'disabled' : '' }}
                >
                    →
                </button>

            </div>

        </section>


        {{-- KOLOM KANAN --}}
        <div class="detail-info-column">

            {{-- CARD PEMBUAT KARYA --}}
            <section class="detail-info-card creator-card">

                <div class="detail-card-heading">
                    <span class="detail-card-icon">✦</span>
                    <h3>Pembuat Karya</h3>
                </div>

                @if($pembuat)
                    <div class="creator-profile">

                        <div class="creator-avatar">
                            @if($pembuat->foto_url)
                                <img
                                    src="{{ $pembuat->foto_url }}"
                                    alt="{{ $pembuat->nama_lengkap }}"
                                >
                            @else
                                <span>{{ $pembuat->inisial }}</span>
                            @endif
                        </div>

                        <div class="creator-information">
                            <h4>{{ $pembuat->nama_lengkap }}</h4>
                            <p>
                                {{ $pembuat->kelas }}
                                <span>•</span>
                                {{ $pembuat->jurusan }}
                            </p>
                        </div>

                    </div>

                    <p class="creator-bio">
                        {{ $pembuat->bio ?: 'Siswa kreatif yang terus mengembangkan ide dan karyanya.' }}
                    </p>

                    {{-- Profil publik belum tersedia --}}
                    <div class="creator-profile-note">
                        Profil pembuat karya
                    </div>
                @else
                    <p>Informasi pembuat karya tidak tersedia.</p>
                @endif

            </section>


            {{-- CARD PERFORMA KARYA --}}
            <section class="detail-info-card performance-card">

                <div class="detail-card-heading">
                    <span class="detail-card-icon">↗</span>
                    <h3>Performa Karya</h3>
                </div>

                <div class="performance-list">

                    <div class="performance-item">
                        <strong>
                            {{ number_format($proyek->jumlah_view ?? 0) }}
                        </strong>
                        <span>Dilihat</span>
                    </div>

                    <div class="performance-item">
                        <strong>
                            {{ number_format($proyek->favorit_count ?? 0) }}
                        </strong>
                        <span>Suka</span>
                    </div>

                    <div class="performance-item">
                        <strong>
                            {{ number_format($proyek->komentar_count ?? 0) }}
                        </strong>
                        <span>Komentar</span>
                    </div>

                </div>

            </section>


            {{-- CARD APRESIASI --}}
            <section class="detail-info-card appreciation-card">

                <div class="detail-card-heading">
                    <span class="detail-card-icon">♡</span>
                    <h3>Apresiasi Karya</h3>
                </div>

                @if($isFavorit)

                    <form
                        action="{{ route('siswa.favorit.destroy', $proyek->id_proyek) }}"
                        method="POST"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="detail-like-button liked">
                            ♥ Sudah Disukai
                        </button>
                    </form>

                @else

                    <form
                        action="{{ route('siswa.favorit.store', $proyek->id_proyek) }}"
                        method="POST"
                    >
                        @csrf

                        <button type="submit" class="detail-like-button">
                            ♡ Suka Karya
                        </button>
                    </form>

                @endif

                <p>Berikan apresiasi untuk karya kreatif ini.</p>

            </section>

        </div>

    </div>


    {{-- AREA BAWAH: DESKRIPSI DAN KOMENTAR --}}
    <section class="detail-content-card">

        {{-- TAB NAVIGASI --}}
        <div class="detail-content-tabs">

            <button
                type="button"
                class="detail-content-tab {{ !$komentarAktif ? 'active' : '' }}"
                data-detail-tab="description"
            >
                Deskripsi
            </button>

            <button
    type="button"
    class="detail-content-tab {{ $komentarAktif ? 'active' : '' }}"
    data-detail-tab="comments"
>
    Komentar ({{ $proyek->komentar_count ?? 0 }})
</button>

        </div>


        {{-- PANEL DESKRIPSI --}}
        <div
    class="detail-tab-panel {{ !$komentarAktif ? 'active' : '' }}"
    id="detailDescription"
    data-detail-panel="description"
    {{ $komentarAktif ? 'hidden' : '' }}
>

            <div class="detail-description-grid">

                {{-- TENTANG KARYA --}}
                <div class="detail-description-main">

                    <span class="detail-topic-badge">
                        {{ $proyek->kategori?->nama_kategori ?? 'Karya Siswa' }}
                    </span>

                    <h3>Tentang Karya</h3>

                    <div class="detail-description-text">
                        {!! nl2br(e($proyek->deskripsi ?: 'Belum ada deskripsi untuk karya ini.')) !!}
                    </div>

                </div>


                {{-- INFORMASI TEKNOLOGI --}}
                <div class="detail-description-meta">

                    <div class="detail-meta-section">

                        <h3>Teknologi yang Digunakan</h3>

                        <div class="detail-tech-list">

                            @forelse($proyek->teknologi as $teknologi)
                                <span class="detail-tech-badge">
                                    {{ $teknologi->nama_teknologi ?? $teknologi->nama ?? 'Teknologi' }}
                                </span>
                            @empty
                                <span class="detail-meta-empty">
                                    Belum ada teknologi yang ditambahkan.
                                </span>
                            @endforelse

                        </div>

                    </div>

                    <div class="detail-meta-section">

                        <h3>Kategori Karya</h3>

                        <span class="detail-category-badge">
                            {{ $proyek->kategori?->nama_kategori ?? 'Tidak berkategori' }}
                        </span>

                    </div>

                </div>

            </div>

        </div>


        {{-- PANEL KOMENTAR --}}
        <div
    class="detail-tab-panel {{ $komentarAktif ? 'active' : '' }}"
    id="detailComments"
    data-detail-panel="comments"
    {{ !$komentarAktif ? 'hidden' : '' }}
>

            <div class="detail-comments-heading">
                <h3>Komentar Karya</h3>
                <span>{{ $komentar->count() }} komentar</span>
            </div>


{{-- FORM TAMBAH KOMENTAR --}}
<form
    action="{{ ($asalHalaman ?? '') === 'favorit'
    ? route('siswa.favorit.komentar.store', ['id' => $proyek->id_proyek])
    : route('siswa.eksplorasi.komentar.store', ['id' => $proyek->id_proyek]) }}"
    method="POST"
    class="detail-comment-form"
>
    @csrf

    <label for="isi_komentar">Tulis Komentar</label>

    <textarea
        id="isi_komentar"
        name="isi_komentar"
        placeholder="Tuliskan komentar atau tanggapan untuk karya ini..."
        minlength="3"
        maxlength="2000"
        required
    >{{ old('isi_komentar') }}</textarea>

    @error('isi_komentar')
        <p class="detail-comment-error">{{ $message }}</p>
    @enderror

    <button type="submit" class="detail-comment-submit">
        Kirim Komentar
    </button>

    <p class="detail-comment-note">
        Komentar akan ditampilkan setelah mendapat persetujuan admin.
    </p>
</form>

            <div class="detail-comment-list">

                @forelse($komentar as $item)

                    <article class="detail-comment-item">

                        <div class="detail-comment-avatar">
                            @if($item->siswa?->foto_url)
                                <img
                                    src="{{ $item->siswa->foto_url }}"
                                    alt="{{ $item->penulis }}"
                                >
                            @else
                                <span>
                                    {{ strtoupper(substr($item->penulis, 0, 1)) }}
                                </span>
                            @endif
                        </div>

                        <div class="detail-comment-content">

                            <div class="detail-comment-header">
                                <strong>{{ $item->penulis }}</strong>

                                <time>
                                    {{ $item->tanggal_komentar?->format('d M Y, H:i') }}
                                </time>
                            </div>

                            <p>{{ $item->isi_komentar }}</p>

                        </div>

                    </article>

                @empty

                    <div class="detail-comment-empty">
                        <span>♡</span>
                        <h4>Belum ada komentar</h4>
                        <p>Jadilah yang pertama memberikan apresiasi melalui komentar.</p>
                    </div>

                @endforelse

            </div>

        </div>

    </section>

</div>


{{-- JAVASCRIPT GALERI DAN TAB --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =========================
    // GALERI KARYA
    // =========================

    const mainImage = document.getElementById('detailMainImage');
    const counter = document.getElementById('detailSlideCounter');

    const thumbnails = Array.from(
        document.querySelectorAll('.detail-thumbnail')
    );

    const prevButton = document.getElementById('detailPrev');
    const nextButton = document.getElementById('detailNext');

    if (mainImage && counter && thumbnails.length > 0) {

    let currentIndex = 0;

    function showGallery(index) {

        if (!thumbnails.length) return;

        currentIndex = (index + thumbnails.length) % thumbnails.length;

        const selected = thumbnails[currentIndex];

        mainImage.src = selected.dataset.gallerySrc;

        counter.textContent =
            `${currentIndex + 1} / ${thumbnails.length}`;

        thumbnails.forEach((thumbnail, i) => {
            const active = i === currentIndex;

            thumbnail.classList.toggle('active', active);
            thumbnail.setAttribute(
                'aria-pressed',
                active ? 'true' : 'false'
            );
        });

        selected.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest',
            inline: 'center'
        });
    }

    thumbnails.forEach((thumbnail, index) => {
        thumbnail.addEventListener('click', function () {
            showGallery(index);
        });
    });

    prevButton?.addEventListener('click', function () {
        showGallery(currentIndex - 1);
    });

    nextButton?.addEventListener('click', function () {
        showGallery(currentIndex + 1);
    });

}

    // =========================
    // TAB DESKRIPSI & KOMENTAR
    // =========================

    const tabButtons = document.querySelectorAll('.detail-content-tab');
    const tabPanels = document.querySelectorAll('.detail-tab-panel');

    tabButtons.forEach(button => {

        button.addEventListener('click', function () {

            const target = button.dataset.detailTab;

            tabButtons.forEach(tab => {
                tab.classList.toggle('active', tab === button);
            });

            tabPanels.forEach(panel => {

                const isActive =
                    panel.dataset.detailPanel === target;

                panel.classList.toggle('active', isActive);
                panel.hidden = !isActive;

            });

        });

    });

});
</script>

@endsection
