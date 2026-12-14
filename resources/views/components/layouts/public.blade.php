@props([
    'title' => config('site.name') . ' - ' . config('site.tagline'),
    'metaDescription' => config('site.description'),
    'categories' => [],
    'activeCategory' => null,
])

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }}</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="#141414">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,400;0,9..40,500;0,9..40,600;0,9..40,700&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;0,8..60,700;1,8..60,400&display=swap" rel="stylesheet">
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/fallback.css') }}">
        <script src="{{ asset('js/fallback.js') }}" defer></script>
    @endif
</head>
<body class="site-body">
    <a class="skip-link" href="#konten-utama">Langsung ke konten</a>
</div>

    <x-site.header :categories="$categories" :active-category="$activeCategory" />

    <main id="konten-utama" class="site-main">
        {{ $slot }}
    </main>

    <x-site.footer :categories="$categories" />
</body>
</html>