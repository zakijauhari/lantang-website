@extends('admin.layouts.app')
@section('heading', $mode === 'create' ? 'Tambah Halaman' : 'Edit Halaman')
@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <h2 style="margin:0;font-size:20px;">{{ $mode === 'create' ? 'Halaman Baru' : 'Edit Halaman' }}</h2>
        <a class="btn" href="{{ route('admin.pages.index') }}">Kembali</a>
    </div>
    <form method="POST" action="{{ $mode === 'create' ? route('admin.pages.store') : route('admin.pages.update', $page) }}">
        @csrf
        @if($mode === 'edit') @method('PUT') @endif
        <div class="field"><label for="title">Judul *</label><input class="input" id="title" name="title" value="{{ old('title', $page->title) }}" required></div>
        <div class="field"><label for="slug">Slug</label><input class="input" id="slug" name="slug" value="{{ old('slug', $page->slug) }}"></div>
        <div class="field"><label for="excerpt">Ringkasan</label><textarea class="textarea" id="excerpt" name="excerpt" rows="3">{{ old('excerpt', $page->excerpt) }}</textarea></div>
        <div class="field"><label for="body">Konten</label><textarea class="textarea body" id="body" name="body">{{ old('body', $page->body) }}</textarea></div>
        <div class="form-grid">
            <div>
                <div class="field"><label for="status">Status</label><select class="select" id="status" name="status">@foreach(['draft','published','archived'] as $s)<option value="{{ $s }}" @selected(old('status',$page->status)===$s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
                <div class="field"><label for="template">Template</label><input class="input" id="template" name="template" value="{{ old('template', $page->template ?? 'default') }}"></div>
            </div>
            <div>
                <div class="field"><label for="published_at">Tanggal Publikasi</label><input class="input" id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($page->published_at)->format('Y-m-d\TH:i')) }}"></div>
                <div class="field"><label for="meta_title">Meta Title</label><input class="input" id="meta_title" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"></div>
            </div>
        </div>
        <div class="field"><label for="meta_description">Meta Description</label><textarea class="textarea" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $page->meta_description) }}</textarea></div>
        <div class="row"><button class="btn btn-primary" type="submit">Simpan</button><a class="btn" href="{{ route('admin.pages.index') }}">Batal</a></div>
    </form>
</div>
@endsection
