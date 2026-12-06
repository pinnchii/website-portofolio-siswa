{{-- resources/views/siswa/partials/toast.blade.php
     Dipanggil: @include('siswa.partials.toast')
     - session('success')  -> hijau  "Berhasil!"
     - $errors / session('error') -> merah "Gagal!"
     - session('warning')  -> kuning "Sedang Ditinjau!"
--}}
@php
    $toasts = [];
    if (session('success')) {
        $toasts[] = ['type' => 'success', 'title' => 'Berhasil!', 'items' => [session('success')]];
    }
    if (session('error') || $errors->any()) {
        $toasts[] = ['type' => 'error', 'title' => 'Gagal!', 'items' => array_filter(array_merge([session('error')], $errors->all()))];
    }
    if (session('warning')) {
        $toasts[] = ['type' => 'warning', 'title' => 'Sedang Ditinjau!', 'items' => [session('warning')]];
    }
@endphp

@if ($toasts)
<div class="toast-stack" aria-live="polite">
    @foreach ($toasts as $t)
        <div class="toast {{ $t['type'] === 'error' ? 'is-error' : ($t['type'] === 'warning' ? 'is-warning' : '') }}" role="{{ $t['type'] === 'error' ? 'alert' : 'status' }}">
            <span class="toast-icon">
                @if ($t['type'] === 'success')
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="m8 12.5 2.7 2.7L16.5 9.5" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                @elseif ($t['type'] === 'error')
                    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 7v6" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/><circle cx="12" cy="16.8" r="1.4" fill="#fff"/></svg>
                @else
                    <svg viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h12v2h-1v3.2a3 3 0 0 1-1.2 2.4L13.3 12l2.5 2.4A3 3 0 0 1 17 16.8V20h1v2H6v-2h1v-3.2a3 3 0 0 1 1.2-2.4L10.7 12 8.2 9.6A3 3 0 0 1 7 7.2V4H6V2Zm3 2v3.2c0 .3.1.5.3.7L12 10.6l2.7-2.7c.2-.2.3-.4.3-.7V4H9Zm3 9.4-2.7 2.7c-.2.2-.3.4-.3.7V20h6v-3.2c0-.3-.1-.5-.3-.7L12 13.4Z"/></svg>
                @endif
            </span>

            <div>
                <p class="toast-title">{{ $t['title'] }}</p>
                <div class="toast-text">
                    @foreach ($t['items'] as $msg)
                        <div>{{ $msg }}</div>
                    @endforeach
                </div>
            </div>

            <button type="button" class="toast-close" aria-label="Tutup notifikasi">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18"/></svg>
            </button>

            <span class="toast-bar"></span>
        </div>
    @endforeach
</div>

<script>
    document.querySelectorAll('.toast').forEach(function (toast) {
        var hide = function () {
            toast.classList.add('is-hiding');
            setTimeout(function () { toast.remove(); }, 250);
        };
        toast.querySelector('.toast-close').addEventListener('click', hide);
        toast.querySelector('.toast-bar').addEventListener('animationend', hide);
    });
</script>
@endif