@extends('admin.layouts.app')
@section('heading', 'Media')

@section('content')
<div class="card">
    <div class="row" style="justify-content:space-between;margin-bottom:14px;">
        <div>
            <h2 style="margin:0;font-size:20px;">Media Library</h2>
            <p class="muted" style="margin:6px 0 0;font-family:Arial,sans-serif;font-size:13px;">Unggah dan kelola gambar untuk artikel.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" style="margin-bottom:20px;padding:16px;border:1px solid #e6e2db;border-radius:10px;background:#fafaf8;">
        @csrf
        <div class="form-grid">
            <div>
                <div class="field"><label for="file">File Gambar * (JPG/PNG/WEBP/GIF, maks 5MB)</label><input class="input" id="file" name="file" type="file" accept=".jpg,.jpeg,.png,.webp,.gif,image/*" required></div>
                <div class="field"><label for="alt_text">Alt Text</label><input class="input" id="alt_text" name="alt_text" type="text" maxlength="255"></div>
            </div>
            <div>
                <div class="field"><label for="caption">Caption</label><input class="input" id="caption" name="caption" type="text" maxlength="1000"></div>
                <div class="field"><label for="credit">Credit</label><input class="input" id="credit" name="credit" type="text" maxlength="255"></div>
            </div>
        </div>
        <button class="btn btn-primary" type="submit">Unggah Media</button>
    </form>

    <form class="searchbar" method="GET" action="{{ route('admin.media.index') }}">
        <input class="input" type="text" name="q" value="{{ $q }}" placeholder="Cari nama file/alt...">
        <button class="btn" type="submit">Cari</button>
    </form>

    <div class="grid" style="grid-template-columns:repeat(4,minmax(0,1fr));">
        @forelse($mediaItems as $item)
            <div style="border:1px solid #e6e2db;border-radius:10px;overflow:hidden;background:#fff;">
                <div style="aspect-ratio:4/3;background:#f3f2ee;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                    @if(str_starts_with((string)$item->mime_type, 'image/'))
                        <img src="{{ $item->url() }}" alt="{{ $item->alt_text ?: $item->original_name }}" style="width:100%;height:100%;object-fit:cover;">
                    @else
                        <span class="muted">{{ $item->extension }}</span>
                    @endif
                </div>
                <div style="padding:10px;font-family:Arial,sans-serif;font-size:12px;">
                    <div style="font-weight:700;word-break:break-word;">#{{ $item->id }} — {{ $item->original_name ?: $item->filename }}</div>
                    <div class="muted">{{ $item->mime_type }} · {{ number_format(($item->size_bytes ?? 0)/1024, 1) }} KB</div>
                    <div class="muted" style="word-break:break-all;">{{ $item->url() }}</div>
                    <form method="POST" action="{{ route('admin.media.destroy', $item) }}" style="margin-top:8px;" onsubmit="return confirm('Hapus media ini?');">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger" type="submit">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="muted" style="font-family:Arial,sans-serif;">Belum ada media.</div>
        @endforelse
    </div>

    <div class="pagination">{{ $mediaItems->links() }}</div>
</div>
@endsection
