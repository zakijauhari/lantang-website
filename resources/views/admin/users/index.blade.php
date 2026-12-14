@extends('admin.layouts.app')
@section('heading', 'Pengguna')

@section('content')
<div class="card" style="margin-bottom:16px;">
    <div class="row" style="justify-content:space-between; align-items:flex-end;">
        <div>
            <h2 style="margin:0 0 6px; font-size:22px;">Pengelolaan Pengguna</h2>
            <p class="muted" style="margin:0;">Lihat akun, role, status, dan riwayat administratif. Perubahan role memerlukan izin <code>roles.manage</code> dan alasan.</p>
        </div>
    </div>
    <form method="GET" action="{{ route('admin.users.index') }}" class="row" style="margin-top:14px; align-items:flex-end;">
        <div style="flex:1; min-width:220px;">
            <label>Cari</label>
            <input type="text" name="q" value="{{ $q }}" placeholder="Nama, email, username">
        </div>
        <div style="min-width:180px;">
            <label>Status</label>
            <select name="status">
                <option value="">Semua status</option>
                @foreach($statuses as $s)
                    <option value="{{ $s }}" @selected($status===$s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div style="min-width:200px;">
            <label>Role</label>
            <select name="role">
                <option value="">Semua role</option>
                @foreach($roles as $r)
                    <option value="{{ $r->name }}" @selected($role===$r->name)>{{ $r->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="row">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="{{ route('admin.users.index') }}">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow:auto;">
        <table>
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Registrasi</th>
                    <th>Aktivitas Terakhir</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($users as $u)
                <tr>
                    <td>
                        <strong>{{ $u->name }}</strong>
                        @if($u->username)<div class="muted">{{ '@'.$u->username }}</div>@endif
                    </td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @forelse($u->roles as $r)
                            <span class="pill">{{ $r->name }}</span>
                        @empty
                            <span class="muted">-</span>
                        @endforelse
                    </td>
                    <td><span class="pill">{{ $u->status ?? 'active' }}</span></td>
                    <td>{{ optional($u->created_at)->format('Y-m-d H:i') }}</td>
                    <td>{{ optional($u->last_login_at)->format('Y-m-d H:i') ?: '-' }}</td>
                    <td><a class="btn btn-sm" href="{{ route('admin.users.show', $u) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Tidak ada pengguna.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $users->links() }}</div>
</div>
@endsection
