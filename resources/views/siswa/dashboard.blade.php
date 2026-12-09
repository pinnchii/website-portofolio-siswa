@extends('siswa.layouts.panel')

@section('title', 'Dashboard')

@section('page-heading')
    Halo, {{ str(auth('siswa')->user()->nama_lengkap)->before(' ') }}!
@endsection

@section('page-description', 'Berikut adalah informasi mengenai progres dan karya Anda.')

@section('page-styles')
    <link rel="stylesheet" href="{{ asset('css/dashboard-siswa.css') }}">
@endsection

@section('content')
    <div class="dashboard-page">


        {{-- STATISTIK --}}
        <section class="dashboard-summary">

            <div class="summary-item">
                <div class="summary-text">
                    <p>Total Karya Saya</p>
                    <h2>{{ $statistik['total'] }}</h2>
                </div>
                <span class="summary-icon pink">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path
                            d="M4 5.5A1.5 1.5 0 0 1 5.5 4H10l2 2h6.5A1.5 1.5 0 0 1 20 7.5v11a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Z"
                            stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
                        <path d="M4 9h16" stroke="currentColor" stroke-width="1.8" />
                    </svg>
                </span>
            </div>

            <div class="summary-item">
                <div class="summary-text">
                    <p>Karya Dipublikasikan</p>
                    <h2>{{ $statistik['disetujui'] }}</h2>
                </div>
                <span class="summary-icon green">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <path d="m5 12.5 4.5 4.5L19 7.5" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </span>
            </div>

            <div class="summary-item">
                <div class="summary-text">
                    <p>Menunggu Review</p>
                    <h2>{{ $statistik['pending'] }}</h2>
                </div>
                <span class="summary-icon orange">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8" />
                        <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </span>
            </div>

            <div class="summary-item">
                <div class="summary-text">
                    <p>Perlu Revisi</p>
                    <h2>{{ $statistik['ditolak'] }}</h2>
                </div>
                <span class="summary-icon red">
                    <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.8" />
                        <path d="m9 9 6 6m0-6-6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </span>
            </div>

        </section>


        {{-- GRAFIK DAN KATEGORI --}}
        <div class="dashboard-charts">


            {{-- GRAFIK AKTIVITAS --}}
            <section class="dashboard-card activity-card">
                <div class="dashboard-card-heading">
                    <div>
                        <h2>Aktivitas Unggahan Karya Saya</h2>
                        <p>Jumlah karya yang Anda unggah setiap bulan</p>
                    </div>
                    <form action="{{ route('siswa.dashboard') }}" method="GET" class="chart-year-form">
                        <select name="tahun" class="chart-period" aria-label="Pilih tahun aktivitas"
                            onchange="this.form.submit()">
                            @foreach ($daftarTahun as $pilihanTahun)
                                <option value="{{ $pilihanTahun }}" {{ $tahun == $pilihanTahun ? 'selected' : '' }}>
                                    {{ $pilihanTahun }}
                                </option>
                            @endforeach
                        </select>

                        <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                            <path d="M5 7.5L10 12.5L15 7.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </form>
                </div>

                @php
                    $chartMax = max(5, ceil($maksAktivitas / 5) * 5);
                    $points = [];

                    foreach ($aktivitas as $index => $item) {
                        $x = 20 + ($index * 560 / 11);
                        $y = 150 - (($item['jumlah'] / $chartMax) * 135);

                        $points[] = [
                            'x' => $x,
                            'y' => $y,
                        ];
                    }


                    $linePath = '';

                    if (count($points) > 0) {
                        $linePath = "M {$points[0]['x']} {$points[0]['y']}";

                        for ($i = 0; $i < count($points) - 1; $i++) {
                            $p0 = $points[max(0, $i - 1)];
                            $p1 = $points[$i];
                            $p2 = $points[$i + 1];
                            $p3 = $points[min(count($points) - 1, $i + 2)];

                            $cp1x = $p1['x'] + ($p2['x'] - $p0['x']) / 6;
                            $cp1y = $p1['y'] + ($p2['y'] - $p0['y']) / 6;

                            $cp2x = $p2['x'] - ($p3['x'] - $p1['x']) / 6;
                            $cp2y = $p2['y'] - ($p3['y'] - $p1['y']) / 6;

                            $linePath .= " C {$cp1x} {$cp1y}, {$cp2x} {$cp2y}, {$p2['x']} {$p2['y']}";
                        }
                    }

                    $areaPath = $linePath;

                    if (count($points) > 0) {
                        $firstPoint = $points[0];
                        $lastPoint = $points[count($points) - 1];

                        $areaPath .= " L {$lastPoint['x']} 160 L {$firstPoint['x']} 160 Z";
                    }

                    $selectedIndex = now()->month - 1;
                    $selectedPoint = $points[$selectedIndex] ?? null;
                    $selectedItem = $aktivitas[$selectedIndex] ?? null;
                @endphp

                <div class="line-chart">
                    <div class="chart-y-labels">
                        @for ($i = 5; $i >= 0; $i--)
                            <span>{{ round($chartMax * $i / 5) }}</span>
                        @endfor
                    </div>

                    <div class="chart-drawing">
                        <svg viewBox="0 0 600 170" preserveAspectRatio="none">
                            <defs>
                                <linearGradient id="activityGradient" x1="0" y1="0" x2="0" y2="1">
                                    <stop offset="0%" stop-color="#EC4899" stop-opacity=".22" />
                                    <stop offset="100%" stop-color="#EC4899" stop-opacity="0" />
                                </linearGradient>
                            </defs>

                            @for ($i = 0; $i <= 5; $i++)
                                <line x1="0" y1="{{ $i * 32 }}" x2="600" y2="{{ $i * 32 }}" stroke="#FCE7F3" stroke-width="1" />
                            @endfor

                            @if (count($points) > 0)
                                <path d="{{ $areaPath }}" fill="url(#activityGradient)" />

                                <path d="{{ $linePath }}" fill="none" stroke="#EC4899" stroke-width="3" stroke-linecap="round"
                                    stroke-linejoin="round" />

                                @if ($selectedPoint)
                                    <line id="activity-active-line" x1="{{ $selectedPoint['x'] }}" y1="{{ $selectedPoint['y'] }}"
                                        x2="{{ $selectedPoint['x'] }}" y2="160" stroke="#F9A8D4" stroke-width="1.5"
                                        stroke-dasharray="4 4" />

                                    <circle id="activity-active-outer" cx="{{ $selectedPoint['x'] }}" cy="{{ $selectedPoint['y'] }}"
                                        r="7" fill="#FCE7F3" />

                                    <circle id="activity-active-inner" cx="{{ $selectedPoint['x'] }}" cy="{{ $selectedPoint['y'] }}"
                                        r="4" fill="#EC4899" stroke="#FFFFFF" stroke-width="2" />
                                @endif

                                {{-- TITIK YANG BISA DIKLIK --}}
                                @foreach ($points as $index => $point)
                                    <circle class="activity-click-point" cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="12"
                                        fill="transparent" style="cursor:pointer" data-index="{{ $index }}"
                                        data-x="{{ $point['x'] }}" data-y="{{ $point['y'] }}"
                                        data-month="{{ $aktivitas[$index]['bulan'] }}"
                                        data-count="{{ $aktivitas[$index]['jumlah'] }}" role="button" tabindex="0"
                                        aria-label="Lihat statistik {{ $aktivitas[$index]['bulan'] }}" />
                                @endforeach

                            @endif
                        </svg>

                        @if ($selectedPoint && $selectedItem)
                            <div class="chart-tooltip" id="activity-tooltip"
                                style="left: {{ $selectedPoint['x'] / 600 * 100 }}%; top: {{ max(0, ($selectedPoint['y'] / 170 * 100) - 15) }}%;">
                                <strong>{{ $selectedItem['bulan'] }} {{ $tahun }}</strong>
                                <span>{{ $selectedItem['jumlah'] }} Karya</span>
                            </div>
                        @endif
                    </div>

                    <div class="chart-months">
                        @foreach ($aktivitas as $item)
                            <span>{{ $item['bulan'] }}</span>
                        @endforeach
                    </div>
                </div>
            </section>


            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    const points = document.querySelectorAll('.activity-click-point');

                    const tooltip = document.getElementById('activity-tooltip');
                    const activeLine = document.getElementById('activity-active-line');
                    const activeOuter = document.getElementById('activity-active-outer');
                    const activeInner = document.getElementById('activity-active-inner');

                    const year = @json($tahun);

                    if (!points.length || !tooltip) return;

                    function selectMonth(point) {
                        const x = Number(point.dataset.x);
                        const y = Number(point.dataset.y);
                        const month = point.dataset.month;
                        const count = point.dataset.count;

                        // Pindahkan penanda titik aktif
                        if (activeLine) {
                            activeLine.setAttribute('x1', x);
                            activeLine.setAttribute('x2', x);
                            activeLine.setAttribute('y1', y);
                        }

                        if (activeOuter) {
                            activeOuter.setAttribute('cx', x);
                            activeOuter.setAttribute('cy', y);
                        }

                        if (activeInner) {
                            activeInner.setAttribute('cx', x);
                            activeInner.setAttribute('cy', y);
                        }

                        // Perbarui isi tooltip
                        tooltip.querySelector('strong').textContent = month + ' ' + year;
                        tooltip.querySelector('span').textContent = count + ' Karya';

                        // Pindahkan posisi tooltip
                        tooltip.style.left = (x / 600 * 100) + '%';
                        tooltip.style.top = Math.max(0, (y / 170 * 100) - 15) + '%';
                    }

                    points.forEach(function (point) {
                        point.addEventListener('click', function () {
                            selectMonth(point);
                        });

                        point.addEventListener('keydown', function (event) {
                            if (event.key === 'Enter' || event.key === ' ') {
                                event.preventDefault();
                                selectMonth(point);
                            }
                        });
                    });
                });
            </script>


            {{-- DIAGRAM KATEGORI --}}
            <section class="dashboard-card category-card">
                <div class="dashboard-card-heading">
                    <div>
                        <h2>Kategori Karya Saya</h2>
                        <p>Distribusi kategori dari karya saya</p>
                    </div>
                </div>

                @php
                    $radii = [68, 56, 44, 32];
                @endphp

                <div class="category-ring">
                    <svg viewBox="0 0 180 180">
                        @foreach ($kategoriStatistik as $index => $kategori)
                            @php
                                $radius = $radii[$index] ?? 32;
                                $circumference = 2 * pi() * $radius;
                                $persentase = $kategori['persentase'] ?? 0;
                                $dash = $circumference * $persentase / 100;
                                $warna = $warnaKategori[$index] ?? '#EC4899';
                            @endphp

                            {{-- Lingkaran dasar --}}
                            <circle cx="90" cy="90" r="{{ $radius }}" fill="none" stroke="#F8EDF3" stroke-width="7" />

                            {{-- Lingkaran statistik --}}
                            <circle cx="90" cy="90" r="{{ $radius }}" fill="none" stroke="{{ $warna }}" stroke-width="7"
                                stroke-linecap="round" stroke-dasharray="{{ $dash }} {{ $circumference }}"
                                transform="rotate(-90 90 90)" />
                        @endforeach
                    </svg>
                </div>

                <div class="category-legend">
                    @forelse ($kategoriStatistik as $index => $kategori)
                        <span>
                            <i style="background:{{ $warnaKategori[$index] ?? '#EC4899' }}"></i>
                            {{ $kategori['nama'] }}
                        </span>
                    @empty
                        <span>Belum ada kategori karya</span>
                    @endforelse
                </div>
            </section>
        </div>

        {{-- TABEL KARYA TERBARU --}}
        <section class="dashboard-card latest-card">
            <div class="dashboard-card-heading">
                <div>
                    <h2>Karya Terbaru Saya</h2>
                </div>
                <a href="{{ route('siswa.proyek.index') }}" class="dashboard-view-all">
                    Lihat Semua
                    <svg viewBox="0 0 20 20" fill="none" aria-hidden="true">
                        <path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                </a>
            </div>

            <div class="dashboard-table-wrap">
                <table class="dashboard-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Karya</th>
                            <th>Tanggal Unggah</th>
                            <th>Terakhir Diperbarui</th>
                            <th>Pemilik Karya</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($terbaru as $index => $p)
                            <tr>
                                <td>{{ $terbaru->firstItem() + $index }}</td>

                                <td class="project-title">
                                    {{ $p->judul_proyek }}
                                </td>

                                <td>
                                    {{ $p->tanggal_upload?->format('d M Y') ?? '-' }}
                                </td>

                                <td>
                                    {{ $p->updated_at?->format('d M Y') ?? '-' }}
                                </td>

                                <td>{{ $saya->nama_lengkap }}</td>

                                <td>{{ $p->kategori->nama_kategori ?? 'Lainnya' }}</td>

                                <td>
                                    @php
                                        $status = [
                                            'disetujui' => ['Publikasi', 'approved'],
                                            'pending' => ['Review', 'pending'],
                                            'ditolak' => ['Perlu Revisi', 'rejected'],
                                        ][$p->status_proyek] ?? ['Tidak diketahui', 'pending'];
                                    @endphp

                                    <span class="table-status {{ $status[1] }}">
                                        <i></i>{{ $status[0] }}
                                    </span>
                                </td>

                                <td>
                                    <details class="action-menu">
                                        <summary aria-label="Buka menu aksi">
                                            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                                <circle cx="5" cy="12" r="1.8" />
                                                <circle cx="12" cy="12" r="1.8" />
                                                <circle cx="19" cy="12" r="1.8" />
                                            </svg>
                                        </summary>
                                        <div class="action-dropdown">
                                            <a href="{{ route('siswa.proyek.edit', $p->id_proyek) }}">
                                                Edit Karya
                                            </a>

                                            <form action="{{ route('siswa.proyek.destroy', $p->id_proyek) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus karya ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit">Hapus Karya</button>
                                            </form>
                                        </div>
                                    </details>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="table-empty">
                                    Belum ada karya yang diunggah.
                                    <a href="{{ route('siswa.proyek.create') }}">Unggah karya</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}
            @if ($terbaru->hasPages())
                <div class="dashboard-pagination">

                    <span>
                        Menampilkan {{ $terbaru->firstItem() }} - {{ $terbaru->lastItem() }}
                        dari {{ $terbaru->total() }} karya
                    </span>

                    <div class="dashboard-pagination-links">

                        {{-- HALAMAN SEBELUMNYA --}}
                        @if ($terbaru->onFirstPage())
                            <span class="dashboard-page-link dashboard-page-arrow is-disabled" aria-disabled="true">
                                &laquo;
                            </span>
                        @else
                            <a href="{{ $terbaru->appends(request()->except('page'))->url($terbaru->currentPage() - 1) }}"
                                class="dashboard-page-link dashboard-page-arrow" aria-label="Halaman sebelumnya">
                                &laquo;
                            </a>
                        @endif

                        {{-- NOMOR HALAMAN --}}
                        @for ($page = 1; $page <= $terbaru->lastPage(); $page++)
                            @if ($page == $terbaru->currentPage())
                                <span class="dashboard-page-link is-active" aria-current="page">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $terbaru->appends(request()->except('page'))->url($page) }}" class="dashboard-page-link"
                                    aria-label="Halaman {{ $page }}">
                                    {{ $page }}
                                </a>
                            @endif
                        @endfor

                        {{-- HALAMAN BERIKUTNYA --}}
                        @if ($terbaru->hasMorePages())
                            <a href="{{ $terbaru->appends(request()->except('page'))->url($terbaru->currentPage() + 1) }}"
                                class="dashboard-page-link dashboard-page-arrow" aria-label="Halaman berikutnya">
                                &raquo;
                            </a>
                        @else
                            <span class="dashboard-page-link dashboard-page-arrow is-disabled" aria-disabled="true">
                                &raquo;
                            </span>
                        @endif

                    </div>
                </div>
            @else
                <div class="dashboard-pagination">
                    <span>
                        Menampilkan {{ $terbaru->count() }} dari {{ $terbaru->total() }} karya
                    </span>
                </div>
            @endif
        </section>

    </div>
@endsection