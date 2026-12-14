<?php

namespace App\Support;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

final class AuditLogger
{
    /**
     * Writes an append-only audit row into existing activity_logs schema.
     *
     * @param array<string,mixed>|null $oldValues
     * @param array<string,mixed>|null $newValues
     * @param array<string,mixed> $metadata
     */
    public static function log(
        string $action,
        ?Model $subject = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?string $description = null,
        ?Request $request = null,
        array $metadata = [],
        string $logName = 'rbac'
    ): ActivityLog {
        $request ??= request();
        $actor = auth()->user();

        $properties = self::sanitizePayload([
            'action' => $action,
            'old' => $oldValues ?? [],
            'new' => $newValues ?? [],
            'reason' => $metadata['reason'] ?? null,
            'meta' => $metadata,
        ]);

        return ActivityLog::query()->create([
            'log_name' => $logName,
            'description' => self::limit($description ?? $action, 255) ?? $action,
            'subject_type' => $subject?->getMorphClass(),
            'subject_id' => $subject?->getKey(),
            'causer_type' => $actor?->getMorphClass(),
            'causer_id' => $actor?->getKey(),
            'properties' => $properties,
            'ip_hash' => self::ipHash($request?->ip()),
            'user_agent' => self::limit($request?->userAgent(), 255),
            'request_id' => (string) Str::uuid(),
            'created_at' => now(),
        ]);
    }

    /**
     * @param array<string,mixed> $payload
     * @return array<string,mixed>
     */
    private static function sanitizePayload(array $payload): array
    {
        $blocked = ['password', 'password_confirmation', 'token', 'remember_token', 'secret', 'api_key', 'app_key', 'cookie', 'session'];
        $clean = [];
        foreach ($payload as $key => $value) {
            $lower = strtolower((string) $key);
            if (in_array($lower, $blocked, true)) {
                $clean[$key] = '[redacted]';
                continue;
            }
            if (is_array($value)) {
                $clean[$key] = self::sanitizePayload($value);
                continue;
            }
            $clean[$key] = $value;
        }
        return $clean;
    }

    private static function ipHash(?string $ip): ?string
    {
        if ($ip === null || $ip === '') {
            return null;
        }
        return hash('sha256', $ip);
    }

    private static function limit(?string $value, int $limit = 255): ?string
    {
        if ($value === null) {
            return null;
        }
        return mb_substr($value, 0, $limit);
    }
}

