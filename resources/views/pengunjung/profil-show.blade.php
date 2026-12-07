@extends('pengunjung.layouts.app')
@section('title', $siswa->nama_lengkap)
@section('desc', 'Profil dan karya ' . $siswa->nama_lengkap . ' di Projects Studio.')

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

    <div class="profil-wrap">
        <a class="kembali" href="{{ route('profil.index') }}">← Semua siswa</a>

        <div class="profil-kepala">
            <span class="siswa-avatar">@if ($siswa->foto_url)<img src="{{ $siswa->foto_url }}" alt="Foto {{ $siswa->nama_lengkap }}">@else{{ $siswa->inisial }}@endif</span>
            <div>
                <h1>{{ $siswa->nama_lengkap }}</h1>
                <div class="profil-meta">
                    @if ($siswa->kelas)<span>{{ $siswa->kelas }}</span>@endif
                    @if ($siswa->jurusan)<span>{{ $siswa->jurusan }}</span>@endif
                    @if ($siswa->angkatan)<span>Angkatan {{ $siswa->angkatan }}</span>@endif
                    <span>{{ $proyek->count() }} karya</span>
                </div>
                @if ($siswa->bio)<p class="profil-bio">{{ $siswa->bio }}</p>@endif
            </div>
        </div>
    </div>

    <div class="profil-judul">
        <h2>Karya {{ str($siswa->nama_lengkap)->before(' ') }}</h2>
        <span>{{ $proyek->count() }} karya dipublikasikan</span>
    </div>

    <section class="karya-daftar">
        @if ($proyek->isEmpty())
            <div class="karya-kosong">
                <strong>Belum ada karya yang tampil.</strong>
                <span>Karya akan muncul di sini setelah disetujui admin.</span>
            </div>
        @else
            <div class="galeri-grid">
                @foreach ($proyek->each(fn ($p) => $p->setRelation('siswa', $siswa)) as $item)
                    @include('pengunjung.partials.kartu-karya', ['proyek' => $item, 'urutan' => $loop->index])
                @endforeach
            </div>
        @endif
    </section>

    @include('pengunjung.partials.landing-footer')
</div>
@include('pengunjung.partials.landing-scripts')
@endsection
