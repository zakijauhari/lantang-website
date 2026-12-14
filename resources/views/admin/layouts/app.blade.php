<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title ?? ('Admin - ' . config('site.name')) }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <style>
        :root{--bg:#f7f6f3;--surface:#ffffff;--ink:#1a1a18;--muted:#6b6a66;--line:#e6e2db;--brand:#b91c1c;--brand-dark:#991b1b;--ok:#166534;--warn:#92400e;--danger:#b91c1c;--radius:12px;}
        *{box-sizing:border-box} body{margin:0;font-family:Georgia,"Times New Roman",serif;background:var(--bg);color:var(--ink);}
        a{color:var(--brand);text-decoration:none} a:hover{text-decoration:underline}
        .admin-shell{display:flex;min-height:100vh}
        .sidebar{width:260px;background:#fff;border-right:1px solid var(--line);padding:24px 18px;position:sticky;top:0;align-self:flex-start;min-height:100vh}
        .brand{display:block;margin-bottom:24px;padding-bottom:16px;border-bottom:1px solid var(--line)}
        .brand-mark{font-size:28px;font-weight:700;letter-spacing:.04em;color:var(--ink)}
        .brand-mark span{color:var(--brand)}
        .brand-sub{display:block;margin-top:4px;font-size:12px;color:var(--muted);font-family:Arial,sans-serif;letter-spacing:.08em;text-transform:uppercase}
        .nav-group{margin-bottom:18px}
        .nav-label{font-size:11px;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.08em;margin:0 0 8px;font-family:Arial,sans-serif}
        .nav-link{display:block;padding:10px 12px;border-radius:8px;color:var(--ink);font-family:Arial,sans-serif;font-size:14px}
        .nav-link:hover{background:#faf7f5;text-decoration:none}
        .nav-link.active{background:#fceaea;color:var(--brand);font-weight:700}
        .main{flex:1;min-width:0}
        .topbar{display:flex;justify-content:space-between;align-items:center;gap:16px;padding:18px 28px;background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:5}
        .topbar-title{margin:0;font-size:22px}
        .topbar-meta{font-family:Arial,sans-serif;font-size:13px;color:var(--muted)}
        .content{padding:28px}
        .card{background:var(--surface);border:1px solid var(--line);border-radius:var(--radius);padding:20px;margin-bottom:20px}
        .grid{display:grid;gap:16px}
        .grid.stats{grid-template-columns:repeat(4,minmax(0,1fr))}
        .stat{padding:18px;border:1px solid var(--line);border-radius:10px;background:#fff}
        .stat-label{font-family:Arial,sans-serif;font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.06em}
        .stat-value{font-size:30px;font-weight:700;margin-top:6px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:8px;border:1px solid var(--line);background:#fff;color:var(--ink);font:14px Arial,sans-serif;cursor:pointer}
        .btn:hover{text-decoration:none;background:#fafafa}
        .btn-primary{background:var(--brand);border-color:var(--brand);color:#fff}
        .btn-primary:hover{background:var(--brand-dark);color:#fff}
        .btn-danger{color:#991b1b;border-color:#fecaca;background:#fff}
        .table-wrap{overflow:auto}
        table{width:100%;border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px}
        th,td{padding:12px 10px;border-bottom:1px solid var(--line);text-align:left;vertical-align:top}
        th{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.05em}
        .muted{color:var(--muted)}
        .badge{display:inline-block;padding:4px 8px;border-radius:999px;font-size:12px;background:#f3f4f6;color:#374151}
        .badge.published{background:#dcfce7;color:#166534}.badge.draft{background:#f3f4f6;color:#374151}
        .badge.review,.badge.pending_review{background:#fef3c7;color:#92400e}.badge.scheduled{background:#dbeafe;color:#1d4ed8}
        .badge.approved{background:#e0f2fe;color:#075985}.badge.archived{background:#ede9fe;color:#5b21b6}
        .alert{padding:12px 14px;border-radius:8px;margin-bottom:16px;font-family:Arial,sans-serif;font-size:14px}
        .alert-success{background:#ecfdf5;color:#166534;border:1px solid #bbf7d0}
        .alert-error{background:#fef2f2;color:#991b1b;border:1px solid #fecaca}
        .field{margin-bottom:16px}
        .field label{display:block;margin-bottom:6px;font:600 13px Arial,sans-serif}
        .input,.select,.textarea{width:100%;padding:10px 12px;border:1px solid #d8d3cc;border-radius:8px;font:14px Arial,sans-serif;background:#fff;color:var(--ink)}
        .textarea{min-height:140px;resize:vertical;line-height:1.5}
        .textarea.body{min-height:320px}
        .form-grid{display:grid;grid-template-columns:2fr 1fr;gap:20px}
        .help{margin-top:6px;font:12px Arial,sans-serif;color:var(--muted)}
        .row{display:flex;gap:10px;align-items:center;flex-wrap:wrap}
        .actions{display:flex;gap:8px;flex-wrap:wrap}
        .searchbar{display:flex;gap:10px;flex-wrap:wrap;margin-bottom:16px}
        .searchbar .input,.searchbar .select{width:auto;min-width:180px}
        .pagination{margin-top:16px;font-family:Arial,sans-serif;font-size:14px}
        .checkbox{display:flex;gap:8px;align-items:flex-start;font-family:Arial,sans-serif;font-size:14px}
        .checkbox input{margin-top:3px}
        .mobile-toggle{display:none}
        :focus-visible{outline:2px solid var(--brand);outline-offset:2px}
        @media (max-width: 980px){.form-grid{grid-template-columns:1fr}.grid.stats{grid-template-columns:repeat(2,minmax(0,1fr))}}
        @media (max-width: 760px){
            .admin-shell{display:block}.sidebar{position:static;width:auto;min-height:auto;border-right:0;border-bottom:1px solid var(--line);display:none}
            .sidebar.open{display:block}.mobile-toggle{display:inline-flex}.topbar{padding:14px 16px}.content{padding:16px}
            .grid.stats{grid-template-columns:1fr}.searchbar .input,.searchbar .select{width:100%}
            table{font-size:13px} th,td{padding:10px 8px}
        }
    </style>
</head>
<body>
@php($user = auth()->user())
<div class="admin-shell">
    <aside class="sidebar" id="adminSidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <div class="brand-mark">LAN<span>TANG</span></div>
            <span class="brand-sub">{{ config('site.tagline') }} &mdash; Admin</span>
        </a>
        <div class="nav-group">
            <p class="nav-label">Editorial</p>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}">Artikel</a>
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}">Kategori</a>
            <a class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}" href="{{ route('admin.tags.index') }}">Tag</a>
            <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" href="{{ route('admin.media.index') }}">Media</a>
        </div>
        <div class="nav-group">
            <p class="nav-label">Situs</p>
            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}">Halaman</a>
            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">Pengaturan</a>
            <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener">Lihat Website</a>
        </div>
        @php($adminUser = request()->user())
        @if($adminUser && ($adminUser->hasPermission('users.manage') || $adminUser->hasPermission('users.view') || $adminUser->hasPermission('roles.manage') || $adminUser->hasPermission('audit.view')))
        <div class="nav-group">
            <p class="nav-label">Administrasi</p>
            @if($adminUser->hasPermission('users.manage') || $adminUser->hasPermission('users.view') || $adminUser->hasPermission('roles.manage'))
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}">Pengguna</a>
            @endif
            @if($adminUser->hasPermission('contributor_application.review'))
                <a class="nav-link {{ request()->routeIs('admin.contributor-applications.*') ? 'active' : '' }}" href="{{ route('admin.contributor-applications.index') }}">Pengajuan Kontributor</a>
            @endif
            @if($adminUser->hasPermission('roles.manage') || $adminUser->hasPermission('users.manage') || $adminUser->hasPermission('audit.view'))
                <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}">Role & Permission</a>
            @endif
            @if($adminUser->hasPermission('audit.view'))
                <a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}" href="{{ route('admin.audit-logs.index') }}">Audit Log</a>
            @endif
        </div>
        @endif
        <div class="nav-group">
            <p class="nav-label">Akun</p>
            <div class="nav-link" style="background:#fafafa;">{{ $user?->name }}<br><span class="muted">{{ $user?->email }}</span></div>
            <form method="POST" action="{{ route('admin.logout') }}" style="margin-top:10px;">
                @csrf
                <button type="submit" class="btn" style="width:100%;justify-content:center;">Logout</button>
            </form>
        </div>
    </aside>
    <main class="main">
        <header class="topbar">
            <div>
                <button type="button" class="btn mobile-toggle" id="sidebarToggle" aria-controls="adminSidebar" aria-expanded="false">Menu</button>
                <h1 class="topbar-title">@yield('heading', $heading ?? 'Dashboard')</h1>
                <div class="topbar-meta">{{ config('site.name') }} - {{ config('site.tagline') }}</div>
            </div>
            <div class="topbar-meta">{{ now()->locale('id')->translatedFormat('l, d F Y') }}</div>
        </header>
        <div class="content">
            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="alert alert-error">
                    <strong>Periksa input:</strong>
                    <ul style="margin:8px 0 0 18px;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            {{ $slot ?? '' }}
            @yield('content')
        </div>
    </main>
</div>
<script>
  (function(){
    var btn=document.getElementById('sidebarToggle');
    var sb=document.getElementById('adminSidebar');
    if(btn&&sb){btn.addEventListener('click',function(){var open=sb.classList.toggle('open');btn.setAttribute('aria-expanded',String(open));});}
  })();
</script>
</body>
</html>

