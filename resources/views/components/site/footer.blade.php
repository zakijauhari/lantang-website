@props(['categories' => []])

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <div class="footer-brand">
                <div class="footer-wordmark">LANTANG<span class="brand-dot">.</span><span class="brand-com">COM</span></div>
                <p class="footer-tagline">{{ config('site.tagline') }}</p>
                <p class="footer-about">Portal berita digital yang mengutamakan kejelasan fakta, konteks yang utuh, dan keberanian bertanya demi kepentingan publik.</p>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Rubrik</h2>
                <ul class="footer-list">
                    @foreach ($categories as $category)
                        @php $catSlug = is_array($category) ? $category['slug'] : $category->slug; $catName = is_array($category) ? $category['name'] : $category->name; @endphp
                        <li><a class="footer-link" href="{{ route('category.show', $catSlug) }}">{{ $catName }}</a></li>
                    @endforeach
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Perusahaan</h2>
                <ul class="footer-list">
                    <li><a class="footer-link" href="{{ route('about') }}">Tentang Kami</a></li>
                    <li><a class="footer-link" href="{{ route('contact') }}">Kontak</a></li>
                    <li><a class="footer-link" href="{{ route('search') }}">Pencarian</a></li>
                </ul>
            </div>

            <div class="footer-col">
                <h2 class="footer-title">Redaksi</h2>
                <ul class="footer-list footer-list-plain">
                    <li><span class="footer-muted">Email:</span> {{ config('site.contact_email') }}</li>
                    <li><span class="footer-muted">Kontak:</span> +62 811 0000 000</li>
                    <li><span class="footer-muted">Alamat:</span> Jakarta, Indonesia</li>
                </ul>
                <p class="footer-note">Untuk informasi lebih lanjut, silakan hubungi redaksi.</p>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="footer-copy">&copy; {{ date('Y') }} {{ config('site.name') }}. {{ config('site.tagline') }}.</p>
            <p class="footer-copy footer-copy-muted">Portal berita digital Indonesia.</p>
        </div>
    </div>
</footer>
