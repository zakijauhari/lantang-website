# LAPORAN AKHIR — SPLIT DATABASE SCHEMA LANTANG.COM

**Tanggal:** 16 November 2026
**Lokasi output:** `C:\dev\lantang\delivery\LANTANG_DATABASE_SQL_SPLIT\`
**Sifat pekerjaan:** dokumentasi & ekspor struktur (DDL) — **read-only** terhadap database sumber.

---

## 1. Identitas Database Sumber

| Item | Nilai |
|---|---|
| Host | `127.0.0.1` |
| Port | `3309` |
| DBMS | MySQL Community Server **9.7.4** |
| `@@version_comment` | MySQL Community Server - GPL |
| Datadir | `C:\dev\tools\mysql-9.7.4-stage6-on\data\` |
| Nama database | `lantang_db` |
| Charset / collation | `utf8mb4` / `utf8mb4_unicode_ci` |
| `lower_case_table_names` | `1` |
| `innodb_native_foreign_keys` | `ON` |
| Status verifikasi | **SESUAI** — port, versi, dan nama database cocok dengan yang diminta |

Catatan operasional: instance 3309 dalam keadaan berhenti saat pekerjaan dimulai.
Instance dinyalakan secara manual (bukan Windows Service, tanpa mengubah `my.ini`)
hanya untuk membaca metadata, lalu dimatikan kembali pada akhir pekerjaan.

---

## 2. Jumlah Objek Aktual

| Objek | Jumlah |
|---|---:|
| Tabel (`BASE TABLE`) | **57** |
| Kolom | **546** |
| Primary key | **57** |
| Unique constraint/index | **27** |
| Foreign key | **86** |
| CHECK constraint | **14** |
| Baris index (`STATISTICS`) | **280** |
| Nama index unik | **204** |
| View / trigger / routine / event | **0** |
| Tabel terpartisi | **0** |
| Kolom generated | **0** |

Distribusi aturan foreign key:

| ON DELETE | ON UPDATE | Jumlah |
|---|---|---:|
| CASCADE | NO ACTION | 34 |
| SET NULL | NO ACTION | 49 |
| NO ACTION | NO ACTION | 3 |
| **Total** | | **86** |

---

## 3. Daftar Tabel per Modul

Semua 57 tabel aktual terpetakan **tepat satu kali**. Tidak ada tabel yang
dikarang dan tidak ada tabel aktual yang tidak terpetakan.

### `01_USER_AUTHENTICATION.sql` — Autentikasi & Otorisasi Pengguna (10 tabel, 77 kolom, 9 FK)
`users`, `user_profiles`, `roles`, `permissions`, `model_has_roles`,
`model_has_permissions`, `role_has_permissions`, `login_attempts`,
`email_verifications`, `password_reset_tokens`

### `02_NEWS_EDITORIAL.sql` — Editorial Berita & Artikel (14 tabel, 144 kolom, 37 FK)
`articles`, `article_authors`, `article_submissions`, `article_assignments`,
`article_approvals`, `article_reviews`, `article_revisions`,
`article_status_history`, `article_sources`, `article_media`, `article_related`,
`article_views`, `article_daily_stats`, `article_reports`

### `03_CATEGORIES_TAGS.sql` — Kategori & Tag (4 tabel, 25 kolom, 5 FK)
`categories`, `tags`, `article_category`, `article_tag`

### `04_MEDIA_MANAGEMENT.sql` — Manajemen Media (2 tabel, 30 kolom, 4 FK)
`media`, `media_folders`

### `05_READER_INTERACTION.sql` — Interaksi Pembaca (4 tabel, 54 kolom, 11 FK)
`comments`, `comment_reports`, `contact_messages`, `correction_requests`

### `06_ADVERTISEMENT.sql` — Periklanan (7 tabel, 86 kolom, 14 FK)
`advertisers`, `advertisement_positions`, `advertisements`,
`advertisement_inquiries`, `advertisement_clicks`, `advertisement_daily_stats`,
`banners`

### `07_WEBSITE_CMS.sql` — CMS Website (5 tabel, 49 kolom, 5 FK)
`pages`, `menus`, `menu_items`, `redirects`, `settings`

### `08_SYSTEM_INFRASTRUCTURE.sql` — Infrastruktur Sistem (11 tabel, 81 kolom, 1 FK)
`activity_logs`, `notifications`, `system_notifications`,
`newsletter_subscribers`, `migrations`, `cache`, `cache_locks`, `sessions`,
`jobs`, `job_batches`, `failed_jobs`

### `09_FOREIGN_KEY_RELATIONSHIPS.sql` — Relasi Lintas Modul (86 FK)
Seluruh foreign key, termasuk relasi antar modul, dengan nama constraint,
kolom child, parent, `ON DELETE`, dan `ON UPDATE` yang sama persis dengan sumber.

---

## 4. Daftar File, Ukuran, dan SHA256

| File | Ukuran (byte) | Baris | SHA256 |
|---|---:|---:|---|
| `00_FULL_DATABASE_SCHEMA.sql` | 70.139 | 1.248 | `1D3CEC132D2D5D89A63A2C0B4B5DC9B26C102E170264C7576A9DA80129795F4B` |
| `01_USER_AUTHENTICATION.sql` | 9.657 | 174 | `8C922779DCB1D52C545BBBEC918241965A9235F96A1F9B68375747405118BCE3` |
| `02_NEWS_EDITORIAL.sql` | 16.577 | 295 | `A1C60C1614262CE077FD1A3174B4A6F10C3DDB4E5A4A1067B1FF2E116B31C736` |
| `03_CATEGORIES_TAGS.sql` | 3.550 | 69 | `AE9BDFA2493612D7D92C10F4D60C8DACF42B5B6F35EA3C8B8233554BB01DFEC5` |
| `04_MEDIA_MANAGEMENT.sql` | 3.474 | 66 | `F5EB79E2AD042509B9671BADC1A6AA7E122C395201D2B0C87D4DD070AFDCD7BC` |
| `05_READER_INTERACTION.sql` | 5.827 | 107 | `62987F1CD6F492B639D41FB2C53283B004EDCCE507829E958B1A5567A54CEE88` |
| `06_ADVERTISEMENT.sql` | 9.447 | 168 | `3A75A09A982FE11475163CEAA2C0CB846FE2297E9DC5D0D3C0502E0AA8FE3F25` |
| `07_WEBSITE_CMS.sql` | 5.416 | 104 | `2291CB24512FE296548EA22741BF705134E83A07F98EEE465B3E70EEF26613EF` |
| `08_SYSTEM_INFRASTRUCTURE.sql` | 9.449 | 178 | `CBCC0EF6FB5FAFBCF1BCB976D385A7B7A1886DEB90292BEFF9841781A1922D2D` |
| `09_FOREIGN_KEY_RELATIONSHIPS.sql` | 22.553 | 361 | `3D06E294EB3D303B3DE280F61347BC233176877E2C22D60638FC3AAEB9A07DB9` |
| `DATABASE_MANIFEST.txt` | 15.669 | 301 | `0BF1D9183DAF3FD32FF4F64F7E19799A01AAD6D29278E50367E98A5DE5A6518B` |
| `README.md` | 8.769 | 169 | `2482FC669D52D8FD04290E5804A816B64FFC450A0F1EE9A23BC8326630D5EE74` |

File `SHA256SUMS.txt` berisi checksum seluruh file di atas (kecuali laporan ini
dan dirinya sendiri).

---

## 5. Strategi Foreign Key

- File modul `01`–`08` **tidak** memuat `FOREIGN KEY`, sehingga seluruh
  `CREATE TABLE` dapat dieksekusi dalam urutan apa pun.
- `09_FOREIGN_KEY_RELATIONSHIPS.sql` memuat **86 `ALTER TABLE ... ADD CONSTRAINT`**,
  satu per foreign key, dijalankan setelah semua tabel berdiri.
- `00_FULL_DATABASE_SCHEMA.sql` menggunakan strategi yang sama: 57 tabel dibuat
  lebih dulu, lalu 86 FK ditambahkan di bagian akhir.
- Tidak ada relasi komposit: seluruh 86 FK adalah satu kolom (86 baris
  `KEY_COLUMN_USAGE` = 86 constraint).
- Relasi lintas modul tidak dihilangkan. Contoh: `users.avatar_media_id` → `media.id`
  (01→04), `articles.category_id` → `categories.id` (02→03),
  `advertisement_clicks.article_id` → `articles.id` (06→02),
  `notifications.user_id` → `users.id` (08→01).

---

## 6. Validasi Struktur

### 6.1 Validasi terhadap metadata sumber

Hasil impor dibandingkan dengan `information_schema` database sumber pada tujuh
dimensi. Perbandingan dilakukan untuk **dua** hasil impor: jalur modul (`01`–`08`
lalu `09`) dan jalur file lengkap (`00`).

| Dimensi | Sumber | Impor modul | Impor 00 | Selisih |
|---|---:|---:|---:|---:|
| Tabel (nama, engine, row format, collation, comment) | 57 | 57 | 57 | **0** |
| Kolom (urutan, tipe, nullability, default, extra, collation, comment) | 546 | 546 | 546 | **0** |
| Index (nama, urutan kolom, unique, tipe, prefix, expression) | 280 | 280 | 280 | **0** |
| Constraint (PK/UNIQUE/FK/CHECK) | 184 | 184 | 184 | **0** |
| CHECK clause | 14 | 14 | 14 | **0** |
| Foreign key (kolom, parent, ON DELETE, ON UPDATE) | 86 | 86 | 86 | **0** |
| Partisi | 0 | 0 | 0 | **0** |

**Kesimpulan:** struktur hasil ekspor **identik** dengan database sumber pada
seluruh dimensi yang diuji, untuk kedua metode impor.

### 6.2 Pemeriksaan cakupan modul

| Pemeriksaan | Hasil |
|---|---|
| Tabel aktual terpetakan tepat satu kali | **PASS** — 57/57, 0 duplikat |
| Nama tabel dalam file sesuai pemetaan modul | **PASS** — 8/8 file |
| `CREATE TABLE` di file modul | **PASS** — 57 (unik 57) |
| `CREATE TABLE` di `00_FULL` | **PASS** — 57 |
| `ADD CONSTRAINT` di `09` | **PASS** — 86 |
| Import modul tanpa `09` | **PASS** — semua tabel terbentuk |
| Import `09` setelah modul | **PASS** — 86 FK terbentuk |

### 6.3 Yang dipertahankan

- Seluruh kolom, tipe, nullability, default, comment, dan collation.
- Seluruh primary key (57) dan unique key (27).
- Seluruh index non-unique dan FULLTEXT
  (`articles_title_excerpt_body_fulltext`).
- Seluruh CHECK constraint (14), termasuk pola `*_chk_*` dari dump MariaDB.
- Seluruh foreign key (86) beserta nama constraint, `ON DELETE`, dan `ON UPDATE`.
- Engine `InnoDB` dan table options.

### 6.4 Penyesuaian yang disengaja (bukan kehilangan struktur)

- **Nilai counter `AUTO_INCREMENT` tidak disertakan.** Ini adalah state runtime
  (bergantung jumlah baris), bukan struktur. Atribut kolom `AUTO_INCREMENT`
  tetap dipertahankan.
- **Tidak ada `DROP TABLE` / `CREATE DATABASE`.** Paket ditujukan untuk database
  kosong; README menjelaskan cara membuat schema tujuan.
- File modul tidak memuat FK (dipindahkan ke `09`) sesuai strategi yang diminta.

---

## 7. Pemeriksaan Data Sensitif

Pemindaian seluruh file SQL:

| Pola yang dicari | Hasil |
|---|---|
| `INSERT INTO`, `REPLACE INTO`, `VALUES (...)` | **Tidak ada** |
| `CREATE USER`, `ALTER USER`, `DROP USER` | **Tidak ada** |
| `GRANT`, `REVOKE`, `IDENTIFIED BY`, `SET PASSWORD` | **Tidak ada** |
| Hash password (`$2y$`, `bcrypt`), `APP_KEY`, `DB_*PASSWORD` | **Tidak ada** |
| Private key / sertifikat | **Tidak ada** |
| Nilai data pengguna, artikel, komentar, iklan | **Tidak ada** |

Satu-satunya kemunculan kata "password" adalah **nama kolom** `password` pada
tabel `users` dan **nama tabel** `password_reset_tokens`, yaitu definisi
struktur — bukan nilai atau hash.

---

## 8. Pengujian Import

Pengujian dilakukan pada **instance baru yang terisolasi**, bukan database
sumber dan bukan instance staging yang sudah ada:

| Item | Nilai |
|---|---|
| Port | `3312` (instance baru, sebelumnya tidak ada) |
| Versi | MySQL Community Server 9.7.4 |
| Datadir | `C:\dev\lantang-backups\20261116-split-validation\data` (baru) |
| Konfigurasi | `my.ini` baru; `lower_case_table_names=1`; `utf8mb4` |
| Database uji | `verify_modules` (jalur modul) dan `verify_full` (file lengkap) |

Hasil:

- `01`–`08` diimpor berurutan → **exit 0**, tanpa error.
- `09` diimpor setelahnya → **exit 0**, 86 FK terbentuk.
- `00_FULL_DATABASE_SCHEMA.sql` diimpor ke database terpisah → **exit 0**.
- Perbandingan metadata vs sumber → **0 selisih** pada semua dimensi (bagian 6.1).
- Instance verifikasi dimatikan setelah pengujian. Datadir dan snapshot bukti
  disimpan di `C:\dev\lantang-backups\20261116-split-validation\`.

---

## 9. Konfirmasi Database Sumber Tidak Diubah

Selama pekerjaan hanya dijalankan operasi baca: `SELECT`, `SHOW CREATE TABLE`,
dan pembacaan `information_schema`. Tidak ada `CREATE`, `ALTER`, `DROP`,
`TRUNCATE`, `INSERT`, `UPDATE`, `DELETE`, migration, maupun perubahan `.env` /
konfigurasi MySQL.

Bukti keutuhan data sumber:

| Pemeriksaan | Hasil |
|---|---|
| `CHECKSUM TABLE ... EXTENDED` 57 tabel vs baseline preflight 13 Nov 2026 | **0 perbedaan** |
| Rowcount 57 tabel vs baseline preflight | **0 perbedaan**, total **422 baris** |
| Jumlah tabel / kolom / FK / CHECK sebelum vs sesudah | 57 / 546 / 86 / 14 — tidak berubah |
| DDL atau DML dijalankan | **Tidak ada** |

Instance 3309 dinyalakan hanya untuk membaca metadata dan dimatikan kembali
setelah selesai; file data, `my.ini`, akun, dan isi database tidak diubah.

---

## 10. Kesimpulan

| Kriteria | Status |
|---|---|
| Semua tabel aktual terpetakan tepat satu kali | **PASS** |
| Semua kolom dipertahankan | **PASS** |
| Semua primary key dipertahankan | **PASS** |
| Semua unique index dipertahankan | **PASS** |
| Semua index dipertahankan | **PASS** |
| Semua CHECK constraint dipertahankan | **PASS** |
| Semua foreign key dipertahankan | **PASS** |
| ON DELETE / ON UPDATE sama | **PASS** |
| Tidak ada INSERT / data pengguna | **PASS** |
| Tidak ada password / credential / rahasia | **PASS** |
| Tidak ada CREATE USER / GRANT | **PASS** |
| Tidak ada konflik nama tabel | **PASS** |
| Urutan import jelas dan dapat dijalankan | **PASS** |
| Struktur hasil impor identik dengan sumber | **PASS** — 0 selisih |
| Database sumber tidak diubah | **PASS** — checksum & rowcount identik |

**Status akhir: BERHASIL.** Paket struktur database per modul telah dibuat dan
divalidasi. Tidak ada perbedaan struktur antara hasil ekspor dan database sumber.
