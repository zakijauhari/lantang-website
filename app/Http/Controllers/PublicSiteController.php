<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Models\ContactMessage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class PublicSiteController extends Controller
{
    public function home(): View
    {
        $categories = $this->safe(fn () => Category::query()->active()->orderBy('sort_order')->orderBy('name')->get(), collect());
        $featured = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category', 'author', 'featuredImage'])
            ->orderByDesc('is_featured')
            ->orderByDesc('published_at')
            ->first());

        $latest = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category', 'author', 'featuredImage'])
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->orderByDesc('published_at')
            ->limit(6)
            ->get(), collect());

        $popular = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category'])
            ->orderByDesc('view_count')
            ->orderByDesc('published_at')
            ->limit(5)
            ->get(), collect());

        $editorPicks = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category', 'author'])
            ->where('is_featured', true)
            ->when($featured, fn ($q) => $q->where('id', '!=', $featured->id))
            ->orderByDesc('published_at')
            ->limit(3)
            ->get(), collect());

        $categoryHighlights = $this->safe(function () use ($categories) {
            return $categories->take(4)->map(function (Category $category) {
                $article = Article::query()
                    ->publicVisible()
                    ->with(['category', 'featuredImage'])
                    ->where('category_id', $category->id)
                    ->orderByDesc('published_at')
                    ->first();
                return $article ? ['category' => $category, 'article' => $article] : null;
            })->filter()->values();
        }, collect());

        return view('pages.home', [
            'title' => config('site.name') . ' - ' . config('site.tagline'),
            'metaDescription' => config('site.description'),
            'categories' => $categories,
            'featured' => $featured,
            'latest' => $latest,
            'popular' => $popular,
            'editorPicks' => $editorPicks,
            'categoryHighlights' => $categoryHighlights,
            'activeCategory' => null,
        ]);
    }

    public function category(string $slug): View
    {
        $categories = $this->safe(fn () => Category::query()->active()->orderBy('sort_order')->orderBy('name')->get(), collect());
        $category = $this->safe(fn () => Category::query()->active()->where('slug', $slug)->first());
        abort_unless($category, 404);

        $articles = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category', 'author', 'featuredImage'])
            ->where('category_id', $category->id)
            ->orderByDesc('published_at')
            ->paginate(6)
            ->withQueryString(), $this->emptyPaginator());

        $popular = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category'])
            ->orderByDesc('view_count')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get(), collect());

        return view('pages.category', [
            'title' => $category->name . ' - ' . config('site.name'),
            'metaDescription' => $category->description ?: ($category->name . ' - ' . config('site.name')),
            'categories' => $categories,
            'category' => $category,
            'articles' => $articles,
            'popular' => $popular,
            'activeCategory' => $category->slug,
        ]);
    }

    public function article(string $slug): View
    {
        $categories = $this->safe(fn () => Category::query()->active()->orderBy('sort_order')->orderBy('name')->get(), collect());
        $article = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category', 'author', 'featuredImage', 'tags'])
            ->where('slug', $slug)
            ->first());
        abort_unless($article, 404);

        $related = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category', 'author', 'featuredImage'])
            ->where('id', '!=', $article->id)
            ->where('category_id', $article->category_id)
            ->orderByDesc('published_at')
            ->limit(3)
            ->get(), collect());

        $popular = $this->safe(fn () => Article::query()
            ->publicVisible()
            ->with(['category'])
            ->where('id', '!=', $article->id)
            ->orderByDesc('view_count')
            ->orderByDesc('published_at')
            ->limit(4)
            ->get(), collect());

        $comments = $this->safe(fn () => $article->comments()
            ->with('user:id,name')
            ->where('status', 'approved')
            ->whereNull('parent_id')
            ->orderByDesc('created_at')
            ->limit(100)
            ->get(), collect());

        return view('pages.article', [
            'title' => $article->title . ' - ' . config('site.name'),
            'metaDescription' => $article->excerpt ?: Str::limit(strip_tags((string) $article->body), 160),
            'categories' => $categories,
            'article' => $article,
            'related' => $related,
            'popular' => $popular,
            'comments' => $comments,
            'activeCategory' => $article->category?->slug,
        ]);
    }

    public function search(Request $request): View
    {
        $categories = $this->safe(fn () => Category::query()->active()->orderBy('sort_order')->orderBy('name')->get(), collect());
        $query = trim((string) $request->query('q', ''));
        $query = Str::limit($query, 120, '');

        $results = collect();
        if ($query !== '') {
            $key = 'search:'.sha1($request->ip().'|'.$query);
            if (RateLimiter::tooManyAttempts($key, 30)) {
                // Soft throttle: just return empty results; page still renders.
                $results = collect();
            } else {
                RateLimiter::hit($key, 60);
                $results = $this->safe(function () use ($query) {
                    $safe = $this->escapeLike($query);
                    return Article::query()
                        ->publicVisible()
                        ->with(['category', 'author', 'featuredImage'])
                        ->where(function ($q) use ($safe) {
                            $q->where('title', 'like', "%{$safe}%")
                              ->orWhere('excerpt', 'like', "%{$safe}%")
                              ->orWhere('body', 'like', "%{$safe}%");
                        })
                        ->orderByDesc('published_at')
                        ->limit(30)
                        ->get();
                }, collect());
            }
        }

        $popular = $this->safe(fn () => Article::query()
            ->publicVisible()->with(['category'])->orderByDesc('view_count')->orderByDesc('published_at')->limit(4)->get(), collect());

        return view('pages.search', [
            'title' => 'Pencarian - ' . config('site.name'),
            'metaDescription' => 'Cari berita dan artikel di ' . config('site.name') . '.',
            'categories' => $categories,
            'query' => $query,
            'results' => $results,
            'popular' => $popular,
            'activeCategory' => null,
        ]);
    }

    public function about(): View
    {
        $categories = $this->safe(fn () => Category::query()->active()->orderBy('sort_order')->orderBy('name')->get(), collect());
        return view('pages.about', [
            'title' => 'Tentang - ' . config('site.name'),
            'metaDescription' => 'Tentang ' . config('site.name') . ': portal berita digital dengan tagline ' . config('site.tagline') . '.',
            'categories' => $categories,
            'activeCategory' => null,
        ]);
    }

    public function contact(): View
    {
        $categories = $this->safe(fn () => Category::query()->active()->orderBy('sort_order')->orderBy('name')->get(), collect());
        return view('pages.contact', [
            'title' => 'Kontak - ' . config('site.name'),
            'metaDescription' => 'Hubungi redaksi ' . config('site.name') . '.',
            'categories' => $categories,
            'activeCategory' => null,
        ]);
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'subject' => ['required', 'string', 'max:200'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        $key = 'contact:'.sha1((string) $request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            return back()->withInput()->withErrors(['message' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.']);
        }
        RateLimiter::hit($key, 300);

        try {
            ContactMessage::query()->create([
                'type' => 'contact',
                'name' => $validated['name'],
                'email' => $validated['email'],
                'subject' => $validated['subject'],
                'message' => $validated['message'],
                'status' => 'new',
                'ip_hash' => hash('sha256', (string) $request->ip()),
            ]);
            return back()->with('contact_success', 'Pesan Anda berhasil dikirim. Terima kasih.');
        } catch (\Throwable $e) {
            Log::warning('Contact form save failed: '.$e->getMessage());
            return back()->withInput()->withErrors(['message' => 'Pesan belum dapat disimpan saat ini. Silakan coba lagi nanti.']);
        }
    }

    private function safe(callable $callback, mixed $default = null): mixed
    {
        try {
            return $callback();
        } catch (\Throwable $e) {
            Log::warning('PublicSite DB query failed: '.$e->getMessage());
            return $default;
        }
    }

    private function emptyPaginator()
    {
        return new \Illuminate\Pagination\LengthAwarePaginator([], 0, 6);
    }

    private function escapeLike(string $value): string
    {
        return str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $value);
    }
}

