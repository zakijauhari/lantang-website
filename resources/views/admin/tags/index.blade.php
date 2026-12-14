@extends('admin.layouts.app')
@section('heading', 'Tag')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:20px;">Manajemen Tag</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Tag membantu pengelompokan topik artikel.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.tags.create') }}">Tambah Tag</a>
    </div>
    <form class="searchbar" method="GET" action="{{ route('admin.tags.index') }}">
        <input class="input" type="text" name="q" value="{{ $q }}" placeholder="Cari nama/slug...">
        <button class="btn" type="submit">Cari</button>
        <a class="btn" href="{{ route('admin.tags.index') }}">Reset</a>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Slug</th><th>Artikel</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($tags as $tag)
                <tr>
                    <td><strong>{{ $tag->name }}</strong></td>
                    <td class="muted">{{ $tag->slug }}</td>
                    <td>{{ $tag->articles_count }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="{{ route('admin.tags.edit', $tag) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.tags.destroy', $tag) }}" onsubmit="return confirm('Hapus tag ini? Relasi tag pada artikel akan dilepas.');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Belum ada tag.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $tags->links() }}</div>
</div>
@endsection
