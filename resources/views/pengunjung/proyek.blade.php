@extends('pengunjung.layouts.app')
@section('title', $proyek->judul_proyek)
@section('desc', str($proyek->deskripsi)->limit(150))

@section('content')
<section class="section">
    <div class="container">
        <nav class="crumb small muted" aria-label="Jejak halaman">
            <a href="{{ route('galeri.index') }}">Karya</a> / <a href="{{ route('galeri.index', ['kategori' => $proyek->id_kategori]) }}">{{ $proyek->kategori->nama_kategori }}</a>
        </nav>
        <h1 class="h1-sm">{{ $proyek->judul_proyek }}</h1>
        <p class="muted">Diunggah {{ $proyek->tanggal_upload->translatedFormat('d F Y') }} · {{ number_format($proyek->jumlah_view, 0, ',', '.') }} kali dilihat</p>

        <div class="detail-grid">
            <div>
                <img class="hero-img" src="{{ $proyek->thumbnail_url }}" alt="Tampilan utama {{ $proyek->judul_proyek }}">

                @if ($proyek->galeri->isNotEmpty())
                    <div class="gallery">
                        @foreach ($proyek->galeri as $g)
                            <a href="{{ $g->url }}" target="_blank" rel="noopener" title="{{ $g->keterangan }}">
                                <img src="{{ $g->url }}" alt="{{ $g->keterangan ?: 'Gambar pendukung '.$loop->iteration }}" loading="lazy">
                            </a>
                        @endforeach
                    </div>
                @endif

                <h2 class="mt-3">Tentang karya ini</h2>
                <p class="prose">{!! nl2br(e($proyek->deskripsi)) !!}</p>

                <section id="komentar" class="mt-4">
                    <h2>Komentar ({{ $komentar->count() }})</h2>

                    <form class="card" method="POST" action="{{ route('komentar.store', $proyek) }}">
                        @csrf
                        @if (! auth('siswa')->check())
                            <div class="grid grid-2">
                                <div class="field">
                                    <label for="nama_pengunjung">Nama</label>
                                    <input class="input" id="nama_pengunjung" name="nama_pengunjung" value="{{ old('nama_pengunjung') }}" required maxlength="100">
                                </div>
                                <div class="field">
                                    <label for="email_pengunjung">Email</label>
                                    <input class="input" id="email_pengunjung" type="email" name="email_pengunjung" value="{{ old('email_pengunjung') }}" required maxlength="100">
                                    <p class="help">Email tidak ditampilkan ke publik.</p>
                                </div>
                            </div>
                        @else
                            <p class="small muted">Berkomentar sebagai <strong>{{ auth('siswa')->user()->nama_lengkap }}</strong></p>
                        @endif
                        <div class="field">
                            <label for="isi_komentar">Komentar</label>
                            <textarea class="textarea" id="isi_komentar" name="isi_komentar" required maxlength="1000">{{ old('isi_komentar') }}</textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Kirim komentar</button>
                    </form>

                    <ul class="comments">
                        @forelse ($komentar as $k)
                            <li class="card">
                                <div class="flex">
                                    <span class="avatar">{{ strtoupper(mb_substr($k->penulis, 0, 1)) }}</span>
                                    <div>
                                        <strong>{{ $k->penulis }}</strong>
                                        @if ($k->id_siswa)<span class="badge">Siswa</span>@endif
                                        <div class="muted small">{{ $k->tanggal_komentar->diffForHumans() }}</div>
                                    </div>
                                </div>
                                <p class="mt-1">{{ $k->isi_komentar }}</p>
                            </li>
                        @empty
                            <li class="empty">Belum ada komentar. Jadilah yang pertama memberi apresiasi.</li>
                        @endforelse
                    </ul>
                </section>
            </div>

            <aside class="side-stack">
                <div class="card">
                    <h3>Pembuat</h3>
                    <a class="p-author" href="{{ route('profil.show', $proyek->siswa) }}">
                        <span class="avatar avatar-lg">@if ($proyek->siswa->foto_url)<img src="{{ $proyek->siswa->foto_url }}" alt="">@else{{ $proyek->siswa->inisial }}@endif</span>
                        <span><strong>{{ $proyek->siswa->nama_lengkap }}</strong><br><span class="muted small">{{ $proyek->siswa->kelas }}</span></span>
                    </a>
                </div>
                <div class="card">
                    <h3>Teknologi</h3>
                    <div class="chips">
                        @forelse ($proyek->teknologi as $t)
                            <a class="chip" href="{{ route('galeri.index', ['teknologi' => $t->id_teknologi]) }}">{{ $t->nama_teknologi }}</a>
                        @empty
                            <span class="muted small">Belum dicantumkan.</span>
                        @endforelse
                    </div>
                </div>
                @if ($proyek->link_demo || $proyek->link_source_code)
                    <div class="card">
                        <h3>Tautan</h3>
                        <div class="stack-btn">
                            @if ($proyek->link_demo)<a class="btn btn-primary btn-block" href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer">Buka demo</a>@endif
                            @if ($proyek->link_source_code)<a class="btn btn-outline btn-block" href="{{ $proyek->link_source_code }}" target="_blank" rel="noopener noreferrer">Lihat kode sumber</a>@endif
                        </div>
                    </div>
                @endif
            </aside>
        </div>

        @if ($terkait->isNotEmpty())
            <div class="section-head mt-4"><h2>Karya lain di {{ $proyek->kategori->nama_kategori }}</h2></div>
            <div class="grid grid-3">
                @foreach ($terkait as $item) @include('pengunjung.partials.kartu-proyek', ['proyek' => $item]) @endforeach
            </div>
        @endif
    </div>
</section>
@endsection
