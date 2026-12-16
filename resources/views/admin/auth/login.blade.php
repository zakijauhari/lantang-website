<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title ?? ('Login Admin - ' . config('site.name')) }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        body{min-height:100vh;display:grid;grid-template-columns:minmax(0,1.05fr) minmax(0,1fr)}
        .login-aside{position:relative;overflow:hidden;display:flex;flex-direction:column;justify-content:space-between;padding:clamp(28px,5vw,56px);color:#fff;background:radial-gradient(circle at 90% -5%,rgb(255 194 26/.5),transparent 42%),linear-gradient(140deg,#1b34d4 0%,#2a4ff0 55%,#0b1730 130%)}
        .login-aside h2{margin:0;font-size:clamp(32px,4vw,52px);line-height:1.04;font-weight:800;letter-spacing:-.035em;max-width:14ch}
        .login-aside p{margin:16px 0 0;max-width:42ch;color:rgb(255 255 255/.82);font-size:16px;line-height:1.7}
        .login-brand{display:flex;align-items:center;gap:10px;font:800 26px var(--display);letter-spacing:-.035em}
        .login-brand span{color:var(--lantern)}
        .login-main{display:grid;place-items:center;padding:clamp(20px,4vw,48px)}
        .login-card{width:min(100%,420px)}
        .login-card h1{margin:0 0 6px;font-size:32px;font-weight:800}
        .login-card .lead{margin:0 0 24px;color:var(--muted)}
        .login-card .btn-primary{width:100%;justify-content:center;padding:13px 16px;font-size:15px}
        .login-help{margin-top:22px;color:var(--muted);font-size:12.5px;line-height:1.7}
        .login-mobile-brand{display:none}
        @media(max-width:860px){body{grid-template-columns:1fr}.login-aside{display:none}.login-mobile-brand{display:flex;margin-bottom:28px;color:var(--ink)}}
    </style>
</head>
<body>
    <aside class="login-aside" aria-hidden="true">
        <div class="login-brand">
            <svg class="brand-logo" viewBox="0 0 32 32"><rect width="32" height="32" rx="9" fill="#fff" fill-opacity=".16"/><circle cx="11.5" cy="16" r="4.6" fill="#ffc21a"/><path d="M18.5 10.5a8 8 0 0 1 0 11" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/><path d="M23.5 7.2a13 13 0 0 1 0 17.6" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2.4" stroke-linecap="round"/></svg>
            Lantang<span>.</span>
        </div>
        <div>
            <h2>Ruang redaksi Lantang.com</h2>
            <p>{{ config('site.tagline') }}. Kelola artikel, rubrik, media, dan tim redaksi dari satu tempat.</p>
        </div>
    </aside>

    <main class="login-main">
        <div class="login-card">
            <div class="login-brand login-mobile-brand">
                <svg class="brand-logo" viewBox="0 0 32 32"><rect width="32" height="32" rx="9" fill="#2140e6"/><circle cx="11.5" cy="16" r="4.6" fill="#ffc21a"/><path d="M18.5 10.5a8 8 0 0 1 0 11" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/><path d="M23.5 7.2a13 13 0 0 1 0 17.6" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2.4" stroke-linecap="round"/></svg>
                Lantang<span>.</span>
            </div>

            <h1>Masuk</h1>
            <p class="lead">Akses khusus tim editorial {{ config('site.name') }}.</p>

            @if($errors->any())
                <div class="alert alert-error">{{ $errors->first() }}</div>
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
                <div class="field checkbox">
                    <input id="remember" name="remember" type="checkbox" value="1" {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember" style="margin:0;font-weight:500;">Ingat sesi ini</label>
                </div>
                <button class="btn btn-primary" type="submit">Masuk ke dashboard</button>
            </form>

            <p class="login-help">Belum punya akun admin? Pemilik proyek dapat membuatnya secara lokal dengan perintah <code>php artisan admin:create</code>.</p>
        </div>
    </main>
</body>
</html>
