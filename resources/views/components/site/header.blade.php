@props(['categories' => [], 'activeCategory' => null])

<header class="site-header">
    <div class="topbar">
        <div class="container topbar-inner">
            <div class="topbar-left">
                <span class="topbar-date">{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                <span class="topbar-sep" aria-hidden="true">â€¢</span>
                <span class="topbar-tagline">{{ config('site.tagline') }}</span>
            </div>
            <div class="topbar-right">
                <a class="topbar-link" href="{{ route('about') }}">Tentang</a>
                <a class="topbar-link" href="{{ route('contact') }}">Kontak</a>
            </div>
        </div>
    </div>

    <div class="masthead">
        <div class="container masthead-inner">
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="main-nav" data-nav-toggle>
                <span class="nav-toggle-bar"></span>
                <span class="nav-toggle-bar"></span>
                <span class="sr-only">Buka menu</span>
            </button>

            <a class="brand" href="{{ route('home') }}" aria-label="{{ config('site.name') }} beranda">
                <span class="brand-mark">LANTANG<span class="brand-dot">.</span><span class="brand-com">COM</span></span>
                <span class="brand-tagline">{{ config('site.tagline') }}</span>
            </a>

            <div class="masthead-actions">
                <a class="search-trigger" href="{{ route('search') }}" aria-label="Buka halaman pencarian">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true" focusable="false">
                        <circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.6"/>
                        <path d="M16.2 16.2L21 21" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    <span class="search-trigger-text">Cari</span>
                </a>

                <div class="header-auth">
                    @auth
                        <div class="header-user" data-user-menu>
                            <button type="button" class="header-user-btn" data-user-menu-toggle aria-expanded="false" aria-haspopup="true">
                                <span>{{ \Illuminate\Support\Str::limit(auth()->user()->name, 18, '') }}</span>
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="1.6"/></svg>
                            </button>
                            <div class="header-user-menu" data-user-menu-panel>
                                <a href="{{ route('reader.account') }}">Profil</a>
                                <a href="{{ route('reader.bookmarks') }}">Bookmark</a>
                                <a href="{{ route('reader.reading-history') }}">Riwayat Bacaan</a>
                                <a href="{{ route('reader.comments') }}">Komentar</a>
                                @if(auth()->user()->isAdmin())
                                    <a href="{{ route('admin.dashboard') }}">Dasbor Redaksi</a>
                                @endif
                                <form method="POST" action="{{ route('reader.logout') }}">
                                    @csrf
                                    <button type="submit">Keluar</button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a class="header-auth-link header-auth-link-primary" href="{{ route('reader.login') }}">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>

    <nav class="main-nav" id="main-nav" aria-label="Navigasi utama">
        <div class="container">
            <ul class="nav-list">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'is-active' : '' }}" href="{{ route('home') }}">Beranda</a>
                </li>
                @foreach ($categories as $category)
                    @php $catSlug = is_array($category) ? $category['slug'] : $category->slug; $catName = is_array($category) ? $category['name'] : $category->name; @endphp
                    <li class="nav-item">
                        <a class="nav-link {{ $activeCategory === $catSlug ? 'is-active' : '' }}" href="{{ route('category.show', $catSlug) }}">{{ $catName }}</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </nav>
</header>
