@extends('admin.layouts.app')
@section('heading', 'Kategori')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:20px;">Manajemen Kategori</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Kelola rubrik yang tampil di website publik.</p>
        </div>
        <a class="btn btn-primary" href="{{ route('admin.categories.create') }}">Tambah Kategori</a>
    </div>

    <form class="searchbar" method="GET" action="{{ route('admin.categories.index') }}">
        <input class="input" type="text" name="q" value="{{ $q }}" placeholder="Cari nama/slug...">
        <button class="btn" type="submit">Cari</button>
        <a class="btn" href="{{ route('admin.categories.index') }}">Reset</a>
    </form>

    <div class="table-wrap">
        <table>
            <thead><tr><th>Nama</th><th>Slug</th><th>Aktif</th><th>Menu</th><th>Artikel</th><th>Aksi</th></tr></thead>
            <tbody>
            @forelse($categories as $category)
                <tr>
                    <td><strong>{{ $category->name }}</strong></td>
                    <td class="muted">{{ $category->slug }}</td>
                    <td>{{ $category->is_active ? 'Ya' : 'Tidak' }}</td>
                    <td>{{ $category->show_in_menu ? 'Ya' : 'Tidak' }}</td>
                    <td>{{ $category->articles_count }}</td>
                    <td>
                        <div class="actions">
                            <a class="btn" href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?');">
                                @csrf @method('DELETE')
                                <button class="btn btn-danger" type="submit">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada kategori.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div class="pagination">{{ $categories->links() }}</div>
</div>
@endsection
