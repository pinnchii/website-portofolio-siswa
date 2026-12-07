{{-- Layout halaman error. Tidak memakai sesi/DB supaya tetap tampil walau terjadi galat (500). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('kode') · @yield('judul') · Projects Studio</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@700;800&family=Quicksand:wght@500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; text-align: center;
            font-family: 'Quicksand', system-ui, sans-serif; color: #3b0f22;
            background:
                radial-gradient(ellipse 520px 380px at 12% 20%, rgba(244,114,182,.5), transparent 70%),
                radial-gradient(ellipse 480px 320px at 90% 90%, rgba(251,207,232,.9), transparent 70%),
                linear-gradient(160deg, #fbd5e8, #f6b3d4 45%, #f9cde0);
        }
        .kartu {
            width: min(520px, 100%); padding: clamp(28px, 6vw, 52px); border-radius: 32px;
            background: rgba(255,255,255,.9); border: 1px solid #fff; box-shadow: 0 24px 60px rgba(190,24,93,.18);
        }
        .logo { width: 64px; height: 64px; margin: 0 auto 14px; border-radius: 50%; object-fit: cover; display: block; }
        .kode {
            margin: 0; font-family: 'Nunito', sans-serif; font-size: clamp(72px, 18vw, 112px); font-weight: 800; line-height: 1;
            background: linear-gradient(120deg, #f06aaa, #be185d); -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        h1 { margin: 10px 0 8px; font-family: 'Nunito', sans-serif; font-size: clamp(22px, 4vw, 28px); font-weight: 800; }
        p { margin: 0 0 24px; font-size: 15px; line-height: 1.7; color: #6b5a63; }
        .aksi { display: flex; justify-content: center; gap: 10px; flex-wrap: wrap; }
        .aksi a, .aksi button {
            display: inline-flex; align-items: center; justify-content: center; height: 46px; padding: 0 26px;
            border-radius: 999px; font: 800 14px 'Nunito', sans-serif; text-decoration: none; cursor: pointer; transition: transform .2s;
        }
        .aksi a:hover, .aksi button:hover { transform: translateY(-2px); }
        .utama { border: 0; background: linear-gradient(120deg, #f06aaa, #e0408d); color: #fff; box-shadow: 0 10px 24px rgba(224,64,141,.3); }
        .garis { border: 1.5px solid #fbcfe8; background: #fff; color: #be185d; }
    </style>
</head>
<body>
<main class="kartu">
    <img class="logo" src="{{ asset('img/logo.png') }}" alt="" onerror="this.style.display='none'">
    <p class="kode" aria-hidden="true">@yield('kode')</p>
    <h1>@yield('judul')</h1>
    <p>@yield('pesan')</p>
    <div class="aksi">
        <a class="utama" href="{{ url('/') }}">Kembali ke Beranda</a>
        <button class="garis" type="button" onclick="history.length > 1 ? history.back() : location.assign('{{ url('/') }}')">Halaman Sebelumnya</button>
    </div>
</main>
</body>
</html>
