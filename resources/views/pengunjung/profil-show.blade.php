@extends('pengunjung.layouts.app')
@section('title', $siswa->nama_lengkap)

@section('content')
<section class="section">
    <div class="container">
        <div class="card profile-head">
            <span class="avatar avatar-lg">@if ($siswa->foto_url)<img src="{{ $siswa->foto_url }}" alt="">@else{{ $siswa->inisial }}@endif</span>
            <div>
                <h1 class="h1-sm">{{ $siswa->nama_lengkap }}</h1>
                <p class="muted">{{ $siswa->kelas }} · {{ $siswa->jurusan }} · Angkatan {{ $siswa->angkatan }}</p>
                @if ($siswa->bio)<p>{{ $siswa->bio }}</p>@endif
            </div>
        </div>

        <div class="section-head mt-4"><h2>Karya ({{ $proyek->count() }})</h2></div>
        @if ($proyek->isEmpty())
            <div class="empty">Belum ada karya yang tampil.</div>
        @else
            <div class="grid grid-3">
                @foreach ($proyek->each(fn ($p) => $p->setRelation('siswa', $siswa)) as $proyek_item)
                    @include('pengunjung.partials.kartu-proyek', ['proyek' => $proyek_item])
                @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
