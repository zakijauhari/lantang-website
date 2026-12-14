<x-layouts.public :title="$title" :meta-description="'Kelola akun pembaca LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'account'])
                <div>
                    @if (session('status'))
                        <div class="alert alert-success">{{ session('status') }}</div>
                    @endif
                    <div class="account-card">
                        <p class="eyebrow">Akun Saya</p>
                        <h1 class="account-card-title">Halo, {{ $user->name }}</h1>
                        <p class="auth-lead" style="margin-bottom:0">Kelola profil, komentar, dan pengaturan akun Anda.</p>

                        <div class="account-meta">
                            <div class="account-meta-item">
                                <span class="account-meta-label">Nama</span>
                                <div class="account-meta-value">{{ $user->name }}</div>
                            </div>
                            <div class="account-meta-item">
                                <span class="account-meta-label">Email</span>
                                <div class="account-meta-value">{{ $user->email }}</div>
                            </div>
                            <div class="account-meta-item">
                                <span class="account-meta-label">Bergabung</span>
                                <div class="account-meta-value">{{ optional($user->created_at)->locale('id')->translatedFormat('d F Y') ?? '-' }}</div>
                            </div>
                            <div class="account-meta-item">
                                <span class="account-meta-label">Status</span>
                                <div class="account-meta-value">{{ $user->status === 'active' ? 'Aktif' : 'Tidak aktif' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
