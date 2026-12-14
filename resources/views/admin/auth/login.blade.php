<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title ?? 'Login Admin — {{ config('site.name') }}' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        :root{--bg:#f7f6f3;--surface:#fff;--ink:#1a1a18;--muted:#6b6a66;--line:#e6e2db;--brand:#b91c1c;--brand-dark:#991b1b;}
        *{box-sizing:border-box} body{margin:0;min-height:100vh;display:grid;place-items:center;padding:24px;font-family:Georgia,"Times New Roman",serif;background:var(--bg);color:var(--ink)}
        .card{width:min(100%,460px);background:var(--surface);border:1px solid var(--line);border-radius:16px;padding:28px;box-shadow:0 10px 30px rgba(0,0,0,.04)}
        .brand{font-size:34px;font-weight:700;letter-spacing:.04em;margin:0}.brand span{color:var(--brand)}
        .sub{margin:8px 0 24px;color:var(--muted);font:13px Arial,sans-serif;letter-spacing:.06em;text-transform:uppercase}
        .field{margin-bottom:16px}
        label{display:block;margin-bottom:6px;font:600 13px Arial,sans-serif}
        .input{width:100%;padding:12px 14px;border:1px solid #d8d3cc;border-radius:8px;font:14px Arial,sans-serif}
        .btn{width:100%;padding:12px 14px;border:0;border-radius:8px;background:var(--brand);color:#fff;font:700 14px Arial,sans-serif;cursor:pointer}
        .btn:hover{background:var(--brand-dark)}
        .alert{padding:12px 14px;border-radius:8px;margin-bottom:16px;background:#fef2f2;color:#991b1b;border:1px solid #fecaca;font:14px Arial,sans-serif}
        .help{margin-top:18px;color:var(--muted);font:12px Arial,sans-serif;line-height:1.6}
        .row{display:flex;gap:8px;align-items:center;font:13px Arial,sans-serif;color:var(--muted)}
    </style>
</head>
<body>
    <main class="card">
        <h1 class="brand">LAN<span>TANG</span></h1>
        <p class="sub">{{ config('site.tagline') }} &mdash; Login Administrator</p>

        @if($errors->any())
            <div class="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="field">
                <label for="email">Email</label>
                <input class="input" id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" autofocus>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input class="input" id="password" name="password" type="password" required autocomplete="current-password">
            </div>
            <div class="field row">
                <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" style="margin:0;font-weight:400;">Ingat sesi ini</label>
            </div>
            <button class="btn" type="submit">Masuk ke Dashboard</button>
        </form>

        <p class="help">Akses khusus tim editorial {{ config('site.name') }}. Jika belum memiliki akun admin, pemilik proyek dapat membuatnya secara lokal dengan perintah <code>php artisan admin:create</code>.</p>
    </main>
</body>
</html>
