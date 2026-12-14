<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Tests\TestCase;

class SitemapTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['app.key' => 'base64:'.base64_encode(random_bytes(32))]);
        Schema::create('users', function (Blueprint $table) {
            $table->id(); $table->string('name'); $table->string('email')->unique(); $table->string('password'); $table->string('status',20)->default('active'); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('categories', function (Blueprint $table) {
            $table->id(); $table->string('name',100); $table->string('slug',120)->unique(); $table->boolean('is_active')->default(true); $table->unsignedSmallInteger('sort_order')->default(0); $table->timestamps(); $table->softDeletes();
        });
        Schema::create('articles', function (Blueprint $table) {
            $table->id(); $table->string('uuid',36)->nullable(); $table->unsignedBigInteger('author_id'); $table->unsignedBigInteger('category_id');
            $table->string('type',20)->default('news'); $table->string('status',30)->default('draft'); $table->string('title'); $table->string('slug',280)->unique();
            $table->text('excerpt')->nullable(); $table->longText('body')->nullable(); $table->timestamp('published_at')->nullable(); $table->timestamps(); $table->softDeletes();
        });
    }

    public function test_sitemap_returns_xml_and_only_public_urls(): void
    {
        $user = User::create(['name'=>'A','email'=>'a@example.test','password'=>Hash::make('Password123!'),'status'=>'active']);
        $cat = Category::create(['name'=>'Nasional','slug'=>'nasional','is_active'=>true]);
        Article::create(['uuid'=>(string)Str::uuid(),'author_id'=>$user->id,'category_id'=>$cat->id,'title'=>'Publik','slug'=>'publik','status'=>'published','published_at'=>now()->subMinute(),'body'=>'<p>x</p>']);
        Article::create(['uuid'=>(string)Str::uuid(),'author_id'=>$user->id,'category_id'=>$cat->id,'title'=>'Draft','slug'=>'draft-rahasia','status'=>'draft','body'=>'<p>x</p>']);

        $res = $this->get('/sitemap.xml');
        $res->assertStatus(200);
        $res->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $res->assertSee('/artikel/publik', false);
        $res->assertSee('/kategori/nasional', false);
        $res->assertDontSee('/artikel/draft-rahasia', false);
        $res->assertDontSee('/admin', false);
        $res->assertDontSee('/login', false);
    }
}
