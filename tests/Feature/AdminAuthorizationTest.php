<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->createMinimalSchema();
    }

    private function createMinimalSchema(): void
    {
        if (!Schema::hasTable('users')) {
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
        }
        if (!Schema::hasTable('roles')) {
            Schema::create('roles', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('permissions')) {
            Schema::create('permissions', function (Blueprint $table) {
                $table->id();
                $table->string('name');
                $table->string('guard_name');
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('model_has_roles')) {
            Schema::create('model_has_roles', function (Blueprint $table) {
                $table->unsignedBigInteger('role_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->primary(['role_id', 'model_id', 'model_type']);
            });
        }
        if (!Schema::hasTable('model_has_permissions')) {
            Schema::create('model_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->string('model_type');
                $table->unsignedBigInteger('model_id');
                $table->primary(['permission_id', 'model_id', 'model_type']);
            });
        }
        if (!Schema::hasTable('role_has_permissions')) {
            Schema::create('role_has_permissions', function (Blueprint $table) {
                $table->unsignedBigInteger('permission_id');
                $table->unsignedBigInteger('role_id');
                $table->primary(['permission_id', 'role_id']);
            });
        }
        if (!Schema::hasTable('categories')) {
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
        }
        if (!Schema::hasTable('tags')) {
            Schema::create('tags', function (Blueprint $table) {
                $table->id();
                $table->string('name', 80);
                $table->string('slug', 100)->unique();
                $table->text('description')->nullable();
                $table->timestamps();
            });
        }
        if (!Schema::hasTable('articles')) {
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
        }
        if (!Schema::hasTable('article_tag')) {
            Schema::create('article_tag', function (Blueprint $table) {
                $table->unsignedBigInteger('article_id');
                $table->unsignedBigInteger('tag_id');
                $table->primary(['article_id', 'tag_id']);
            });
        }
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
    }

    public function test_guest_is_redirected_from_admin_dashboard(): void
    {
        $response = $this->get('/admin');
        $response->assertRedirect(route('admin.login'));
    }

    public function test_guest_is_redirected_from_admin_articles(): void
    {
        $response = $this->get('/admin/articles');
        $response->assertRedirect(route('admin.login'));
    }

    public function test_inactive_admin_user_is_blocked(): void
    {
        $user = $this->makeUser('Inactive', 'inactive@example.test', 'inactive');
        $this->assignRole($user, 'super_admin');

        $response = $this->actingAs($user)->get('/admin');
        $response->assertRedirect(route('admin.login'));
    }

    public function test_user_without_admin_role_gets_403(): void
    {
        $user = $this->makeUser('NoRole', 'norole@example.test', 'active');
        $response = $this->actingAs($user)->get('/admin');
        $response->assertStatus(403);
    }

    public function test_penulis_cannot_publish_article_and_status_is_downgraded(): void
    {
        $penulis = $this->makeUser('Penulis', 'penulis@example.test');
        $this->assignRole($penulis, 'penulis');
        $category = Category::create(['name' => 'Nasional', 'slug' => 'nasional', 'is_active' => true]);

        $response = $this->actingAs($penulis)->post(route('admin.articles.store'), [
            'title' => 'Artikel Penulis',
            'slug' => 'artikel-penulis',
            'excerpt' => 'ringkasan',
            'body' => 'Isi artikel',
            'category_id' => $category->id,
            'status' => 'published',
        ]);

        $response->assertRedirect();
        $article = Article::where('slug', 'artikel-penulis')->first();
        $this->assertNotNull($article);
        $this->assertSame('review', $article->status);
        $this->assertNull($article->published_at);
    }

    public function test_penulis_cannot_edit_other_users_article(): void
    {
        $penulisA = $this->makeUser('Penulis A', 'a@example.test');
        $this->assignRole($penulisA, 'penulis');
        $penulisB = $this->makeUser('Penulis B', 'b@example.test');
        $this->assignRole($penulisB, 'penulis');
        $category = Category::create(['name' => 'Ekonomi', 'slug' => 'ekonomi', 'is_active' => true]);

        $article = Article::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'author_id' => $penulisA->id,
            'category_id' => $category->id,
            'title' => 'Milik A',
            'slug' => 'milik-a',
            'excerpt' => 'x',
            'body' => 'body',
            'status' => 'draft',
            'type' => 'news',
        ]);

        $response = $this->actingAs($penulisB)->put(route('admin.articles.update', $article), [
            'title' => 'Diubah B',
            'slug' => 'milik-a',
            'excerpt' => 'x',
            'body' => 'body',
            'category_id' => $category->id,
            'status' => 'draft',
        ]);

        $response->assertStatus(403);
        $this->assertSame('Milik A', $article->fresh()->title);
    }

    public function test_penulis_cannot_delete_other_users_article(): void
    {
        $penulisA = $this->makeUser('Penulis A2', 'a2@example.test');
        $this->assignRole($penulisA, 'penulis');
        $penulisB = $this->makeUser('Penulis B2', 'b2@example.test');
        $this->assignRole($penulisB, 'penulis');
        $category = Category::create(['name' => 'Hukum', 'slug' => 'hukum', 'is_active' => true]);

        $article = Article::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'author_id' => $penulisA->id,
            'category_id' => $category->id,
            'title' => 'Milik A2',
            'slug' => 'milik-a2',
            'excerpt' => 'x',
            'body' => 'body',
            'status' => 'draft',
            'type' => 'news',
        ]);

        $response = $this->actingAs($penulisB)->delete(route('admin.articles.destroy', $article));
        $response->assertStatus(403);
        $this->assertNotNull(Article::where('slug', 'milik-a2')->first());
    }

    public function test_editor_does_not_get_super_admin_only_setting_access(): void
    {
        $editor = $this->makeUser('Editor', 'editor@example.test');
        $this->assignRole($editor, 'editor');

        $response = $this->actingAs($editor)->get(route('admin.settings.index'));
        $response->assertStatus(403);
    }
}
