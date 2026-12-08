{{-- Dropdown pill (select transparan menutupi seluruh pill). Dipakai di dalam <form method="GET">.
     Variabel: $nama, $opsi (kode => label), $nilai, $judul (aria-label) --}}
@php $aktifLabel = $opsi[(string) $nilai] ?? reset($opsi); @endphp
<label class="pill-pilih">
    <span>{{ $aktifLabel }}</span>
    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 9l6 6 6-6"/></svg>
    <select name="{{ $nama }}" aria-label="{{ $judul ?? $nama }}" onchange="this.form.submit()">
        @foreach ($opsi as $kode => $label)
            <option value="{{ $kode }}" @selected((string) $nilai === (string) $kode)>{{ $label }}</option>
        @endforeach
    </select>
</label>
