<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Article;
use App\Models\Category;
use App\Models\ContributorApplication;
use App\Models\Role;
use App\Models\User;
use App\Support\Rbac;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase17CoreCompletionTest extends TestCase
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('name', 100);
            $table->string('slug', 120)->unique();
            $table->text('description')->nullable();
            $table->string('color', 7)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('show_in_menu')->default(false);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('tags', function (Blueprint $table) {
            $table->id();
            $table->string('name', 80);
            $table->string('slug', 100)->unique();
            $table->text('description')->nullable();
            $table->timestamps();
        });
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 36)->nullable();
            $table->unsignedBigInteger('author_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('featured_image_id')->nullable();
            $table->unsignedBigInteger('og_image_id')->nullable();
            $table->unsignedBigInteger('assigned_editor_id')->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->string('type', 20)->default('news');
            $table->string('status', 30)->default('draft');
            $table->string('title');
            $table->string('slug', 280)->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->text('source')->nullable();
            $table->text('disclosure')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->unsignedSmallInteger('reading_time')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->string('meta_title')->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('canonical_url', 500)->nullable();
            $table->string('robots', 40)->default('index,follow');
            $table->boolean('allow_comments')->default(false);
            $table->string('language', 5)->default('id');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->unsignedInteger('lock_version')->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('article_tag', function (Blueprint $table) {
            $table->unsignedBigInteger('article_id');
            $table->unsignedBigInteger('tag_id');
            $table->primary(['article_id', 'tag_id']);
        });
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('article_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->longText('body');
            $table->string('status', 20)->default('pending');
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->timestamps();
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
            $table->text('motivation');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    private function makeUser(string $name, string $email, string $role): User
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);
        $roleRow = Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        DB::table('model_has_roles')->insertOrIgnore([
            'role_id' => $roleRow->id,
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);
        $user->unsetRelation('roles');

        return $user;
    }

    private function category(): Category
    {
        return Category::create(['name' => 'Nasional', 'slug' => 'nasional-'.Str::lower(Str::random(5)), 'is_active' => true]);
    }

    private function article(User $author, Category $category, array $overrides = []): Article
    {
        return Article::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'author_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Judul '.Str::random(5),
            'slug' => 'judul-'.Str::lower(Str::random(8)),
            'excerpt' => 'ringkasan',
            'body' => '<p>Isi artikel</p>',
            'status' => 'draft',
            'type' => 'news',
        ], $overrides));
    }

    private function updatePayload(Article $article, string $status, array $overrides = []): array
    {
        return array_merge([
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => $article->excerpt ?: 'x',
            'body' => $article->body,
            'category_id' => $article->category_id,
            'status' => $status,
        ], $overrides);
    }

    public function test_eic_publish_of_reviewed_article_is_allowed_and_audited(): void
    {
        $author = $this->makeUser('Author', 'p17-author@example.test', Rbac::ROLE_CONTRIBUTOR);
        $eic = $this->makeUser('EIC', 'p17-eic@example.test', Rbac::ROLE_EIC);
        $article = $this->article($author, $this->category(), ['status' => 'review']);

        $this->actingAs($eic)->put(route('admin.articles.update', $article), $this->updatePayload($article, 'published', [
            'password' => 'SECRET_SHOULD_NOT_BE_LOGGED',
            'token' => 'TOKEN_SHOULD_NOT_BE_LOGGED',
        ]))->assertRedirect();

        $article->refresh();
        $this->assertSame('published', $article->status);
        $this->assertNotNull($article->published_at);
        $this->assertSame($eic->id, (int) $article->approved_by);

        $log = ActivityLog::query()->where('properties->action', 'editorial.status_transition')->latest('id')->first();
        $this->assertNotNull($log);
        $this->assertSame('editorial', $log->log_name);
        $this->assertSame('review', $log->properties['old']['status'] ?? null);
        $this->assertSame('published', $log->properties['new']['status'] ?? null);
        $json = json_encode($log->properties);
        $this->assertStringNotContainsString('SECRET_SHOULD_NOT_BE_LOGGED', $json);
        $this->assertStringNotContainsString('TOKEN_SHOULD_NOT_BE_LOGGED', $json);
    }

    public function test_direct_draft_to_published_transition_is_rejected(): void
    {
        $author = $this->makeUser('Author2', 'p17-author2@example.test', Rbac::ROLE_CONTRIBUTOR);
        $eic = $this->makeUser('EIC2', 'p17-eic2@example.test', Rbac::ROLE_EIC);
        $article = $this->article($author, $this->category(), ['status' => 'draft']);

        $this->actingAs($eic)->put(route('admin.articles.update', $article), $this->updatePayload($article, 'published'))
            ->assertSessionHasErrors('status');

        $this->assertSame('draft', $article->fresh()->status);
        $this->assertNull($article->fresh()->published_at);
    }

    public function test_technical_admin_cannot_publish_and_contributor_cannot_self_publish(): void
    {
        $author = $this->makeUser('Author3', 'p17-author3@example.test', Rbac::ROLE_CONTRIBUTOR);
        $tech = $this->makeUser('Tech', 'p17-tech@example.test', Rbac::ROLE_TECH_ADMIN);
        $article = $this->article($author, $this->category(), ['status' => 'review']);

        $this->actingAs($tech)->put(route('admin.articles.update', $article), $this->updatePayload($article, 'published'))
            ->assertStatus(403);
        $this->assertSame('review', $article->fresh()->status);
        $this->assertNull($article->fresh()->published_at);

        // Contributor may edit own draft, but cannot self-publish/approve.
        $own = $this->article($author, $this->category(), ['status' => 'draft']);
        $this->actingAs($author)->put(route('admin.articles.update', $own), $this->updatePayload($own, 'published'))
            ->assertRedirect();
        $this->assertSame('review', $own->fresh()->status);
        $this->assertNull($own->fresh()->published_at);
    }

    public function test_scheduled_publishing_requires_approval_is_idempotent_and_supports_dry_run(): void
    {
        $author = $this->makeUser('Author4', 'p17-author4@example.test', Rbac::ROLE_CONTRIBUTOR);
        $category = $this->category();

        $unapproved = $this->article($author, $category, [
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
        ]);
        $approved = $this->article($author, $category, [
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
            'approved_by' => 1,
            'approved_at' => now()->subHour(),
        ]);
        $future = $this->article($author, $category, [
            'status' => 'scheduled',
            'published_at' => now()->addDay(),
            'approved_by' => 1,
            'approved_at' => now()->subHour(),
        ]);

        $this->artisan('articles:publish-scheduled')->assertExitCode(0);
        $this->assertSame('scheduled', $unapproved->fresh()->status);
        $this->assertSame('published', $approved->fresh()->status);
        $this->assertSame('scheduled', $future->fresh()->status);

        $this->artisan('articles:publish-scheduled')->assertExitCode(0);
        $this->assertSame('published', $approved->fresh()->status);

        $dryRunCandidate = $this->article($author, $category, [
            'status' => 'scheduled',
            'published_at' => now()->subMinute(),
            'approved_by' => 1,
            'approved_at' => now()->subHour(),
        ]);
        $this->artisan('articles:publish-scheduled', ['--dry-run' => true])->assertExitCode(0);
        $this->assertSame('scheduled', $dryRunCandidate->fresh()->status);
    }

    public function test_advertorial_requires_disclosure_and_is_labeled_for_readers(): void
    {
        $author = $this->makeUser('Author5', 'p17-author5@example.test', Rbac::ROLE_CONTRIBUTOR);
        $eic = $this->makeUser('EIC5', 'p17-eic5@example.test', Rbac::ROLE_EIC);
        $category = $this->category();

        $this->actingAs($eic)->post(route('admin.articles.store'), [
            'title' => 'Advertorial Tanpa Disclosure',
            'slug' => 'advertorial-tanpa-disclosure',
            'body' => 'Konten',
            'category_id' => $category->id,
            'status' => 'draft',
            'type' => 'advertorial',
            'disclosure' => '',
        ])->assertSessionHasErrors('disclosure');
        $this->assertNull(Article::where('slug', 'advertorial-tanpa-disclosure')->first());

        $article = $this->article($author, $category, [
            'slug' => 'advertorial-berlabel',
            'title' => 'Advertorial Bersumber',
            'status' => 'published',
            'published_at' => now()->subMinute(),
            'type' => 'advertorial',
            'disclosure' => 'Konten ini dibiayai oleh pihak ketiga.',
        ]);

        $this->assertSame('KONTEN BERBAYAR — ADVERTORIAL', $article->advertorialLabel());
        $this->get(route('article.show', $article->slug))
            ->assertOk()
            ->assertSee('KONTEN BERBAYAR — ADVERTORIAL')
            ->assertSee('Konten ini dibiayai oleh pihak ketiga.');
    }

    public function test_regional_coverage_config_is_temporary_and_creates_no_schema(): void
    {
        $scopes = config('site.coverage_scopes');
        $this->assertIsArray($scopes);
        $this->assertSame(['lokal', 'kabupaten_kota', 'provinsi', 'nasional'], array_keys($scopes));
        $this->assertFalse(Schema::hasTable('regions'));
        $this->assertFalse(Schema::hasColumn('articles', 'region_id'));
    }

    public function test_technical_admin_cannot_review_contributor_applications(): void
    {
        $tech = $this->makeUser('Tech2', 'p17-tech2@example.test', Rbac::ROLE_TECH_ADMIN);
        $applicant = $this->makeUser('Applicant', 'p17-applicant@example.test', Rbac::ROLE_READER);
        $application = ContributorApplication::create([
            'user_id' => $applicant->id,
            'status' => 'pending',
            'full_name' => $applicant->name,
            'motivation' => 'motivasi',
            'submitted_at' => now(),
        ]);

        $this->actingAs($tech)->get(route('admin.contributor-applications.index'))->assertStatus(403);
        $this->actingAs($tech)->get(route('admin.contributor-applications.show', $application))->assertStatus(403);
        $this->assertSame('pending', $application->fresh()->status);
    }

    public function test_contributor_cannot_edit_own_article_after_editorial_lock(): void
    {
        $author = $this->makeUser('ContribLock', 'p17-lock@example.test', Rbac::ROLE_CONTRIBUTOR);
        $editor = $this->makeUser('EditorLock', 'p17-editorlock@example.test', Rbac::ROLE_EDITOR);
        $category = $this->category();

        foreach (['review', 'approved', 'scheduled', 'published', 'archived'] as $status) {
            $article = $this->article($author, $category, [
                'status' => $status,
                'published_at' => in_array($status, ['published', 'scheduled'], true) ? now()->subMinute() : null,
                'approved_by' => in_array($status, ['approved', 'scheduled', 'published'], true) ? $editor->id : null,
                'approved_at' => in_array($status, ['approved', 'scheduled', 'published'], true) ? now() : null,
            ]);

            $this->actingAs($author)->put(route('admin.articles.update', $article), $this->updatePayload($article, $status, [
                'title' => 'Diubah Kontributor',
            ]))->assertStatus(403);

            $this->assertSame($article->title, $article->fresh()->title, "Contributor must not edit own {$status} article.");
        }

        $draft = $this->article($author, $category, ['status' => 'draft']);
        $this->actingAs($author)->put(route('admin.articles.update', $draft), $this->updatePayload($draft, 'draft', [
            'title' => 'Draft boleh diubah',
        ]))->assertRedirect();
        $this->assertSame('Draft boleh diubah', $draft->fresh()->title);
    }

    public function test_contributor_article_index_is_scoped_to_own_articles_only(): void
    {
        $contributor = $this->makeUser('ContribIdx', 'p19-contrib-idx@example.test', Rbac::ROLE_CONTRIBUTOR);
        $other = $this->makeUser('OtherAuthor', 'p19-other@example.test', Rbac::ROLE_EDITOR);
        $category = $this->category();

        $own = $this->article($contributor, $category, ['status' => 'draft', 'title' => 'OWN_ARTICLE_VISIBLE']);
        $foreign = $this->article($other, $category, ['status' => 'review', 'title' => 'FOREIGN_ARTICLE_HIDDEN']);

        $response = $this->actingAs($contributor)->get(route('admin.articles.index'));
        $response->assertOk();
        $response->assertSee('OWN_ARTICLE_VISIBLE');
        $response->assertDontSee('FOREIGN_ARTICLE_HIDDEN');
    }
}
