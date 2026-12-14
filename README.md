# LANTANG.COM

Portal berita digital dengan tagline "Jernih Bersuara".

## Pengembangan
Repository ini digunakan untuk pengembangan LANTANG.COM.

## Fokus Awal
- Perancangan dan pengembangan database.
- Pengelolaan struktur tabel dan relasi.
- Pengujian integritas database.
- Dokumentasi dan backup database.

## Status
Tahap awal pengembangan.

## Stack (bootstrap)
- Framework: Laravel 13 (`laravel/framework` ^13.17)
- PHP: 8.4
- Database target: MySQL Community Server 9.7.4 (InnoDB, `utf8mb4` / `utf8mb4_unicode_ci`)
- Strategi database: **A — SQL baseline** sebagai sumber struktur awal (lihat `database/schema/` dan `docs/DATABASE_BASELINE_GUIDE.md`)

## Catatan Setup Lokal
- Gunakan PHP 8.4 (contoh lokal: `C:\dev\tools\php84\php.exe`).
- Salin `.env.example` menjadi `.env` secara lokal (jangan commit `.env`).
- Jangan jalankan import SQL/migration ke database produksi/sumber; gunakan database development kosong.
- Lihat `docs/INITIAL_PROJECT_DATABASE_AUDIT.md` dan `docs/DATABASE_BASELINE_GUIDE.md` sebelum import database.
