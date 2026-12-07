@extends('pengunjung.layouts.app')
@section('title', 'Profil Siswa')

{{-- Tampilan landing: header/footer bawaan & pengunjung.css tidak dimuat --}}
@section('halaman_landing', '1')

@push('head')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/galeri.css') }}">
    <link rel="stylesheet" href="{{ asset('css/profil.css') }}">
@endpush

@section('content')
<div class="landing halaman-karya">

    @include('pengunjung.partials.landing-nav', ['aktif' => 'profil'])

    <section class="karya-hero">
        <span class="pill">Profil Siswa</span>
        <h1>Kenali Siswa RPL Berbakat</h1>
        <p>Lihat profil siswa Rekayasa Perangkat Lunak beserta karya yang sudah mereka publikasikan di Projects Studio.</p>
    </section>

    <section class="karya-panel">
        <form class="karya-cari" method="GET" action="{{ route('profil.index') }}" role="search">
            <div class="cari-input">
                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/></svg>
                <label class="sr-only" for="q">Cari nama siswa</label>
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa ...">
            </div>
            <button type="submit" class="cari-tombol">Cari</button>
        </form>
    </section>

    <section class="karya-daftar">
        @if ($siswa->isEmpty())
            <div class="karya-kosong">
                <strong>Siswa tidak ditemukan.</strong>
                <span>Coba nama lain atau <a href="{{ route('profil.index') }}">tampilkan semua siswa</a>.</span>
            </div>
        @else
            <div class="profil-grid">
                @foreach ($siswa as $s)
                    <a class="siswa-kartu reveal {{ ['', 'reveal-2', 'reveal-3'][$loop->index % 3] }}" href="{{ route('profil.show', $s) }}">
                        <span class="siswa-avatar">@if ($s->foto_url)<img src="{{ $s->foto_url }}" alt="">@else{{ $s->inisial }}@endif</span>
                        <strong>{{ $s->nama_lengkap }}</strong>
                        <span class="kelas">{{ $s->kelas }}</span>
                        <span class="jumlah">{{ $s->proyek_count }} karya</span>
                    </a>
                @endforeach
            </div>

            <div class="karya-bawah">
                <span class="karya-jumlah">Menampilkan {{ $siswa->firstItem() }}–{{ $siswa->lastItem() }} dari {{ $siswa->total() }} siswa</span>
                {{ $siswa->links() }}
            </div>
        @endif
    </section>

    @include('pengunjung.partials.landing-footer')
</div>
@include('pengunjung.partials.landing-scripts')
@endsection
