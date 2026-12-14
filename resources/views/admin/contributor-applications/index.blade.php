@extends('admin.layouts.app')
@section('heading', 'Pengajuan Kontributor')

@section('content')
<div class="card" style="margin-bottom:16px;">
    <div class="row" style="justify-content:space-between; align-items:flex-end;">
        <div>
            <h2 style="margin:0 0 6px; font-size:22px;">Pengajuan Kontributor</h2>
            <p class="muted" style="margin:0;">Tinjau pengajuan reader menjadi contributor. Persetujuan memberikan role <code>contributor</code> saja, tanpa hak approve/publish.</p>
        </div>
    </div>
    <form method="GET" action="{{ route('admin.contributor-applications.index') }}" class="row" style="margin-top:14px; align-items:flex-end;">
        <div style="flex:1; min-width:220px;">
            <label>Cari</label>
            <input type="text" name="q" value="{{ $q }}" placeholder="Nama / email">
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
        <div class="row">
            <button class="btn btn-primary" type="submit">Filter</button>
            <a class="btn" href="{{ route('admin.contributor-applications.index') }}">Reset</a>
        </div>
    </form>
</div>

<div class="card">
    <div style="overflow:auto;">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Status</th>
                    <th>Dikirim</th>
                    <th>Reviewer</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse($applications as $app)
                <tr>
                    <td>#{{ $app->id }}</td>
                    <td>{{ $app->full_name ?? $app->user?->name }}</td>
                    <td>{{ $app->user?->email ?? '-' }}</td>
                    <td><span class="pill">{{ $app->status }}</span></td>
                    <td>{{ optional($app->submitted_at)->format('Y-m-d H:i') ?? '-' }}</td>
                    <td>{{ $app->reviewer?->name ?? '-' }}</td>
                    <td><a class="btn btn-sm" href="{{ route('admin.contributor-applications.show', $app) }}">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="muted">Belum ada pengajuan kontributor.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    <div style="margin-top:14px;">{{ $applications->links() }}</div>
</div>
@endsection
