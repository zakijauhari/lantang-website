<x-layouts.public :title="$title" :meta-description="$metaDescription" :categories="$categories" :active-category="$activeCategory">
    <section class="hero-section">
        <div class="container">
            <div class="section-head section-head-row">
                <div>
                    <p class="eyebrow">Laporan Utama</p>
                    <h1 class="section-title visually-accented">Kabar yang jernih, suara yang lantang.</h1>
                </div>
                <p class="section-lead">Kuratasi berita dan konteks dari redaksi Lantang.com.</p>
            </div>

            @if($featured)
                <x-news.featured :article="$featured" />
            @else
                <div class="empty-state">
                    <p class="eyebrow">Belum ada berita</p>
                    <h2 class="section-title section-title-sm">Berita utama akan tampil di sini.</h2>
                    <p class="section-lead">Saat artikel dipublikasikan, laporan utama akan muncul otomatis di beranda.</p>
                </div>
            @endif
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="home-grid">
                <div class="home-main">
                    <div class="section-head">
                        <p class="eyebrow">Terbaru</p>
                        <div class="section-head-row">
                            <h2 class="section-title">Berita Terbaru</h2>
                            <a class="section-link" href="{{ route('search') }}">Jelajahi semua <span aria-hidden="true">→</span></a>
                        </div>
                    </div>

                    @if($latest->count() > 0)
                        <div class="news-grid">
                            @foreach ($latest as $article)
                                <x-news.card :article="$article" />
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <p class="eyebrow">Belum ada artikel</p>
                            <h3 class="section-title section-title-sm">Belum ada berita terbaru untuk ditampilkan.</h3>
                            <p class="section-lead">Artikel yang sudah dipublikasikan akan muncul di bagian ini.</p>
                        </div>
                    @endif
                </div>

                <aside class="home-sidebar" aria-label="Sisi editorial">
                    <div class="sidebar-block">
                        <div class="section-head">
                            <p class="eyebrow">Terpopuler</p>
                            <h2 class="section-title section-title-sm">Paling Banyak Dibaca</h2>
                        </div>
                        @if($popular->count() > 0)
                            <ol class="popular-list">
                                @foreach ($popular as $index => $article)
                                    @php $catSlug = $article->category_slug; @endphp
                                    <li class="popular-item">
                                        <span class="popular-rank">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="popular-body">
                                            @if($catSlug)
                                                <a class="popular-kicker" href="{{ route('category.show', $catSlug) }}">{{ $article->category_name }}</a>
                                            @else
                                                <span class="popular-kicker">{{ $article->category_name }}</span>
                                            @endif
                                            <h3 class="popular-title"><a class="news-link" href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h3>
                                            <p class="popular-meta">{{ $article->date_label }}</p>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="sidebar-text">Belum ada data populer.</p>
                        @endif
                    </div>

                    <div class="sidebar-block sidebar-block-accent">
                        <p class="eyebrow">Catatan Redaksi</p>
                        <h2 class="section-title section-title-sm">Jernih bukan berarti ragu.</h2>
                        <p class="sidebar-text">Lantang.com hadir untuk menyampaikan fakta dengan konteks yang utuh, bahasa yang bisa dipahami, dan keberanian untuk tetap bertanya.</p>
                        <a class="text-link" href="{{ route('about') }}">Baca tentang redaksi <span aria-hidden="true">→</span></a>
                    </div>

                    <div class="sidebar-block">
                        <p class="eyebrow">Pilihan Redaksi</p>
                        <h2 class="section-title section-title-sm">Artikel Pilihan</h2>
                        @if($editorPicks->count() > 0)
                            <div class="pick-list">
                                @foreach ($editorPicks as $article)
                                    <article class="pick-item">
                                        <p class="news-meta">
                                            <span class="news-kicker">{{ $article->category_name }}</span>
                                        </p>
                                        <h3 class="pick-title"><a class="news-link" href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h3>
                                        <p class="pick-meta">Oleh {{ $article->author_name }}</p>
                                    </article>
                                @endforeach
                            </div>
                        @else
                            <p class="sidebar-text">Belum ada artikel pilihan.</p>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>

    @if($categoryHighlights->count() > 0)
    <section class="section section-soft">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Rubrik</p>
                <div class="section-head-row">
                    <h2 class="section-title">Jelajahi Kategori</h2>
                    <p class="section-lead">Dari nasional hingga lingkungan, ikuti isu yang paling dekat dengan Anda.</p>
                </div>
            </div>

            <div class="category-grid">
                @foreach ($categoryHighlights as $item)
                    <x-news.category-section :category="$item['category']" :article="$item['article']" />
                @endforeach
            </div>
        </div>
    </section>
    @endif

    <section class="section">
        <div class="container">
            <div class="newsletter-panel">
                <div>
                    <p class="eyebrow">Surat Redaksi</p>
                    <h2 class="section-title">Dapatkan ringkasan kabar pilihan.</h2>
                    <p class="section-lead">Fitur langganan akan aktif ketika integrasi newsletter siap.</p>
                </div>
                <form class="newsletter-form" action="#" method="get" onsubmit="return false;" aria-label="Form langganan (belum aktif)">
                    <label class="field-label" for="newsletter-email">Alamat email</label>
                    <div class="newsletter-row">
                        <input class="field-input" id="newsletter-email" type="email" name="email" placeholder="nama@email.com" autocomplete="email">
                        <button class="btn-primary" type="button" data-demo-submit="Langganan belum aktif. Fitur ini akan tersedia setelah integrasi newsletter.">Langganan</button>
                    </div>
                    <p class="form-note" data-demo-note aria-live="polite">Fitur langganan belum aktif.</p>
                </form>
            </div>
        </div>
    </section>
</x-layouts.public>
