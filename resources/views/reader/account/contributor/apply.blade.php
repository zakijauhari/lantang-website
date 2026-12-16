<x-layouts.public :title="$title" :meta-description="'Form pengajuan kontributor LANTANG.COM.'" :categories="collect()" :active-category="null">
    <section class="account-wrap">
        <div class="container">
            <div class="account-grid">
                @include('reader.account._side', ['user' => $user, 'active' => 'contributor-apply'])
                <div>
                    @if($errors->any())
                        <div class="alert alert-error">
                            <strong>Pengajuan belum dapat dikirim:</strong>
                            <ul style="margin:8px 0 0 18px;">
                                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="account-card">
                        <p class="eyebrow">Pengajuan Kontributor</p>
                        <h1 class="account-card-title">Form Pengajuan</h1>
                        <p class="auth-lead">Isi data dengan benar. Semua persetujuan wajib dicentang secara sadar. Pengajuan akan ditinjau redaksi.</p>

                        <form method="POST" action="{{ route('reader.contributor.apply.store') }}" class="auth-form">
                            @csrf
                            <div class="field">
                                <label for="full_name">Nama lengkap *</label>
                                <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $user->name) }}" required maxlength="120">
                            </div>
                            <div class="field">
                                <label for="phone">Nomor HP/WhatsApp (opsional)</label>
                                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" maxlength="30">
                            </div>
                            <div class="field">
                                <label for="occupation">Pekerjaan / profesi (opsional)</label>
                                <input id="occupation" name="occupation" type="text" value="{{ old('occupation') }}" maxlength="120">
                            </div>
                            <div class="field">
                                <label for="organization">Organisasi / media (opsional)</label>
                                <input id="organization" name="organization" type="text" value="{{ old('organization') }}" maxlength="120">
                            </div>
                            <div class="field">
                                <label for="expertise_topics">Topik minat/keahlian (opsional)</label>
                                <input id="expertise_topics" name="expertise_topics" type="text" value="{{ old('expertise_topics') }}" maxlength="255" placeholder="Contoh: politik lokal, pendidikan, lingkungan">
                            </div>
                            <div class="field">
                                <label for="portfolio_url">Tautan portofolio/contoh tulisan (opsional)</label>
                                <input id="portfolio_url" name="portfolio_url" type="url" value="{{ old('portfolio_url') }}" maxlength="255" placeholder="https://...">
                            </div>
                            <div class="field">
                                <label for="bio">Bio singkat (opsional)</label>
                                <textarea id="bio" name="bio" rows="3" maxlength="1000">{{ old('bio') }}</textarea>
                            </div>
                            <div class="field">
                                <label for="motivation">Motivasi / alasan ingin menjadi kontributor *</label>
                                <textarea id="motivation" name="motivation" rows="5" required minlength="20" maxlength="2000">{{ old('motivation') }}</textarea>
                            </div>

                            <div style="margin:18px 0; padding:14px; border:1px solid var(--line); border-radius:14px; background:var(--surface-2);">
                                <h2 style="margin:0 0 8px; font-size:18px;">Syarat & Pernyataan Kontributor (DRAFT TEKNIS)</h2>
                                <p class="muted" style="font-size:12px; margin:0 0 10px;">DRAFT TEKNIS — butuh persetujuan pemilik dan peninjauan hukum sebelum diberlakukan sebagai ketentuan resmi. Versi: <code>{{ $consentVersion }}</code></p>
                                <pre style="white-space:pre-wrap; font-family:inherit; font-size:13px; line-height:1.7; margin:0 0 12px;">{{ $consentText }}</pre>

                                <input type="hidden" name="consent_version" value="{{ $consentVersion }}">

                                <label style="display:flex; gap:10px; margin:8px 0; align-items:flex-start;">
                                    <input type="checkbox" name="consent_terms" value="1" required {{ old('consent_terms') ? 'checked' : '' }}>
                                    <span>Saya telah membaca dan menyetujui syarat & ketentuan kontributor di atas. *</span>
                                </label>
                                <label style="display:flex; gap:10px; margin:8px 0; align-items:flex-start;">
                                    <input type="checkbox" name="consent_originality" value="1" required {{ old('consent_originality') ? 'checked' : '' }}>
                                    <span>Saya menyatakan konten yang saya ajukan adalah karya yang berhak saya gunakan/sampaikan. *</span>
                                </label>
                                <label style="display:flex; gap:10px; margin:8px 0; align-items:flex-start;">
                                    <input type="checkbox" name="consent_sources" value="1" required {{ old('consent_sources') ? 'checked' : '' }}>
                                    <span>Saya akan mencantumkan sumber dan kutipan secara benar. *</span>
                                </label>
                                <label style="display:flex; gap:10px; margin:8px 0; align-items:flex-start;">
                                    <input type="checkbox" name="consent_no_plagiarism" value="1" required {{ old('consent_no_plagiarism') ? 'checked' : '' }}>
                                    <span>Saya menyatakan tidak menjiplak karya pihak lain. *</span>
                                </label>
                                <label style="display:flex; gap:10px; margin:8px 0; align-items:flex-start;">
                                    <input type="checkbox" name="consent_editorial_process" value="1" required {{ old('consent_editorial_process') ? 'checked' : '' }}>
                                    <span>Saya menyetujui proses pemeriksaan dan penyuntingan redaksi. *</span>
                                </label>
                                <label style="display:flex; gap:10px; margin:8px 0; align-items:flex-start;">
                                    <input type="checkbox" name="consent_no_publish_guarantee" value="1" required {{ old('consent_no_publish_guarantee') ? 'checked' : '' }}>
                                    <span>Saya memahami pengajuan tidak menjamin konten akan diterbitkan. *</span>
                                </label>
                            </div>

                            <div style="display:flex; gap:10px; flex-wrap:wrap;">
                                <button type="submit" class="btn-primary">Kirim Pengajuan</button>
                                <a href="{{ route('reader.contributor.index') }}" class="btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
