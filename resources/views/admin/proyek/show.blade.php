@extends('admin.layouts.panel')
@section('title', $proyek->judul_proyek)

@section('content')
<div class="page-head">
    <div>
        <h1>{{ $proyek->judul_proyek }}</h1>
        <span class="badge badge-{{ $proyek->status_proyek }}">{{ ucfirst($proyek->status_proyek) }}</span>
        @if ($proyek->verifikator)<span class="muted small">diverifikasi oleh {{ $proyek->verifikator->nama_lengkap }}</span>@endif
    </div>
    <a class="btn btn-outline" href="{{ route('admin.proyek.index') }}">Kembali</a>
</div>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(min(100%,340px),1fr));align-items:start">
    <section class="card">
        <img src="{{ $proyek->thumbnail_url }}" alt="Sampul karya" style="border-radius:10px;width:100%;aspect-ratio:16/10;object-fit:cover">
        @if ($proyek->galeri->isNotEmpty())
            <div class="flex mt-1">@foreach ($proyek->galeri as $g)<img class="thumb-sm" src="{{ $g->url }}" alt="Galeri {{ $loop->iteration }}">@endforeach</div>
        @endif
        <h3 class="mt-2">Deskripsi</h3>
        <p>{!! nl2br(e($proyek->deskripsi)) !!}</p>
        <dl class="small" style="display:grid;grid-template-columns:auto 1fr;gap:.35rem 1rem;margin:0">
            <dt class="muted">Siswa</dt><dd style="margin:0">{{ $proyek->siswa->nama_lengkap }} ({{ $proyek->siswa->kelas }})</dd>
            <dt class="muted">Kategori</dt><dd style="margin:0">{{ $proyek->kategori->nama_kategori }}</dd>
            <dt class="muted">Teknologi</dt><dd style="margin:0">{{ $proyek->teknologi->pluck('nama_teknologi')->join(', ') ?: '-' }}</dd>
            <dt class="muted">Demo</dt><dd style="margin:0">@if ($proyek->link_demo)<a href="{{ $proyek->link_demo }}" target="_blank" rel="noopener noreferrer">{{ $proyek->link_demo }}</a>@else - @endif</dd>
            <dt class="muted">Kode sumber</dt><dd style="margin:0">@if ($proyek->link_source_code)<a href="{{ $proyek->link_source_code }}" target="_blank" rel="noopener noreferrer">{{ $proyek->link_source_code }}</a>@else - @endif</dd>
            <dt class="muted">Statistik</dt><dd style="margin:0">{{ number_format($proyek->jumlah_view, 0, ',', '.') }} dilihat · {{ $proyek->komentar_count }} komentar</dd>
        </dl>
    </section>

    <section class="card">
        <h3>Verifikasi karya</h3>
        @if ($proyek->catatan_verifikasi)<p class="small muted">Catatan saat ini: {{ $proyek->catatan_verifikasi }}</p>@endif
        <form method="POST" action="{{ route('admin.proyek.verifikasi', $proyek->id_proyek) }}">
            @csrf
            <div class="field">
                <label for="catatan_verifikasi">Catatan untuk siswa</label>
                <textarea class="textarea" id="catatan_verifikasi" name="catatan_verifikasi" maxlength="255" style="min-height:90px">{{ old('catatan_verifikasi') }}</textarea>
                <p class="help">Wajib diisi jika karya ditolak.</p>
            </div>
            <div class="flex">
                <button class="btn btn-ok" type="submit" name="status_proyek" value="disetujui">Setujui</button>
                <button class="btn btn-danger" type="submit" name="status_proyek" value="ditolak">Tolak</button>
                @if ($proyek->status_proyek !== 'pending')<button class="btn btn-outline" type="submit" name="status_proyek" value="pending">Kembalikan ke menunggu</button>@endif
            </div>
        </form>
    </section>
</div>
@endsection
