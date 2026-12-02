@extends('siswa.layouts.panel')
@section('title', 'Dashboard')

@section('content')
<div class="page-head">
    <div>
        <h1>Halo, {{ str($saya->nama_lengkap)->before(' ') }}</h1>
        <p class="muted" style="margin:0">Ringkasan karya yang sudah kamu unggah.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('siswa.proyek.create') }}">Tambah karya</a>
</div>

<div class="grid grid-4">
    <div class="stat"><div class="n">{{ $statistik['proyek'] }}</div><div class="l">Total karya</div></div>
    <div class="stat"><div class="n">{{ number_format($statistik['view'], 0, ',', '.') }}</div><div class="l">Total kunjungan</div></div>
    <div class="stat"><div class="n">{{ $statistik['komentar'] }}</div><div class="l">Komentar diterima</div></div>
    <div class="stat"><div class="n">{{ $statistik['pending'] }}</div><div class="l">Menunggu persetujuan</div></div>
</div>

<div class="grid grid-2 mt-3">
    <section>
        <div class="flex between mb-2"><h2 style="margin:0;font-size:1.2rem">Karya terbaru</h2><a href="{{ route('siswa.proyek.index') }}" class="small">Lihat semua</a></div>
        @if ($terbaru->isEmpty())
            <div class="empty">Kamu belum punya karya. <a href="{{ route('siswa.proyek.create') }}">Unggah karya pertamamu</a>.</div>
        @else
            <div class="table-wrap">
                <table class="table">
                    <tbody>
                    @foreach ($terbaru as $p)
                        <tr>
                            <td style="width:80px"><img class="thumb-sm" src="{{ $p->thumbnail_url }}" alt=""></td>
                            <td><strong>{{ $p->judul_proyek }}</strong><br><span class="muted small">{{ $p->kategori->nama_kategori }} · {{ number_format($p->jumlah_view, 0, ',', '.') }} dilihat</span></td>
                            <td><span class="badge badge-{{ $p->status_proyek }}">{{ ucfirst($p->status_proyek) }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>

    <section>
        <h2 style="font-size:1.2rem" class="mb-2">Komentar terbaru</h2>
        @forelse ($komentar as $k)
            <div class="card mb-2">
                <strong>{{ $k->penulis }}</strong> <span class="muted small">pada</span>
                <a href="{{ url('/karya/'.$k->id_proyek) }}" class="small">{{ $k->proyek->judul_proyek }}</a>
                <p class="mt-1 small" style="margin:.4rem 0 0">{{ $k->isi_komentar }}</p>
                <span class="muted small">{{ $k->tanggal_komentar->diffForHumans() }}</span>
            </div>
        @empty
            <div class="empty">Belum ada komentar pada karyamu.</div>
        @endforelse
    </section>
</div>
@endsection
