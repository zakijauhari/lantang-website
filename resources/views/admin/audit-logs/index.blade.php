@extends('admin.layouts.app')
@section('heading', 'Audit Log')

@section('content')
<div class="card" style="margin-bottom:16px;">
    <h2 style="margin:0 0 6px; font-size:22px;">Audit Log</h2>
    <p class="muted" style="margin:0;">Log append-only dari aplikasi. Tidak ada aksi hapus/edit. Data sensitif (password/token/secret) disaring.</p>
    <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="row" style="margin-top:14px; align-items:flex-end;">
        <div style="flex:1; min-width:220px;">
            <label>Cari</label>
            <input type="text" name="q" value="{{ $q }}" placeholder="deskripsi / tipe subject / actor">
        </div>
        <div style="min-width:220px;">
            <label>Action prefix</label>
            <input type="text" name="action" value="{{ $action }}" placeholder="contoh: Role">
        </div>
        <div class="row">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="{{ route('admin.audit-logs.index') }}">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow:auto;">
        <table>
            <thead>
                <tr>
                    <th>Waktu</th>
                    <th>Log</th>
                    <th>Deskripsi / Action</th>
                    <th>Aktor</th>
                    <th>Subject</th>
                    <th>Alasan</th>
                    <th>Before</th>
                    <th>After</th>
                </tr>
            </thead>
            <tbody>
            @forelse($logs as $log)
                @php($props = is_array($log->properties) ? $log->properties : [])
                <tr>
                    <td style="white-space:nowrap;">{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>
                    <td>{{ $log->log_name }}</td>
                    <td>{{ $log->description }}</td>
                    <td>{{ $log->causer_type ? class_basename($log->causer_type).'#'.$log->causer_id : '-' }}</td>
                    <td>{{ $log->subject_type ? class_basename($log->subject_type).'#'.$log->subject_id : '-' }}</td>
                    <td>{{ $props['reason'] ?? ($props['meta']['reason'] ?? '-') }}</td>
                    <td><code style="white-space:pre-wrap; font-size:11px;">{{ json_encode($props['old'] ?? null, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</code></td>
                    <td><code style="white-space:pre-wrap; font-size:11px;">{{ json_encode($props['new'] ?? null, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES) }}</code></td>
                </tr>
            @empty
                <tr><td colspan="8" class="muted">Belum ada audit log.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $logs->links() }}</div>
</div>
@endsection
