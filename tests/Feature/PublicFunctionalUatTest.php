<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class PublicFunctionalUatTest extends TestCase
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
    }

    private function makeArticle(array $overrides = []): Article
    {
        static $n = 0; $n++;
        $user = User::first() ?: User::create([
            'name' => 'Author', 'email' => 'author@example.test', 'password' => Hash::make('Password123!'), 'status' => 'active'
        ]);
        $cat = Category::first() ?: Category::create(['name' => 'Nasional', 'slug' => 'nasional', 'is_active' => true]);
        return Article::create(array_merge([
            'uuid' => (string) Str::uuid(),
            'author_id' => $user->id,
            'category_id' => $cat->id,
            'title' => "Artikel $n",
            'slug' => "artikel-$n",
            'excerpt' => 'Ringkasan',
            'body' => '<p>Isi artikel aman</p>',
            'status' => 'published',
            'type' => 'news',
            'published_at' => now()->subMinute(),
        ], $overrides));
    }

    public function test_home_search_about_contact_404_render(): void
    {
        $this->get('/')->assertStatus(200);
        $this->get('/cari')->assertStatus(200);
        $this->get('/tentang')->assertStatus(200);
        $this->get('/kontak')->assertStatus(200);
        $this->get('/halaman-tidak-ada')->assertStatus(404);
    }

    public function test_search_returns_matching_published_article_only(): void
    {
        $this->makeArticle(['title' => 'Ekonomi Membaik', 'slug' => 'ekonomi-membaik']);
        $this->makeArticle(['title' => 'Draft Rahasia', 'slug' => 'draft-rahasia', 'status' => 'draft', 'published_at' => null]);

        $res = $this->get('/cari?q=Ekonomi');
        $res->assertStatus(200);
        $res->assertSee('Ekonomi Membaik');
        $res->assertDontSee('Draft Rahasia');
    }

    public function test_search_query_is_escaped(): void
    {
        $res = $this->get('/cari?q='.urlencode('<script>alert(1)</script>'));
        $res->assertStatus(200);
        $res->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_category_page_shows_only_published_and_404_for_unknown(): void
    {
        $this->makeArticle(['title' => 'Artikel Publik', 'slug' => 'artikel-publik']);
        $this->get('/kategori/nasional')->assertStatus(200)->assertSee('Artikel Publik');
        $this->get('/kategori/tidak-ada')->assertStatus(404);
    }

    public function test_article_page_hides_draft_and_shows_published(): void
    {
        $this->makeArticle(['title' => 'Published', 'slug' => 'published']);
        $this->makeArticle(['title' => 'Draft', 'slug' => 'draft', 'status' => 'draft', 'published_at' => null]);
        $this->get('/artikel/published')->assertStatus(200)->assertSee('Published');
        $this->get('/artikel/draft')->assertStatus(404);
    }

    public function test_contact_form_validation_and_store_in_isolated_db(): void
    {
        $this->post('/kontak', [])->assertSessionHasErrors(['name','email','subject','message']);
        $this->post('/kontak', ['name'=>'A','email'=>'bad','subject'=>'S','message'=>'M'])->assertSessionHasErrors(['email']);

        $res = $this->post('/kontak', [
            'name' => 'Uji',
            'email' => 'uji@example.test',
            'subject' => 'Subjek',
            'message' => 'Pesan uji yang cukup panjang.',
        ]);
        $res->assertRedirect();
        $this->assertDatabaseCount('contact_messages', 1);
        $this->assertSame('Uji', ContactMessage::first()->name);
    }
}
