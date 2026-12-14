<?php

namespace App\Support;

use App\Models\User;

final class Rbac
{
    public const ROLE_READER = 'reader';
    public const ROLE_CONTRIBUTOR = 'contributor';
    public const ROLE_REPORTER = 'reporter';
    public const ROLE_EDITOR = 'editor';
    public const ROLE_EIC = 'editor_in_chief';
    public const ROLE_TECH_ADMIN = 'technical_admin';

    /** @var list<string> */
    public const CANONICAL_ROLES = [
        self::ROLE_READER,
        self::ROLE_CONTRIBUTOR,
        self::ROLE_REPORTER,
        self::ROLE_EDITOR,
        self::ROLE_EIC,
        self::ROLE_TECH_ADMIN,
    ];

    /**
     * Legacy role aliases kept for backward compatibility (NO DB mutation).
     * NEEDS APPROVAL: final mapping/cleanup of legacy role rows.
     *
     * @var array<string, list<string>>
     */
    public const LEGACY_ROLE_ALIASES = [
        // Legacy internal author: keep limited article access; do not grant publish/final approval.
        'penulis' => [self::ROLE_CONTRIBUTOR],
        // Legacy admin roles: keep admin-area access to avoid lockout.
        // Mapped to technical_admin canonical baseline; editorial final-approval is NOT auto-granted.
        'administrator' => [self::ROLE_TECH_ADMIN],
        'admin' => [self::ROLE_TECH_ADMIN],
        'super_admin' => [self::ROLE_TECH_ADMIN],
    ];

    /**
     * Legacy compatibility permissions (minimum required to avoid lockout/regression).
     * These apply ONLY when the user has the legacy role name in DB.
     * NEEDS APPROVAL: owner should migrate legacy accounts to canonical roles.
     *
     * @var array<string, list<string>>
     */
    public const LEGACY_ROLE_PERMISSIONS = [
        // Legacy super/admin/administrator had broad CMS access. Keep CMS access for compatibility,
        // but DO NOT grant editorial final approval/publish (owner decision: EIC only).
        'super_admin' => [
            'admin.access', 'article.view', 'article.create', 'article.update', 'article.delete', 'article.manage_taxonomy',
            'taxonomy.category.manage', 'taxonomy.tag.manage', 'media.upload', 'media.manage_all',
            'page.manage', 'settings.manage', 'users.manage', 'roles.manage', 'menus.manage', 'seo.manage',
            'ads.manage', 'audit.view', 'system.manage', 'editorial.queue.view', 'editorial.submission.view',
            'editorial.assignment.manage', 'editorial.fact_check', 'editorial.language_check', 'editorial.source_check',
            'editorial.copyright_check', 'editorial.request_revision', 'editorial.reject', 'editorial.correction.manage',
            // NOTE: editorial.approve / editorial.publish / editorial.unpublish intentionally NOT granted.
        ],
        'administrator' => [
            'admin.access', 'article.view', 'article.create', 'article.update', 'article.delete', 'article.manage_taxonomy',
            'taxonomy.category.manage', 'taxonomy.tag.manage', 'media.upload', 'media.manage_all',
            'page.manage', 'settings.manage', 'users.manage', 'roles.manage', 'menus.manage', 'seo.manage',
            'ads.manage', 'audit.view', 'system.manage', 'editorial.queue.view', 'editorial.submission.view',
            'editorial.assignment.manage', 'editorial.fact_check', 'editorial.language_check', 'editorial.source_check',
            'editorial.copyright_check', 'editorial.request_revision', 'editorial.reject', 'editorial.correction.manage',
            // NOTE: editorial.approve / editorial.publish / editorial.unpublish intentionally NOT granted.
        ],
        'admin' => [
            'admin.access', 'article.view', 'article.create', 'article.update', 'article.delete', 'article.manage_taxonomy',
            'taxonomy.category.manage', 'taxonomy.tag.manage', 'media.upload', 'media.manage_all',
            'page.manage', 'settings.manage', 'users.manage', 'roles.manage', 'menus.manage', 'seo.manage',
            'ads.manage', 'audit.view', 'system.manage', 'editorial.queue.view', 'editorial.submission.view',
            'editorial.assignment.manage', 'editorial.fact_check', 'editorial.language_check', 'editorial.source_check',
            'editorial.copyright_check', 'editorial.request_revision', 'editorial.reject', 'editorial.correction.manage',
            // NOTE: editorial.approve / editorial.publish / editorial.unpublish intentionally NOT granted.
        ],
        // penulis keeps existing limited CMS access through contributor alias + explicit own-article behavior in controller.
        'penulis' => [
            'admin.access', 'article.view_own', 'article.create', 'article.update_own_draft',
            'media.upload_own',
        ],
    ];

    /**
     * Permissions by canonical role. Source of truth for code fallback when DB permission rows are absent.
     * Owner decisions applied:
     * - EIC holds final publication approval.
     * - Technical admin has no automatic editorial authority.
     * - Contributor cannot approve/publish own content.
     *
     * @var array<string, list<string>>
     */
    public const ROLE_PERMISSIONS = [
        self::ROLE_READER => [
            'public.read',
            'profile.manage_own',
            'comment.create',
            'comment.manage_own',
        ],
        self::ROLE_CONTRIBUTOR => [
            'public.read',
            'profile.manage_own',
            'comment.create',
            'comment.manage_own',
            'admin.access',
            'article.view_own',
            'article.create',
            'article.update_own_draft',
            // delete own draft intentionally not granted by default; keep destructive actions restricted.
            'submission.create',
            'submission.view_own',
            'submission.edit_own_draft',
            'submission.submit',
            'submission.revise_own',
            'submission.resubmit_own',
            'submission.withdraw_own',
            'media.upload_own',
        ],
        self::ROLE_REPORTER => [
            'public.read',
            'profile.manage_own',
            'comment.create',
            'comment.manage_own',
            'admin.access',
            'editorial.queue.view_assigned',
            'editorial.submission.view_assigned',
            'editorial.fact_check',
            'editorial.source_check',
            'editorial.correction.suggest',
            'media.upload_own',
        ],
        self::ROLE_EDITOR => [
            'public.read',
            'profile.manage_own',
            'comment.create',
            'comment.manage_own',
            'admin.access',
            'article.view',
            'article.create',
            'article.update',
            'article.delete',
            'article.manage_taxonomy',
            'editorial.queue.view',
            'editorial.submission.view',
            'editorial.assignment.manage',
            'editorial.fact_check',
            'editorial.language_check',
            'editorial.source_check',
            'editorial.copyright_check',
            'editorial.request_revision',
            'editorial.reject',
            'editorial.correction.manage',
            'contributor_application.review',
            'taxonomy.category.manage',
            'taxonomy.tag.manage',
            'media.upload',
            'media.manage_all',
            'page.manage',
        ],
        self::ROLE_EIC => [
            'public.read',
            'profile.manage_own',
            'comment.create',
            'comment.manage_own',
            'admin.access',
            'article.view',
            'article.create',
            'article.update',
            'article.delete',
            'article.manage_taxonomy',
            'editorial.queue.view',
            'editorial.submission.view',
            'editorial.assignment.manage',
            'editorial.fact_check',
            'editorial.language_check',
            'editorial.source_check',
            'editorial.copyright_check',
            'editorial.request_revision',
            'editorial.reject',
            'editorial.approve',
            'editorial.schedule',
            'editorial.publish',
            'editorial.unpublish',
            'editorial.correction.manage',
            'contributor_application.review',
            'taxonomy.category.manage',
            'taxonomy.tag.manage',
            'media.upload',
            'media.manage_all',
            'page.manage',
            'settings.manage_editorial',
            'menus.manage',
            'seo.manage',
            'ads.manage',
            'audit.view',
            'users.view',
        ],
        self::ROLE_TECH_ADMIN => [
            'public.read',
            'profile.manage_own',
            'admin.access',
            'media.upload',
            'media.manage_all',
            'users.manage',
            'roles.manage',
            'settings.manage',
            'menus.manage',
            'seo.manage',
            'ads.manage',
            'audit.view',
            'system.manage',
        ],
    ];

    /** @return list<string> */
    public static function allPermissionKeys(): array
    {
        $all = [];
        foreach (self::ROLE_PERMISSIONS as $permissions) {
            foreach ($permissions as $permission) {
                $all[$permission] = true;
            }
        }
        ksort($all);
        return array_keys($all);
    }

    /** @return list<string> */
    public static function roleNamesForUser(User $user): array
    {
        $names = $user->relationLoaded('roles')
            ? $user->roles->pluck('name')->filter()->values()->all()
            : $user->roles()->pluck('name')->filter()->values()->all();

        return array_values(array_unique(array_map('strval', $names)));
    }

    /**
     * Resolve canonical role names from actual DB role names (includes legacy aliases).
     * Unknown roles are kept as-is for forward compatibility but grant nothing by default.
     *
     * @return list<string>
     */
    public static function canonicalRolesForUser(User $user): array
    {
        $resolved = [];
        foreach (self::roleNamesForUser($user) as $name) {
            if (in_array($name, self::CANONICAL_ROLES, true)) {
                $resolved[] = $name;
                continue;
            }
            foreach (self::LEGACY_ROLE_ALIASES[$name] ?? [] as $canonical) {
                $resolved[] = $canonical;
            }
        }

        return array_values(array_unique($resolved));
    }

    public static function hasRole(User $user, string|array $roles): bool
    {
        $needle = array_values((array) $roles);
        $actual = self::roleNamesForUser($user);
        $canonical = self::canonicalRolesForUser($user);

        foreach ($needle as $role) {
            if (in_array($role, $actual, true) || in_array($role, $canonical, true)) {
                return true;
            }
            // Allow checking canonical role against legacy actual role.
            foreach ($actual as $actualRole) {
                if (in_array($role, self::LEGACY_ROLE_ALIASES[$actualRole] ?? [], true)) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function hasPermission(User $user, string $permission): bool
    {
        // DB-backed permission (existing schema support) takes precedence when present.
        if (self::hasDbPermission($user, $permission)) {
            return true;
        }

        $actualRoles = self::roleNamesForUser($user);

        foreach (self::canonicalRolesForUser($user) as $role) {
            if (in_array($permission, self::ROLE_PERMISSIONS[$role] ?? [], true)) {
                return true;
            }
        }

        // Legacy explicit permissions (compatibility, no DB mutation).
        foreach ($actualRoles as $role) {
            if (in_array($permission, self::LEGACY_ROLE_PERMISSIONS[$role] ?? [], true)) {
                return true;
            }
        }

        return false;
    }

    private static function hasDbPermission(User $user, string $permission): bool
    {
        try {
            if ($user->relationLoaded('permissions') && $user->permissions->contains('name', $permission)) {
                return true;
            }
            if ($user->permissions()->where('name', $permission)->exists()) {
                return true;
            }

            return $user->roles()->whereHas('permissions', function ($q) use ($permission) {
                $q->where('name', $permission);
            })->exists();
        } catch (\Throwable $e) {
            // Permission tables may not be present in some isolated test schemas; fallback to role map.
            return false;
        }
    }

    public static function canAccessAdminArea(User $user): bool
    {
        return self::hasPermission($user, 'admin.access');
    }

    public static function canManageSettings(User $user): bool
    {
        return self::hasPermission($user, 'settings.manage');
    }

    public static function canManageEditorialContent(User $user): bool
    {
        return self::hasPermission($user, 'article.update')
            || self::hasPermission($user, 'article.manage_taxonomy')
            || self::hasPermission($user, 'editorial.queue.view');
    }

    public static function canPublishFinal(User $user): bool
    {
        return self::hasPermission($user, 'editorial.publish') && self::hasPermission($user, 'editorial.approve');
    }

    public static function isLegacyRole(string $role): bool
    {
        return array_key_exists($role, self::LEGACY_ROLE_ALIASES);
    }
}
