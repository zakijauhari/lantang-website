<x-layouts.public :title="$title" :meta-description="$metaDescription" :categories="$categories" :active-category="$activeCategory">
    <section class="page-hero page-hero-narrow">
        <div class="container container-article">
            <p class="eyebrow">Tentang</p>
            <h1 class="page-title">Jernih dalam fakta, lantang dalam suara.</h1>
            <p class="page-lead">{{ config('site.name') }} adalah portal berita digital yang dibangun untuk menyajikan informasi publik dengan kejelasan, konteks, dan tanggung jawab editorial.</p>
        </div>
    </section>

    <section class="section">
        <div class="container container-article">
            <div class="prose-block">
                <h2>Tentang {{ config('site.name') }}</h2>
                <p>{{ config('site.name') }} hadir sebagai ruang jurnalisme digital yang memihak pada kejelasan informasi. Di tengah arus kabar yang cepat dan sering bising, kami memilih bekerja dengan cara yang teliti: memeriksa fakta, merawat konteks, dan menyampaikan isu dengan bahasa yang dapat dipahami.</p>
                <p>Nama “Lantang” membawa semangat untuk bersuara secara terbuka. Tagline <strong>{{ config('site.tagline') }}</strong> menjadi janji kerja kami: berani menyampaikan hal penting, tanpa mengorbankan kejernihan.</p>
            </div>

            <div class="about-pillars">
                <div class="pillar-card">
                    <p class="eyebrow">Visi</p>
                    <h2 class="pillar-title">Menjadi rujukan berita digital yang dipercaya publik.</h2>
                    <p class="pillar-text">Kami ingin pembaca datang ke {{ config('site.name') }} bukan hanya untuk tahu apa yang terjadi, tetapi juga memahami mengapa hal itu penting.</p>
                </div>
                <div class="pillar-card">
                    <p class="eyebrow">Misi</p>
                    <ul class="pillar-list">
                        <li>Menyajikan berita yang akurat, berimbang, dan relevan.</li>
                        <li>Memberi konteks agar pembaca tidak hanya mendapat potongan informasi.</li>
                        <li>Membuka ruang opini yang bertanggung jawab dan beradab.</li>
                        <li>Mendekatkan isu nasional dan daerah dengan pengalaman warga.</li>
                    </ul>
                </div>
            </div>

            <div class="prose-block">
                <h2>Prinsip Editorial</h2>
                <div class="values-grid">
                    <div class="value-item">
                        <h3>Akurat</h3>
                        <p>Fakta diverifikasi sebelum dipublikasikan. Koreksi dilakukan secara terbuka bila diperlukan.</p>
                    </div>
                    <div class="value-item">
                        <h3>Jernih</h3>
                        <p>Bahasa disusun agar mudah dipahami tanpa mengaburkan makna atau konteks.</p>
                    </div>
                    <div class="value-item">
                        <h3>Berimbang</h3>
                        <p>Isu disajikan dengan mendengar pihak-pihak terkait dan memberi ruang klarifikasi.</p>
                    </div>
                    <div class="value-item">
                        <h3>Berpihak pada Publik</h3>
                        <p>Kepentingan pembaca dan masyarakat menjadi pertimbangan utama dalam kerja redaksi.</p>
                    </div>
                </div>
            </div>

            <div class="prose-block editorial-box">
                <h2>Informasi Editorial</h2>
                <p>{{ config('site.name') }} dikelola oleh tim editorial yang terdiri dari editor, peliput, dan kontributor. Setiap karya jurnalistik melalui proses penyuntingan untuk menjaga kualitas dan akurasi.</p>
                <div class="editorial-meta">
                    <div>
                        <p class="editorial-label">Redaksi</p>
                        <p class="editorial-value">Tim Editorial {{ config('site.name') }}</p>
                    </div>
                    <div>
                        <p class="editorial-label">Email Redaksi</p>
                        <p class="editorial-value">redaksi@lantang.com</p>
                    </div>
                    <div>
                        <p class="editorial-label">Lokasi</p>
                        <p class="editorial-value">Jakarta, Indonesia</p>
                    </div>
                </div>
                
            </div>
        </div>
    </section>
</x-layouts.public>