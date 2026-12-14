@extends('admin.layouts.app')
@section('heading', 'Detail Pengajuan Kontributor')

@section('content')
<div class="row" style="justify-content:space-between; margin-bottom:16px;">
    <div>
        <h2 style="margin:0 0 6px; font-size:22px;">Pengajuan #{{ $application->id }}</h2>
        <p class="muted" style="margin:0;">{{ $application->full_name }} — {{ $application->user?->email ?? '-' }}</p>
    </div>
    <div><a class="btn" href="{{ route('admin.contributor-applications.index') }}">Kembali</a></div>
</div>

<div class="grid" style="grid-template-columns:repeat(auto-fit,minmax(300px,1fr)); margin-bottom:16px;">
    <div class="card">
        <h3 style="margin-top:0;">Data Pengaju</h3>
        <table>
            <tr><th style="width:38%;">Nama</th><td>{{ $application->full_name }}</td></tr>
            <tr><th>Email</th><td>{{ $application->user?->email ?? '-' }}</td></tr>
            <tr><th>Telepon</th><td>{{ $application->phone ?: '-' }}</td></tr>
            <tr><th>Pekerjaan</th><td>{{ $application->occupation ?: '-' }}</td></tr>
            <tr><th>Organisasi</th><td>{{ $application->organization ?: '-' }}</td></tr>
            <tr><th>Topik</th><td>{{ $application->expertise_topics ?: '-' }}</td></tr>
            <tr><th>Portofolio</th><td>@if($application->portfolio_url)<a href="{{ $application->portfolio_url }}" target="_blank" rel="noopener noreferrer">{{ $application->portfolio_url }}</a>@else - @endif</td></tr>
            <tr><th>Status akun</th><td>{{ $application->user?->status ?? '-' }}</td></tr>
            <tr><th>Role user saat ini</th><td>
                @forelse(($application->user?->roles ?? collect()) as $r)
                    <span class="pill">{{ $r->name }}</span>
                @empty - @endforelse
            </td></tr>
        </table>
    </div>
    <div class="card">
        <h3 style="margin-top:0;">Status Pengajuan</h3>
        <table>
            <tr><th style="width:38%;">Status</th><td><span class="pill">{{ $application->status }}</span></td></tr>
            <tr><th>Dikirim</th><td>{{ optional($application->submitted_at)->format('Y-m-d H:i:s') ?: '-' }}</td></tr>
            <tr><th>Ditinjau</th><td>{{ optional($application->reviewed_at)->format('Y-m-d H:i:s') ?: '-' }}</td></tr>
            <tr><th>Reviewer</th><td>{{ $application->reviewer?->name ?? '-' }}</td></tr>
            <tr><th>Catatan/Alasan</th><td>{{ $application->review_notes ?: '-' }}</td></tr>
        </table>
    </div>
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Motivasi / Bio</h3>
    <p><strong>Bio:</strong><br>{{ $application->bio ?: '-' }}</p>
    <p style="margin-bottom:0;"><strong>Motivasi:</strong><br>{{ $application->motivation }}</p>
</div>

<div class="card" style="margin-bottom:16px;">
    <h3 style="margin-top:0;">Consent</h3>
    <p class="muted" style="font-size:12px;">DRAFT TEKNIS — butuh persetujuan pemilik/peninjauan hukum sebelum diberlakukan sebagai ketentuan resmi.</p>
    <table>
        <tr><th style="width:38%;">Versi consent</th><td>{{ $application->consent_version ?? '-' }}</td></tr>
        <tr><th>Waktu consent</th><td>{{ optional($application->consent_accepted_at)->format('Y-m-d H:i:s') ?: '-' }}</td></tr>
        <tr><th>Hash teks consent</th><td><code style="font-size:11px;">{{ $application->consent_text_hash ?? '-' }}</code></td></tr>
        <tr><th>Orisinalitas</th><td>{{ $application->consent_originality ? 'Ya' : 'Tidak' }}</td></tr>
        <tr><th>Sumber/kutipan</th><td>{{ $application->consent_sources ? 'Ya' : 'Tidak' }}</td></tr>
        <tr><th>Anti-plagiarisme</th><td>{{ $application->consent_no_plagiarism ? 'Ya' : 'Tidak' }}</td></tr>
        <tr><th>Proses editorial</th><td>{{ $application->consent_editorial_process ? 'Ya' : 'Tidak' }}</td></tr>
        <tr><th>Tidak ada jaminan publikasi</th><td>{{ $application->consent_no_publish_guarantee ? 'Ya' : 'Tidak' }}</td></tr>
    </table>
    <details style="margin-top:10px;">
        <summary class="muted" style="cursor:pointer;">Lihat teks consent (draft teknis)</summary>
        <pre style="white-space:pre-wrap; font-family:inherit; font-size:13px; line-height:1.7; margin-top:10px;">{{ $consentText }}</pre>
    </details>
</div>

<div class="card">
    <h3 style="margin-top:0;">Keputusan Review</h3>
    @if($application->isPending())
        @if(auth()->id() === $application->user_id)
            <div class="alert alert-error">Anda tidak dapat meninjau pengajuan Anda sendiri.</div>
        @else
            <form method="POST" action="{{ route('admin.contributor-applications.review', $application) }}" onsubmit="return confirm('Konfirmasi keputusan review? Tindakan ini akan tercatat di audit log.');">
                @csrf
                @method('PUT')
                <div style="margin-bottom:12px;">
                    <label>Keputusan *</label>
                    <select name="decision" required>
                        <option value="">Pilih keputusan</option>
                        <option value="approve" @selected(old('decision')==='approve')>Setujui (beri role contributor)</option>
                        <option value="reject" @selected(old('decision')==='reject')>Tolak</option>
                    </select>
                </div>
                <div style="margin-bottom:12px;">
                    <label>Alasan / catatan (wajib) *</label>
                    <textarea name="reason" rows="4" required minlength="5" maxlength="1000" placeholder="Tuliskan alasan keputusan">{{ old('reason') }}</textarea>
                </div>
                <div class="row">
                    <button type="submit" class="btn btn-primary">Simpan Keputusan</button>
                </div>
                <p class="muted" style="font-size:12px; margin-top:10px;">Persetujuan akan memberi role <code>contributor</code> saja. Tidak memberi izin approve/publish. Tindakan dicatat di audit log dan dijalankan atomik (transaksi).</p>
            </form>
        @endif
    @else
        <div class="alert alert-success">Pengajuan ini sudah diproses ({{ $application->status }}). Tidak ada perubahan status ulang dari UI ini.</div>
    @endif
</div>
@endsection
