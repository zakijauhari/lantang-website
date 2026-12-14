<x-layouts.public :title="$title" :meta-description="'Informasi pengajuan kontributor LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'contributor'])
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-error">{{ $errors->first() }}</div>
                    @endif

                    <div class="account-card">
                        <p class="eyebrow">Kontributor</p>
                        <h1 class="account-card-title">Jadi Kontributor LANTANG.COM</h1>
                        <p class="auth-lead">Kontribusi terbuka untuk pembaca. Pengajuan akan ditinjau redaksi sebelum peran kontributor diberikan. Persetujuan pengajuan tidak memberikan hak publikasi langsung.</p>

                        <div class="account-meta" style="margin-bottom:18px;">
                            <div class="account-meta-item">
                                <span class="account-meta-label">Status peran</span>
                                <div class="account-meta-value">{{ $isContributor ? 'Kontributor / Penulis' : 'Pembaca' }}</div>
                            </div>
                            <div class="account-meta-item">
                                <span class="account-meta-label">Status pengajuan terakhir</span>
                                <div class="account-meta-value">
                                    @if(!$application)
                                        Belum ada pengajuan
                                    @elseif($application->status === 'pending')
                                        Menunggu peninjauan
                                    @elseif($application->status === 'approved')
                                        Disetujui
                                    @elseif($application->status === 'rejected')
                                        Ditolak
                                    @else
                                        {{ $application->status }}
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div style="display:flex; gap:10px; flex-wrap:wrap;">
                            @if($isContributor)
                                <span class="btn-primary" style="pointer-events:none; opacity:.85;">Anda sudah menjadi kontributor</span>
                            @elseif($application && $application->status === 'pending')
                                <a class="btn-primary" href="{{ route('reader.contributor.status') }}">Lihat Status Pengajuan</a>
                            @else
                                <a class="btn-primary" href="{{ route('reader.contributor.apply') }}">Ajukan Diri sebagai Kontributor</a>
                                <a class="btn-secondary" href="{{ route('reader.contributor.status') }}">Lihat Riwayat Pengajuan</a>
                            @endif
                        </div>
                    </div>

                    <div class="account-card" style="margin-top:16px;">
                        <h2 style="margin:0 0 10px; font-size:20px;">Ketentuan singkat</h2>
                        <ul style="margin:0; padding-left:18px; line-height:1.7;">
                            <li>Pengajuan wajib menyetujui syarat & pernyataan kontributor.</li>
                            <li>Pengajuan ditinjau redaksi; tidak otomatis disetujui.</li>
                            <li>Kontributor yang disetujui tidak dapat mempublikasikan/memfinalisasi konten sendiri.</li>
                            <li>Konten harus orisinal, mencantumkan sumber, dan tidak melanggar hak cipta.</li>
                        </ul>
                        <p class="muted" style="margin-top:12px; font-size:13px;">Versi consent aktif: <code>{{ $consentVersion }}</code> (DRAFT TEKNIS — butuh persetujuan pemilik/peninjauan hukum).</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
