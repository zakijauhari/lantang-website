# LANTANG.COM — Database Schema Split

Paket ini memecah **struktur** database `lantang_db` menjadi beberapa file SQL
per modul agar lebih mudah dibaca, dipelajari, dan dibagikan.

> **PENTING:** seluruh file hanya berisi **DDL / struktur** (CREATE TABLE, index,
> primary key, unique key, CHECK, foreign key). **Tidak ada data** pengguna,
> artikel, komentar, transaksi iklan, password, hash password, maupun kredensial.

- **Sumber:** `lantang_db` @ `127.0.0.1:3309`
- **DBMS:** MySQL Community Server **9.7.4**
- **Charset / collation:** `utf8mb4` / `utf8mb4_unicode_ci`
- **Jumlah tabel:** 57
- **Jumlah kolom:** 546
- **Jumlah foreign key:** 86
- **Jumlah CHECK constraint:** 14

---

## 1. Tujuan

1. Memisahkan skema database menjadi unit yang sesuai dengan modul aplikasi.
2. Memudahkan pembaca memahami tabel apa saja yang dimiliki tiap modul.
3. Menyediakan paket struktur yang dapat diimpor ulang pada database kosong.
4. Menjaga relasi antar modul tetap utuh melalui satu file foreign key terpisah.

---

## 2. Daftar File

| File | Isi | Tabel | Kolom | FK |
|---|---|---:|---:|---:|
| `00_FULL_DATABASE_SCHEMA.sql` | Struktur lengkap semua tabel + semua FK | 57 | 546 | 86 |
| `01_USER_AUTHENTICATION.sql` | Autentikasi & otorisasi pengguna | 10 | 77 | 9 |
| `02_NEWS_EDITORIAL.sql` | Editorial berita & artikel | 14 | 144 | 37 |
| `03_CATEGORIES_TAGS.sql` | Kategori & tag | 4 | 25 | 5 |
| `04_MEDIA_MANAGEMENT.sql` | Manajemen media | 2 | 30 | 4 |
| `05_READER_INTERACTION.sql` | Interaksi pembaca | 4 | 54 | 11 |
| `06_ADVERTISEMENT.sql` | Periklanan | 7 | 86 | 14 |
| `07_WEBSITE_CMS.sql` | CMS website | 5 | 49 | 5 |
| `08_SYSTEM_INFRASTRUCTURE.sql` | Infrastruktur sistem | 11 | 81 | 1 |
| `09_FOREIGN_KEY_RELATIONSHIPS.sql` | Seluruh foreign key lintas modul | — | — | 86 |
| `DATABASE_MANIFEST.txt` | Manifest tabel, modul, kolom, PK, FK | — | — | — |

Catatan: jumlah FK pada file modul dihitung dari FK yang **berasal dari tabel**
di modul tersebut. Foreign key selalu didefinisikan di `09_FOREIGN_KEY_RELATIONSHIPS.sql`,
bukan di file modul.

---

## 3. Isi Setiap Modul

### 01_USER_AUTHENTICATION.sql — Autentikasi & Otorisasi Pengguna
`users`, `user_profiles`, `roles`, `permissions`, `model_has_roles`,
`model_has_permissions`, `role_has_permissions`, `login_attempts`,
`email_verifications`, `password_reset_tokens`

### 02_NEWS_EDITORIAL.sql — Editorial Berita & Artikel
`articles`, `article_authors`, `article_submissions`, `article_assignments`,
`article_approvals`, `article_reviews`, `article_revisions`,
`article_status_history`, `article_sources`, `article_media`, `article_related`,
`article_views`, `article_daily_stats`, `article_reports`

### 03_CATEGORIES_TAGS.sql — Kategori & Tag
`categories`, `tags`, `article_category`, `article_tag`

### 04_MEDIA_MANAGEMENT.sql — Manajemen Media
`media`, `media_folders`

### 05_READER_INTERACTION.sql — Interaksi Pembaca
`comments`, `comment_reports`, `contact_messages`, `correction_requests`

### 06_ADVERTISEMENT.sql — Periklanan
`advertisers`, `advertisement_positions`, `advertisements`,
`advertisement_inquiries`, `advertisement_clicks`, `advertisement_daily_stats`,
`banners`

### 07_WEBSITE_CMS.sql — CMS Website
`pages`, `menus`, `menu_items`, `redirects`, `settings`

### 08_SYSTEM_INFRASTRUCTURE.sql — Infrastruktur Sistem
`activity_logs`, `notifications`, `system_notifications`,
`newsletter_subscribers`, `migrations`, `cache`, `cache_locks`, `sessions`,
`jobs`, `job_batches`, `failed_jobs`

---

## 4. Urutan Import yang Benar

### Opsi A — Per modul (disarankan untuk belajar)

1. Buat database kosong (jangan memakai database sumber).
2. Impor `01` sampai `08`. Urutan antar modul **tidak wajib**, karena file modul
   belum mengandung foreign key.
3. Impor `09_FOREIGN_KEY_RELATIONSHIPS.sql` **paling akhir**.
4. Verifikasi jumlah tabel, kolom, dan foreign key (lihat bagian 8).

### Opsi B — Struktur lengkap

1. Buat database kosong.
2. Impor `00_FULL_DATABASE_SCHEMA.sql` saja.
3. File ini membuat semua tabel terlebih dahulu, lalu menambahkan seluruh
   foreign key di bagian akhir, sehingga urutan tabel tidak menjadi masalah.

> File tidak memuat `DROP TABLE` dan tidak memuat `CREATE DATABASE`.
> Impor hanya ke database **kosong**. Jika ingin mengulang, hapus dulu database
> tujuan secara manual, lalu buat ulang.

---

## 5. Import dengan MySQL Workbench

1. Buka koneksi ke server MySQL tujuan.
2. Buat schema baru, misalnya `lantang_db_restore`
   (klik kanan **Schemas** → **Create Schema...**).
3. Pilih menu **Server** → **Data Import**.
4. Pilih **Import from Self-Contained File**, lalu pilih file SQL.
5. Pada **Default Target Schema**, pilih schema yang baru dibuat.
6. Klik **Start Import**.
7. Ulangi untuk file berikutnya sesuai urutan (modul `01`–`08`, lalu `09`).
8. Refresh panel **Schemas** untuk melihat tabel yang terbentuk.

Alternatif: buka file SQL di tab query, pilih schema tujuan pada dropdown
**Default Schema**, lalu klik ikon petir (Execute).

---

## 6. Import dengan Command Line

Contoh untuk MySQL 9.7.4 di `127.0.0.1:3309`:

```bash
# 1. Buat database kosong
mysql -u root -p -h 127.0.0.1 -P 3309 \
  -e "CREATE DATABASE lantang_db_restore CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 2. Impor modul (ulangi untuk 01 sampai 08)
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 01_USER_AUTHENTICATION.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 02_NEWS_EDITORIAL.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 03_CATEGORIES_TAGS.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 04_MEDIA_MANAGEMENT.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 05_READER_INTERACTION.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 06_ADVERTISEMENT.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 07_WEBSITE_CMS.sql
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 08_SYSTEM_INFRASTRUCTURE.sql

# 3. Impor seluruh foreign key paling akhir
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 09_FOREIGN_KEY_RELATIONSHIPS.sql
```

Pada Windows `cmd.exe`, gunakan tanda `<` dengan cara yang sama. Pada
PowerShell, gunakan `Get-Content file.sql | mysql ...` atau
`cmd /c "mysql ... < file.sql"` bila operator `<` tidak dikenali.

Untuk opsi struktur lengkap:

```bash
mysql -u root -p -h 127.0.0.1 -P 3309 lantang_db_restore < 00_FULL_DATABASE_SCHEMA.sql
```

---

## 7. Catatan Foreign Key Lintas Modul

- Seluruh **86 foreign key** berada di `09_FOREIGN_KEY_RELATIONSHIPS.sql`.
- Nama constraint, kolom child, tabel/kolom parent, `ON DELETE`, dan `ON UPDATE`
  disalin persis dari database sumber.
- Beberapa relasi menghubungkan modul yang berbeda, misalnya:
  - `users.avatar_media_id` → `media.id` (01 → 04)
  - `articles.featured_image_id` / `og_image_id` → `media.id` (02 → 04)
  - `articles.category_id` → `categories.id` (02 → 03)
  - `articles.author_id` → `users.id` (02 → 01)
  - `menu_items.menu_id` → `menus.id` (07 internal)
  - `advertisement_clicks.article_id` → `articles.id` (06 → 02)
  - `notifications.user_id` → `users.id` (08 → 01)
- Karena itu, **jangan** menjalankan file modul secara terpisah tanpa `09` jika
  ingin relasi utuh.
- `09` harus dijalankan setelah semua tabel modul terbentuk. File ini membungkus
  proses dengan `FOREIGN_KEY_CHECKS=0` dan mengembalikannya ke nilai semula.

---

## 8. Verifikasi Setelah Import

```sql
SELECT COUNT(*) AS tabel
FROM information_schema.TABLES
WHERE TABLE_SCHEMA = 'lantang_db_restore' AND TABLE_TYPE = 'BASE TABLE';
-- harus 57

SELECT COUNT(*) AS kolom
FROM information_schema.COLUMNS
WHERE TABLE_SCHEMA = 'lantang_db_restore';
-- harus 546

SELECT COUNT(*) AS foreign_key
FROM information_schema.REFERENTIAL_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = 'lantang_db_restore';
-- harus 86

SELECT COUNT(*) AS check_constraint
FROM information_schema.TABLE_CONSTRAINTS
WHERE CONSTRAINT_SCHEMA = 'lantang_db_restore' AND CONSTRAINT_TYPE = 'CHECK';
-- harus 14
```

---

## 9. Batasan dan Catatan Teknis

- **Tanpa data.** Tidak ada pernyataan `INSERT`, `CREATE USER`, `GRANT`, atau
  kredensial di dalam paket.
- **Nilai `AUTO_INCREMENT`** (counter baris berikutnya) tidak disertakan karena
  merupakan state runtime, bukan struktur. Kolom `AUTO_INCREMENT` tetap ada.
- **Nama constraint dan index** dipertahankan persis seperti sumber.
- **CHECK constraint** (14 buah) dipertahankan, termasuk yang berasal dari dump
  MariaDB dengan pola nama `*_chk_*`.
- **FULLTEXT index** `articles_title_excerpt_body_fulltext` dipertahankan.
- **Tanpa trigger, view, routine, atau event** — database sumber memang tidak
  memilikinya.
- Paket ini tidak mengubah database sumber dalam bentuk apa pun.
