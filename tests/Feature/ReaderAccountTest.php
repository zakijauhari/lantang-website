<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ReaderAccountTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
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
            $table->string('guard_name');
            $table->timestamps();
        });
        Schema::create('model_has_roles', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id');
            $table->string('model_type');
            $table->unsignedBigInteger('model_id');
            $table->primary(['role_id', 'model_id', 'model_type']);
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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->string('uuid', 36)->nullable();
            $table->string('disk', 30)->default('local');
            $table->string('directory')->nullable();
            $table->string('filename')->nullable();
            $table->string('original_name')->nullable();
            $table->string('mime_type', 100)->nullable();
            $table->string('extension', 10)->nullable();
            $table->unsignedBigInteger('size_bytes')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->string('alt_text')->nullable();
            $table->text('caption')->nullable();
            $table->string('credit')->nullable();
            $table->text('focal_point')->nullable();
            $table->text('conversions')->nullable();
            $table->string('checksum', 64)->nullable();
            $table->unsignedBigInteger('uploaded_by')->nullable();
            $table->unsignedBigInteger('folder_id')->nullable();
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

    private function makeUser(string $name = 'Reader', string $email = 'reader@example.test'): User
    {
        return User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make('Password123!'),
            'status' => 'active',
        ]);
    }

    private function assignRole(User $user, string $role): void
    {
        $r = Role::firstOrCreate(['name' => $role, 'guard_name' => 'web']);
        DB::table('model_has_roles')->insertOrIgnore(['role_id' => $r->id, 'model_type' => User::class, 'model_id' => $user->id]);
    }

    private function makePublishedArticle(): Article
    {
        $author = $this->makeUser('Author', 'author@example.test');
        $cat = Category::create(['name' => 'Nasional', 'slug' => 'nasional', 'is_active' => true]);
        return Article::create([
            'uuid' => (string) \Illuminate\Support\Str::uuid(),
            'author_id' => $author->id,
            'category_id' => $cat->id,
            'title' => 'Artikel Uji',
            'slug' => 'artikel-uji',
            'excerpt' => 'Ringkasan',
            'body' => '<p>Isi artikel</p>',
            'status' => 'published',
            'type' => 'news',
            'published_at' => now()->subMinute(),
        ]);
    }

    public function test_guest_cannot_open_reader_account(): void
    {
        $this->get('/akun')->assertRedirect(route('reader.login'));
    }

    public function test_guest_cannot_open_bookmark_page(): void
    {
        $this->get('/akun/bookmark')->assertRedirect(route('reader.login'));
    }

    public function test_guest_cannot_post_comment(): void
    {
        $article = $this->makePublishedArticle();
        $this->post(route('reader.comments.store', $article->slug), ['body' => 'Halo'])
            ->assertRedirect(route('reader.login'));
    }

    public function test_reader_can_register_and_gets_reader_role_only(): void
    {
        $res = $this->post(route('reader.register.submit'), [
            'name' => 'Pembaca Baru',
            'email' => 'pembaca@example.test',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);
        $res->assertRedirect(route('reader.account'));
        $user = User::where('email', 'pembaca@example.test')->first();
        $this->assertNotNull($user);
        $this->assertTrue($user->hasRole('reader'));
        $this->assertFalse($user->isAdmin());
    }

    public function test_reader_cannot_open_admin_dashboard(): void
    {
        $reader = $this->makeUser();
        $this->assignRole($reader, 'reader');
        $this->actingAs($reader)->get('/admin')->assertStatus(403);
    }

    public function test_reader_cannot_change_role_via_profile_update(): void
    {
        $reader = $this->makeUser();
        $this->assignRole($reader, 'reader');
        $this->actingAs($reader)->put(route('reader.profile.update'), [
            'name' => 'Nama Baru',
            'role' => 'super_admin',
            'status' => 'admin',
        ])->assertRedirect(route('reader.profile.edit'));
        $reader->refresh();
        $this->assertSame('Nama Baru', $reader->name);
        $this->assertTrue($reader->hasRole('reader'));
        $this->assertFalse($reader->hasRole('super_admin'));
        $this->assertSame('active', $reader->status);
    }

    public function test_reader_can_post_comment_as_pending_and_xss_is_sanitized(): void
    {
        $article = $this->makePublishedArticle();
        $reader = $this->makeUser('Pembaca', 'pembaca2@example.test');
        $this->assignRole($reader, 'reader');

        $res = $this->actingAs($reader)->post(route('reader.comments.store', $article->slug), [
            'body' => '<script>alert(1)</script> Halo <b>aman</b>',
        ]);
        $res->assertRedirect();

        $comment = Comment::first();
        $this->assertNotNull($comment);
        $this->assertSame($reader->id, (int) $comment->user_id);
        $this->assertSame('pending', $comment->status);
        $this->assertStringNotContainsString('<script', strtolower($comment->body));
        $this->assertStringNotContainsString('<b>', strtolower($comment->body));
        $this->assertStringContainsString('Halo', $comment->body);
    }

    public function test_reader_cannot_edit_or_delete_other_users_comment(): void
    {
        $article = $this->makePublishedArticle();
        $a = $this->makeUser('A', 'a@example.test');
        $b = $this->makeUser('B', 'b@example.test');
        $this->assignRole($a, 'reader');
        $this->assignRole($b, 'reader');
        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $a->id,
            'author_name' => $a->name,
            'author_email' => $a->email,
            'body' => 'Komentar A',
            'status' => 'pending',
        ]);

        $this->actingAs($b)->put(route('reader.comments.update', $comment), ['body' => 'Diubah B'])->assertStatus(403);
        $this->actingAs($b)->delete(route('reader.comments.destroy', $comment))->assertStatus(403);
        $this->assertSame('Komentar A', $comment->fresh()->body);
    }

    public function test_profile_photo_rejects_invalid_file_type(): void
    {
        $reader = $this->makeUser();
        $this->assignRole($reader, 'reader');
        $file = \Illuminate\Http\UploadedFile::fake()->create('avatar.pdf', 100, 'application/pdf');
        $res = $this->actingAs($reader)->put(route('reader.profile.update'), [
            'name' => 'Reader',
            'avatar' => $file,
        ]);
        $res->assertSessionHasErrors('avatar');
    }
}
