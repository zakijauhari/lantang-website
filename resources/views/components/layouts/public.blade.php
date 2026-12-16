@props([
    'title' => config('site.name') . ' - ' . config('site.tagline'),
    'metaDescription' => config('site.description'),
    'categories' => [],
    'activeCategory' => null,
])

<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#f3f6fb">
    <script>
        (function () {
            try {
                var t = localStorage.getItem('lantang-theme');
                if (!t) t = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
                document.documentElement.setAttribute('data-theme', t);
                if (t === 'dark') document.querySelector('meta[name="theme-color"]').setAttribute('content', '#0a1326');
            } catch (e) {}
        })();
    </script>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
        <link rel="stylesheet" href="{{ asset('css/fallback.css') }}">
        <script src="{{ asset('js/fallback.js') }}" defer></script>
    @endif
</head>
<body class="site-body">
    <a class="skip-link" href="#konten-utama">Langsung ke konten</a>

    <x-site.header :categories="$categories" :active-category="$activeCategory" />

    <main id="konten-utama" class="site-main">
        {{ $slot }}
    </main>

    <x-site.footer :categories="$categories" />

    <dialog class="search-dialog" data-search-dialog aria-label="Pencarian berita">
        <form class="search-dialog-form" action="{{ route('search') }}" method="get" role="search">
            <svg width="22" height="22" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="11" cy="11" r="6.5" stroke="currentColor" stroke-width="1.8"/><path d="M16.2 16.2L21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            <input class="search-dialog-input" type="search" name="q" placeholder="Cari berita, topik, atau kata kunci" maxlength="120" autocomplete="off" aria-label="Kata kunci">
            <button type="button" class="search-kbd" data-search-close aria-label="Tutup pencarian">Esc</button>
        </form>
        @if (count($categories) > 0)
            <div class="search-dialog-body">
                <p class="search-dialog-title">Jelajahi rubrik</p>
                <div class="chip-row">
                    @foreach ($categories as $category)
                        @php $catSlug = is_array($category) ? $category['slug'] : $category->slug; $catName = is_array($category) ? $category['name'] : $category->name; @endphp
                        <a class="chip" href="{{ route('category.show', $catSlug) }}">{{ $catName }}</a>
                    @endforeach
                </div>
            </div>
        @endif
    </dialog>

    <button type="button" class="to-top" data-to-top aria-label="Kembali ke atas">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M6 14l6-6 6 6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>
</body>
</html>
