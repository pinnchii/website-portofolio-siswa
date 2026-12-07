@extends('siswa.layouts.panel')
@section('title', 'Dashboard')
@section('judul', 'Dashboard')
@section('subjudul', 'Ringkasan karya dan apresiasi yang kamu terima.')

@php
    $status = [
        'disetujui' => ['Disetujui', 'status-hijau'],
        'pending'   => ['Menunggu', 'status-kuning'],
        'ditolak'   => ['Ditolak', 'status-merah'],
    ];
    $kartu = [
        ['Total Karya', $statistik['proyek'], 'pink', '<path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/>'],
        ['Total Kunjungan', number_format($statistik['view'], 0, ',', '.'), 'biru', '<path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/>'],
        ['Komentar Diterima', $statistik['komentar'], 'ungu', '<path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/>'],
        ['Menunggu Persetujuan', $statistik['pending'], 'oranye', '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>'],
    ];
@endphp

@section('content')
<div class="tumpuk">
    <div class="banner-sapa">
        <div>
            <h2>Halo, {{ str($saya->nama_lengkap)->before(' ') }}! 👋</h2>
            <p>Unggah karya terbaikmu dan biarkan industri melihat kemampuanmu.</p>
        </div>
        <a class="tombol-putih" href="{{ route('siswa.proyek.create') }}">+ Tambah Karya</a>
    </div>

    <div class="dash-stats">
        @foreach ($kartu as $k)
            <div class="dash-stat">
                <div><span>{{ $k[0] }}</span><strong>{{ $k[1] }}</strong></div>
                <span class="dash-ikon {{ $k[2] }}"><svg viewBox="0 0 24 24" aria-hidden="true">{!! $k[3] !!}</svg></span>
            </div>
        @endforeach
    </div>

    <div class="dash-grid">
        <section class="kartu-admin">
            <div class="baris-filter" style="margin-bottom:10px">
                <h2 class="judul-kartu" style="margin:0">Karya terbaru</h2>
                <a class="tautan-semua" href="{{ route('siswa.proyek.index') }}">Lihat semua</a>
            </div>
            @if ($terbaru->isEmpty())
                <div class="kosong">Kamu belum punya karya. <a href="{{ route('siswa.proyek.create') }}" style="color:var(--pink-tua);font-weight:700">Unggah karya pertamamu</a>.</div>
            @else
                <div class="tabel-bungkus">
                    <table class="tabel-admin" style="min-width:0">
                        <tbody>
                        @foreach ($terbaru as $p)
                            @php $st = $status[$p->status_proyek] ?? [ucfirst($p->status_proyek), 'status-kuning']; @endphp
                            <tr>
                                <td style="width:78px"><img class="thumb-mini" src="{{ $p->thumbnail_url }}" alt=""></td>
                                <td>
                                    <b>{{ $p->judul_proyek }}</b><br>
                                    <small class="teks-redup">{{ $p->kategori->nama_kategori ?? '-' }} · {{ number_format($p->jumlah_view, 0, ',', '.') }} dilihat</small>
                                </td>
                                <td><span class="status {{ $st[1] }}">{{ $st[0] }}</span></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <section class="kartu-admin">
            <h2 class="judul-kartu">Komentar terbaru</h2>
            @forelse ($komentar as $k)
                <div class="komentar-mini">
                    <b>{{ $k->penulis }}</b> <small>pada</small>
                    <a href="{{ route('proyek.show', $k->id_proyek) }}" style="color:var(--pink-tua);font-weight:700;font-size:13px">{{ $k->proyek->judul_proyek }}</a>
                    <p>{{ $k->isi_komentar }}</p>
                    <small>{{ $k->tanggal_komentar?->diffForHumans() }}</small>
                </div>
            @empty
                <div class="kosong">Belum ada komentar pada karyamu.</div>
            @endforelse
        </section>
    </div>
</div>
@endsection
