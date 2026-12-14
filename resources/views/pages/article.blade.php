<x-layouts.public :title="$title" :meta-description="$metaDescription" :categories="$categories" :active-category="$activeCategory">
    <article class="article-page">
        <div class="container container-article">
            <div class="article-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a>
                <span aria-hidden="true">/</span>
                @if($article->category_slug)
                    <a href="{{ route('category.show', $article->category_slug) }}">{{ $article->category_name }}</a>
                @else
                    <span>{{ $article->category_name }}</span>
                @endif
            </div>

            @if($article->isAdvertorial())
                <div class="advertorial-disclosure" role="note" style="margin:0 0 16px;padding:12px 14px;border:1px solid #b45309;background:#fffbeb;border-radius:6px;font:600 13px Arial,sans-serif;color:#7c2d12;">
                    <span>{{ $article->advertorialLabel() }}</span>
                    @if(trim((string) $article->disclosure) !== '')
                        <span style="display:block;margin-top:6px;font-weight:400;">{{ $article->disclosure }}</span>
                    @endif
                </div>
            @endif

            <header class="article-header">
                <p class="eyebrow">{{ $article->category_name }}</p>
                <h1 class="article-title">{{ $article->title }}</h1>
                @if($article->excerpt_text)
                    <p class="article-lead">{{ $article->excerpt_text }}</p>
                @endif

                <div class="article-meta-bar">
                    <div class="article-author-block">
                        <div class="author-avatar" aria-hidden="true">{{ mb_substr($article->author_name, 0, 1) }}</div>
                        <div>
                            <p class="article-author-name">{{ $article->author_name }}</p>
                            <p class="article-author-role">{{ $article->author_role_label }}</p>
                        </div>
                    </div>
                    <div class="article-meta-right">
                        <time class="article-date" datetime="{{ $article->date_iso }}">{{ $article->date_label }}</time>
                        <span class="meta-dot" aria-hidden="true"></span>
                        <span>{{ $article->read_time_label }}</span>
                    </div>
                </div>
            </header>
        </div>

        <div class="container container-article-wide">
            <figure class="article-figure">
                <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="article-image">
                @if($article->featuredImage?->caption)
                    <figcaption class="article-caption">{{ $article->featuredImage->caption }}</figcaption>
                @endif
            </figure>
        </div>

        <div class="container container-article">
            <div class="article-layout">
                <div class="article-body">
                    {!! $article->sanitized_body_html !!}

                    <div class="article-tags">
                        <span class="article-tag-label">Kategori:</span>
                        @if($article->category_slug)
                            <a class="article-tag" href="{{ route('category.show', $article->category_slug) }}">{{ $article->category_name }}</a>
                        @else
                            <span class="article-tag">{{ $article->category_name }}</span>
                        @endif
                    </div>
                </div>

                <aside class="article-aside" aria-label="Info artikel">
                    <div class="sidebar-block">
                        <p class="eyebrow">Tentang Penulis</p>
                        <p class="aside-author">{{ $article->author_name }}</p>
                        <p class="sidebar-text">{{ $article->author_role_label }} di Lantang.com.</p>
                    </div>
                    <div class="sidebar-block">
                        <p class="eyebrow">Bagikan</p>
                        <p class="sidebar-text">Salin tautan artikel ini untuk dibagikan.</p>
                        <button class="btn-secondary" type="button" data-copy-link data-copy-text="{{ url()->current() }}">Salin tautan</button>
                        <p class="form-note" data-copy-note aria-live="polite"></p>
                    </div>
                </aside>
            </div>
        </div>
    </article>

    <section class="section" id="komentar">
        <div class="container container-article">
            <div class="section-head">
                <p class="eyebrow">Diskusi</p>
                <h2 class="section-title">Komentar Pembaca</h2>
            </div>

            @if (session('comment_status'))
                <div class="alert alert-success" role="status">{{ session('comment_status') }}</div>
            @endif

            @auth
                <div class="comment-form-wrap">
                    <p class="comment-form-note">Komentar Anda akan ditinjau redaksi sebelum tampil.</p>
                    <form method="POST" action="{{ route('reader.comments.store', $article->slug) }}" class="comment-form">
                        @csrf
                        <label class="form-label" for="comment-body">Tulis komentar</label>
                        <textarea id="comment-body" name="body" class="form-input comment-textarea" rows="4" maxlength="2000" required placeholder="Bagikan pendapat Anda dengan santun...">{{ old('body') }}</textarea>
                        @error('body')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                        <div class="comment-form-actions">
                            <span class="form-note">Masuk sebagai {{ auth()->user()->name }}</span>
                            <button type="submit" class="btn-primary">Kirim Komentar</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="comment-login-cta">
                    <p>Silakan <a class="inline-link" href="{{ route('reader.login') }}">masuk</a> atau <a class="inline-link" href="{{ route('reader.register') }}">daftar</a> untuk menulis komentar.</p>
                </div>
            @endauth

            <div class="comment-list">
                @forelse(($comments ?? collect()) as $comment)
                    <article class="comment-item">
                        <div class="comment-meta">
                            <span class="comment-author">{{ $comment->user?->name ?? $comment->author_name ?? 'Pembaca' }}</span>
                            <time class="comment-date" datetime="{{ optional($comment->created_at)->toDateString() }}">{{ optional($comment->created_at)->locale('id')->translatedFormat('d F Y, H:i') }}</time>
                        </div>
                        <p class="comment-body">{{ $comment->body }}</p>
                    </article>
                @empty
                    <p class="sidebar-text">Belum ada komentar yang ditampilkan. Jadilah yang pertama berdiskusi.</p>
                @endforelse
            </div>
        </div>
    </section>

    @if($related->count() > 0)
    <section class="section section-soft">
        <div class="container">
            <div class="section-head">
                <p class="eyebrow">Baca Juga</p>
                <div class="section-head-row">
                    <h2 class="section-title">Artikel Terkait</h2>
                    @if($article->category_slug)
                        <a class="section-link" href="{{ route('category.show', $article->category_slug) }}">Lebih banyak di {{ $article->category_name }} <span aria-hidden="true">→</span></a>
                    @endif
                </div>
            </div>
            <div class="news-grid news-grid-3">
                @foreach ($related as $item)
                    <x-news.card :article="$item" />
                @endforeach
            </div>
        </div>
    </section>
    @endif
</x-layouts.public>
