<article class="p-card">
    <a href="{{ route('proyek.show', $proyek) }}" class="p-thumb" tabindex="-1" aria-hidden="true">
        <img src="{{ $proyek->thumbnail_url }}" alt="" loading="lazy">
    </a>
    <div class="p-body">
        <div class="flex between">
            <span class="badge">{{ $proyek->kategori->nama_kategori }}</span>
            <span class="muted small">{{ number_format($proyek->jumlah_view, 0, ',', '.') }} dilihat</span>
        </div>
        <h3><a href="{{ route('proyek.show', $proyek) }}">{{ $proyek->judul_proyek }}</a></h3>
        <p class="muted small">{{ str($proyek->deskripsi)->limit(95) }}</p>
        <div class="p-foot">
            <a href="{{ route('profil.show', $proyek->siswa) }}" class="p-author">
                <span class="avatar">@if ($proyek->siswa->foto_url)<img src="{{ $proyek->siswa->foto_url }}" alt="">@else{{ $proyek->siswa->inisial }}@endif</span>
                <span class="small">{{ $proyek->siswa->nama_lengkap }}</span>
            </a>
        </div>
        @if ($proyek->relationLoaded('teknologi') && $proyek->teknologi->isNotEmpty())
            <div class="chips mt-1">
                @foreach ($proyek->teknologi->take(3) as $t)<span class="chip small">{{ $t->nama_teknologi }}</span>@endforeach
                @if ($proyek->teknologi->count() > 3)<span class="chip small">+{{ $proyek->teknologi->count() - 3 }}</span>@endif
            </div>
        @endif
    </div>
</article>
