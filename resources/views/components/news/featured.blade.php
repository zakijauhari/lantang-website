@props(['article'])
@php
    $slug = is_array($article) ? $article['slug'] : $article->slug;
    $image = is_array($article) ? ($article['image'] ?? '') : $article->image_url;
    $title = is_array($article) ? $article['title'] : $article->title;
    $excerpt = is_array($article) ? ($article['excerpt'] ?? '') : $article->excerpt_text;
    $categorySlug = is_array($article) ? $article['category'] : $article->category_slug;
    $categoryName = is_array($article) ? $article['category_name'] : $article->category_name;
    $dateIso = is_array($article) ? $article['date'] : $article->date_iso;
    $dateLabel = is_array($article) ? $article['date_label'] : $article->date_label;
    $author = is_array($article) ? $article['author'] : $article->author_name;
    $readTime = is_array($article) ? $article['read_time'] : $article->read_time_label;
@endphp

<article class="featured-news">
    <div class="featured-media">
        <img src="{{ $image }}" alt="" class="featured-img" fetchpriority="high">
    </div>
    <div class="featured-overlay"></div>
    <div class="featured-body">
        <span class="featured-flag">Laporan utama</span>
        <h2 class="featured-title">
            <a class="news-link" href="{{ route('article.show', $slug) }}">{{ $title }}</a>
        </h2>
        <p class="featured-excerpt">{{ $excerpt }}</p>
        <div class="news-meta">
            @if($categorySlug)
                <a class="news-kicker" href="{{ route('category.show', $categorySlug) }}">{{ $categoryName }}</a>
            @else
                <span class="news-kicker">{{ $categoryName }}</span>
            @endif
            <time class="news-date" datetime="{{ $dateIso }}">{{ $dateLabel }}</time>
        </div>
        <div class="featured-footer">
            <div class="news-byline news-byline-light">
                <span class="news-author">Oleh {{ $author }}</span>
                <span class="meta-dot" aria-hidden="true"></span>
                <span class="news-read">{{ $readTime }}</span>
            </div>
            <a class="btn-read" href="{{ route('article.show', $slug) }}">Baca selengkapnya</a>
        </div>
    </div>
</article>
