<x-layouts.public :title="$title" :meta-description="'Riwayat komentar pembaca LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'comments'])
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif
                    <div class="account-card">
                        <p class="eyebrow">Komentar</p>
                        <h1 class="account-card-title">Riwayat Komentar</h1>
                        <p class="auth-lead">Komentar yang Anda kirim. Komentar baru atau yang diedit akan menunggu moderasi.</p>

                        @forelse($comments as $comment)
                            <div class="comment-own">
                                <div class="comment-meta">
                                    <span class="comment-author">{{ $comment->article?->title ? 'Pada: '.$comment->article->title : 'Artikel' }}</span>
                                    <span class="comment-date">{{ optional($comment->created_at)->locale('id')->translatedFormat('d F Y, H:i') }}</span>
                                    <span class="comment-date">Status: {{ $comment->status === 'approved' ? 'Disetujui' : ($comment->status === 'pending' ? 'Menunggu moderasi' : $comment->status) }}</span>
                                </div>
                                <form method="POST" action="{{ route('reader.comments.update', $comment) }}" class="auth-form" style="gap:10px;">
                                    @csrf
                                    @method('PUT')
                                    <textarea class="form-input comment-textarea" name="body" rows="3" maxlength="2000" required>{{ old('body', $comment->body) }}</textarea>
                                    <div class="comment-own-actions">
                                        <button type="submit" class="btn-secondary">Simpan Perubahan</button>
                                    </div>
                                </form>
                                <form method="POST" action="{{ route('reader.comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?');" style="margin-top:8px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-secondary btn-danger">Hapus</button>
                                </form>
                                @if($comment->article?->slug)
                                    <p class="form-note" style="margin-top:8px;"><a class="inline-link" href="{{ route('article.show', $comment->article->slug) }}#komentar">Lihat artikel</a></p>
                                @endif
                            </div>
                        @empty
                            <p class="sidebar-text">Anda belum pernah mengirim komentar.</p>
                        @endforelse

                        <div style="margin-top:20px;">{{ $comments->links('vendor.pagination.lantang') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
