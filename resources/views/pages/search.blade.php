<x-layouts.public :title="$title" :meta-description="$metaDescription" :categories="$categories" :active-category="$activeCategory">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Pencarian</p>
            <h1 class="page-title">Cari Berita</h1>
            <p class="page-lead">Temukan artikel berdasarkan judul, topik, atau kata kunci.</p>

            <form class="search-form" action="{{ route('search') }}" method="get" role="search">
                <label class="field-label" for="q">Kata kunci</label>
                <div class="search-row">
                    <input class="field-input field-input-lg" id="q" type="search" name="q" value="{{ $query }}" placeholder="Contoh: ekonomi, budaya, lingkungan..." maxlength="120" autofocus>
                    <button class="btn-primary" type="submit">Cari</button>
                </div>
            </form>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="home-grid">
                <div class="home-main">
                    @if ($query === '')
                        <div class="empty-state">
                            <p class="eyebrow">Mulai mencari</p>
                            <h2 class="section-title section-title-sm">Masukkan kata kunci untuk melihat hasil.</h2>
                            <p class="section-lead">Coba cari topik yang ingin Anda ikuti.</p>
                        </div>
                    @elseif ($results->count() === 0)
                        <div class="empty-state">
                            <p class="eyebrow">Tidak ditemukan</p>
                            <h2 class="section-title section-title-sm">Tidak ada hasil untuk "{{ $query }}".</h2>
                            <p class="section-lead">Coba kata kunci lain, atau jelajahi rubrik yang tersedia.</p>
                            <div class="empty-actions">
                                <a class="btn-primary" href="{{ route('home') }}">Ke beranda</a>
                                <a class="btn-secondary" href="{{ route('search') }}">Bersihkan pencarian</a>
                            </div>
                        </div>
                    @else
                        <div class="section-head">
                            <p class="eyebrow">Hasil Pencarian</p>
                            <h2 class="section-title section-title-sm">{{ $results->count() }} hasil untuk "{{ $query }}"</h2>
                        </div>
                        <div class="story-list">
                            @foreach ($results as $article)
                                <article class="story-list-item">
                                    <a class="story-list-media" href="{{ route('article.show', $article->slug) }}">
                                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                                    </a>
                                    <div class="story-list-body">
                                        <div class="news-meta">
                                            @if($article->category_slug)
                                                <a class="news-kicker" href="{{ route('category.show', $article->category_slug) }}">{{ $article->category_name }}</a>
                                            @else
                                                <span class="news-kicker">{{ $article->category_name }}</span>
                                            @endif
                                            <span class="meta-dot" aria-hidden="true"></span>
                                            <time class="news-date" datetime="{{ $article->date_iso }}">{{ $article->date_label }}</time>
                                        </div>
                                        <h2 class="story-list-title"><a class="news-link" href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h2>
                                        <p class="news-card-excerpt">{{ $article->excerpt_text }}</p>
                                        <div class="news-byline">
                                            <span class="news-author">Oleh {{ $article->author_name }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    @endif
                </div>

                <aside class="home-sidebar" aria-label="Rubrik">
                    <div class="sidebar-block">
                        <p class="eyebrow">Rubrik</p>
                        <h2 class="section-title section-title-sm">Jelajahi Kategori</h2>
                        <ul class="category-links">
                            @foreach ($categories as $category)
                                <li><a class="category-link-row" href="{{ route('category.show', $category->slug) }}"><span>{{ $category->name }}</span><span aria-hidden="true">→</span></a></li>
                            @endforeach
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
