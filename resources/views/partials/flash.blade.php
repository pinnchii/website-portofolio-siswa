@php
    $toast = null;

    if (session('success')) {
        $toast = [
            'type' => 'success',
            'title' => 'Berhasil!',
            'message' => session('success'),
        ];
    } elseif (session('error')) {
        $toast = [
            'type' => 'error',
            'title' => 'Terjadi Kesalahan!',
            'message' => session('error'),
        ];
    } elseif ($errors->any()) {
        $toast = [
            'type' => 'error',
            'title' => 'Periksa Kembali Data!',
            'message' => $errors->first(),
        ];
    } elseif (session('warning')) {
        $toast = [
            'type' => 'warning',
            'title' => 'Perhatian!',
            'message' => session('warning'),
        ];
    } elseif (session('pending')) {
        $toast = [
            'type' => 'pending',
            'title' => 'Sedang Diproses',
            'message' => session('pending'),
        ];
    }
@endphp

@if ($toast)
    <div class="toast-notification toast-{{ $toast['type'] }}" role="alert" aria-live="assertive" data-toast>
        <div class="toast-icon">
            @if ($toast['type'] === 'success')
                <span>✓</span>
            @elseif ($toast['type'] === 'error')
                <span>!</span>
            @elseif ($toast['type'] === 'warning')
                <span>!</span>
            @else
                <span>◷</span>
            @endif
        </div>

        <div class="toast-content">
            <h4>{{ $toast['title'] }}</h4>
            <p>{{ $toast['message'] }}</p>
        </div>

        <button type="button" class="toast-close" aria-label="Tutup notifikasi"
            onclick="this.closest('[data-toast]').remove()">
            <span aria-hidden="true">×</span>
        </button>

        <div class="toast-progress"></div>
    </div>
@endif