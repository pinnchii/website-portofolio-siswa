@extends('admin.layouts.app')
@section('title', 'Dasbor')
@section('judul', 'Halo, ' . (auth('admin')->user()->nama_lengkap ?? 'Admin') . '!')
@section('subjudul', 'Berikut adalah ringkasan aktivitas dan karya siswa.')

@php
    $angka = fn ($x) => number_format((int) $x, 0, ',', '.');
    $warna = ['#ec4899', '#38bdf8', '#fbbf24', '#a78bfa', '#34d399'];

    // Grafik aktivitas
    $titik = max(1, $aktivitas->count());
    $maks = max(1, (int) $aktivitas->max('total'));
    $koord = $aktivitas->values()->map(function ($it, $i) use ($titik, $maks) {
        $x = $titik > 1 ? $i * (600 / ($titik - 1)) : 300;
        $y = 150 - (($it['total'] / $maks) * 110);
        return round($x, 1) . ',' . round($y, 1);
    });
    $garisTitik = $koord->implode(' ');
    [$tx, $ty] = $koord->count() ? explode(',', $koord->last()) : [300, 150];

    // Donat kategori
    $totalKat = (int) $perKategori->sum('proyek_count');
    $awal = 0;
    $bagian = [];
    foreach ($perKategori as $i => $k) {
        if ($totalKat <= 0) break;
        $akhir = $awal + ($k->proyek_count / $totalKat) * 360;
        $bagian[] = $warna[$i % count($warna)] . " {$awal}deg {$akhir}deg";
        $awal = $akhir;
    }
    $donat = count($bagian) ? 'conic-gradient(' . implode(', ', $bagian) . ')' : 'conic-gradient(#f5eaf0 0deg 360deg)';

    $status = [
        'disetujui' => ['Dipublikasi', 'status-hijau'],
        'pending'   => ['Review', 'status-kuning'],
        'ditolak'   => ['Ditolak', 'status-merah'],
    ];
@endphp

@section('content')
    {{-- ===================== STATISTIK ===================== --}}
    <section class="dash-stats">
        <div class="dash-stat">
            <div><span>Total Pengguna</span><strong>{{ $angka($statistik['pengguna']) }}</strong><small>Siswa terdaftar</small></div>
            <span class="dash-ikon pink"><svg viewBox="0 0 24 24"><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></svg></span>
        </div>
        <div class="dash-stat">
            <div><span>Total Karya</span><strong>{{ $angka($statistik['proyek']) }}</strong><small>Seluruh karya siswa</small></div>
            <span class="dash-ikon biru"><svg viewBox="0 0 24 24"><path d="M4 4h16v12H4z"/><path d="M8 20h8M12 16v4"/></svg></span>
        </div>
        <div class="dash-stat">
            <div><span>Perlu Direview</span><strong>{{ $angka($statistik['pending']) }}</strong><small>Menunggu pemeriksaan</small></div>
            <span class="dash-ikon oranye"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span>
        </div>
        <div class="dash-stat">
            <div><span>Sudah Diproses</span><strong>{{ $angka($statistik['diproses']) }}</strong><small>Disetujui dan ditolak</small></div>
            <span class="dash-ikon ungu"><svg viewBox="0 0 24 24"><path d="M20 6L9 17l-5-5"/></svg></span>
        </div>
    </section>

    {{-- ===================== GRAFIK + KATEGORI ===================== --}}
    <div class="dash-grid">
        <section class="kartu-admin">
            <div class="kepala-bagian">
                <div><h2>Aktivitas Karya</h2><p>Jumlah karya yang diunggah selama 12 bulan terakhir</p></div>
                <span class="dash-periode">12 Bulan</span>
            </div>
            <div class="dash-chart">
                <svg viewBox="0 0 600 180" role="img" aria-label="Grafik aktivitas karya 12 bulan">
                    <defs>
                        <linearGradient id="gradDash" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#ec4899" stop-opacity=".22"/>
                            <stop offset="100%" stop-color="#ec4899" stop-opacity="0"/>
                        </linearGradient>
                    </defs>
                    @foreach ([40, 80, 120, 160] as $gy)<line x1="0" y1="{{ $gy }}" x2="600" y2="{{ $gy }}" class="garis"/>@endforeach
                    <polygon points="0,160 {{ $garisTitik }} 600,160" class="area"/>
                    <polyline points="{{ $garisTitik }}" class="kurva"/>
                    <circle cx="{{ $tx }}" cy="{{ $ty }}" r="4.5" fill="#ec4899" stroke="#fff" stroke-width="2"/>
                </svg>
                <div class="dash-label">@foreach ($aktivitas as $it)<span>{{ $it['label'] }}</span>@endforeach</div>
            </div>
        </section>

        <section class="kartu-admin">
            <div class="kepala-bagian">
                <div><h2>Kategori Karya</h2><p>Distribusi karya berdasarkan kategori</p></div>
            </div>
            <div class="dash-donat-wrap">
                <div class="dash-donat" style="background: {{ $donat }}">
                    <div class="dash-donat-isi"><strong>{{ $angka($totalKat) }}</strong><span>Total Karya</span></div>
                </div>
                <div class="dash-legenda">
                    @forelse ($perKategori as $i => $k)
                        <div><i style="background: {{ $warna[$i % count($warna)] }}"></i><span>{{ $k->nama_kategori }}</span><b>{{ $k->proyek_count }}</b></div>
                    @empty
                        <p class="teks-redup">Belum ada kategori karya.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </div>

    {{-- ===================== KARYA TERBARU ===================== --}}
    <section class="kartu-admin">
        <div class="kepala-bagian">
            <div><h2>Karya Terbaru</h2><p>Daftar karya siswa yang terakhir diunggah</p></div>
            <a href="{{ route('admin.proyek.index') }}" class="tautan-semua">Lihat Semua &rarr;</a>
        </div>
        <div class="tabel-bungkus">
            <table class="tabel-admin">
                <thead><tr><th>No</th><th>Karya</th><th>Tanggal Unggah</th><th>Pemilik</th><th>Kategori</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($karyaTerbaru as $i => $p)
                    @php $st = $status[$p->status_proyek] ?? [ucfirst($p->status_proyek), 'status-kuning']; @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><b>{{ $p->judul_proyek }}</b></td>
                        <td>{{ $p->tanggal_upload?->translatedFormat('d M Y') ?? '-' }}</td>
                        <td>{{ $p->siswa->nama_lengkap ?? 'Siswa' }}</td>
                        <td>{{ $p->kategori->nama_kategori ?? '-' }}</td>
                        <td><span class="status {{ $st[1] }}">{{ $st[0] }}</span></td>
                        <td><a class="tombol-kecil" href="{{ route('admin.proyek.show', $p->id_proyek) }}">Periksa</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="kosong">Belum ada karya yang diunggah.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection