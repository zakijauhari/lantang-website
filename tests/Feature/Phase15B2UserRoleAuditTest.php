<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Role;
use App\Models\User;
use App\Support\Rbac;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase15B2UserRoleAuditTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->schema();
    }

    private function schema(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug', 140)->nullable();
            $table->string('username', 60)->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('bio', 1000)->nullable();
            $table->string('job_title', 120)->nullable();
            $table->string('phone', 30)->nullable();
            $table->text('social_links')->nullable();
            $table->unsignedBigInteger('avatar_media_id')->nullable();
            $table->string('status', 20)->default('active');
            $table->timestamp('suspended_at')->nullable();
            $table->string('suspension_reason')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->string('last_login_ip_hash', 64)->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name')->default('web');
            $table->timestamps();
        });
        Schema::create('permissions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('guard_name')->default('web');
            $table->timestamps();
        });
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_id', 'model_type']);
        });
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['permission_id', 'model_id', 'model_type']);
        });
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['permission_id', 'role_id']);
        });
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('log_name', 50)->default('default');
            $table->string('description');
            $table->string('subject_type', 100)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('causer_type', 100)->nullable();
            $table->unsignedBigInteger('causer_id')->nullable();
            $table->text('properties')->nullable();
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('request_id', 36)->nullable();
            $table->timestamp('created_at')->nullable();
        });
        // minimal tables used by other app boot paths are not required for these requests
    }

    private function makeUser(string $name, string $email, string $status = 'active'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'status' => $status,
            'email_verified_at' => now(),
        ]);
    }

    private function assignRole(User $user, string $roleName): Role
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        DB::table('model_has_roles')->insertOrIgnore([
            'role_id' => $role->id,
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);
        $user->unsetRelation('roles');
        return $role;
    }

    public function test_user_without_permission_cannot_view_user_list(): void
    {
        $user = $this->makeUser('Reader', 'reader@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $this->actingAs($user)->get(route('admin.users.index'))->assertStatus(403);
    }

    public function test_authorized_user_can_view_user_list(): void
    {
        $admin = $this->makeUser('Tech', 'tech@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $this->makeUser('Target', 'target@example.test');

        $response = $this->actingAs($admin)->get(route('admin.users.index'));
        $response->assertOk();
        $response->assertSee('Pengelolaan Pengguna');
        $response->assertSee('target@example.test');
        $response->assertDontSee('password');
    }

    public function test_user_list_search_and_filter_do_not_expose_sensitive_data(): void
    {
        $admin = $this->makeUser('Tech', 'tech2@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Alice', 'alice@example.test');

        $response = $this->actingAs($admin)->get(route('admin.users.index', ['q' => 'Alice', 'status' => 'active']));
        $response->assertOk();
        $response->assertSee('Alice');
        $response->assertDontSee($target->password);
        $response->assertDontSee('remember_token');
    }

    public function test_user_detail_requires_authorization(): void
    {
        $reader = $this->makeUser('Reader2', 'reader2@example.test');
        $this->assignRole($reader, Rbac::ROLE_READER);
        $target = $this->makeUser('Target2', 'target2@example.test');

        $this->actingAs($reader)->get(route('admin.users.show', $target))->assertStatus(403);
    }

    public function test_role_assignment_requires_roles_manage_permission(): void
    {
        $editor = $this->makeUser('Editor', 'editor@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);
        $target = $this->makeUser('Target3', 'target3@example.test');

        $this->actingAs($editor)->put(route('admin.users.role.update', $target), [
            'role' => Rbac::ROLE_CONTRIBUTOR,
            'action' => 'assign',
            'reason' => 'test assignment',
        ])->assertStatus(403);
    }

    public function test_valid_role_assignment_succeeds_and_is_audited(): void
    {
        $admin = $this->makeUser('Tech3', 'tech3@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Target4', 'target4@example.test');
        $this->assignRole($target, Rbac::ROLE_READER);
        Role::firstOrCreate(['name' => Rbac::ROLE_CONTRIBUTOR, 'guard_name' => 'web']);

        $response = $this->actingAs($admin)->put(route('admin.users.role.update', $target), [
            'role' => Rbac::ROLE_CONTRIBUTOR,
            'action' => 'assign',
            'reason' => 'Promoted after approval',
        ]);

        $response->assertRedirect();
        $this->assertTrue($target->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));

        $log = ActivityLog::query()->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame('role.assigned', $log->properties['action'] ?? null);
        $this->assertSame('Promoted after approval', $log->properties['reason'] ?? null);
        $this->assertSame($admin->id, $log->causer_id);
        $this->assertSame($target->id, $log->subject_id);
        $this->assertSame(['reader'], $log->properties['old']['roles'] ?? null);
        $this->assertContains('contributor', $log->properties['new']['roles'] ?? []);
    }

    public function test_invalid_role_is_rejected(): void
    {
        $admin = $this->makeUser('Tech4', 'tech4@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Target5', 'target5@example.test');

        $this->actingAs($admin)->put(route('admin.users.role.update', $target), [
            'role' => 'super_hacker',
            'action' => 'assign',
            'reason' => 'bad role',
        ])->assertSessionHasErrors('role');
    }

    public function test_self_elevation_is_denied(): void
    {
        $admin = $this->makeUser('Tech5', 'tech5@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);

        $this->actingAs($admin)->put(route('admin.users.role.update', $admin), [
            'role' => Rbac::ROLE_EIC,
            'action' => 'assign',
            'reason' => 'self promote',
        ])->assertSessionHasErrors('role');

        $this->assertFalse($admin->fresh()->hasRole(Rbac::ROLE_EIC));
    }

    public function test_reason_is_required(): void
    {
        $admin = $this->makeUser('Tech6', 'tech6@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Target6', 'target6@example.test');

        $this->actingAs($admin)->put(route('admin.users.role.update', $target), [
            'role' => Rbac::ROLE_CONTRIBUTOR,
            'action' => 'assign',
            'reason' => '',
        ])->assertSessionHasErrors('reason');
    }

    public function test_duplicate_assignment_is_handled_safely(): void
    {
        $admin = $this->makeUser('Tech7', 'tech7@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Target7', 'target7@example.test');
        $this->assignRole($target, Rbac::ROLE_CONTRIBUTOR);

        $this->actingAs($admin)->put(route('admin.users.role.update', $target), [
            'role' => Rbac::ROLE_CONTRIBUTOR,
            'action' => 'assign',
            'reason' => 'duplicate',
        ])->assertRedirect();

        $count = DB::table('model_has_roles')->where('model_id', $target->id)->where('model_type', User::class)->count();
        $this->assertSame(1, $count);
    }

    public function test_revocation_is_recorded_in_audit(): void
    {
        $admin = $this->makeUser('Tech8', 'tech8@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Target8', 'target8@example.test');
        $this->assignRole($target, Rbac::ROLE_CONTRIBUTOR);

        $this->actingAs($admin)->put(route('admin.users.role.update', $target), [
            'role' => Rbac::ROLE_CONTRIBUTOR,
            'action' => 'revoke',
            'reason' => 'no longer needed',
        ])->assertRedirect();

        $this->assertFalse($target->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));
        $log = ActivityLog::query()->latest('id')->first();
        $this->assertSame('role.revoked', $log->properties['action'] ?? null);
        $this->assertSame('no longer needed', $log->properties['reason'] ?? null);
    }

    public function test_last_admin_role_revocation_denied_when_it_would_lockout(): void
    {
        $admin = $this->makeUser('SoleAdmin', 'soleadmin@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);

        // actor is another admin-access + roles.manage user
        $actor = $this->makeUser('Actor2', 'actor2@example.test');
        $this->assignRole($actor, Rbac::ROLE_TECH_ADMIN);

        // revoke actor's role first? no, that would make admin sole admin and actor loses access; but actor is acting.
        // Better: make actor keep role, revoke admin's role while actor still has access => allowed (not a lockout).
        $this->actingAs($actor)->put(route('admin.users.role.update', $admin), [
            'role' => Rbac::ROLE_TECH_ADMIN,
            'action' => 'revoke',
            'reason' => 'admin still has another admin',
        ])->assertRedirect();
        $this->assertFalse($admin->fresh()->hasRole(Rbac::ROLE_TECH_ADMIN));

        // Now actor is sole admin. Self-change is blocked; no other roles.manage actor exists.
        $this->actingAs($actor)->put(route('admin.users.role.update', $actor), [
            'role' => Rbac::ROLE_TECH_ADMIN,
            'action' => 'revoke',
            'reason' => 'self revoke',
        ])->assertSessionHasErrors('role');
        $this->assertTrue($actor->fresh()->hasRole(Rbac::ROLE_TECH_ADMIN));
    }

    public function test_eic_not_auto_assigned_and_technical_admin_has_no_editorial_permission(): void
    {
        $tech = $this->makeUser('Tech10', 'tech10@example.test');
        $this->assignRole($tech, Rbac::ROLE_TECH_ADMIN);

        $this->assertFalse($tech->hasRole(Rbac::ROLE_EIC));
        $this->assertFalse($tech->hasPermission('editorial.approve'));
        $this->assertFalse($tech->hasPermission('editorial.publish'));
    }

    public function test_technical_admin_cannot_self_assign_editorial_permission_via_role_change(): void
    {
        $tech = $this->makeUser('Tech11', 'tech11@example.test');
        $this->assignRole($tech, Rbac::ROLE_TECH_ADMIN);

        $this->actingAs($tech)->put(route('admin.users.role.update', $tech), [
            'role' => Rbac::ROLE_EIC,
            'action' => 'assign',
            'reason' => 'trying to escalate',
        ])->assertSessionHasErrors('role');

        $this->assertFalse($tech->fresh()->hasRole(Rbac::ROLE_EIC));
        $this->assertFalse($tech->fresh()->canPublish());
    }

    public function test_reporter_and_editor_cannot_assign_roles(): void
    {
        $reporter = $this->makeUser('Reporter', 'reporter@example.test');
        $this->assignRole($reporter, Rbac::ROLE_REPORTER);
        $editor = $this->makeUser('Editor2', 'editor2@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);
        $target = $this->makeUser('Target9', 'target9@example.test');

        $payload = ['role' => Rbac::ROLE_EIC, 'action' => 'assign', 'reason' => 'escalate'];
        $this->actingAs($reporter)->put(route('admin.users.role.update', $target), $payload)->assertStatus(403);
        $this->actingAs($editor)->put(route('admin.users.role.update', $target), $payload)->assertStatus(403);
        $this->assertFalse($target->fresh()->hasRole(Rbac::ROLE_EIC));
    }

    public function test_audit_log_page_requires_permission(): void
    {
        $reader = $this->makeUser('Reader3', 'reader3@example.test');
        $this->assignRole($reader, Rbac::ROLE_READER);
        $this->actingAs($reader)->get(route('admin.audit-logs.index'))->assertStatus(403);

        $tech = $this->makeUser('Tech12', 'tech12@example.test');
        $this->assignRole($tech, Rbac::ROLE_TECH_ADMIN);
        $this->actingAs($tech)->get(route('admin.audit-logs.index'))->assertOk();
    }

    public function test_audit_does_not_store_secret_values(): void
    {
        $admin = $this->makeUser('Tech13', 'tech13@example.test');
        $this->assignRole($admin, Rbac::ROLE_TECH_ADMIN);
        $target = $this->makeUser('Target13', 'target13@example.test');
        Role::firstOrCreate(['name' => Rbac::ROLE_CONTRIBUTOR, 'guard_name' => 'web']);

        $this->actingAs($admin)->put(route('admin.users.role.update', $target), [
            'role' => Rbac::ROLE_CONTRIBUTOR,
            'action' => 'assign',
            'reason' => 'safe reason',
            'password' => 'SECRET',
            'token' => 'SECRET_TOKEN',
        ])->assertRedirect();

        $log = ActivityLog::query()->latest('id')->first();
        $this->assertNotNull($log);
        $json = json_encode($log->properties);
        $this->assertStringNotContainsString('SECRET_TOKEN', $json);
        $this->assertStringNotContainsString('"SECRET"', $json);
    }
}
