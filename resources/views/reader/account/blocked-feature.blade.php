<x-layouts.public :title="$title" :meta-description="'Fitur akun LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => str_contains(strtolower($featureTitle), 'bookmark') ? 'bookmarks' : 'history'])
                <div>
                    <div class="account-card">
                        <p class="eyebrow">Akun Saya</p>
                        <h1 class="account-card-title">{{ $featureTitle }}</h1>
                        <div class="alert alert-error" style="margin-top:16px;">{{ $featureMessage }}</div>
                        <p class="sidebar-text">Lihat proposal perubahan schema di <code>docs/PHASE_5_DATABASE_CHANGE_PROPOSAL.md</code>.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
