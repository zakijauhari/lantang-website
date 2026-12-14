@extends('admin.layouts.app')
@section('heading', $mode === 'create' ? 'Tambah Tag' : 'Edit Tag')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <h2 style="margin:0;font-size:20px;">{{ $mode === 'create' ? 'Tag Baru' : 'Edit Tag' }}</h2>
        <a class="btn" href="{{ route('admin.tags.index') }}">Kembali</a>
    </div>
    <form method="POST" action="{{ $mode === 'create' ? route('admin.tags.store') : route('admin.tags.update', $tag) }}">
        @csrf
        @if($mode === 'edit') @method('PUT') @endif
        <div class="field"><label for="name">Nama *</label><input class="input" id="name" name="name" value="{{ old('name', $tag->name) }}" required maxlength="80"></div>
        <div class="field"><label for="slug">Slug</label><input class="input" id="slug" name="slug" value="{{ old('slug', $tag->slug) }}" maxlength="100"><div class="help">Kosongkan untuk otomatis dari nama.</div></div>
        <div class="field"><label for="description">Deskripsi</label><textarea class="textarea" id="description" name="description">{{ old('description', $tag->description) }}</textarea></div>
        <div class="row"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="{{ route('admin.tags.index') }}">Batal</a></div>
    </form>
</div>
@endsection
