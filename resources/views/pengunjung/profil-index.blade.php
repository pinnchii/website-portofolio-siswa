@extends('pengunjung.layouts.app')
@section('title', 'Profil siswa')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-head"><h1 class="h1-sm">Siswa RPL</h1></div>
        <form class="filter-bar card" method="GET" action="{{ route('profil.index') }}" role="search">
            <div class="field" style="grid-column:1/-1;margin:0">
                <label class="sr-only" for="q">Cari nama siswa</label>
                <input class="input" id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama siswa">
            </div>
        </form>

        @if ($siswa->isEmpty())
            <div class="empty mt-2">Siswa tidak ditemukan.</div>
        @else
            <div class="grid grid-4 mt-2">
                @foreach ($siswa as $s)
                    <a class="card student" href="{{ route('profil.show', $s) }}">
                        <span class="avatar avatar-lg">@if ($s->foto_url)<img src="{{ $s->foto_url }}" alt="">@else{{ $s->inisial }}@endif</span>
                        <strong>{{ $s->nama_lengkap }}</strong>
                        <span class="muted small">{{ $s->kelas }}</span>
                        <span class="badge">{{ $s->proyek_count }} karya</span>
                    </a>
                @endforeach
            </div>
            {{ $siswa->links() }}
        @endif
    </div>
</section>
@endsection
