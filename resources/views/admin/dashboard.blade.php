@extends('admin.layouts.panel')
@section('title', 'Dashboard')

@section('content')
<div class="page-head"><h1>Dashboard</h1></div>

<div class="grid grid-4">
    <div class="stat"><div class="n">{{ $statistik['proyek'] }}</div><div class="l">Total karya</div></div>
    <div class="stat"><div class="n">{{ $statistik['pending'] }}</div><div class="l">Menunggu verifikasi</div></div>
    <div class="stat"><div class="n">{{ $statistik['siswa'] }}</div><div class="l">Akun siswa</div></div>
    <div class="stat"><div class="n">{{ number_format($statistik['view'], 0, ',', '.') }}</div><div class="l">Total kunjungan</div></div>
    <div class="stat"><div class="n">{{ $statistik['komentar'] }}</div><div class="l">Komentar</div></div>
    <div class="stat"><div class="n">{{ $statistik['testimoni'] }}</div><div class="l">Testimoni</div></div>
</div>

<div class="grid grid-2 mt-3">
    <section class="card">
        <h2 style="font-size:1.1rem">Kunjungan 7 hari terakhir</h2>
        @php($maks = max(1, $grafik->max('total')))
        <div class="bars" role="img" aria-label="Grafik kunjungan 7 hari terakhir">
            @foreach ($grafik as $g)
                <div class="bar"><small class="small">{{ $g['total'] }}</small><div class="fill" style="height:{{ round($g['total'] / $maks * 100) }}%"></div><span>{{ $g['label'] }}</span></div>
            @endforeach
        </div>
    </section>

    <section class="card">
        <h2 style="font-size:1.1rem">Karya per kategori</h2>
        @foreach ($perKategori as $k)
            <div class="flex between small" style="margin-bottom:.4rem"><span>{{ $k->nama_kategori }}</span><strong>{{ $k->proyek_count }}</strong></div>
        @endforeach
    </section>
</div>

<div class="grid grid-2 mt-3">
    <section>
        <div class="flex between mb-2"><h2 style="margin:0;font-size:1.2rem">Perlu diverifikasi</h2><a class="small" href="{{ route('admin.proyek.index', ['status' => 'pending']) }}">Lihat semua</a></div>
        @if ($menunggu->isEmpty())
            <div class="empty">Semua karya sudah diverifikasi.</div>
        @else
            <div class="table-wrap"><table class="table" style="min-width:0"><tbody>
                @foreach ($menunggu as $p)
                    <tr>
                        <td><strong>{{ $p->judul_proyek }}</strong><br><span class="muted small">{{ $p->siswa->nama_lengkap }} · {{ $p->kategori->nama_kategori }}</span></td>
                        <td><a class="btn btn-outline btn-sm" href="{{ route('admin.proyek.show', $p->id_proyek) }}">Periksa</a></td>
                    </tr>
                @endforeach
            </tbody></table></div>
        @endif
    </section>

    <section>
        <h2 style="font-size:1.2rem" class="mb-2">Karya terpopuler</h2>
        <div class="table-wrap"><table class="table" style="min-width:0"><tbody>
            @forelse ($populer as $p)
                <tr>
                    <td><strong>{{ $p->judul_proyek }}</strong><br><span class="muted small">{{ $p->siswa->nama_lengkap }}</span></td>
                    <td class="small">{{ number_format($p->jumlah_view, 0, ',', '.') }} dilihat</td>
                </tr>
            @empty
                <tr><td class="muted">Belum ada data.</td></tr>
            @endforelse
        </tbody></table></div>
    </section>
</div>
@endsection
