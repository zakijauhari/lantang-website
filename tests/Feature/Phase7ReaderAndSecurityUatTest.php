<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase7ReaderAndSecurityUatTest extends TestCase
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
        Schema::create('role_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->unsignedBigInteger('role_id');
            $table->primary(['permission_id', 'role_id']);
        });
        Schema::create('model_has_permissions', function (Blueprint $table) {
            $table->unsignedBigInteger('permission_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['permission_id', 'model_id', 'model_type']);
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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 36)->nullable();
            $table->unsignedBigInteger('author_id');
            $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('featured_image_id')->nullable();
            $table->string('type', 20)->default('news');
            $table->string('status', 30)->default('draft');
            $table->string('title');
            $table->string('slug', 280)->unique();
            $table->text('excerpt')->nullable();
            $table->longText('body')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->boolean('is_breaking')->default(false);
            $table->unsignedSmallInteger('reading_time')->default(0);
            $table->unsignedBigInteger('view_count')->default(0);
            $table->boolean('allow_comments')->default(false);
            $table->string('language', 5)->default('id');
            $table->timestamp('published_at')->nullable();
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
        Schema::create('article_tag', function (Blueprint $table) {
            $table->unsignedBigInteger('article_id');
            $table->unsignedBigInteger('tag_id');
            $table->primary(['article_id', 'tag_id']);
        });
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('article_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('author_name', 120)->nullable();
            $table->string('author_email', 190)->nullable();
            $table->text('body');
            $table->string('status', 20)->default('pending');
            $table->string('ip_hash', 64)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->unsignedBigInteger('approved_by')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('type', 30)->default('contact');
            $table->string('name', 120)->nullable();
            $table->string('email', 190)->nullable();
            $table->string('subject', 200)->nullable();
            $table->text('message')->nullable();
            $table->string('status', 20)->default('new');
            $table->string('ip_hash', 64)->nullable();
            $table->timestamps();
        });
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('disk', 30)->default('public');
            $table->string('directory')->nullable();
            $table->string('file_name');
            $table->string('mime_type', 100)->nullable();
            $table->string('extension', 20)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->string('alt_text')->nullable();
            $table->string('title')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    private function makeUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'Reader',
            'email' => Str::lower(Str::random(8)).'@example.test',
            'password' => Hash::make('Password123!'),
            'status' => 'active',
        ], $overrides));
    }

    private function makeArticle(array $overrides = []): Article
    {
        $author = User::first() ?: $this->makeUser(['name' => 'Author', 'email' => 'author@example.test']);
        $cat = Category::first() ?: Category::create(['name' => 'Nasional', 'slug' => 'nasional', 'is_active' => true]);
        return Article::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'author_id' => $author->id,
            'category_id' => $cat->id,
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji-'.Str::lower(Str::random(4)),
            'excerpt' => 'Ringkasan',
            'body' => '<p>Isi</p>',
            'status' => 'published',
            'type' => 'news',
            'published_at' => now()->subMinute(),
        ], $overrides));
    }

    public function test_register_rejects_duplicate_email_and_invalid_data(): void
    {
        $this->makeUser(['email' => 'ada@example.test']);
        $this->post('/register', [
            'name' => 'A',
            'email' => 'ada@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ])->assertSessionHasErrors(['email']);
    }

    public function test_login_rejects_invalid_credentials_and_inactive_account(): void
    {
        $user = $this->makeUser(['email' => 'inactive@example.test', 'status' => 'suspended']);
        $this->post('/login', ['email' => 'inactive@example.test', 'password' => 'Password123!'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();

        $active = $this->makeUser(['email' => 'active@example.test']);
        $this->post('/login', ['email' => 'active@example.test', 'password' => 'salah'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_reader_can_logout(): void
    {
        $user = $this->makeUser(['email' => 'logout@example.test']);
        $this->actingAs($user)->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_contact_rate_limit_blocks_after_limit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/kontak', [
                'name' => 'Uji',
                'email' => 'uji@example.test',
                'subject' => 'Subjek '.$i,
                'message' => 'Pesan uji yang cukup panjang.',
            ])->assertRedirect();
        }
        $response = $this->post('/kontak', [
            'name' => 'Uji',
            'email' => 'uji@example.test',
            'subject' => 'Subjek ke-6',
            'message' => 'Pesan uji yang cukup panjang.',
        ]);
        $this->assertTrue(in_array($response->status(), [302, 429], true));
        $this->assertSame(5, ContactMessage::count());
    }

    public function test_scheduled_article_not_public(): void
    {
        $this->makeArticle(['slug' => 'scheduled', 'title' => 'Scheduled', 'status' => 'scheduled', 'published_at' => now()->addDay()]);
        $this->get('/artikel/scheduled')->assertStatus(404);
    }
}
