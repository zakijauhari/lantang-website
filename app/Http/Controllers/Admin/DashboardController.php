<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Media;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'articles_total' => Article::query()->count(),
            'articles_draft' => Article::query()->where('status', 'draft')->count(),
            'articles_review' => Article::query()->whereIn('status', ['review', 'pending_review'])->count(),
            'articles_published' => Article::query()->where('status', 'published')->count(),
            'articles_scheduled' => Article::query()->where('status', 'scheduled')->count(),
            'categories_total' => Category::query()->count(),
            'tags_total' => Tag::query()->count(),
            'media_total' => Media::query()->count(),
            'comments_pending' => class_exists(Comment::class) ? Comment::query()->where('status', 'pending')->count() : 0,
            'messages_new' => ContactMessage::query()->where('status', 'new')->count(),
            'users_total' => User::query()->count(),
        ];

        $recentArticles = Article::query()->with(['category', 'author'])->latest('updated_at')->limit(8)->get();

        return view('admin.dashboard', [
            'title' => 'Dashboard Admin — LANTANG.COM',
            'stats' => $stats,
            'recentArticles' => $recentArticles,
        ]);
    }
}
