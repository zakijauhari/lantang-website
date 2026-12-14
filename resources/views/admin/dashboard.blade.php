@extends('admin.layouts.app')
@section('heading', 'Dashboard')

@section('content')

<div class="grid stats">
    <div class="stat"><div class="stat-label">Total Artikel</div><div class="stat-value">{{ $stats['articles_total'] }}</div></div>
    <div class="stat"><div class="stat-label">Draft</div><div class="stat-value">{{ $stats['articles_draft'] }}</div></div>
    <div class="stat"><div class="stat-label">Review</div><div class="stat-value">{{ $stats['articles_review'] }}</div></div>
    <div class="stat"><div class="stat-label">Published</div><div class="stat-value">{{ $stats['articles_published'] }}</div></div>
    <div class="stat"><div class="stat-label">Scheduled</div><div class="stat-value">{{ $stats['articles_scheduled'] }}</div></div>
    <div class="stat"><div class="stat-label">Kategori</div><div class="stat-value">{{ $stats['categories_total'] }}</div></div>
    <div class="stat"><div class="stat-label">Tag</div><div class="stat-value">{{ $stats['tags_total'] }}</div></div>
    <div class="stat"><div class="stat-label">Media</div><div class="stat-value">{{ $stats['media_total'] }}</div></div>
</div>

<div class="card" style="margin-top:20px;">
    <div class="row" style="justify-content:space-between; margin-bottom:12px;">
        <div>
            <h2 style="margin:0;font-size:20px;">Artikel Terbaru</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Pembaruan artikel terbaru di CMS.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.articles.create') }}">Tulis Artikel</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Diperbarui</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
            @forelse($recentArticles as $article)
                <tr>
                    <td>
                        <strong>{{ $article->title }}</strong>
                        <div class="muted">{{ $article->slug }}</div>
                    </td>
                    <td><span class="badge {{ $article->status }}">{{ $article->status }}</span></td>
                    <td>{{ $article->category?->name ?? '-' }}</td>
                    <td>{{ $article->author?->name ?? '-' }}</td>
                    <td>{{ optional($article->updated_at)->format('d M Y H:i') }}</td>
                    <td><a class="btn" href="{{ route('admin.articles.edit', $article) }}">Edit</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada artikel. Mulai dengan membuat artikel pertama.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="grid" style="grid-template-columns:repeat(3,minmax(0,1fr));">
    <div class="card"><div class="stat-label">Pesan Kontak Baru</div><div class="stat-value">{{ $stats['messages_new'] }}</div></div>
    <div class="card"><div class="stat-label">Komentar Pending</div><div class="stat-value">{{ $stats['comments_pending'] }}</div></div>
    <div class="card"><div class="stat-label">Total User</div><div class="stat-value">{{ $stats['users_total'] }}</div></div>
</div>
@endsection
