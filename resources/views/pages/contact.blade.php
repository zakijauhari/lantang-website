<x-layouts.public :title="$title" :meta-description="$metaDescription" :categories="$categories" :active-category="$activeCategory">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">Kontak</p>
            <h1 class="page-title">Hubungi Redaksi</h1>
            <p class="page-lead">Sampaikan pertanyaan, masukan, atau informasi untuk redaksi Lantang.com.</p>
        </div>
    </section>

    <section class="section">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <div class="contact-card">
                        <p class="eyebrow">Informasi Kontak</p>
                        <h2 class="section-title section-title-sm">Lantang.com</h2>
                        <p class="sidebar-text">Kami terbuka untuk masukan pembaca, klarifikasi, serta informasi yang relevan untuk kepentingan publik.</p>

                        <dl class="contact-list">
                            <div class="contact-list-item">
                                <dt>Email Redaksi</dt>
                                <dd><a class="text-link" href="mailto:redaksi@lantang.com">redaksi@lantang.com</a></dd>
                            </div>
                            <div class="contact-list-item">
                                <dt>Telepon</dt>
                                <dd>+62 811 0000 000</dd>
                            </div>
                            <div class="contact-list-item">
                                <dt>Alamat</dt>
                                <dd>Jakarta, Indonesia</dd>
                            </div>
                            <div class="contact-list-item">
                                <dt>Jam Operasional</dt>
                                <dd>Senin – Jumat, 09.00–17.00 WIB</dd>
                            </div>
                        </dl>
                        <p class="form-note">Detail kontak dapat diperbarui melalui pengaturan redaksi.</p>
                    </div>
                </div>

                <div class="contact-form-wrap">
                    @if (session('contact_success'))
                        <div class="form-alert form-alert-success" role="status">{{ session('contact_success') }}</div>
                    @endif
                    @if (isset($errors) && $errors->any())
                        <div class="form-alert form-alert-error" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form class="contact-form" action="{{ route('contact.submit') }}" method="post">
                        @csrf
                        <div class="form-grid">
                            <div class="field">
                                <label class="field-label" for="name">Nama lengkap</label>
                                <input class="field-input" id="name" name="name" type="text" value="{{ old('name') }}" placeholder="Nama Anda" autocomplete="name" required maxlength="120">
                            </div>
                            <div class="field">
                                <label class="field-label" for="email">Email</label>
                                <input class="field-input" id="email" name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" required maxlength="190">
                            </div>
                        </div>
                        <div class="field">
                            <label class="field-label" for="subject">Subjek</label>
                            <input class="field-input" id="subject" name="subject" type="text" value="{{ old('subject') }}" placeholder="Topik pesan" required maxlength="200">
                        </div>
                        <div class="field">
                            <label class="field-label" for="message">Pesan</label>
                            <textarea class="field-input field-textarea" id="message" name="message" rows="6" placeholder="Tulis pesan Anda..." required maxlength="5000">{{ old('message') }}</textarea>
                        </div>
                        <div class="form-actions">
                            <button class="btn-primary" type="submit">Kirim Pesan</button>
                            <p class="form-note">Pesan akan diteruskan ke redaksi.</p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
