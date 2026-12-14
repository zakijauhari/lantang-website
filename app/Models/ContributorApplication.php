<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ContributorApplication extends Model
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_REJECTED = 'rejected';

    public const CONSENT_VERSION = 'draft-2026-12-13-v1';

    protected $table = 'contributor_applications';

    protected $fillable = [
        'user_id',
        'status',
        'full_name',
        'phone',
        'occupation',
        'organization',
        'bio',
        'motivation',
        'expertise_topics',
        'portfolio_url',
        'social_links',
        'consent_accepted_at',
        'consent_version',
        'consent_text_hash',
        'consent_originality',
        'consent_sources',
        'consent_no_plagiarism',
        'consent_editorial_process',
        'consent_no_publish_guarantee',
        'submitted_at',
        'reviewed_by',
        'reviewed_at',
        'review_notes',
    ];

    protected function casts(): array
    {
        return [
            'social_links' => 'array',
            'consent_originality' => 'boolean',
            'consent_sources' => 'boolean',
            'consent_no_plagiarism' => 'boolean',
            'consent_editorial_process' => 'boolean',
            'consent_no_publish_guarantee' => 'boolean',
            'consent_accepted_at' => 'datetime',
            'submitted_at' => 'datetime',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }
}
