@props(['article', 'compact' => false])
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

<article class="news-card {{ $compact ? 'news-card-compact' : '' }}">
    <a class="news-card-media" href="{{ route('article.show', $slug) }}" tabindex="-1" aria-hidden="true">
        <img src="{{ $image }}" alt="" loading="lazy" class="news-card-img">
    </a>
    <div class="news-card-body">
        <div class="news-meta">
            @if($categorySlug)
                <a class="news-kicker" href="{{ route('category.show', $categorySlug) }}">{{ $categoryName }}</a>
            @else
                <span class="news-kicker">{{ $categoryName }}</span>
            @endif
            <span class="meta-dot" aria-hidden="true"></span>
            <time class="news-date" datetime="{{ $dateIso }}">{{ $dateLabel }}</time>
        </div>
        <h3 class="news-card-title">
            <a class="news-link" href="{{ route('article.show', $slug) }}">{{ $title }}</a>
        </h3>
        @if (!$compact)
            <p class="news-card-excerpt">{{ $excerpt }}</p>
        @endif
        <div class="news-byline">
            <span class="news-author">Oleh {{ $author }}</span>
            <span class="meta-dot" aria-hidden="true"></span>
            <span class="news-read">{{ $readTime }}</span>
        </div>
    </div>
</article>
