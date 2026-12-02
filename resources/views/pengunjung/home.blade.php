@extends('pengunjung.layouts.app')
@section('title', 'Beranda')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div>
            <h1>Karya siswa RPL, semuanya ada di sini</h1>
            <p class="lead">Jelajahi aplikasi, game, dan website buatan siswa SMK Negeri 1 Purwosari. Lihat teknologinya, kenali pembuatnya, lalu beri apresiasi.</p>
            <form class="hero-search" action="{{ route('galeri.index') }}" role="search">
                <label class="sr-only" for="cari-hero">Cari karya atau siswa</label>
                <input id="cari-hero" class="input" type="search" name="q" placeholder="Cari judul karya atau nama siswa">
                <button class="btn btn-primary" type="submit">Cari karya</button>
            </form>
            <dl class="hero-stats">
                <div><dt>Karya</dt><dd>{{ $statistik['karya'] }}</dd></div>
                <div><dt>Siswa</dt><dd>{{ $statistik['siswa'] }}</dd></div>
                <div><dt>Kategori</dt><dd>{{ $statistik['kategori'] }}</dd></div>
                <div><dt>Dilihat</dt><dd>{{ number_format($statistik['dilihat'], 0, ',', '.') }}</dd></div>
            </dl>
        </div>
        <div class="collage" aria-label="Karya terbaru">
            @foreach ($terbaru->take(4) as $p)
                <a class="tile" href="{{ route('proyek.show', $p) }}">
                    <img src="{{ $p->thumbnail_url }}" alt="">
                    <span>{{ $p->judul_proyek }}</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-head">
            <h2>Karya terbaru</h2>
            <a href="{{ route('galeri.index') }}">Lihat semua karya</a>
        </div>
        @if ($terbaru->isEmpty())
            <div class="empty">Belum ada karya yang tampil. Karya muncul setelah disetujui admin.</div>
        @else
            <div class="grid grid-3">
                @foreach ($terbaru as $proyek) @include('pengunjung.partials.kartu-proyek') @endforeach
            </div>
        @endif
    </div>
</section>

<section class="section section-alt">
    <div class="container">
        <div class="section-head"><h2>Jelajahi per kategori</h2></div>
        <div class="grid grid-4">
            @foreach ($kategori as $k)
                <a class="cat-card" href="{{ route('galeri.index', ['kategori' => $k->id_kategori]) }}">
                    <strong>{{ $k->nama_kategori }}</strong>
                    <span class="muted small">{{ str($k->deskripsi)->limit(70) }}</span>
                    <span class="badge">{{ $k->proyek_count }} karya</span>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" id="testimoni">
    <div class="container">
        <div class="section-head"><h2>Kata mereka tentang portofolio ini</h2></div>
        <div class="grid grid-3">
            @forelse ($testimoni as $t)
                <figure class="quote card">
                    <div class="stars" aria-label="Rating {{ $t->rating }} dari 5">{{ str_repeat('★', $t->rating) }}{{ str_repeat('☆', 5 - $t->rating) }}</div>
                    <blockquote>{{ $t->isi_testimoni }}</blockquote>
                    <figcaption class="small muted">{{ $t->nama }}</figcaption>
                </figure>
            @empty
                <div class="empty" style="grid-column:1/-1">Belum ada testimoni.</div>
            @endforelse
        </div>

        <form class="card form-testimoni" method="POST" action="{{ route('testimoni.store') }}">
            @csrf
            <h3>Tulis testimoni</h3>
            <div class="grid grid-2">
                @if (! auth('siswa')->check())
                    <div class="field">
                        <label for="nama">Nama</label>
                        <input class="input" id="nama" name="nama" value="{{ old('nama') }}" required maxlength="100">
                    </div>
                @endif
                <div class="field">
                    <label for="rating">Rating</label>
                    <select class="select" id="rating" name="rating" required>
                        @foreach ([5, 4, 3, 2, 1] as $r)<option value="{{ $r }}" @selected(old('rating', 5) == $r)>{{ $r }} dari 5</option>@endforeach
                    </select>
                </div>
            </div>
            <div class="field">
                <label for="isi_testimoni">Testimoni</label>
                <textarea class="textarea" id="isi_testimoni" name="isi_testimoni" required maxlength="500">{{ old('isi_testimoni') }}</textarea>
            </div>
            <button class="btn btn-primary" type="submit">Kirim testimoni</button>
        </form>
    </div>
</section>
@endsection
