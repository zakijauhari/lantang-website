@extends('admin.layouts.app')
@section('heading', 'Detail Pengguna')

@section('content')
<div class="row" style="justify-content:space-between; margin-bottom:16px;">
    <div>
        <h2 style="margin:0 0 6px; font-size:22px;">{{ $managedUser->name }}</h2>
        <p class="muted" style="margin:0;">{{ $managedUser->email }} @if($managedUser->username) · {{ '@'.$managedUser->username }} @endif</p>
    </div>
    <div><a class="btn" href="{{ route('admin.users.index') }}">Kembali</a></div>
</div>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(280px,1fr)); margin-bottom:16px;">
    <div class="card">
        <h3 style="margin-top:0;">Profil Akun</h3>
        <table>
            <tr><th style="width:40%;">Status</th><td>{{ $managedUser->status ?? 'active' }}</td></tr>
            <tr><th>Registrasi</th><td>{{ optional($managedUser->created_at)->format('Y-m-d H:i:s') ?: '-' }}</td></tr>
            <tr><th>Aktivitas terakhir</th><td>{{ optional($managedUser->last_login_at)->format('Y-m-d H:i:s') ?: '-' }}</td></tr>
            <tr><th>Email terverifikasi</th><td>{{ optional($managedUser->email_verified_at)->format('Y-m-d H:i:s') ?: '-' }}</td></tr>
            <tr><th>Role saat ini</th><td>
                @forelse($managedUser->roles as $r)
                    <span class="pill">{{ $r->name }}</span>
                @empty
                    <span class="muted">Tidak ada role</span>
                @endforelse
            </td></tr>
        </table>
        <p class="muted" style="margin-top:12px; font-size:12px;">Password/hash/token/session tidak ditampilkan.</p>
    </div>

    <div class="card">
        <h3 style="margin-top:0;">Status EIC</h3>
        <p style="margin:0 0 8px;">
            @if($eicAssigned)
                <span class="pill">Editor-in-Chief sudah ditetapkan (ada akun dengan role EIC)</span>
            @else
                <span class="pill" style="background:#fff7ed;color:#9a3412;">Belum ada Editor-in-Chief yang ditetapkan</span>
            @endif
        </p>
        <p class="muted" style="font-size:12px; margin:0;">EIC tidak boleh ditetapkan otomatis. Penetapan harus eksplisit, beralasan, tercatat audit, dan disetujui pemilik.</p>
    </div>
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Ubah Role (Aman)</h3>
    @if($canManageRoles)
        @if(auth()->id() === $managedUser->id)
            <div class="alert alert-error">Anda tidak dapat mengubah role akun sendiri (proteksi self-elevation).</div>
        @else
            <form method="POST" action="{{ route('admin.users.role.update', $managedUser) }}" class="row" style="align-items:flex-end;">
                @csrf
                @method('PUT')
                <div style="min-width:220px;">
                    <label>Role</label>
                    <select name="role" required>
                        <option value="">Pilih role</option>
                        <optgroup label="Role Kanonik">
                            @foreach($canonicalRoles as $r)
                                <option value="{{ $r }}" @selected(old('role')===$r)>{{ $r }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Legacy (kompatibilitas, perlu approval)">
                            @foreach(array_keys(\App\Support\Rbac::LEGACY_ROLE_ALIASES) as $r)
                                <option value="{{ $r }}" @selected(old('role')===$r)>{{ $r }} (legacy)</option>
                            @endforeach
                        </optgroup>
                    </select>
                </div>
                <div style="min-width:180px;">
                    <label>Aksi</label>
                    <select name="action" required>
                        <option value="assign" @selected(old('action')==='assign')>Berikan role</option>
                        <option value="revoke" @selected(old('action')==='revoke')>Cabut role</option>
                    </select>
                </div>
                <div style="flex:1; min-width:260px;">
                    <label>Alasan (wajib)</label>
                    <input type="text" name="reason" value="{{ old('reason') }}" minlength="5" maxlength="500" required placeholder="Contoh: penetapan tugas editorial oleh pemilik">
                </div>
                <div>
                    <button class="btn btn-primary" type="submit">Simpan Perubahan Role</button>
                </div>
            </form>
            <p class="muted" style="font-size:12px; margin-top:10px;">Semua perubahan role dicatat ke audit log. Technical Admin tidak otomatis mendapat izin editorial. EIC hanya boleh ditetapkan eksplisit setelah persetujuan pemilik.</p>
        @endif
    @else
        <div class="alert alert-error">Anda tidak memiliki izin <code>roles.manage</code> untuk mengubah role.</div>
    @endif
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Permission Efektif</h3>
    <p class="muted" style="font-size:12px;">Dihitung dari role kanonik/legacy + permission DB (jika ada). Ini tampilan read-only.</p>
    <div style="display:flex; flex-wrap:wrap; gap:6px;">
        @forelse($effectivePermissions as $perm)
            <span class="pill">{{ $perm }}</span>
        @empty
            <span class="muted">Tidak ada permission efektif.</span>
        @endforelse
    </div>
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Matriks Permission Role (Referensi)</h3>
    <div style="overflow:auto;">
        <table>
            <thead><tr><th>Role</th><th>Permission</th></tr></thead>
            <tbody>
                @foreach($rolePermissionMap as $roleName => $perms)
                    <tr>
                        <td style="vertical-align:top;"><strong>{{ $roleName }}</strong></td>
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

<div class="card">
    <h3 style="margin-top:0;">Riwayat Audit Pengguna Ini</h3>
    <div style="overflow:auto;">
        <table>
            <thead><tr><th>Waktu</th><th>Aksi</th><th>Aktor</th><th>Alasan</th><th>Sebelum</th><th>Sesudah</th></tr></thead>
            <tbody>
            @forelse($auditLogs as $log)
                @php($props = is_array($log->properties) ? $log->properties : [])
                <tr>
                    <td>{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->causer_type ? class_basename($log->causer_type).'#'.$log->causer_id : '-' }}</td>
                    <td>{{ $props['reason'] ?? ($props['meta']['reason'] ?? '-') }}</td>
                    <td><code style="white-space:pre-wrap; font-size:11px;">{{ json_encode($props['old'] ?? null, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</code></td>
                    <td><code style="white-space:pre-wrap; font-size:11px;">{{ json_encode($props['new'] ?? null, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</code></td>
                </tr>
            @empty
                <tr><td colspan="6" class="muted">Belum ada audit log untuk pengguna ini.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
