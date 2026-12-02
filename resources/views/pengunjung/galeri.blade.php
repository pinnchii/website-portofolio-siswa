@extends('pengunjung.layouts.app')
@section('title', 'Galeri karya')

@section('content')
<section class="section">
    <div class="container">
        <div class="section-head"><h1 class="h1-sm">Galeri karya</h1></div>

        <form class="filter-bar card" method="GET" action="{{ route('galeri.index') }}">
            <div class="field">
                <label for="q">Cari</label>
                <input class="input" id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Judul, deskripsi, atau nama siswa">
            </div>
            <div class="field">
                <label for="kategori">Kategori</label>
                <select class="select" id="kategori" name="kategori">
                    <option value="">Semua kategori</option>
                    @foreach ($kategori as $k)<option value="{{ $k->id_kategori }}" @selected(request('kategori') == $k->id_kategori)>{{ $k->nama_kategori }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label for="teknologi">Teknologi</label>
                <select class="select" id="teknologi" name="teknologi">
                    <option value="">Semua teknologi</option>
                    @foreach ($teknologi as $t)<option value="{{ $t->id_teknologi }}" @selected(request('teknologi') == $t->id_teknologi)>{{ $t->nama_teknologi }}</option>@endforeach
                </select>
            </div>
            <div class="field">
                <label for="urut">Urutkan</label>
                <select class="select" id="urut" name="urut">
                    <option value="terbaru" @selected(request('urut') !== 'populer')>Terbaru</option>
                    <option value="populer" @selected(request('urut') === 'populer')>Terpopuler</option>
                </select>
            </div>
            <div class="filter-actions">
                <button class="btn btn-primary" type="submit">Terapkan</button>
                @if (request()->hasAny(['q', 'kategori', 'teknologi', 'urut']))
                    <a class="btn btn-outline" href="{{ route('galeri.index') }}">Reset</a>
                @endif
            </div>
        </form>

        <p class="muted small mt-2">{{ $proyek->total() }} karya ditemukan</p>

        @if ($proyek->isEmpty())
            <div class="empty">Tidak ada karya yang cocok. Coba kata kunci lain atau reset filter.</div>
        @else
            <div class="grid grid-3">
                @foreach ($proyek as $proyek_item)
                    @include('pengunjung.partials.kartu-proyek', ['proyek' => $proyek_item])
                @endforeach
            </div>
            {{ $proyek->links() }}
        @endif
    </div>
</section>
@endsection
