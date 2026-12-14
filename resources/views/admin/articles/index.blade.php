@extends('admin.layouts.app')
@section('heading', 'Artikel')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between; margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:20px;">Manajemen Artikel</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Kelola draft, review, dan publikasi artikel.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.articles.create') }}">Tulis Artikel</a>
    </div>

    <form class="searchbar" method="GET" action="{{ route('admin.articles.index') }}">
        <input class="input" type="text" name="q" value="{{ $filters['q'] }}" placeholder="Cari judul/slug...">
        <select class="select" name="status">
            <option value="">Semua status</option>
            @foreach($statuses as $status)
                <option value="{{ $status }}" @selected($filters['status']===$status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <select class="select" name="category_id">
            <option value="">Semua kategori</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string)$filters['category_id']===(string)$category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <button class="btn" type="submit">Filter</button>
        <a class="btn" href="{{ route('admin.articles.index') }}">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Judul</th>
                    <th>Status</th>
                    <th>Kategori</th>
                    <th>Penulis</th>
                    <th>Publikasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($articles as $article)
                <tr>
                    <td>
                        <strong>{{ $article->title }}</strong>
                        <div class="muted">/{{ $article->slug }}</div>
                    </td>
                    <td><span class="badge {{ $article->status }}">{{ $article->status }}</span></td>
                    <td>{{ $article->category?->name ?? '-' }}</td>
                    <td>{{ $article->author?->name ?? '-' }}</td>
                    <td>{{ optional($article->published_at)->format('d M Y H:i') ?? '-' }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="{{ route('admin.articles.edit', $article) }}">Edit</a>
                            @if($article->status === 'published')
                                <a class="btn" href="{{ route('article.show', $article->slug) }}" target="_blank" rel="noopener">Lihat</a>
                            @endif
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Pindahkan artikel ini ke sampah (soft delete)?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada artikel yang cocok dengan filter.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination">
        {{ $articles->links() }}
    </div>
</div>
@endsection
