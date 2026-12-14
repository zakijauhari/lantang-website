<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class Phase10SecurityVerificationTest extends TestCase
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
            $table->id(); $table->string('name'); $table->string('slug',140)->nullable(); $table->string('username',60)->nullable();
            $table->string('email')->unique(); $table->timestamp('email_verified_at')->nullable(); $table->string('bio',1000)->nullable();
            $table->string('job_title',120)->nullable(); $table->string('phone',30)->nullable(); $table->text('social_links')->nullable();
            $table->unsignedBigInteger('avatar_media_id')->nullable(); $table->string('status',20)->default('active');
            $table->timestamp('suspended_at')->nullable(); $table->string('suspension_reason')->nullable();
            $table->timestamp('last_login_at')->nullable(); $table->string('last_login_ip_hash',64)->nullable();
            $table->string('password'); $table->rememberToken(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('roles', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('guard_name')->default('web'); $table->timestamps(); });
        Schema::create('model_has_roles', function (Blueprint $table) { $table->unsignedBigInteger('role_id'); $table->string('model_type'); $table->unsignedBigInteger('model_id'); $table->primary(['role_id','model_id','model_type']); });
        Schema::create('permissions', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('guard_name')->default('web'); $table->timestamps(); });
        Schema::create('model_has_permissions', function (Blueprint $table) { $table->unsignedBigInteger('permission_id'); $table->string('model_type'); $table->unsignedBigInteger('model_id'); $table->primary(['permission_id','model_id','model_type']); });
        Schema::create('role_has_permissions', function (Blueprint $table) { $table->unsignedBigInteger('permission_id'); $table->unsignedBigInteger('role_id'); $table->primary(['permission_id','role_id']); });
        Schema::create('categories', function (Blueprint $table) { $table->id(); $table->string('name',100); $table->string('slug',120)->unique(); $table->text('description')->nullable(); $table->string('color',7)->nullable(); $table->unsignedSmallInteger('sort_order')->default(0); $table->boolean('is_active')->default(true); $table->boolean('show_in_menu')->default(false); $table->timestamps(); $table->softDeletes(); });
        Schema::create('articles', function (Blueprint $table) {
            $table->id(); $table->string('uuid',36)->nullable(); $table->unsignedBigInteger('author_id'); $table->unsignedBigInteger('category_id');
            $table->unsignedBigInteger('featured_image_id')->nullable(); $table->string('type',20)->default('news'); $table->string('status',30)->default('draft');
            $table->string('title'); $table->string('slug',280)->unique(); $table->text('excerpt')->nullable(); $table->longText('body')->nullable();
            $table->boolean('is_featured')->default(false); $table->boolean('is_breaking')->default(false); $table->unsignedSmallInteger('reading_time')->default(0);
            $table->unsignedBigInteger('view_count')->default(0); $table->boolean('allow_comments')->default(false); $table->string('language',5)->default('id');
            $table->timestamp('published_at')->nullable(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('comments', function (Blueprint $table) {
            $table->id(); $table->unsignedBigInteger('article_id'); $table->unsignedBigInteger('user_id')->nullable(); $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('author_name',120)->nullable(); $table->string('author_email',190)->nullable(); $table->text('body');
            $table->string('status',20)->default('pending'); $table->string('ip_hash',64)->nullable(); $table->string('user_agent',255)->nullable();
            $table->unsignedBigInteger('approved_by')->nullable(); $table->timestamp('approved_at')->nullable(); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('sessions', function (Blueprint $table) { $table->string('id')->primary(); $table->foreignId('user_id')->nullable()->index(); $table->string('ip_address',45)->nullable(); $table->text('user_agent')->nullable(); $table->longText('payload'); $table->integer('last_activity')->index(); });
    }

    private function makeUser(array $overrides = []): User
    {
        return User::create(array_merge([
            'name' => 'User', 'email' => Str::lower(Str::random(8)).'@example.test', 'password' => Hash::make('Password123!'), 'status' => 'active',
        ], $overrides));
    }

    private function makeArticle(): Article
    {
        $author = $this->makeUser(['name'=>'Author','email'=>'author@example.test']);
        $cat = Category::create(['name'=>'Nasional','slug'=>'nasional','is_active'=>true]);
        return Article::create(['uuid'=>(string)Str::uuid(),'author_id'=>$author->id,'category_id'=>$cat->id,'title'=>'Judul','slug'=>'judul-'.Str::lower(Str::random(4)),'excerpt'=>'x','body'=>'<p>x</p>','status'=>'published','type'=>'news','published_at'=>now()->subMinute()]);
    }

    public function test_profile_update_cannot_mass_assign_sensitive_fields(): void
    {
        $user = $this->makeUser(['email'=>'reader@example.test','status'=>'active']);
        $this->actingAs($user);
        $originalPassword = $user->password;

        $response = $this->put('/akun/profil', [
            'name' => 'Nama Baru',
            'bio' => 'Bio',
            'email' => 'hacked@example.test',
            'role' => 'admin',
            'is_admin' => 1,
            'status' => 'suspended',
            'email_verified_at' => now()->toDateTimeString(),
            'password' => 'Hacked123!',
            'slug' => 'hacked-slug',
        ]);

        $response->assertRedirect('/akun/profil');
        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame('reader@example.test', $user->email);
        $this->assertSame('active', $user->status);
        $this->assertNull($user->email_verified_at);
        $this->assertSame($originalPassword, $user->password);
        $this->assertNotSame('hacked-slug', $user->slug);
        $this->assertDatabaseMissing('model_has_roles', ['model_id' => $user->id, 'model_type' => User::class]);
    }

    public function test_reader_cannot_access_admin_post_endpoints(): void
    {
        $reader = $this->makeUser(['email'=>'r@example.test']);
        Role::firstOrCreate(['name'=>'reader','guard_name'=>'web']);
        $reader->roles()->attach(Role::where('name','reader')->first()->id, ['model_type'=>User::class]);

        $this->actingAs($reader);
        $this->get('/admin')->assertStatus(403);
        $this->get('/admin/articles')->assertStatus(403);
        $this->post('/admin/articles', [])->assertStatus(403);
    }

    public function test_user_cannot_modify_other_users_comment(): void
    {
        $owner = $this->makeUser(['email'=>'owner@example.test']);
        $other = $this->makeUser(['email'=>'other@example.test']);
        $article = $this->makeArticle();
        $comment = Comment::create(['article_id'=>$article->id,'user_id'=>$owner->id,'body'=>'Asli','status'=>'pending']);

        $this->actingAs($other);
        $this->put('/akun/komentar/'.$comment->id, ['body'=>'Diubah'])->assertStatus(403);
        $this->delete('/akun/komentar/'.$comment->id)->assertStatus(403);
        $this->assertSame('Asli', $comment->fresh()->body);
    }

    public function test_logout_invalidates_authenticated_session(): void
    {
        $user = $this->makeUser(['email'=>'logout@example.test']);
        $this->actingAs($user);
        $this->get('/akun')->assertStatus(200);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_security_headers_present_on_public_page(): void
    {
        $res = $this->get('/');
        $res->assertStatus(200);
        $res->assertHeader('X-Content-Type-Options', 'nosniff');
        $res->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $res->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_guest_cannot_access_sensitive_reader_endpoints(): void
    {
        $this->get('/akun')->assertRedirect('/login');
        $this->get('/akun/profil')->assertRedirect('/login');
        $this->put('/akun/profil', ['name'=>'x'])->assertRedirect('/login');
    }

    public function test_reader_cannot_update_admin_settings(): void
    {
        $reader = $this->makeUser(['email' => 'reader2@example.test']);
        Role::firstOrCreate(['name' => 'reader', 'guard_name' => 'web']);
        $reader->roles()->attach(Role::where('name', 'reader')->first()->id, ['model_type' => User::class]);

        $this->actingAs($reader);
        $this->get('/admin/settings')->assertStatus(403);
        $this->put('/admin/settings', ['settings' => []])->assertStatus(403);
    }

    public function test_comment_owner_edit_resets_to_pending_and_sanitizes(): void
    {
        $owner = $this->makeUser(['email' => 'owner2@example.test']);
        $article = $this->makeArticle();
        $comment = Comment::create([
            'article_id' => $article->id,
            'user_id' => $owner->id,
            'body' => 'Asli',
            'status' => 'approved',
            'approved_by' => $owner->id,
            'approved_at' => now(),
        ]);

        $this->actingAs($owner);
        $this->put('/akun/komentar/'.$comment->id, ['body' => '<b>Baru</b> <script>alert(1)</script>'])
            ->assertRedirect(route('reader.comments'));

        $comment->refresh();
        $this->assertSame('Baru alert(1)', $comment->body);
        $this->assertSame('pending', $comment->status);
        $this->assertNull($comment->approved_at);
        $this->assertNull($comment->approved_by);
    }
}
