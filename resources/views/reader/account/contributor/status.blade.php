<x-layouts.public :title="$title" :meta-description="'Status pengajuan kontributor LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'contributor-status'])
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif

                    <div class="account-card">
                        <p class="eyebrow">Status Pengajuan</p>
                        <h1 class="account-card-title">Riwayat Pengajuan Kontributor</h1>
                        <p class="auth-lead">Pengajuan diproses oleh redaksi. Anda akan melihat status terbaru di sini.</p>

                        @if($isContributor)
                            <div class="alert alert-success">Akun Anda saat ini memiliki peran kontributor. Anda tetap tidak dapat mempublikasikan/memfinalisasi konten sendiri.</div>
                        @endif

                        @forelse($applications as $app)
                            <div style="padding:14px 0; border-bottom:1px solid var(--line);">
                                <div style="display:flex; justify-content:space-between; gap:10px; flex-wrap:wrap;">
                                    <div>
                                        <strong>Pengajuan #{{ $app->id }}</strong>
                                        <div class="muted" style="font-size:13px;">Dikirim: {{ optional($app->submitted_at)->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</div>
                                    </div>
                                    <div>
                                        @if($app->status === 'pending')
                                            <span class="pill" style="background:var(--lantern-soft);color:var(--ink);">Menunggu peninjauan</span>
                                        @elseif($app->status === 'approved')
                                            <span class="pill" style="background:var(--ok-soft);color:var(--ok);">Disetujui</span>
                                        @elseif($app->status === 'rejected')
                                            <span class="pill" style="background:var(--danger-soft);color:var(--danger);">Ditolak</span>
                                        @endif
                                    </div>
                                </div>
                                <div style="margin-top:8px; font-size:14px;">
                                    <div><span class="muted">Versi consent:</span> {{ $app->consent_version ?? '-' }}</div>
                                    <div><span class="muted">Disetujui consent:</span> {{ optional($app->consent_accepted_at)->locale('id')->translatedFormat('d F Y H:i') ?? '-' }}</div>
                                    @if($app->reviewed_at)
                                        <div><span class="muted">Ditinjau:</span> {{ optional($app->reviewed_at)->locale('id')->translatedFormat('d F Y H:i') }}</div>
                                    @endif
                                    @if($app->review_notes)
                                        <div style="margin-top:6px;"><span class="muted">Catatan redaksi:</span> {{ $app->review_notes }}</div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="muted">Belum ada pengajuan.</p>
                        @endforelse

                        <div style="margin-top:16px; display:flex; gap:10px; flex-wrap:wrap;">
                            @if(!$isContributor && !$applications->contains(fn($a) => $a->status === 'pending'))
                                <a class="btn-primary" href="{{ route('reader.contributor.apply') }}">Buat Pengajuan</a>
                            @endif
                            <a class="btn-secondary" href="{{ route('reader.contributor.index') }}">Kembali</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
