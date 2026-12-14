<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\ContributorApplication;
use App\Models\Role;
use App\Models\User;
use App\Support\Rbac;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class Phase15B3ContributorApplicationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->schema();
        RateLimiter::clear('contributor-apply:1');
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
        Schema::create('contributor_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('status', 20)->default('pending');
            $table->string('full_name', 120);
            $table->string('phone', 30)->nullable();
            $table->string('occupation', 120)->nullable();
            $table->string('organization', 120)->nullable();
            $table->text('bio')->nullable();
            $table->text('motivation');
            $table->string('expertise_topics', 255)->nullable();
            $table->string('portfolio_url', 255)->nullable();
            $table->text('social_links')->nullable();
            $table->timestamp('consent_accepted_at')->nullable();
            $table->string('consent_version', 50)->nullable();
            $table->string('consent_text_hash', 64)->nullable();
            $table->boolean('consent_originality')->default(false);
            $table->boolean('consent_sources')->default(false);
            $table->boolean('consent_no_plagiarism')->default(false);
            $table->boolean('consent_editorial_process')->default(false);
            $table->boolean('consent_no_publish_guarantee')->default(false);
            $table->timestamp('submitted_at')->nullable();
            $table->unsignedBigInteger('reviewed_by')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('review_notes')->nullable();
            $table->timestamps();
        });
        // categories table not needed but some routes/views may not be touched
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

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Reader Satu',
            'phone' => '08123456789',
            'occupation' => 'Wartawan Lepas',
            'organization' => 'Komunitas',
            'bio' => 'Bio singkat',
            'motivation' => 'Saya ingin berkontribusi menulis berita lokal dengan akurat.',
            'expertise_topics' => 'Pendidikan, lingkungan',
            'portfolio_url' => 'https://example.com/portfolio',
            'consent_version' => ContributorApplication::CONSENT_VERSION,
            'consent_terms' => '1',
            'consent_originality' => '1',
            'consent_sources' => '1',
            'consent_no_plagiarism' => '1',
            'consent_editorial_process' => '1',
            'consent_no_publish_guarantee' => '1',
        ], $overrides);
    }

    public function test_guest_cannot_submit_contributor_application(): void
    {
        $this->post(route('reader.contributor.apply.store'), $this->validPayload())
            ->assertRedirect(route('reader.login'));
    }

    public function test_reader_can_submit_application_with_valid_consent(): void
    {
        $user = $this->makeUser('Reader', 'reader-apply@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $response = $this->actingAs($user)->post(route('reader.contributor.apply.store'), $this->validPayload());
        $response->assertRedirect(route('reader.contributor.status'));

        $app = ContributorApplication::query()->first();
        $this->assertNotNull($app);
        $this->assertSame($user->id, $app->user_id);
        $this->assertSame('pending', $app->status);
        $this->assertSame(ContributorApplication::CONSENT_VERSION, $app->consent_version);
        $this->assertNotNull($app->consent_accepted_at);
        $this->assertNotNull($app->consent_text_hash);
        $this->assertTrue($app->consent_originality);
        $this->assertFalse($user->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));
    }

    public function test_consent_is_required(): void
    {
        $user = $this->makeUser('Reader2', 'reader2@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $payload = $this->validPayload();
        unset($payload['consent_terms']);
        $this->actingAs($user)->post(route('reader.contributor.apply.store'), $payload)
            ->assertSessionHasErrors('consent_terms');
        $this->assertSame(0, ContributorApplication::count());
    }

    public function test_invalid_consent_version_is_rejected(): void
    {
        $user = $this->makeUser('Reader3', 'reader3@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $this->actingAs($user)->post(route('reader.contributor.apply.store'), $this->validPayload([
            'consent_version' => 'v0-hacked',
        ]))->assertSessionHasErrors('consent_version');
        $this->assertSame(0, ContributorApplication::count());
    }

    public function test_duplicate_pending_application_is_rejected(): void
    {
        $user = $this->makeUser('Reader4', 'reader4@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);
        ContributorApplication::create([
            'user_id' => $user->id,
            'status' => 'pending',
            'full_name' => 'Reader4',
            'motivation' => 'Sudah ada',
            'submitted_at' => now(),
            'consent_version' => ContributorApplication::CONSENT_VERSION,
        ]);

        $this->actingAs($user)->post(route('reader.contributor.apply.store'), $this->validPayload())
            ->assertRedirect(route('reader.contributor.status'));
        $this->assertSame(1, ContributorApplication::count());
    }

    public function test_user_cannot_view_other_users_application_status_data(): void
    {
        $a = $this->makeUser('A', 'a@example.test');
        $b = $this->makeUser('B', 'b@example.test');
        $this->assignRole($a, Rbac::ROLE_READER);
        $this->assignRole($b, Rbac::ROLE_READER);
        ContributorApplication::create([
            'user_id' => $a->id, 'status' => 'pending', 'full_name' => 'A', 'motivation' => 'A motivation', 'submitted_at' => now(),
            'consent_version' => ContributorApplication::CONSENT_VERSION,
        ]);

        $response = $this->actingAs($b)->get(route('reader.contributor.status'));
        $response->assertOk();
        $response->assertDontSee('A motivation');
        $response->assertDontSee('a@example.test');
    }

    public function test_reader_cannot_fake_approve_own_application(): void
    {
        $user = $this->makeUser('Reader5', 'reader5@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);
        $app = ContributorApplication::create([
            'user_id' => $user->id, 'status' => 'pending', 'full_name' => 'Reader5', 'motivation' => 'x', 'submitted_at' => now(),
        ]);

        $this->actingAs($user)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'approve',
            'reason' => 'self approve',
        ])->assertStatus(403);

        $this->assertSame('pending', $app->fresh()->status);
        $this->assertFalse($user->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));
    }

    public function test_reviewer_without_permission_is_denied(): void
    {
        $reporter = $this->makeUser('Reporter', 'reporter@example.test');
        $this->assignRole($reporter, Rbac::ROLE_REPORTER);
        $applicant = $this->makeUser('Applicant', 'applicant@example.test');
        $app = ContributorApplication::create([
            'user_id' => $applicant->id, 'status' => 'pending', 'full_name' => 'Applicant', 'motivation' => 'x', 'submitted_at' => now(),
        ]);

        $this->actingAs($reporter)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'approve',
            'reason' => 'ok',
        ])->assertStatus(403);
    }

    public function test_technical_admin_cannot_approve_contributor_application(): void
    {
        $tech = $this->makeUser('Tech', 'tech@example.test');
        $this->assignRole($tech, Rbac::ROLE_TECH_ADMIN);
        $applicant = $this->makeUser('Applicant2', 'applicant2@example.test');
        $app = ContributorApplication::create([
            'user_id' => $applicant->id, 'status' => 'pending', 'full_name' => 'Applicant2', 'motivation' => 'x', 'submitted_at' => now(),
        ]);

        $this->actingAs($tech)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'approve',
            'reason' => 'tech tries',
        ])->assertStatus(403);

        $this->assertSame('pending', $app->fresh()->status);
        $this->assertFalse($applicant->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));
    }

    public function test_editor_can_approve_pending_application(): void
    {
        $editor = $this->makeUser('EditorApprove', 'editor-approve@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);
        $this->makeUser('placeholder', 'placeholder@example.test'); // noise
        Role::firstOrCreate(['name' => Rbac::ROLE_CONTRIBUTOR, 'guard_name' => 'web']);
        $applicant = $this->makeUser('Applicant3', 'applicant3@example.test');
        $this->assignRole($applicant, Rbac::ROLE_READER);
        $app = ContributorApplication::create([
            'user_id' => $applicant->id, 'status' => 'pending', 'full_name' => 'Applicant3', 'motivation' => 'motivasi', 'submitted_at' => now(),
            'consent_version' => ContributorApplication::CONSENT_VERSION,
            'consent_text_hash' => hash('sha256', 'x'),
            'consent_accepted_at' => now(),
        ]);

        $response = $this->actingAs($editor)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'approve',
            'reason' => 'Layak sebagai kontributor',
        ]);
        $response->assertRedirect();

        $app->refresh();
        $this->assertSame('approved', $app->status);
        $this->assertSame($editor->id, $app->reviewed_by);
        $this->assertNotNull($app->reviewed_at);
        $this->assertTrue($applicant->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));
        $this->assertFalse($applicant->fresh()->canPublish());
        $this->assertFalse($applicant->fresh()->hasPermission('editorial.approve'));

        $log = ActivityLog::query()->where('description', 'Pengajuan kontributor disetujui')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame('contributor.application_approved', $log->properties['action'] ?? null);
        $this->assertSame('Layak sebagai kontributor', $log->properties['reason'] ?? null);
    }

    public function test_rejection_requires_reason_and_records_audit(): void
    {
        $editor = $this->makeUser('EditorReject', 'editor-reject@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);
        $applicant = $this->makeUser('Applicant4', 'applicant4@example.test');
        $app = ContributorApplication::create([
            'user_id' => $applicant->id, 'status' => 'pending', 'full_name' => 'Applicant4', 'motivation' => 'motivasi', 'submitted_at' => now(),
        ]);

        $this->actingAs($editor)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'reject',
            'reason' => '',
        ])->assertSessionHasErrors('reason');

        $this->actingAs($editor)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'reject',
            'reason' => 'Data belum memadai',
        ])->assertRedirect();

        $app->refresh();
        $this->assertSame('rejected', $app->status);
        $this->assertFalse($applicant->fresh()->hasRole(Rbac::ROLE_CONTRIBUTOR));
        $log = ActivityLog::query()->where('description', 'Pengajuan kontributor ditolak')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame('contributor.application_rejected', $log->properties['action'] ?? null);
    }

    public function test_self_approval_is_blocked(): void
    {
        $editor = $this->makeUser('EditorSelf', 'editor-self@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);
        $app = ContributorApplication::create([
            'user_id' => $editor->id, 'status' => 'pending', 'full_name' => 'EditorSelf', 'motivation' => 'mau jadi kontributor', 'submitted_at' => now(),
        ]);

        $this->actingAs($editor)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'approve',
            'reason' => 'mau approve diri sendiri',
        ])->assertSessionHasErrors('decision');

        $this->assertSame('pending', $app->fresh()->status);
    }

    public function test_invalid_status_transition_is_rejected(): void
    {
        $editor = $this->makeUser('Editor2', 'editor2@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);
        $applicant = $this->makeUser('Applicant5', 'applicant5@example.test');
        $app = ContributorApplication::create([
            'user_id' => $applicant->id, 'status' => 'rejected', 'full_name' => 'Applicant5', 'motivation' => 'motivasi', 'submitted_at' => now(),
        ]);

        $this->actingAs($editor)->put(route('admin.contributor-applications.review', $app), [
            'decision' => 'approve',
            'reason' => 'coba ubah',
        ])->assertSessionHasErrors('decision');

        $this->assertSame('rejected', $app->fresh()->status);
    }

    public function test_rate_limit_blocks_excessive_submissions(): void
    {
        $user = $this->makeUser('Rate', 'rate@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        for ($i = 0; $i < 3; $i++) {
            RateLimiter::hit('contributor-apply:'.$user->id, 60 * 30);
        }

        $this->actingAs($user)->post(route('reader.contributor.apply.store'), $this->validPayload())
            ->assertSessionHasErrors('application');
        $this->assertSame(0, ContributorApplication::count());
    }

    public function test_audit_does_not_store_secret_values(): void
    {
        $user = $this->makeUser('Audit', 'audit@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $payload = $this->validPayload();
        $payload['password'] = 'SECRET';
        $payload['token'] = 'SECRET_TOKEN';
        $this->actingAs($user)->post(route('reader.contributor.apply.store'), $payload)->assertRedirect();

        $logs = ActivityLog::all();
        $this->assertNotEmpty($logs);
        $json = json_encode($logs->pluck('properties')->all());
        $this->assertStringNotContainsString('SECRET_TOKEN', $json);
    }
}
