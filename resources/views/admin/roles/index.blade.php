@extends('admin.layouts.app')
@section('heading', 'Role & Permission')

@section('content')
<div class="card" style="margin-bottom:16px;">
    <h2 style="margin:0 0 6px; font-size:22px;">Matriks Role & Permission</h2>
    <p class="muted" style="margin:0;">Tampilan read-only. Sumber kebenaran permission ada di <code>App\Support\Rbac</code> (code) + tabel permission DB bila tersedia. Tidak ada editor permission bebas untuk mencegah privilege escalation.</p>
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Role Kanonik</h3>
    <div style="overflow:auto;">
        <table>
            <thead><tr><th>Role</th><th>Jumlah Permission</th><th>Permission</th></tr></thead>
            <tbody>
            @foreach($canonicalRoles as $role)
                @php($perms = $rolePermissions[$role] ?? [])
                <tr>
                    <td style="vertical-align:top;"><strong>{{ $role }}</strong></td>
                    <td style="vertical-align:top;">{{ count($perms) }}</td>
                    <td>
                        <div style="display:flex; flex-wrap:wrap; gap:4px;">
                            @foreach($perms as $p)
                                <span class="pill" style="font-size:11px;">{{ $p }}</span>
                            @endforeach
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Alias / Legacy Role (Kompatibilitas)</h3>
    <p class="muted" style="font-size:12px;">Alias legacy dipertahankan untuk mencegah lockout. Tidak ada normalisasi otomatis pada DB.</p>
    <div style="overflow:auto;">
        <table>
            <thead><tr><th>Role Legacy</th><th>Alias Canonical</th><th>Permission Kompatibilitas</th></tr></thead>
            <tbody>
            @foreach($legacyAliases as $legacy => $aliases)
                <tr>
                    <td><strong>{{ $legacy }}</strong></td>
                    <td>{{ implode(', ', $aliases) }}</td>
                    <td>
                        <div style="display:flex; flex-wrap:wrap; gap:4px;">
                            @foreach(($legacyPermissions[$legacy] ?? []) as $p)
                                <span class="pill" style="font-size:11px;">{{ $p }}</span>
                            @endforeach
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <h3 style="margin-top:0;">Role di Database (Read-only)</h3>
    <div style="overflow:auto;">
        <table>
            <thead><tr><th>ID</th><th>Name</th><th>Guard</th><th>Jumlah User</th></tr></thead>
            <tbody>
            @forelse($dbRoles as $r)
                <tr>
                    <td>{{ $r->id }}</td>
                    <td>{{ $r->name }}</td>
                    <td>{{ $r->guard_name }}</td>
                    <td>{{ $r->users_count ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">Tidak ada data role DB / tabel belum tersedia.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
