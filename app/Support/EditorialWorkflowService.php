<?php

namespace App\Support;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

/**
 * Central guard for editorial status transitions on the CURRENT code vocabulary.
 *
 * IMPORTANT: the 10-state canonical design (submitted, under_review,
 * revision_required, resubmitted, rejected, ...) is documented in Phase 15A as a
 * PROPOSAL only. This service intentionally does not introduce those values into
 * runtime code because the live database schema has NOT been verified/approved.
 * It strengthens the six statuses already used by ArticleController.
 */
final class EditorialWorkflowService
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_REVIEW = 'review';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    /** @var list<string> */
    public const STATUSES = [
        self::STATUS_DRAFT,
        self::STATUS_REVIEW,
        self::STATUS_APPROVED,
        self::STATUS_SCHEDULED,
        self::STATUS_PUBLISHED,
        self::STATUS_ARCHIVED,
    ];

    /** Final/publication states reserved for the Editor-in-Chief. @var list<string> */
    private const FINAL_STATES = [self::STATUS_APPROVED, self::STATUS_SCHEDULED, self::STATUS_PUBLISHED];

    /** @var array<string, list<string>> */
    private const TRANSITIONS = [
        self::STATUS_DRAFT => [self::STATUS_REVIEW, self::STATUS_ARCHIVED],
        self::STATUS_REVIEW => [self::STATUS_APPROVED, self::STATUS_SCHEDULED, self::STATUS_PUBLISHED, self::STATUS_ARCHIVED],
        self::STATUS_APPROVED => [self::STATUS_SCHEDULED, self::STATUS_PUBLISHED, self::STATUS_ARCHIVED],
        self::STATUS_SCHEDULED => [self::STATUS_PUBLISHED, self::STATUS_ARCHIVED],
        self::STATUS_PUBLISHED => [self::STATUS_ARCHIVED],
        self::STATUS_ARCHIVED => [],
    ];

    /**
     * Validate a requested transition. A new article starts from `draft`.
     *
     * @throws ValidationException
     */
    public static function guard(?Article $article, string $target, User $actor): void
    {
        if (! in_array($target, self::STATUSES, true)) {
            throw ValidationException::withMessages(['status' => 'Status artikel tidak dikenal.']);
        }

        $from = $article?->status ?? self::STATUS_DRAFT;
        if ($from === $target) {
            return;
        }

        if (! in_array($target, self::TRANSITIONS[$from] ?? [], true)) {
            throw ValidationException::withMessages([
                'status' => "Transisi status {$from} ke {$target} tidak diizinkan oleh alur editorial.",
            ]);
        }

        if (in_array($target, self::FINAL_STATES, true)) {
            // Editor-in-Chief is the final publication approver. No implicit
            // editorial authority for technical admins or legacy admins.
            if (! $actor->canPublish()) {
                throw ValidationException::withMessages([
                    'status' => 'Hanya Editor-in-Chief yang dapat menyetujui atau mempublikasikan artikel.',
                ]);
            }
            // Separation of duties: never approve/publish your own article.
            if ($article && (int) $article->author_id === (int) $actor->id) {
                throw ValidationException::withMessages([
                    'status' => 'Anda tidak dapat menyetujui atau mempublikasikan artikel milik sendiri.',
                ]);
            }
        }
    }

    /**
     * Append an audit row for a status transition. Best-effort by design:
     * an isolated test schema may not provide activity_logs; production does.
     */
    public static function logTransition(
        ?Article $article,
        string $from,
        string $to,
        User $actor,
        ?Request $request = null,
        ?string $reason = null
    ): void {
        if ($from === $to || $article === null) {
            return;
        }

        try {
            AuditLogger::log(
                action: 'editorial.status_transition',
                subject: $article,
                oldValues: ['status' => $from],
                newValues: [
                    'status' => $to,
                    'article_id' => $article->id,
                    'author_id' => $article->author_id,
                ],
                description: 'Transisi status artikel editorial',
                request: $request,
                metadata: [
                    'reason' => $reason ?: 'Perubahan status melalui CMS',
                    'actor_id' => $actor->id,
                    'from' => $from,
                    'to' => $to,
                    'result' => 'success',
                ],
                logName: 'editorial'
            );
        } catch (\Throwable $e) {
            // Do not block editorial work when the audit table is unavailable.
            Log::warning('Editorial audit log unavailable: '.$e->getMessage());
        }
    }
}
