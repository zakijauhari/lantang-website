@extends('admin.layouts.app')
@section('heading', 'Halaman')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <div><h2 style="margin:0;font-size:20px;">Manajemen Halaman</h2><p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Halaman statis situs (schema `pages`).</p></div>
        <a class="btn btn-primary" href="{{ route('admin.pages.create') }}">Tambah Halaman</a>
    </div>
    <form class="searchbar" method="GET" action="{{ route('admin.pages.index') }}">
        <input class="input" type="text" name="q" value="{{ $q }}" placeholder="Cari judul/slug...">
        <button class="btn" type="submit">Cari</button>
    </form>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Judul</th><th>Slug</th><th>Status</th><th>Diperbarui</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($pages as $page)
                <tr>
                    <td><strong>{{ $page->title }}</strong></td>
                    <td class="muted">{{ $page->slug }}</td>
                    <td><span class="badge {{ $page->status }}">{{ $page->status }}</span></td>
                    <td>{{ optional($page->updated_at)->format('d M Y H:i') }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="{{ route('admin.pages.edit', $page) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.pages.destroy', $page) }}" onsubmit="return confirm('Hapus halaman ini?');">@csrf @method('DELETE')<button class="btn btn-danger" type="submit">Hapus</button></form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada halaman.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $pages->links() }}</div>
</div>
@endsection
