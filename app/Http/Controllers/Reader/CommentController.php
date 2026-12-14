<?php

namespace App\Http\Controllers\Reader;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Comment;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        $user = $request->user();

        if (!$article->isPubliclyPublished()) {
            abort(404);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.min' => 'Komentar terlalu pendek.',
            'body.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        Comment::create([
            'article_id' => $article->id,
            'user_id' => $user->id,
            'author_name' => $user->name,
            'author_email' => $user->email,
            'body' => $this->sanitizeCommentBody($validated['body']),
            'status' => 'pending',
            'ip_hash' => hash('sha256', (string) $request->ip()),
            'user_agent' => Str::limit((string) $request->userAgent(), 255, ''),
        ]);

        return redirect()->to(route('article.show', $article->slug).'#komentar')
            ->with('comment_status', 'Komentar Anda telah dikirim dan menunggu moderasi redaksi.');
    }

    public function history(Request $request): View
    {
        $comments = Comment::query()
            ->with(['article:id,title,slug'])
            ->where('user_id', $request->user()->id)
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('reader.account.comments', [
            'title' => 'Riwayat Komentar �?" LANTANG.COM',
            'user' => $request->user(),
            'comments' => $comments,
        ]);
    }

    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();
        if ((int) $comment->user_id !== (int) $user->id) {
            abort(403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'body.required' => 'Komentar tidak boleh kosong.',
            'body.min' => 'Komentar terlalu pendek.',
            'body.max' => 'Komentar maksimal 2000 karakter.',
        ]);

        $comment->update([
            'body' => $this->sanitizeCommentBody($validated['body']),
            'status' => 'pending', // re-moderate after edit
            'approved_by' => null,
            'approved_at' => null,
        ]);

        return redirect()->route('reader.comments')->with('status', 'Komentar diperbarui dan menunggu moderasi ulang.');
    }

    public function destroy(Request $request, Comment $comment): RedirectResponse
    {
        $user = $request->user();
        if ((int) $comment->user_id !== (int) $user->id) {
            abort(403);
        }

        $comment->delete(); // soft delete
        return redirect()->route('reader.comments')->with('status', 'Komentar dihapus.');
    }

    private function sanitizeCommentBody(string $body): string
    {
        $clean = strip_tags($body);
        $clean = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $clean) ?? $clean;
        $clean = trim($clean);
        return $clean;
    }
}
