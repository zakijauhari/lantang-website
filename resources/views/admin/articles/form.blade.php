@extends('admin.layouts.app')
@section('heading', $mode === 'create' ? 'Tulis Artikel' : 'Edit Artikel')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:20px;">{{ $mode === 'create' ? 'Artikel Baru' : 'Edit Artikel' }}</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Isi konten, atur status, lalu simpan. Publikasi hanya untuk role yang berwenang.</p>
        </div>
        <a class="btn" href="{{ route('admin.articles.index') }}">Kembali</a>
    </div>

    <form method="POST" action="{{ $mode === 'create' ? route('admin.articles.store') : route('admin.articles.update', $article) }}">
        @csrf
        @if($mode === 'edit')
            @method('PUT')
        @endif

        <div class="form-grid">
            <div>
                <div class="field">
                    <label for="title">Judul *</label>
                    <input class="input" id="title" name="title" type="text" value="{{ old('title', $article->title) }}" required maxlength="255">
                </div>
                <div class="field">
                    <label for="slug">Slug (kosongkan untuk otomatis)</label>
                    <input class="input" id="slug" name="slug" type="text" value="{{ old('slug', $article->slug) }}" maxlength="280" placeholder="contoh-judul-artikel">
                    <div class="help">Gunakan huruf kecil, angka, dan tanda hubung.</div>
                </div>
                <div class="field">
                    <label for="excerpt">Ringkasan</label>
                    <textarea class="textarea" id="excerpt" name="excerpt" rows="4">{{ old('excerpt', $article->excerpt) }}</textarea>
                </div>
                <div class="field">
                    <label for="body">Isi Artikel *</label>
                    <textarea class="textarea body" id="body" name="body" rows="18" required>{{ old('body', $article->body) }}</textarea>
                    <div class="help">Gunakan teks biasa atau HTML sederhana. Konten akan ditampilkan di halaman artikel.</div>
                </div>
                <div class="field">
                    <label for="source">Sumber (opsional)</label>
                    <textarea class="textarea" id="source" name="source" rows="3">{{ old('source', $article->source) }}</textarea>
                </div>
                <div class="field">
                    <label for="type">Jenis Konten *</label>
                    <select class="select" id="type" name="type">
                        @foreach(['news' => 'Berita', 'opinion' => 'Opini', 'contributor' => 'Kontributor', 'advertorial' => 'Advertorial (konten berbayar)', 'sastra' => 'Sastra'] as $typeKey => $typeLabel)
                            <option value="{{ $typeKey }}" @selected(old('type', $article->type ?? 'news') === $typeKey)>{{ $typeLabel }}</option>
                        @endforeach
                    </select>
                    <div class="help">Advertorial wajib memiliki pengungkapan transparansi dan akan diberi label di halaman publik.</div>
                </div>
                <div class="field">
                    <label for="disclosure">Pengungkapan Transparansi</label>
                    <textarea class="textarea" id="disclosure" name="disclosure" rows="3">{{ old('disclosure', $article->disclosure) }}</textarea>
                    <div class="help">Wajib untuk advertorial: cantumkan identitas pengiklan/pihak yang membiayai konten.</div>
                </div>
            </div>

            <div>
                <div class="field">
                    <label for="status">Status *</label>
                    <select class="select" id="status" name="status">
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" @selected(old('status', $article->status) === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <div class="help">Penulis hanya dapat menyimpan Draft/Review.</div>
                </div>
                <div class="field">
                    <label for="published_at">Tanggal Publikasi</label>
                    <input class="input" id="published_at" name="published_at" type="datetime-local" value="{{ old('published_at', optional($article->published_at)->format('Y-m-d\TH:i')) }}">
                    <div class="help">Wajib untuk status Scheduled. Untuk Published, akan diisi otomatis jika kosong.</div>
                </div>
                <div class="field">
                    <label for="category_id">Kategori *</label>
                    <select class="select" id="category_id" name="category_id" required>
                        <option value="">Pilih kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected((string)old('category_id', $article->category_id)===(string)$category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="featured_image_id">Gambar Utama (Media)</label>
                    <select class="select" id="featured_image_id" name="featured_image_id">
                        <option value="">Tanpa gambar</option>
                        @foreach($media as $m)
                            <option value="{{ $m->id }}" @selected((string)old('featured_image_id', $article->featured_image_id)===(string)$m->id)>
                                #{{ $m->id }} — {{ $m->original_name ?: $m->filename }}
                            </option>
                        @endforeach
                    </select>
                    <div class="help">Upload media dulu di menu Media jika belum ada.</div>
                </div>
                <div class="field">
                    <label>Tag</label>
                    <div style="max-height:220px;overflow:auto;border:1px solid #e6e2db;border-radius:8px;padding:10px;background:#fff;">
                        @php($selectedTags = collect(old('tag_ids', $article->relationLoaded('tags') ? $article->tags->pluck('id')->all() : []))->map(fn($v)=>(int)$v)->all())
                        @forelse($tags as $tag)
                            <label class="checkbox" style="margin-bottom:8px;">
                                <input type="checkbox" name="tag_ids[]" value="{{ $tag->id }}" @checked(in_array((int)$tag->id, $selectedTags, true))>
                                <span>{{ $tag->name }}</span>
                            </label>
                        @empty
                            <div class="muted" style="font-family:Arial,sans-serif;font-size:13px;">Belum ada tag.</div>
                        @endforelse
                    </div>
                </div>
                <div class="field">
                    <label class="checkbox"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $article->is_featured))> <span>Tandai sebagai featured</span></label>
                </div>
                <div class="field">
                    <label class="checkbox"><input type="checkbox" name="is_breaking" value="1" @checked(old('is_breaking', $article->is_breaking))> <span>Tandai sebagai breaking</span></label>
                </div>
                <div class="field">
                    <label class="checkbox"><input type="checkbox" name="allow_comments" value="1" @checked(old('allow_comments', $article->allow_comments))> <span>Izinkan komentar</span></label>
                </div>
                <div class="field">
                    <label for="meta_title">Meta Title</label>
                    <input class="input" id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $article->meta_title) }}" maxlength="255">
                </div>
                <div class="field">
                    <label for="meta_description">Meta Description</label>
                    <textarea class="textarea" id="meta_description" name="meta_description" rows="3">{{ old('meta_description', $article->meta_description) }}</textarea>
                </div>
            </div>
        </div>

        <div class="row" style="margin-top:8px;">
            <button class="btn btn-primary" type="submit">Simpan Artikel</button>
            <a class="btn" href="{{ route('admin.articles.index') }}">Batal</a>
        </div>
    </form>
</div>
@endsection
