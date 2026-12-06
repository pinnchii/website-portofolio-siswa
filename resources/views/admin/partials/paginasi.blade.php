{{--
    Pagination bulat gaya admin.
    Pakai: @include('admin.partials.paginasi', ['data' => $paginator])
--}}
@if ($data->hasPages())
    @php
        $hal = $data->currentPage();
        $akhir = $data->lastPage();
        $nomor = collect([1, $hal - 1, $hal, $hal + 1, $akhir])
            ->filter(fn ($n) => $n >= 1 && $n <= $akhir)->unique()->sort()->values();
    @endphp
    <nav class="paginasi" aria-label="Halaman">
        @if ($data->onFirstPage())
            <span class="hal-panah" aria-disabled="true">‹</span>
        @else
            <a class="hal-panah" href="{{ $data->previousPageUrl() }}" aria-label="Sebelumnya">‹</a>
        @endif

        @foreach ($nomor as $i => $n)
            @if ($i > 0 && $n - $nomor[$i - 1] > 1)<span class="hal-titik">…</span>@endif
            @if ($n === $hal)
                <span class="hal aktif" aria-current="page">{{ $n }}</span>
            @else
                <a class="hal" href="{{ $data->url($n) }}">{{ $n }}</a>
            @endif
        @endforeach

        @if ($data->hasMorePages())
            <a class="hal-panah" href="{{ $data->nextPageUrl() }}" aria-label="Berikutnya">›</a>
        @else
            <span class="hal-panah" aria-disabled="true">›</span>
        @endif
    </nav>
@endif