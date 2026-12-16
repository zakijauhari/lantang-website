<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex,nofollow">
    <title>{{ $title ?? ('Admin - ' . config('site.name')) }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
@php($user = auth()->user())
<div class="admin-shell">
    <div class="scrim" id="adminScrim"></div>
    <aside class="sidebar" id="adminSidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}">
            <svg class="brand-logo" viewBox="0 0 32 32" aria-hidden="true"><rect width="32" height="32" rx="9" fill="#2140e6"/><circle cx="11.5" cy="16" r="4.6" fill="#ffc21a"/><path d="M18.5 10.5a8 8 0 0 1 0 11" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/><path d="M23.5 7.2a13 13 0 0 1 0 17.6" fill="none" stroke="#fff" stroke-opacity=".55" stroke-width="2.4" stroke-linecap="round"/></svg>
            <div><div class="brand-mark">Lantang<span>.</span></div>
            <span class="brand-sub">Ruang redaksi</span></div>
        </a>
        <div class="nav-group">
            <p class="nav-label">Editorial</p>
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 13h6V4H4v9zm0 7h6v-5H4v5zm10 0h6v-9h-6v9zm0-16v5h6V4h-6z"/></svg>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M6 3h9l4 4v14H6V3zm8 1.5V8h3.5M9 12h7M9 16h7"/></svg>Artikel</a>
            <a class="nav-link {{ request()->routeIs('admin.categories.*') ? 'active' : '' }}" href="{{ route('admin.categories.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h7v7H4V5zm9 0h7v7h-7V5zM4 14h7v6H4v-6zm9 0h7v6h-7v-6z"/></svg>Kategori</a>
            <a class="nav-link {{ request()->routeIs('admin.tags.*') ? 'active' : '' }}" href="{{ route('admin.tags.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 12V4h8l10 10-8 8L3 12zm5-4h.01"/></svg>Tag</a>
            <a class="nav-link {{ request()->routeIs('admin.media.*') ? 'active' : '' }}" href="{{ route('admin.media.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v14H4V5zm0 11l5-5 4 4 3-3 4 4M9 9h.01"/></svg>Media</a>
        </div>
        <div class="nav-group">
            <p class="nav-label">Situs</p>
            <a class="nav-link {{ request()->routeIs('admin.pages.*') ? 'active' : '' }}" href="{{ route('admin.pages.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h14v16H5V4zm3 4h8M8 12h8M8 16h5"/></svg>Halaman</a>
            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6zm7.4 4a7.5 7.5 0 0 0 0-2l2-1.5-2-3.5-2.3.9a7.5 7.5 0 0 0-1.7-1L15 3h-4l-.4 2.9a7.5 7.5 0 0 0-1.7 1L6.6 6 4.6 9.5 6.6 11a7.5 7.5 0 0 0 0 2l-2 1.5 2 3.5 2.3-.9a7.5 7.5 0 0 0 1.7 1L11 21h4l.4-2.9a7.5 7.5 0 0 0 1.7-1l2.3.9 2-3.5-2-1.5z"/></svg>Pengaturan</a>
            <a class="nav-link" href="{{ route('home') }}" target="_blank" rel="noopener"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM3 12h18M12 3c3 3 3 15 0 18M12 3c-3 3-3 15 0 18"/></svg>Lihat Website</a>
        </div>
        @php($adminUser = request()->user())
        @if($adminUser && ($adminUser->hasPermission('users.manage') || $adminUser->hasPermission('users.view') || $adminUser->hasPermission('roles.manage') || $adminUser->hasPermission('audit.view')))
        <div class="nav-group">
            <p class="nav-label">Administrasi</p>
            @if($adminUser->hasPermission('users.manage') || $adminUser->hasPermission('users.view') || $adminUser->hasPermission('roles.manage'))
                <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ route('admin.users.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-6 9a6 6 0 0 1 12 0M16 4a4 4 0 0 1 0 7m2 3a6 6 0 0 1 3 6"/></svg>Pengguna</a>
            @endif
            @if($adminUser->hasPermission('contributor_application.review'))
                <a class="nav-link {{ request()->routeIs('admin.contributor-applications.*') ? 'active' : '' }}" href="{{ route('admin.contributor-applications.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 4h14v16H5V4zm3 5h8M8 13h5m-5 4h3"/></svg>Pengajuan Kontributor</a>
            @endif
            @if($adminUser->hasPermission('roles.manage') || $adminUser->hasPermission('users.manage') || $adminUser->hasPermission('audit.view'))
                <a class="nav-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}" href="{{ route('admin.roles.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6l8-3zm-3 9l2 2 4-4"/></svg>Role & Permission</a>
            @endif
            @if($adminUser->hasPermission('audit.view'))
                <a class="nav-link {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}" href="{{ route('admin.audit-logs.index') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 7v5l3 2M21 12a9 9 0 1 1-3-6.7M21 4v5h-5"/></svg>Audit Log</a>
            @endif
        </div>
        @endif
        <div class="nav-user">
            <strong>{{ $user?->name }}</strong><br><span class="muted">{{ $user?->email }}</span>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="btn">Keluar</button>
            </form>
        </div>
    </aside>
    <main class="main">
        <header class="topbar">
            <div>
                <div class="topbar-lead">
                <button type="button" class="btn mobile-toggle" id="sidebarToggle" aria-controls="adminSidebar" aria-expanded="false" aria-label="Buka menu"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
                <h1 class="topbar-title">@yield('heading', $heading ?? 'Dashboard')</h1>
                </div>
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
    var btn=document.getElementById('sidebarToggle'),sb=document.getElementById('adminSidebar'),sc=document.getElementById('adminScrim');
    if(!btn||!sb)return;
    function set(o){sb.classList.toggle('open',o);if(sc)sc.classList.toggle('open',o);btn.setAttribute('aria-expanded',String(o));}
    btn.addEventListener('click',function(){set(!sb.classList.contains('open'));});
    if(sc)sc.addEventListener('click',function(){set(false);});
    document.addEventListener('keydown',function(e){if(e.key==='Escape')set(false);});
  })();
</script>
</body>
</html>

