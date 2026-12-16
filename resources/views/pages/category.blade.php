<x-layouts.public :title="$title" :meta-description="$metaDescription" :categories="$categories" :active-category="$activeCategory">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Rubrik</p>
            <h1 class="page-title">{{ $category->name }}</h1>
            <p class="page-lead">{{ $category->description ?: 'Kumpulan berita dan artikel terbaru dalam rubrik ini.' }}</p>
            <div class="page-hero-meta">
                <span>{{ $articles->total() }} artikel</span>
            </div>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="home-grid">
                <div class="home-main">
                    @if ($articles->count() > 0)
                        <div class="story-list">
                            @foreach ($articles as $article)
                                <article class="story-list-item">
                                    <a class="story-list-media" href="{{ route('article.show', $article->slug) }}">
                                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" loading="lazy">
                                    </a>
                                    <div class="story-list-body">
                                        <div class="news-meta">
                                            <span class="news-kicker">{{ $article->category_name }}</span>
                                            <span class="meta-dot" aria-hidden="true"></span>
                                            <time class="news-date" datetime="{{ $article->date_iso }}">{{ $article->date_label }}</time>
                                        </div>
                                        <h2 class="story-list-title"><a class="news-link" href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h2>
                                        <p class="news-card-excerpt">{{ $article->excerpt_text }}</p>
                                        <div class="news-byline">
                                            <span class="news-author">Oleh {{ $article->author_name }}</span>
                                            <span class="meta-dot" aria-hidden="true"></span>
                                            <span class="news-read">{{ $article->read_time_label }}</span>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>

                        <div class="pagination-wrap">
                            {{ $articles->links('vendor.pagination.lantang') }}
                        </div>
                    @else
                        <div class="empty-state">
                            <p class="eyebrow">Belum ada artikel</p>
                            <h2 class="section-title section-title-sm">Rubrik ini belum memiliki artikel terbit.</h2>
                            <p class="section-lead">Silakan kembali ke beranda atau pilih rubrik lain.</p>
                            <a class="btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
                        </div>
                    @endif
                </div>

                <aside class="home-sidebar" aria-label="Sidebar rubrik">
                    <div class="sidebar-block">
                        <p class="eyebrow">Terpopuler</p>
                        <h2 class="section-title section-title-sm">Paling Banyak Dibaca</h2>
                        @if($popular->count() > 0)
                            <ol class="popular-list">
                                @foreach ($popular as $index => $article)
                                    <li class="popular-item">
                                        <span class="popular-rank">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                                        <div class="popular-body">
                                            @if($article->category_slug)
                                                <a class="popular-kicker" href="{{ route('category.show', $article->category_slug) }}">{{ $article->category_name }}</a>
                                            @endif
                                            <h3 class="popular-title"><a class="news-link" href="{{ route('article.show', $article->slug) }}">{{ $article->title }}</a></h3>
                                        </div>
                                    </li>
                                @endforeach
                            </ol>
                        @else
                            <p class="sidebar-text">Belum ada data populer.</p>
                        @endif
                    </div>
                </aside>
            </div>
        </div>
    </section>
</x-layouts.public>
