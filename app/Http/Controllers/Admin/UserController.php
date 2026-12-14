<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\AssignUserRoleRequest;
use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use App\Support\AuditLogger;
use App\Support\Rbac;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $this->authorizeManageUsers($request);

        $q = trim((string) $request->query('q', ''));
        $status = trim((string) $request->query('status', ''));
        $role = trim((string) $request->query('role', ''));

        $allowedStatuses = ['active', 'inactive', 'suspended', 'banned'];
        $allowedRoles = array_merge(Rbac::CANONICAL_ROLES, array_keys(Rbac::LEGACY_ROLE_ALIASES));

        $users = User::query()
            ->with('roles:id,name')
            ->when($q !== '', function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', '%'.$q.'%')
                        ->orWhere('email', 'like', '%'.$q.'%')
                        ->orWhere('username', 'like', '%'.$q.'%');
                });
            })
            ->when(in_array($status, $allowedStatuses, true), fn ($query) => $query->where('status', $status))
            ->when(in_array($role, $allowedRoles, true), function ($query) use ($role) {
                $query->whereHas('roles', fn ($r) => $r->where('name', $role));
            })
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        $roles = Role::query()->orderBy('name')->get(['id', 'name']);

        return view('admin.users.index', [
            'title' => 'Pengguna — Admin LANTANG.COM',
            'users' => $users,
            'roles' => $roles,
            'q' => $q,
            'status' => $status,
            'role' => $role,
            'statuses' => $allowedStatuses,
            'canManageRoles' => (bool) $request->user()?->hasPermission('roles.manage'),
        ]);
    }

    public function show(Request $request, User $user): View
    {
        $this->authorizeManageUsers($request);

        $user->load(['roles:id,name,guard_name']);
        $roles = Role::query()->orderBy('name')->get(['id', 'name', 'guard_name']);

        $auditLogs = ActivityLog::query()
            ->where('subject_type', $user->getMorphClass())
            ->where('subject_id', $user->id)
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        $effectivePermissions = $this->effectivePermissionsForUser($user);
        $rolePermissionMap = $this->rolePermissionMap();

        return view('admin.users.show', [
            'title' => 'Detail Pengguna — Admin LANTANG.COM',
            'managedUser' => $user,
            'roles' => $roles,
            'auditLogs' => $auditLogs,
            'effectivePermissions' => $effectivePermissions,
            'rolePermissionMap' => $rolePermissionMap,
            'canonicalRoles' => Rbac::CANONICAL_ROLES,
            'canManageRoles' => (bool) $request->user()?->hasPermission('roles.manage'),
            'eicAssigned' => $this->hasEicAssigned(),
        ]);
    }

    public function updateRole(AssignUserRoleRequest $request, User $user): RedirectResponse
    {
        $actor = $request->user();
        $target = $user;
        $roleName = (string) $request->validated('role');
        $action = (string) $request->validated('action');
        $reason = trim((string) $request->validated('reason'));

        // No self-role changes.
        if ((int) $actor->id === (int) $target->id) {
            return back()->withErrors(['role' => 'Anda tidak dapat mengubah role akun sendiri.'])->withInput();
        }

        // Technical admin cannot grant editorial authority automatically; block direct assign of editorial roles by non-authorized?
        // roles.manage is required (already). We additionally block escalation patterns:
        // Actor cannot assign a role that grants permissions actor does not have? Simpler: prevent self-elevation is done; enforce separation rules.
        // Prevent assigning EIC without explicit sensitive handling: allow only if actor has roles.manage AND is not target and role exists.
        // Owner asked EIC assignment be protected and not automatic; we implement explicit action with reason + audit + authorization.
        // Still allow if authorized (roles.manage). Report will document owner procedure.

        // Separation of duties / sensitive editorial roles: do not allow assigning editorial power to technical-admin-only operator by accident?
        // We'll block if actor lacks all permissions implied? Not practical. Enforce "no self-elevation" and role whitelist; also block assigning EIC to self (already).

        // Prevent assigning role names outside whitelist (FormRequest already), but keep defensive.
        $allowed = array_values(array_unique(array_merge(Rbac::CANONICAL_ROLES, array_keys(Rbac::LEGACY_ROLE_ALIASES))));
        if (!in_array($roleName, $allowed, true)) {
            abort(403, 'Role tidak diizinkan.');
        }

        $role = Role::query()->where('name', $roleName)->where('guard_name', 'web')->first();
        if (!$role) {
            // If role row doesn't exist in DB, we cannot assign without DB seeding/DDL.
            return back()->withErrors(['role' => 'Role belum tersedia di database. Tidak ada perubahan dilakukan (DB read-only rule untuk seed/mutation produksi).'])->withInput();
        }

        $beforeRoles = $target->roles()->pluck('name')->sort()->values()->all();

        if ($action === 'assign') {
            if (in_array($roleName, $beforeRoles, true)) {
                return back()->with('status', 'Role sudah dimiliki pengguna. Tidak ada perubahan.');
            }

            // Prevent dangerous lockout? assigning doesn't remove.
            // Prevent technical admin auto-editorial: handled by Rbac map; assignment itself is explicit.
            // Separation of duties note: EIC role grants editorial.publish/approve - allowed only explicit assignment by roles.manage.
            try {
                DB::transaction(function () use ($target, $role, $actor, $beforeRoles, $roleName, $reason, $request) {
                    DB::table('model_has_roles')->insertOrIgnore([
                        'role_id' => $role->id,
                        'model_type' => $target->getMorphClass(),
                        'model_id' => $target->id,
                    ]);
                    $target->unsetRelation('roles');
                    $afterRoles = $target->roles()->pluck('name')->sort()->values()->all();

                    AuditLogger::log(
                        action: 'role.assigned',
                        subject: $target,
                        oldValues: ['roles' => $beforeRoles],
                        newValues: ['roles' => $afterRoles, 'assigned_role' => $roleName],
                        description: "Role {$roleName} diberikan ke user #{$target->id}",
                        request: $request,
                        metadata: [
                            'reason' => $reason,
                            'actor_id' => $actor->id,
                            'target_user_id' => $target->id,
                            'result' => 'success',
                        ]
                    );
                });
            } catch (\Throwable $e) {
                report($e);
                return back()->withErrors(['role' => 'Gagal mengubah role. Pastikan tabel role/permission/audit tersedia.'])->withInput();
            }

            return back()->with('status', 'Role berhasil diberikan.');
        }

        // revoke
        if (!in_array($roleName, $beforeRoles, true)) {
            return back()->with('status', 'Role tidak dimiliki pengguna. Tidak ada perubahan.');
        }

        // Last-admin lockout protection: don't remove last role that grants admin.access from last admin-capable user.
        if ($this->wouldRemoveLastAdminAccess($target, $roleName)) {
            AuditLogger::log(
                action: 'role.revoke_denied_last_admin',
                subject: $target,
                oldValues: ['roles' => $beforeRoles],
                newValues: ['roles' => $beforeRoles, 'attempted_revoke' => $roleName],
                description: "Penolakan cabut role {$roleName} untuk user #{$target->id} (last-admin protection)",
                request: $request,
                metadata: [
                    'reason' => $reason,
                    'actor_id' => $actor->id,
                    'target_user_id' => $target->id,
                    'result' => 'denied_last_admin_lockout',
                ]
            );
            return back()->withErrors(['role' => 'Tidak dapat mencabut role ini karena akan mengunci akses admin terakhir.'])->withInput();
        }

        try {
            DB::transaction(function () use ($target, $role, $actor, $beforeRoles, $roleName, $reason, $request) {
                DB::table('model_has_roles')
                    ->where('role_id', $role->id)
                    ->where('model_type', $target->getMorphClass())
                    ->where('model_id', $target->id)
                    ->delete();

                $target->unsetRelation('roles');
                $afterRoles = $target->roles()->pluck('name')->sort()->values()->all();

                AuditLogger::log(
                    action: 'role.revoked',
                    subject: $target,
                    oldValues: ['roles' => $beforeRoles],
                    newValues: ['roles' => $afterRoles, 'revoked_role' => $roleName],
                    description: "Role {$roleName} dicabut dari user #{$target->id}",
                    request: $request,
                    metadata: [
                        'reason' => $reason,
                        'actor_id' => $actor->id,
                        'target_user_id' => $target->id,
                        'result' => 'success',
                    ]
                );
            });
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['role' => 'Gagal mencabut role. Pastikan tabel role/permission/audit tersedia.'])->withInput();
        }

        return back()->with('status', 'Role berhasil dicabut.');
    }

    private function authorizeManageUsers(Request $request): void
    {
        $user = $request->user();
        if (!$user || !$user->canAccessAdminArea()) {
            abort(403);
        }
        if (!$user->hasPermission('users.manage') && !$user->hasPermission('users.view') && !$user->hasPermission('roles.manage')) {
            abort(403, 'Anda tidak memiliki izin melihat pengelolaan pengguna.');
        }
    }

    private function wouldRemoveLastAdminAccess(User $target, string $roleToRemove): bool
    {
        $beforeRoles = $target->roles()->pluck('name')->all();
        if (!in_array($roleToRemove, $beforeRoles, true)) {
            return false;
        }

        $remaining = array_values(array_filter($beforeRoles, fn ($r) => $r !== $roleToRemove));
        $targetWouldStillHaveAdminAccess = $this->rolesGrantAdminAccess($remaining, $target);
        if ($targetWouldStillHaveAdminAccess) {
            return false;
        }

        // Is there another active user who can access admin?
        $otherAdmins = User::query()
            ->where('id', '!=', $target->id)
            ->where('status', 'active')
            ->whereHas('roles')
            ->get(['id', 'status']);

        foreach ($otherAdmins as $other) {
            $other->load('roles:id,name');
            if ($other->canAccessAdminArea()) {
                return false;
            }
        }

        // target currently has admin access and no other admin remains
        return $target->canAccessAdminArea();
    }

    /**
     * @param list<string> $roleNames
     */
    private function rolesGrantAdminAccess(array $roleNames, User $target): bool
    {
        // Simulate by checking mapped permissions via Rbac constants + DB perms not fully simulated.
        // Conservative: if any remaining role is known to grant admin.access, treat as admin.
        foreach ($roleNames as $name) {
            if (in_array($name, Rbac::CANONICAL_ROLES, true)) {
                if (in_array('admin.access', Rbac::ROLE_PERMISSIONS[$name] ?? [], true)) {
                    return true;
                }
            }
            if (in_array('admin.access', Rbac::LEGACY_ROLE_PERMISSIONS[$name] ?? [], true)) {
                return true;
            }
            foreach (Rbac::LEGACY_ROLE_ALIASES[$name] ?? [] as $canonical) {
                if (in_array('admin.access', Rbac::ROLE_PERMISSIONS[$canonical] ?? [], true)) {
                    return true;
                }
            }
        }

        // Also check direct DB permissions on user/remaining roles if tables exist.
        try {
            $remainingRoleIds = Role::query()->whereIn('name', $roleNames)->pluck('id');
            if ($remainingRoleIds->isNotEmpty()) {
                $has = DB::table('role_has_permissions')
                    ->join('permissions', 'permissions.id', '=', 'role_has_permissions.permission_id')
                    ->whereIn('role_has_permissions.role_id', $remainingRoleIds)
                    ->where('permissions.name', 'admin.access')
                    ->exists();
                if ($has) return true;
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return false;
    }

    /** @return list<string> */
    private function effectivePermissionsForUser(User $user): array
    {
        $perms = [];
        foreach (Rbac::allPermissionKeys() as $perm) {
            if ($user->hasPermission($perm)) {
                $perms[] = $perm;
            }
        }
        // Include legacy-only permissions that may not be in canonical key list.
        foreach ($user->roleNames() as $roleName) {
            foreach (Rbac::LEGACY_ROLE_PERMISSIONS[$roleName] ?? [] as $perm) {
                if ($user->hasPermission($perm)) {
                    $perms[] = $perm;
                }
            }
        }
        $perms = array_values(array_unique($perms));
        sort($perms);
        return $perms;
    }

    /** @return array<string, list<string>> */
    private function rolePermissionMap(): array
    {
        $map = Rbac::ROLE_PERMISSIONS;
        foreach (Rbac::LEGACY_ROLE_PERMISSIONS as $legacy => $perms) {
            $map['[legacy] '.$legacy] = $perms;
        }
        return $map;
    }

    private function hasEicAssigned(): bool
    {
        try {
            $role = Role::query()->where('name', Rbac::ROLE_EIC)->first();
            if (!$role) {
                return false;
            }
            return DB::table('model_has_roles')
                ->where('role_id', $role->id)
                ->where('model_type', User::class)
                ->exists();
        } catch (\Throwable $e) {
            return false;
        }
    }
}
