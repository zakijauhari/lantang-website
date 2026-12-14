<?php

namespace App\Support;

/**
 * DATA DEMONSTRASI SEMENTARA (BUKAN BERITA SUNGGUHAN).
 * Digunakan untuk Phase 1 tampilan publik tanpa koneksi database.
 */
class DemoContent
{
    public static function categories(): array
    {
        return [
            ['slug' => 'nasional', 'name' => 'Nasional', 'description' => 'Perkembangan isu publik, kebijakan, dan dinamika nasional dari berbagai penjuru Indonesia.'],
            ['slug' => 'daerah', 'name' => 'Daerah', 'description' => 'Kabar dari daerah yang menyoroti masyarakat, layanan publik, dan perubahan di tingkat lokal.'],
            ['slug' => 'ekonomi', 'name' => 'Ekonomi', 'description' => 'Bisnis, kebijakan ekonomi, UMKM, dan dampaknya pada kehidupan sehari-hari.'],
            ['slug' => 'budaya', 'name' => 'Budaya', 'description' => 'Seni, sastra, tradisi, dan gagasan yang membentuk identitas kita.'],
            ['slug' => 'opini', 'name' => 'Opini', 'description' => 'Sudut pandang, tafsir, dan gagasan yang mendorong percakapan publik.'],
            ['slug' => 'lingkungan', 'name' => 'Lingkungan', 'description' => 'Isu alam, iklim, dan upaya menjaga ruang hidup bersama.'],
        ];
    }

    public static function category(string $slug): ?array
    {
        foreach (self::categories() as $category) {
            if ($category['slug'] === $slug) {
                return $category;
            }
        }

        return null;
    }

    public static function articles(): array
    {
        return [
            [
                'slug' => 'ruang-publik-dan-hak-mendapat-informasi-yang-jernih',
                'title' => 'Ruang Publik dan Hak Mendapat Informasi yang Jernih',
                'excerpt' => 'Di tengah banjir informasi, kejelasan menjadi kebutuhan warga. Bagaimana jurnalisme dapat menjaga kepercayaan tanpa kehilangan keberanian bertanya.',
                'body' => [
                    'Di ruang publik yang semakin ramai, warga tidak hanya membutuhkan banyak informasi, tetapi informasi yang jernih. Kejernihan berarti fakta dapat ditelusuri, konteks tidak dipotong, dan kepentingan pembaca ditempatkan di depan.',
                    'Redaksi yang baik bekerja dengan disiplin: memeriksa sumber, membuka ruang klarifikasi, dan membedakan laporan dari opini. Kebiasaan ini memang tidak selalu cepat, tetapi ia membangun kepercayaan yang lebih tahan lama.',
                    'Bagi pembaca, kejelasan juga berarti kemudahan memahami isu rumit. Bahasa yang sederhana, struktur berita yang rapi, serta penjelasan latar belakang membantu warga mengambil keputusan dengan lebih tenang.',
                    'Lantang.com menempatkan prinsip ini sebagai dasar kerja editorial: bersuara dengan lantang, namun tetap jernih dalam cara menyampaikan fakta.',
                ],
                'category' => 'nasional',
                'category_name' => 'Nasional',
                'author' => 'Redaksi Lantang',
                'author_role' => 'Tim Editorial',
                'date' => '2026-05-18',
                'date_label' => '18 Mei 2026',
                'read_time' => '5 menit baca',
                'image' => 'https://images.unsplash.com/photo-1529107386315-e1a2ed48a620?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Ilustrasi ruang publik dan diskusi warga. (Foto demonstrasi: Unsplash)',
                'featured' => true,
                'popular' => true,
                'editor_pick' => true,
            ],
            [
                'slug' => 'pasar-pagi-dan-ritme-ekonomi-keluarga',
                'title' => 'Pasar Pagi dan Ritme Ekonomi Keluarga',
                'excerpt' => 'Dari lapak sayur hingga toko kelontong, ekonomi harian bergerak lewat hubungan kepercayaan yang dibangun bertahun-tahun.',
                'body' => [
                    'Sebelum matahari tinggi, pasar pagi sudah hidup. Di sana harga bukan sekadar angka, tetapi hasil tawar-menawar, kepercayaan, dan kebiasaan lama antara penjual dan pembeli.',
                    'Ekonomi keluarga sering bergantung pada ritme kecil ini: stok yang datang tepat waktu, biaya transportasi yang terkendali, dan daya beli tetangga sekitar.',
                    'Ketika kebijakan harga atau distribusi berubah, dampaknya terasa cepat. Karena itu, laporan ekonomi tidak hanya soal grafik besar, tetapi juga soal meja dapur warga.',
                ],
                'category' => 'ekonomi',
                'category_name' => 'Ekonomi',
                'author' => 'Nadia Prameswari',
                'author_role' => 'Peliput Ekonomi',
                'date' => '2026-05-17',
                'date_label' => '17 Mei 2026',
                'read_time' => '4 menit baca',
                'image' => 'https://images.unsplash.com/photo-1488459716781-31db52582fe9?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Suasana pasar tradisional pada pagi hari. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => true,
                'editor_pick' => false,
            ],
            [
                'slug' => 'perpustakaan-keliling-menjaga-selera-baca-anak',
                'title' => 'Perpustakaan Keliling Menjaga Selera Baca Anak',
                'excerpt' => 'Sebuah mobil kecil membawa buku, cerita, dan alasan baru bagi anak-anak untuk menunggu sore hari.',
                'body' => [
                    'Di lapangan desa, sebuah mobil berhenti dan pintunya dibuka. Anak-anak berlari membawa tas kain, siap menukar cerita minggu lalu dengan petualangan baru.',
                    'Perpustakaan keliling bukan hanya soal akses buku. Ia menghadirkan pengalaman membaca sebagai peristiwa sosial: ada tawa, rekomendasi, dan kebiasaan datang kembali.',
                    'Program sederhana seperti ini menunjukkan bahwa budaya literasi tumbuh dari kedekatan, bukan hanya dari bangunan besar.',
                ],
                'category' => 'budaya',
                'category_name' => 'Budaya',
                'author' => 'Ari Wibowo',
                'author_role' => 'Peliput Budaya',
                'date' => '2026-05-16',
                'date_label' => '16 Mei 2026',
                'read_time' => '4 menit baca',
                'image' => 'https://images.unsplash.com/photo-1521587760476-6c12a4b040da?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Buku-buku di ruang baca komunitas. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => false,
                'editor_pick' => true,
            ],
            [
                'slug' => 'jalan-pesisir-dan-cerita-yang-tertinggal',
                'title' => 'Jalan Pesisir dan Cerita yang Tertinggal',
                'excerpt' => 'Pembangunan infrastruktur membuka akses, tetapi warga juga ingin sejarah tempat tinggalnya tidak hilang.',
                'body' => [
                    'Jalan baru membuat perjalanan lebih cepat. Namun bagi warga pesisir, jalan juga mengubah cara mereka mengenal kampung sendiri: warung pindah, titik kumpul bergeser, dan batas lama memudar.',
                    'Pembangunan selalu membawa harapan. Tugas jurnalisme adalah mencatat harapan itu sekaligus mendengar apa yang dikhawatirkan warga.',
                    'Cerita daerah sering tersembunyi di detail kecil. Di situlah suara yang jarang terdengar bisa menemukan tempatnya.',
                ],
                'category' => 'daerah',
                'category_name' => 'Daerah',
                'author' => 'Siti Rahma',
                'author_role' => 'Peliput Daerah',
                'date' => '2026-05-15',
                'date_label' => '15 Mei 2026',
                'read_time' => '3 menit baca',
                'image' => 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Garis pantai di wilayah pesisir. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => true,
                'editor_pick' => false,
            ],
            [
                'slug' => 'udara-kota-dan-pilihan-kebijakan-yang-tak-terlihat',
                'title' => 'Udara Kota dan Pilihan Kebijakan yang Tak Terlihat',
                'excerpt' => 'Kualitas udara sering dibicarakan saat kabut terasa. Padahal dampaknya bekerja pelan, setiap hari, pada tubuh warga.',
                'body' => [
                    'Kualitas udara jarang menjadi berita utama sampai langit berubah warna. Namun data harian menunjukkan bahwa paparan kecil yang terus-menerus punya dampak besar.',
                    'Kebijakan transportasi, ruang hijau, dan industri tidak berdiri sendiri. Semuanya bertemu di paru-paru warga kota.',
                    'Membaca isu lingkungan berarti membaca pilihan-pilihan yang tampak teknis, tetapi sangat pribadi bagi keluarga yang hidup di dalamnya.',
                ],
                'category' => 'lingkungan',
                'category_name' => 'Lingkungan',
                'author' => 'Dimas Arga',
                'author_role' => 'Peliput Lingkungan',
                'date' => '2026-05-14',
                'date_label' => '14 Mei 2026',
                'read_time' => '5 menit baca',
                'image' => 'https://images.unsplash.com/photo-1473448912268-2022ce9509d8?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Hutan kabut sebagai pengingat isu lingkungan. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => false,
                'editor_pick' => true,
            ],
            [
                'slug' => 'ketika-opini-bertemu-tanggung-jawab',
                'title' => 'Ketika Opini Bertemu Tanggung Jawab',
                'excerpt' => 'Opini yang kuat tidak harus keras. Ia bisa tajam sekaligus mempersilakan pembaca berpikir.',
                'body' => [
                    'Opini bukan sekadar reaksi cepat. Ia adalah upaya merangkai fakta, nilai, dan pengalaman menjadi argumen yang bisa diuji.',
                    'Tanggung jawab penulis opini adalah menunjukkan pijakannya. Dari mana data berasal, mengapa kesimpulan diambil, dan di mana batas keyakinan pribadi.',
                    'Ruang opini yang sehat membuat perbedaan tidak menjadi ancaman, melainkan bahan percakapan publik.',
                ],
                'category' => 'opini',
                'category_name' => 'Opini',
                'author' => 'M. Fajar',
                'author_role' => 'Kolumnis',
                'date' => '2026-05-13',
                'date_label' => '13 Mei 2026',
                'read_time' => '4 menit baca',
                'image' => 'https://images.unsplash.com/photo-1455390582262-044cdead277a?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Meja tulis dan catatan opini. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => true,
                'editor_pick' => false,
            ],
            [
                'slug' => 'kelas-malam-untuk-pekerja-muda',
                'title' => 'Kelas Malam untuk Pekerja Muda',
                'excerpt' => 'Setelah jam kerja selesai, sebagian orang memilih belajar lagi. Bukan untuk gelar semata, tetapi untuk peluang.',
                'body' => [
                    'Ruang kelas menyala hingga malam. Pesertanya datang dengan seragam kerja, laptop lama, dan tujuan yang sangat praktis: menambah keterampilan.',
                    'Bagi pekerja muda, belajar adalah cara menjaga pilihan tetap terbuka. Di tengah perubahan pasar kerja, satu keterampilan baru bisa mengubah arah karier.',
                    'Cerita seperti ini mengingatkan bahwa pendidikan tidak selalu berlangsung di kampus besar; sering kali ia hadir di ruang sederhana yang konsisten.',
                ],
                'category' => 'nasional',
                'category_name' => 'Nasional',
                'author' => 'Lina Hartati',
                'author_role' => 'Kontributor',
                'date' => '2026-05-12',
                'date_label' => '12 Mei 2026',
                'read_time' => '3 menit baca',
                'image' => 'https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Diskusi belajar kelompok. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => false,
                'editor_pick' => false,
            ],
            [
                'slug' => 'usaha-kecil-dan-cerita-di-balik-kemasan',
                'title' => 'Usaha Kecil dan Cerita di Balik Kemasan',
                'excerpt' => 'Produk lokal bersaing bukan hanya dengan harga, tetapi dengan cerita, kualitas, dan kepercayaan pelanggan.',
                'body' => [
                    'Di balik kemasan sederhana, ada perhitungan bahan baku, tenaga, dan risiko yang ditanggung keluarga pemilik usaha.',
                    'UMKM sering belajar sambil berjalan: mencoba kemasan baru, memotret produk, lalu memahami apa yang membuat pembeli kembali.',
                    'Berita ekonomi yang dekat dengan UMKM membantu melihat bahwa pertumbuhan juga lahir dari usaha-usaha kecil yang tekun.',
                ],
                'category' => 'ekonomi',
                'category_name' => 'Ekonomi',
                'author' => 'Raka Putra',
                'author_role' => 'Peliput Ekonomi',
                'date' => '2026-05-11',
                'date_label' => '11 Mei 2026',
                'read_time' => '4 menit baca',
                'image' => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=1600&q=80',
                'image_caption' => 'Proses kerja pelaku usaha kecil. (Foto demonstrasi: Unsplash)',
                'featured' => false,
                'popular' => false,
                'editor_pick' => false,
            ],
        ];
    }

    public static function featured(): array
    {
        foreach (self::articles() as $article) {
            if ($article['featured']) {
                return $article;
            }
        }

        return self::articles()[0];
    }

    public static function latest(int $limit = 6): array
    {
        $articles = self::articles();
        usort($articles, fn ($a, $b) => strcmp($b['date'], $a['date']));
        return array_slice($articles, 0, $limit);
    }

    public static function popular(int $limit = 5): array
    {
        $popular = array_values(array_filter(self::articles(), fn ($a) => $a['popular']));
        return array_slice($popular, 0, $limit);
    }

    public static function editorPicks(int $limit = 3): array
    {
        $picks = array_values(array_filter(self::articles(), fn ($a) => $a['editor_pick']));
        return array_slice($picks, 0, $limit);
    }

    public static function byCategory(string $slug): array
    {
        return array_values(array_filter(self::articles(), fn ($a) => $a['category'] === $slug));
    }

    public static function findArticle(string $slug): ?array
    {
        foreach (self::articles() as $article) {
            if ($article['slug'] === $slug) {
                return $article;
            }
        }

        return null;
    }

    public static function related(string $categorySlug, string $exceptSlug, int $limit = 3): array
    {
        $related = array_values(array_filter(self::articles(), fn ($a) => $a['category'] === $categorySlug && $a['slug'] !== $exceptSlug));
        if (count($related) < $limit) {
            $extra = array_values(array_filter(self::articles(), fn ($a) => $a['slug'] !== $exceptSlug && $a['category'] !== $categorySlug));
            $related = array_merge($related, $extra);
        }
        return array_slice($related, 0, $limit);
    }

    public static function search(string $query): array
    {
        $q = mb_strtolower(trim($query));
        if ($q === '') {
            return [];
        }

        return array_values(array_filter(self::articles(), function ($article) use ($q) {
            $haystack = mb_strtolower($article['title'] . ' ' . $article['excerpt'] . ' ' . $article['category_name'] . ' ' . $article['author']);
            return str_contains($haystack, $q);
        }));
    }
}