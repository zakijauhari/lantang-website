{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
@foreach($static as $item)
  <url>
    <loc>{{ $item['loc'] }}</loc>
    @if(!empty($item['lastmod']))<lastmod>{{ $item['lastmod'] }}</lastmod>@endif
  </url>
@endforeach
@foreach($categories as $category)
  <url>
    <loc>{{ route('category.show', $category->slug) }}</loc>
    @if($category->updated_at)<lastmod>{{ $category->updated_at->toAtomString() }}</lastmod>@endif
  </url>
@endforeach
@foreach($articles as $article)
  <url>
    <loc>{{ route('article.show', $article->slug) }}</loc>
    @if($article->updated_at)<lastmod>{{ $article->updated_at->toAtomString() }}</lastmod>@endif
  </url>
@endforeach
</urlset>
