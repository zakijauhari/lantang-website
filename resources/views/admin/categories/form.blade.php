@extends('admin.layouts.app')
@section('heading', $mode === 'create' ? 'Tambah Kategori' : 'Edit Kategori')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <h2 style="margin:0;font-size:20px;">{{ $mode === 'create' ? 'Kategori Baru' : 'Edit Kategori' }}</h2>
        <a class="btn" href="{{ route('admin.categories.index') }}">Kembali</a>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.categories.store') : route('admin.categories.update', $category) }}">
        @csrf
        @if($mode === 'edit') @method('PUT') @endif
        <div class="form-grid">
            <div>
                <div class="field"><label for="name">Nama *</label><input class="input" id="name" name="name" value="{{ old('name', $category->name) }}" required maxlength="100"></div>
                <div class="field"><label for="slug">Slug</label><input class="input" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" maxlength="120"><div class="help">Kosongkan untuk otomatis dari nama.</div></div>
                <div class="field"><label for="description">Deskripsi</label><textarea class="textarea" id="description" name="description">{{ old('description', $category->description) }}</textarea></div>
            </div>
            <div>
                <div class="field"><label for="sort_order">Urutan</label><input class="input" id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}"></div>
                <div class="field"><label class="checkbox"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active))> <span>Aktif</span></label></div>
                <div class="field"><label class="checkbox"><input type="checkbox" name="show_in_menu" value="1" @checked(old('show_in_menu', $category->show_in_menu))> <span>Tampilkan di menu</span></label></div>
                <div class="field"><label for="meta_title">Meta Title</label><input class="input" id="meta_title" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}" maxlength="255"></div>
                <div class="field"><label for="meta_description">Meta Description</label><textarea class="textarea" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $category->meta_description) }}</textarea></div>
            </div>
        </div>
        <div class="row"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="{{ route('admin.categories.index') }}">Batal</a></div>
    </form>
</div>
@endsection
