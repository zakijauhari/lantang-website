@props(['category', 'article'])
@php
    $catSlug = is_array($category) ? $category['slug'] : $category->slug;
    $catName = is_array($category) ? $category['name'] : $category->name;
    $slug = is_array($article) ? $article['slug'] : $article->slug;
    $image = is_array($article) ? ($article['image'] ?? '') : $article->image_url;
    $title = is_array($article) ? $article['title'] : $article->title;
    $excerpt = is_array($article) ? ($article['excerpt'] ?? '') : $article->excerpt_text;
    $dateIso = is_array($article) ? $article['date'] : $article->date_iso;
    $dateLabel = is_array($article) ? $article['date_label'] : $article->date_label;
@endphp

<section class="category-highlight">
    <div class="category-highlight-head">
        <div>
            <p class="eyebrow">Rubrik</p>
            <h2 class="section-title section-title-sm">{{ $catName }}</h2>
        </div>
        <a class="section-link" href="{{ route('category.show', $catSlug) }}">Lihat rubrik <span aria-hidden="true">→</span></a>
    </div>
    <a class="category-highlight-media" href="{{ route('article.show', $slug) }}">
        <img src="{{ $image }}" alt="{{ $title }}" loading="lazy">
    </a>
    <div class="category-highlight-body">
        <p class="news-date"><time datetime="{{ $dateIso }}">{{ $dateLabel }}</time></p>
        <h3 class="category-highlight-title">
            <a class="news-link" href="{{ route('article.show', $slug) }}">{{ $title }}</a>
        </h3>
        <p class="category-highlight-excerpt">{{ $excerpt }}</p>
    </div>
</section>
