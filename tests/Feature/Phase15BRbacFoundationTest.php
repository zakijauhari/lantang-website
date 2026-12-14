<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use App\Support\Rbac;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase15BRbacFoundationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        $this->createSchema();
    }

    private function createSchema(): void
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

    private function assignRole(User $user, string $roleName): void
    {
        $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
        DB::table('model_has_roles')->insertOrIgnore([
            'role_id' => $role->id,
            'model_type' => User::class,
            'model_id' => $user->id,
        ]);
        $user->unsetRelation('roles');
    }

    private function makeCategory(): Category
    {
        return Category::create(['name' => 'Nasional', 'slug' => 'nasional-'.Str::lower(Str::random(4)), 'is_active' => true]);
    }

    private function makeArticle(User $author, Category $category, array $overrides = []): Article
    {
        return Article::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'author_id' => $author->id,
            'category_id' => $category->id,
            'title' => 'Judul '.Str::random(4),
            'slug' => 'judul-'.Str::lower(Str::random(8)),
            'excerpt' => 'x',
            'body' => '<p>body</p>',
            'status' => 'draft',
            'type' => 'news',
        ], $overrides));
    }

    public function test_reader_cannot_access_admin_dashboard(): void
    {
        $reader = $this->makeUser('Reader', 'reader@example.test');
        $this->assignRole($reader, Rbac::ROLE_READER);

        $this->actingAs($reader)->get('/admin')->assertStatus(403);
    }

    public function test_reader_cannot_access_admin_articles_endpoints(): void
    {
        $reader = $this->makeUser('Reader2', 'reader2@example.test');
        $this->assignRole($reader, Rbac::ROLE_READER);

        $this->actingAs($reader)->get('/admin/articles')->assertStatus(403);
        $this->actingAs($reader)->post('/admin/articles', [])->assertStatus(403);
    }

    public function test_contributor_cannot_access_other_users_article(): void
    {
        $a = $this->makeUser('Contrib A', 'a@example.test');
        $b = $this->makeUser('Contrib B', 'b@example.test');
        $this->assignRole($a, Rbac::ROLE_CONTRIBUTOR);
        $this->assignRole($b, Rbac::ROLE_CONTRIBUTOR);
        $cat = $this->makeCategory();
        $article = $this->makeArticle($a, $cat);

        $this->actingAs($b)->get(route('admin.articles.edit', $article))->assertStatus(403);
        $this->actingAs($b)->put(route('admin.articles.update', $article), [
            'title' => 'Hacked', 'slug' => $article->slug, 'excerpt' => 'x', 'body' => 'x',
            'category_id' => $cat->id, 'status' => 'draft',
        ])->assertStatus(403);
    }

    public function test_contributor_cannot_self_assign_role_via_profile_update(): void
    {
        $user = $this->makeUser('Contrib', 'contrib@example.test');
        $this->assignRole($user, Rbac::ROLE_CONTRIBUTOR);

        $this->actingAs($user)->put('/akun/profil', [
            'name' => 'Contrib',
            'bio' => 'ok',
            'role' => 'editor',
            'roles' => ['editor'],
            'is_admin' => 1,
        ])->assertRedirect('/akun/profil');

        $user->refresh();
        $this->assertFalse($user->hasRole(Rbac::ROLE_EDITOR));
        $this->assertTrue($user->hasRole(Rbac::ROLE_CONTRIBUTOR));
    }

    public function test_contributor_cannot_publish_own_article(): void
    {
        $user = $this->makeUser('Contrib2', 'contrib2@example.test');
        $this->assignRole($user, Rbac::ROLE_CONTRIBUTOR);
        $cat = $this->makeCategory();

        $this->actingAs($user)->post(route('admin.articles.store'), [
            'title' => 'Artikel Saya',
            'slug' => 'artikel-saya',
            'excerpt' => 'ringkasan',
            'body' => 'Isi artikel',
            'category_id' => $cat->id,
            'status' => 'published',
        ])->assertRedirect();

        $article = Article::where('slug', 'artikel-saya')->firstOrFail();
        $this->assertSame('review', $article->status);
        $this->assertNull($article->published_at);
    }

    public function test_contributor_cannot_approve_own_article(): void
    {
        $user = $this->makeUser('Contrib3', 'contrib3@example.test');
        $this->assignRole($user, Rbac::ROLE_CONTRIBUTOR);
        $cat = $this->makeCategory();

        $this->actingAs($user)->post(route('admin.articles.store'), [
            'title' => 'Artikel Approve',
            'slug' => 'artikel-approve',
            'excerpt' => 'ringkasan',
            'body' => 'Isi artikel',
            'category_id' => $cat->id,
            'status' => 'approved',
        ])->assertRedirect();

        $article = Article::where('slug', 'artikel-approve')->firstOrFail();
        $this->assertSame('review', $article->status);
        $this->assertNull($article->approved_at);
    }

    public function test_reporter_cannot_final_approve_without_permission(): void
    {
        $reporter = $this->makeUser('Reporter', 'reporter@example.test');
        $this->assignRole($reporter, Rbac::ROLE_REPORTER);

        $this->assertFalse($reporter->hasPermission('editorial.approve'));
        $this->assertFalse($reporter->hasPermission('editorial.publish'));
        $this->assertFalse($reporter->canPublish());
    }

    public function test_editor_does_not_get_final_publish_permission_automatically(): void
    {
        $editor = $this->makeUser('Editor', 'editor@example.test');
        $this->assignRole($editor, Rbac::ROLE_EDITOR);

        $this->assertTrue($editor->canAccessAdminArea());
        $this->assertTrue($editor->hasPermission('editorial.request_revision'));
        $this->assertFalse($editor->hasPermission('editorial.approve'));
        $this->assertFalse($editor->hasPermission('editorial.publish'));
        $this->assertFalse($editor->canPublish());
    }

    public function test_editor_in_chief_can_publish_non_owned_article(): void
    {
        $eic = $this->makeUser('EIC', 'eic@example.test');
        $author = $this->makeUser('Author', 'author@example.test');
        $this->assignRole($eic, Rbac::ROLE_EIC);
        $this->assignRole($author, Rbac::ROLE_CONTRIBUTOR);
        $cat = $this->makeCategory();
        $article = $this->makeArticle($author, $cat, ['status' => 'review']);

        $this->actingAs($eic)->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => 'x',
            'body' => '<p>body</p>',
            'category_id' => $cat->id,
            'status' => 'published',
        ])->assertRedirect();

        $article->refresh();
        $this->assertSame('published', $article->status);
        $this->assertNotNull($article->published_at);
    }

    public function test_editor_in_chief_cannot_publish_own_article(): void
    {
        $eic = $this->makeUser('EIC2', 'eic2@example.test');
        $this->assignRole($eic, Rbac::ROLE_EIC);
        $cat = $this->makeCategory();
        $article = $this->makeArticle($eic, $cat, ['status' => 'review']);

        $response = $this->actingAs($eic)->put(route('admin.articles.update', $article), [
            'title' => $article->title,
            'slug' => $article->slug,
            'excerpt' => 'x',
            'body' => '<p>body</p>',
            'category_id' => $cat->id,
            'status' => 'published',
        ]);
        $response->assertRedirect();

        $article->refresh();
        $this->assertNotSame('published', $article->status);
        $this->assertSame('review', $article->status);
    }

    public function test_technical_admin_does_not_get_editorial_approval_permission(): void
    {
        $tech = $this->makeUser('Tech', 'tech@example.test');
        $this->assignRole($tech, Rbac::ROLE_TECH_ADMIN);

        $this->assertTrue($tech->canAccessAdminArea());
        $this->assertTrue($tech->hasPermission('settings.manage'));
        $this->assertFalse($tech->hasPermission('editorial.approve'));
        $this->assertFalse($tech->hasPermission('editorial.publish'));
        $this->assertFalse($tech->hasPermission('editorial.request_revision'));
        $this->assertFalse($tech->canPublish());
    }

    public function test_fake_role_in_request_does_not_grant_access(): void
    {
        $user = $this->makeUser('FakeRole', 'fakerole@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $this->actingAs($user)
            ->withSession([])
            ->get('/admin/articles?role=editor_in_chief')
            ->assertStatus(403);

        $this->assertFalse($user->fresh()->hasRole(Rbac::ROLE_EIC));
    }

    public function test_mass_assignment_does_not_elevate_privilege_on_user_model(): void
    {
        $user = $this->makeUser('Mass', 'mass@example.test');
        $this->assignRole($user, Rbac::ROLE_READER);

        $user->fill([
            'role' => 'editor_in_chief',
            'is_admin' => 1,
            'permissions' => ['editorial.publish'],
        ])->save();
        $user->refresh();

        $this->assertFalse($user->hasRole(Rbac::ROLE_EIC));
        $this->assertFalse($user->canPublish());
        $this->assertFalse($user->hasPermission('editorial.publish'));
        $this->assertCount(1, DB::table('model_has_roles')->where('model_id', $user->id)->where('model_type', User::class)->get());
    }

    public function test_user_without_permission_is_denied_on_direct_admin_url(): void
    {
        $user = $this->makeUser('NoPerm', 'noperm@example.test');
        // no role
        $this->actingAs($user)->get('/admin/settings')->assertStatus(403);
        $this->actingAs($user)->get('/admin/articles')->assertStatus(403);
    }

    public function test_legacy_roles_keep_safe_access_compatibility(): void
    {
        $legacyAdmin = $this->makeUser('Legacy Admin', 'legacy-admin@example.test');
        $legacyPenulis = $this->makeUser('Legacy Penulis', 'legacy-penulis@example.test');
        $this->assignRole($legacyAdmin, 'administrator');
        $this->assignRole($legacyPenulis, 'penulis');

        $this->assertTrue($legacyAdmin->canAccessAdminArea());
        $this->assertTrue($legacyAdmin->hasPermission('settings.manage'));
        $this->assertFalse($legacyAdmin->canPublish(), 'Legacy admin must not auto-get final publish authority (owner decision).');

        $this->assertTrue($legacyPenulis->canAccessAdminArea());
        $this->assertTrue($legacyPenulis->hasPermission('article.create'));
        $this->assertFalse($legacyPenulis->canPublish());
    }
}
