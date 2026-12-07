<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk Admin · Projects Studio</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@600;700;800&family=Quicksand:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root { --pink:#ec4899; --pink-tua:#be185d; --teks:#3b0f22; --muted:#6b7280; --garis:#f5d5e6; }
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            font-family: 'Quicksand', system-ui, sans-serif; color: var(--teks);
            background:
                radial-gradient(ellipse 520px 380px at 12% 15%, rgba(244,114,182,.5), transparent 70%),
                radial-gradient(ellipse 480px 320px at 92% 90%, rgba(251,207,232,.9), transparent 70%),
                linear-gradient(160deg, #fbd5e8, #f6b3d4 45%, #f9cde0);
        }
        .kartu {
            width: min(440px, 100%); padding: clamp(26px, 5vw, 40px); border-radius: 28px;
            background: rgba(255,255,255,.92); border: 1px solid #fff;
            box-shadow: 0 24px 60px rgba(190,24,93,.18);
        }
        .logo { display: flex; align-items: center; gap: 10px; margin-bottom: 22px; font-family: 'Nunito', sans-serif; font-weight: 800; color: var(--pink-tua); text-decoration: none; }
        .logo img { width: 44px; height: 44px; border-radius: 50%; object-fit: cover; }
        .kembali { display: inline-block; margin-bottom: 14px; font-size: 13px; font-weight: 700; color: var(--pink-tua); text-decoration: none; }
        h1 { margin: 0 0 6px; font-family: 'Nunito', sans-serif; font-size: 28px; font-weight: 800; }
        p.sub { margin: 0 0 22px; font-size: 14px; color: var(--muted); }
        label { display: block; margin-bottom: 6px; font-size: 13px; font-weight: 700; }
        .isian { margin-bottom: 16px; }
        input {
            width: 100%; height: 48px; padding: 0 16px; border: 1px solid var(--garis); border-radius: 14px;
            background: #fff; font: inherit; font-size: 14px; color: var(--teks);
        }
        input:focus { outline: 0; border-color: var(--pink); box-shadow: 0 0 0 4px rgba(236,72,153,.14); }
        button {
            width: 100%; height: 50px; margin-top: 6px; border: 0; border-radius: 999px; cursor: pointer;
            background: linear-gradient(120deg, #f06aaa, #e0408d); color: #fff;
            font-family: 'Nunito', sans-serif; font-size: 15px; font-weight: 800;
            box-shadow: 0 10px 24px rgba(224,64,141,.3); transition: transform .2s;
        }
        button:hover { transform: translateY(-2px); }
        .galat { margin-bottom: 16px; padding: 12px 16px; border-radius: 14px; border: 1px solid #fecdd3; background: #fff1f2; color: #be123c; font-size: 13px; font-weight: 600; }
        .galat ul { margin: 0; padding-left: 18px; }
        .sukses { margin-bottom: 16px; padding: 12px 16px; border-radius: 14px; border: 1px solid #bbf7d0; background: #f0fdf4; color: #15803d; font-size: 13px; font-weight: 600; }
    </style>
</head>
<body>
<main class="kartu">
    <a href="{{ url('/') }}" class="kembali">&larr; Kembali ke beranda</a>
    <a href="{{ url('/') }}" class="logo"><img src="{{ asset('img/logo.png') }}" alt=""><span>Projects Studio</span></a>

    <h1>Masuk Admin</h1>
    <p class="sub">Khusus pengelola website portofolio.</p>

    @if (session('success'))<div class="sukses" role="status">{{ session('success') }}</div>@endif
    @if ($errors->any())
        <div class="galat" role="alert"><ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('admin.login.proses') }}">
        @csrf
<div class="isian">
    <label for="email">Email Admin</label>
    <input
        id="email"
        type="email"
        name="email"
        value="{{ old('email') }}"
        required
        autofocus
        autocomplete="username"
        placeholder="Masukkan email admin"
    >
</div>       <div class="isian">
            <label for="password">Kata sandi</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
        </div>
        <button type="submit">Masuk</button>
    </form>
</main>
</body>
</html>
