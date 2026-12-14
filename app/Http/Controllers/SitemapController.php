<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $articles = Article::query()->publicVisible()->latest('published_at')->limit(1000)->get(['slug', 'updated_at', 'published_at']);
        $categories = Category::query()->active()->orderBy('name')->get(['slug', 'updated_at']);

        $static = [
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('about'), 'lastmod' => null],
            ['loc' => route('contact'), 'lastmod' => null],
        ];

        $xml = view('seo.sitemap', compact('articles', 'categories', 'static'))->render();

        return response($xml, 200)->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
