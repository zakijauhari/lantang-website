<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Support\Rbac;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        if (!$user || !$user->canAccessAdminArea() || (!$user->hasPermission('roles.manage') && !$user->hasPermission('users.manage') && !$user->hasPermission('audit.view'))) {
            abort(403);
        }

        try {
            $dbRoles = Role::query()->orderBy('name')->get(['id', 'name', 'guard_name']);
            foreach ($dbRoles as $r) {
                $r->users_count = \Illuminate\Support\Facades\DB::table('model_has_roles')
                    ->where('role_id', $r->id)->where('model_type', \App\Models\User::class)->count();
            }
        } catch (\Throwable $e) {
            $dbRoles = collect();
        }

        return view('admin.roles.index', [
            'title' => 'Role & Permission — Admin LANTANG.COM',
            'canonicalRoles' => Rbac::CANONICAL_ROLES,
            'rolePermissions' => Rbac::ROLE_PERMISSIONS,
            'legacyAliases' => Rbac::LEGACY_ROLE_ALIASES,
            'legacyPermissions' => Rbac::LEGACY_ROLE_PERMISSIONS,
            'allPermissions' => Rbac::allPermissionKeys(),
            'dbRoles' => $dbRoles,
        ]);
    }
}
