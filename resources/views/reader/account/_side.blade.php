@php($avatar = $user->avatar ?? null)
<aside class="account-side">
    <div class="account-avatar-row">
        @if($avatar)
            <img class="account-avatar" src="{{ $avatar->url() }}" alt="Foto profil {{ $user->name }}">
        @else
            <div class="account-avatar" style="display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--ink-muted);">{{ mb_strtoupper(mb_substr($user->name,0,1)) }}</div>
        @endif
        <div>
            <p class="eyebrow">Pembaca</p>
            <p class="account-side-name" style="font-size:22px;margin:4px 0 2px;">{{ \Illuminate\Support\Str::limit($user->name, 28, '') }}</p>
            <p class="account-side-email">{{ $user->email }}</p>
        </div>
    </div>
    <nav class="account-nav" aria-label="Menu akun">
        <a href="{{ route('reader.account') }}" class="{{ ($active ?? '') === 'account' ? 'is-active' : '' }}">Ringkasan</a>
        <a href="{{ route('reader.profile.edit') }}" class="{{ ($active ?? '') === 'profile' ? 'is-active' : '' }}">Profil</a>
        <a href="{{ route('reader.bookmarks') }}" class="{{ ($active ?? '') === 'bookmarks' ? 'is-active' : '' }}">Bookmark</a>
        <a href="{{ route('reader.reading-history') }}" class="{{ ($active ?? '') === 'history' ? 'is-active' : '' }}">Riwayat Bacaan</a>
        <a href="{{ route('reader.comments') }}" class="{{ ($active ?? '') === 'comments' ? 'is-active' : '' }}">Komentar</a>
        <a href="{{ route('reader.contributor.index') }}" class="{{ in_array(($active ?? ''), ['contributor','contributor-status','contributor-apply'], true) ? 'is-active' : '' }}">Kontributor</a>
        <a href="{{ route('reader.settings') }}" class="{{ ($active ?? '') === 'settings' ? 'is-active' : '' }}">Pengaturan</a>
    </nav>
    <form method="POST" action="{{ route('reader.logout') }}" style="margin-top:18px;">
        @csrf
        <button type="submit" class="btn-secondary" style="width:100%;">Keluar</button>
    </form>
</aside>
