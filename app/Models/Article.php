<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Article extends Model
{
    use SoftDeletes;

    protected $table = 'articles';

    protected $fillable = [
        'uuid', 'author_id', 'category_id', 'featured_image_id', 'og_image_id',
        'assigned_editor_id', 'approved_by', 'created_by', 'updated_by',
        'type', 'status', 'title', 'slug', 'excerpt', 'body', 'source', 'disclosure',
        'is_featured', 'is_breaking', 'reading_time', 'view_count',
        'meta_title', 'meta_description', 'canonical_url', 'robots', 'allow_comments',
        'language', 'submitted_at', 'approved_at', 'published_at', 'lock_version',
    ];

    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
            'is_breaking' => 'boolean',
            'allow_comments' => 'boolean',
            'reading_time' => 'integer',
            'view_count' => 'integer',
            'lock_version' => 'integer',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'published_at' => 'datetime',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query
            ->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopePublicVisible(Builder $query): Builder
    {
        // Public site only shows published articles; exclude soft-deleted by default.
        return $query->published();
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function featuredImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'featured_image_id');
    }

    public function ogImage(): BelongsTo
    {
        return $this->belongsTo(Media::class, 'og_image_id');
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag', 'article_id', 'tag_id');
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'article_category', 'article_id', 'category_id')
            ->withPivot('created_at');
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'article_authors', 'article_id', 'user_id')
            ->withPivot(['role', 'sort_order', 'created_at', 'updated_at']);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class, 'article_id');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function publicUrl(): string
    {
        return route('article.show', $this->slug);
    }

    public function isPubliclyPublished(): bool
    {
        return $this->status === 'published'
            && $this->published_at !== null
            && $this->published_at->lte(now())
            && $this->deleted_at === null;
    }

    /**
     * Paid-content transparency flag. Uses the existing articles.type column;
     * no schema change is required.
     */
    public function isAdvertorial(): bool
    {
        return $this->type === 'advertorial';
    }

    public function advertorialLabel(): string
    {
        return 'KONTEN BERBAYAR — ADVERTORIAL';
    }

    public function getImageUrlAttribute(): string
    {
        $media = $this->relationLoaded('featuredImage') ? $this->featuredImage : null;
        if ($media) {
            return $media->url();
        }
        return asset('images/placeholder-news.svg');
    }

    public function getDateLabelAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;
        return $date ? $date->locale('id')->translatedFormat('d F Y') : '-';
    }

    public function getDateIsoAttribute(): string
    {
        $date = $this->published_at ?? $this->created_at;
        return $date ? $date->toDateString() : '';
    }

    public function getReadTimeLabelAttribute(): string
    {
        $minutes = (int) ($this->reading_time ?? 0);
        if ($minutes <= 0) {
            $words = str_word_count(strip_tags((string) $this->body));
            $minutes = max(1, (int) ceil($words / 200));
        }
        return $minutes.' menit baca';
    }

    public function getAuthorNameAttribute(): string
    {
        $author = $this->relationLoaded('author') ? $this->author : null;
        return $author?->name ?: 'Redaksi Lantang';
    }

    public function getAuthorRoleLabelAttribute(): string
    {
        $author = $this->relationLoaded('author') ? $this->author : null;
        return $author?->job_title ?: 'Tim Redaksi';
    }

    public function getCategoryNameAttribute(): string
    {
        $category = $this->relationLoaded('category') ? $this->category : null;
        return $category?->name ?: 'Umum';
    }

    public function getCategorySlugAttribute(): ?string
    {
        $category = $this->relationLoaded('category') ? $this->category : null;
        return $category?->slug;
    }

    public function getExcerptTextAttribute(): string
    {
        $excerpt = trim((string) ($this->excerpt ?? ''));
        if ($excerpt !== '') {
            return $excerpt;
        }
        return \Illuminate\Support\Str::limit(strip_tags((string) $this->body), 180);
    }

    public function getBodyParagraphsAttribute(): array
    {
        $body = trim((string) $this->body);
        if ($body === '') {
            return [];
        }
        // If content is HTML, split by paragraphs; otherwise by newlines.
        if (str_contains($body, '<p')) {
            preg_match_all('/<p[^>]*>(.*?)<\/p>/si', $body, $m);
            $parts = array_values(array_filter(array_map(fn ($p) => trim(strip_tags($p)), $m[1] ?? [])));
            if (!empty($parts)) {
                return $parts;
            }
        }
        $parts = preg_split('/\n\s*\n/', $body) ?: [];
        return array_values(array_filter(array_map('trim', $parts)));
    }

    public function getSanitizedBodyHtmlAttribute(): string
    {
        return \App\Support\HtmlSanitizer::sanitize((string) $this->body);
    }
}
