<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\EditorialWorkflowService;
use App\Models\Article;
use App\Models\Category;
use App\Models\Media;
use App\Models\Tag;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ArticleController extends Controller
{
    private const STATUSES = EditorialWorkflowService::STATUSES;

    /** Content types supported by the existing articles.type column/schema. */
    private const TYPES = ['news', 'opinion', 'contributor', 'advertorial', 'sastra'];

    public function index(Request $request): View
    {
        $this->authorizeEditorial();

        $query = Article::query()->with(['category', 'author'])->withTrashed(false);

        if ($request->filled('q')) {
            $q = trim((string) $request->query('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', '%'.$q.'%')
                    ->orWhere('slug', 'like', '%'.$q.'%');
            });
        }
        if ($request->filled('status')) {
            $status = (string) $request->query('status');
            if (in_array($status, self::STATUSES, true)) {
                $query->where('status', $status);
            }
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->query('category_id'));
        }

        // Users with only own-article visibility (e.g. contributor/legacy penulis) must not see others' articles.
        $user = $request->user();
        if ($user && !$user->hasPermission('article.view')) {
            $query->where('author_id', $user->id);
        }

        $articles = $query->latest('updated_at')->paginate(15)->withQueryString();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.articles.index', [
            'title' => 'Artikel — Admin LANTANG.COM',
            'articles' => $articles,
            'categories' => $categories,
            'filters' => [
                'q' => $request->query('q', ''),
                'status' => $request->query('status', ''),
                'category_id' => $request->query('category_id', ''),
            ],
            'statuses' => self::STATUSES,
        ]);
    }

    public function create(Request $request): View
    {
        $this->authorizeEditorial();
        if (!$request->user()?->can('article.create')) {
            abort(403);
        }

        return view('admin.articles.form', [
            'title' => 'Tulis Artikel — Admin LANTANG.COM',
            'article' => new Article(['status' => 'draft', 'type' => 'news', 'robots' => 'index,follow', 'language' => 'id', 'allow_comments' => false]),
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'media' => Media::query()->latest('id')->limit(50)->get(),
            'statuses' => $this->allowedStatuses($request),
            'mode' => 'create',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->authorizeEditorial();
        if (!$request->user()?->can('article.create')) {
            abort(403);
        }
        $data = $this->validated($request);
        $user = $request->user();

        $data['uuid'] = (string) Str::uuid();
        $data['author_id'] = $user->id;
        $data['created_by'] = $user->id;
        $data['updated_by'] = $user->id;
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['title']));
        $data['body'] = \App\Support\HtmlSanitizer::sanitize($data['body']);
        $data['reading_time'] = $this->estimateReadingTime($data['body']);
        $data = $this->normalizeStatus($data, $user, null);
        EditorialWorkflowService::guard(null, $data['status'], $user);

        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $article = Article::query()->create($data);
        $article->tags()->sync($tagIds);
        EditorialWorkflowService::logTransition($article, EditorialWorkflowService::STATUS_DRAFT, $data['status'], $user, $request);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Artikel berhasil dibuat.');
    }

    public function edit(Request $request, Article $article): View
    {
        $this->authorizeArticle($request, $article);

        $article->load(['tags', 'category', 'featuredImage']);

        return view('admin.articles.form', [
            'title' => 'Edit Artikel — Admin LANTANG.COM',
            'article' => $article,
            'categories' => Category::query()->orderBy('name')->get(),
            'tags' => Tag::query()->orderBy('name')->get(),
            'media' => Media::query()->latest('id')->limit(50)->get(),
            'statuses' => $this->allowedStatuses($request, $article),
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeArticle($request, $article);
        $data = $this->validated($request, $article);
        $user = $request->user();

        $fromStatus = (string) $article->status;
        $data['updated_by'] = $user->id;
        $data['slug'] = $this->uniqueSlug($data['slug'] ?: Str::slug($data['title']), $article->id);
        $data['body'] = \App\Support\HtmlSanitizer::sanitize($data['body']);
        $data['reading_time'] = $this->estimateReadingTime($data['body']);
        $data = $this->normalizeStatus($data, $user, $article);
        EditorialWorkflowService::guard($article, $data['status'], $user);

        $tagIds = $data['tag_ids'] ?? [];
        unset($data['tag_ids']);

        $article->update($data);
        $article->tags()->sync($tagIds);
        EditorialWorkflowService::logTransition($article, $fromStatus, $data['status'], $user, $request);

        return redirect()->route('admin.articles.edit', $article)->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeArticle($request, $article);
        $user = $request->user();
        if (!$user || !$user->can('article.delete', $article)) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus artikel ini.');
        }

        $article->delete(); // soft delete (schema supports)
        return redirect()->route('admin.articles.index')->with('status', 'Artikel dipindahkan ke sampah (soft delete).');
    }

    private function validated(Request $request, ?Article $article = null): array
    {
        $articleId = $article?->id;

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:280', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'excerpt' => ['nullable', 'string', 'max:5000'],
            'body' => ['required', 'string'],
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'featured_image_id' => ['nullable', 'integer', Rule::exists('media', 'id')],
            'status' => ['required', 'string', Rule::in(self::STATUSES)],
            'type' => ['nullable', 'string', Rule::in(self::TYPES)],
            'disclosure' => ['nullable', 'string', 'max:5000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_breaking' => ['nullable', 'boolean'],
            'allow_comments' => ['nullable', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'canonical_url' => ['nullable', 'string', 'max:500', 'url'],
            'robots' => ['nullable', 'string', 'max:40'],
            'source' => ['nullable', 'string'],
            'published_at' => ['nullable', 'date'],
            'tag_ids' => ['nullable', 'array'],
            'tag_ids.*' => ['integer', Rule::exists('tags', 'id')],
        ]);

        $slug = $data['slug'] ?: Str::slug($data['title']);
        if ($slug === '') {
            throw ValidationException::withMessages(['slug' => 'Slug tidak dapat dibuat dari judul. Isi slug secara manual.']);
        }
        $exists = Article::withTrashed()->where('slug', $slug)->when($articleId, fn ($q) => $q->where('id', '!=', $articleId))->exists();
        if ($exists) {
            throw ValidationException::withMessages(['slug' => 'Slug sudah digunakan. Gunakan slug lain.']);
        }

        $data['slug'] = $slug;
        $data['type'] = $data['type'] ?? 'news';
        if ($data['type'] === 'advertorial' && trim((string) ($data['disclosure'] ?? '')) === '') {
            throw ValidationException::withMessages([
                'disclosure' => 'Konten advertorial wajib mencantumkan pengungkapan transparansi (mis. identitas pengiklan).',
            ]);
        }
        $data['disclosure'] = $data['type'] === 'advertorial'
            ? trim((string) $data['disclosure'])
            : null;
        $data['robots'] = $data['robots'] ?? 'index,follow';
        $data['language'] = 'id';
        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_breaking'] = $request->boolean('is_breaking');
        $data['allow_comments'] = $request->boolean('allow_comments');
        $data['tag_ids'] = $data['tag_ids'] ?? [];

        return $data;
    }

    private function normalizeStatus(array $data, $user, ?Article $article): array
    {
        $status = $data['status'];
        // Separation of duties: no self-approval/publish of own article.
        $isOwnArticle = $article && (int) $article->author_id === (int) $user?->id;
        $isOwnNewArticle = !$article; // creator becomes author
        $isOwnContext = $isOwnArticle || $isOwnNewArticle;
        if ($isOwnContext && in_array($status, ['approved', 'published', 'scheduled'], true)) {
            // Self-publish not allowed (owner decision / SoD). Downgrade to review for safety.
            $status = 'review';
        }

        $canPublish = $user && $user->can('article.publish', $article);

        // Non-publisher cannot approve/publish/schedule
        if (!$canPublish) {
            if (in_array($status, ['approved', 'published', 'scheduled'], true)) {
                $status = 'review';
            }
        }

        // Published requires published_at
        if ($status === 'published') {
            if ($isOwnArticle) {
                throw ValidationException::withMessages(['status' => 'Anda tidak dapat menyetujui/mempublikasikan artikel milik sendiri.']);
            }
            $data['published_at'] = $data['published_at'] ?? $article?->published_at ?? now();
            $data['approved_by'] = $article?->approved_by ?? $user->id;
            $data['approved_at'] = $article?->approved_at ?? now();
        }

        if ($status === 'scheduled') {
            if (empty($data['published_at'])) {
                throw ValidationException::withMessages(['published_at' => 'Tanggal publikasi wajib untuk status scheduled.']);
            }
            if ($isOwnArticle) {
                throw ValidationException::withMessages(['status' => 'Anda tidak dapat menjadwalkan publikasi artikel milik sendiri.']);
            }
            $data['approved_by'] = $article?->approved_by ?? $user->id;
            $data['approved_at'] = $article?->approved_at ?? now();
        }

        if ($status === 'approved') {
            if ($isOwnArticle) {
                throw ValidationException::withMessages(['status' => 'Anda tidak dapat menyetujui artikel milik sendiri.']);
            }
            $data['approved_by'] = $article?->approved_by ?? $user->id;
            $data['approved_at'] = $article?->approved_at ?? now();
        }

        if ($status === 'review') {
            $data['submitted_at'] = $article?->submitted_at ?? now();
            // keep published_at if already set? no, but don't expose publicly due to status check
        }

        if (in_array($status, ['draft', 'review'], true)) {
            // do not force-clear published_at; public visibility still blocked by status
        }

        $data['status'] = $status;
        return $data;
    }

    private function uniqueSlug(string $slug, ?int $ignoreId = null): string
    {
        $base = Str::slug($slug);
        $candidate = $base ?: Str::random(8);
        $i = 2;
        while (Article::withTrashed()->where('slug', $candidate)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $candidate = $base.'-'.$i;
            $i++;
        }
        return $candidate;
    }

    private function estimateReadingTime(string $body): int
    {
        $words = str_word_count(strip_tags($body));
        return max(1, (int) ceil($words / 200));
    }

    private function allowedStatuses(Request $request, ?Article $article = null): array
    {
        $user = $request->user();
        $isOwnArticle = $article && $user && (int) $article->author_id === (int) $user->id;
        if ($user && $user->can('article.publish', $article) && !$isOwnArticle) {
            return self::STATUSES;
        }
        return ['draft', 'review'];
    }

    private function authorizeEditorial(): void
    {
        $user = auth()->user();
        if (!$user || !$user->canAccessAdminArea()) {
            abort(403);
        }
        if (!$user->can('article.viewAny')) {
            abort(403);
        }
    }

    private function authorizeArticle(Request $request, Article $article): void
    {
        $this->authorizeEditorial();
        $user = $request->user();
        if (!$user || !$user->can('article.update', $article)) {
            abort(403, 'Anda tidak memiliki izin untuk mengelola artikel ini.');
        }
    }
}
