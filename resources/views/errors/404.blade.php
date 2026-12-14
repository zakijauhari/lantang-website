<x-layouts.public title="Halaman Tidak Ditemukan — LANTANG.COM" meta-description="Halaman yang Anda cari tidak ditemukan di Lantang.com.">
    <section class="page-hero">
        <div class="container">
            <p class="eyebrow">404</p>
            <h1 class="page-title">Halaman tidak ditemukan</h1>
            <p class="page-lead">Halaman yang Anda cari tidak tersedia, sudah dipindahkan, atau tautannya tidak tepat.</p>
            <div class="page-hero-meta">
                <a class="btn-primary" href="{{ route('home') }}">Kembali ke beranda</a>
            </div>
        </div>
    </section>

    <section class="section section-tight">
        <div class="container">
            <div class="empty-state">
                <p class="eyebrow">Bantuan</p>
                <h2 class="section-title section-title-sm">Coba langkah berikut</h2>
                <p class="section-lead">Periksa kembali alamat halaman, gunakan pencarian, atau buka rubrik yang tersedia.</p>
                <div class="hero-actions" style="margin-top:1rem;">
                    <a class="btn-secondary" href="{{ route('search') }}">Buka pencarian</a>
                    <a class="btn-secondary" href="{{ route('contact') }}">Hubungi redaksi</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.public>
