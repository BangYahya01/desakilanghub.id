# Web Desa Kilang

Portal resmi **Desa Kilang, Kecamatan Montong Gading, Kabupaten Lombok Timur**.

Aplikasi Laravel 12 (PHP 8.2+) dengan Blade + Vite/Tailwind v4. Tidak ada API;
seluruh halaman dirender server. Antarmuka dan istilah bisnis memakai Bahasa Indonesia.

## Fitur

- **Publik**: beranda, profil desa, pemerintahan/perangkat desa, layanan &
  persyaratan pembuatan surat, transparansi/PPID, berita, galeri, kontak.
- **Admin**: dashboard, data penduduk (import/export Excel), akun warga,
  aduan warga, keuangan (pemasukan/pengeluaran), berita, galeri, profil desa,
  perangkat desa, dokumen transparansi, layanan surat (persyaratan + isi surat),
  navigasi publik (menu header), dan konten beranda (hero, kartu statistik, kartu rute).
- **Data terintegrasi**: jumlah penduduk, statistik, dan profil desa dihitung
  otomatis dari data penduduk berstatus **aktif** (tidak diisi manual).
- **Warga**: registrasi akun (butuh persetujuan admin), profil, aduan.

## Kebutuhan

- PHP 8.2+ dengan ekstensi `fileinfo`, `gd`, `mbstring`, `pdo`, `xml`, `zip`
- Composer 2
- Node.js 20+ dan npm

## Setup lokal

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
npm install
npm run build
php artisan serve
```

Akun seed: `admin@gmail.com` / `password`.

`.env` utama dipakai untuk produksi (MySQL InfinityFree). Untuk development tanpa MySQL,
buat `.env.local` (gitignored) dengan `DB_CONNECTION=sqlite`, lalu jalankan:

```bash
php artisan migrate --seed --env=local
php artisan serve --env=local
```

Jika di Windows muncul `Failed to listen on 127.0.0.1:8000 (reason: ?)`, tambahkan
`--no-reload`:

```bash
php artisan serve --env=local --no-reload
```

## Deploy ke InfinityFree

1. Isi kredensial database di `.env` (`DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`)
   dan pastikan `APP_URL` sesuai domain.
2. Impor database lewat phpMyAdmin: gunakan `database/exports/infinityfree-full.sql` untuk
   instalasi baru. Jika database lama **sudah berisi data**, jangan impor file schema —
   jalankan `database/exports/infinityfree-upgrade.sql` (hanya menambah kolom/tabel baru,
   termasuk `navigation_items`, `homepage_settings`, `homepage_stops`, dan kolom
   `requirements`/`is_public` pada `letter_templates` untuk daftar syarat surat yang
   dapat diubah dari admin).
   Penjelasan lengkap ada di `database/exports/README.md`.
3. Konfigurasi secrets/variable GitHub Actions: `FTP_SERVER`, `FTP_USERNAME`, `FTP_PASSWORD`,
   dan `FTP_SERVER_DIR` (misalnya `htdocs/`).
4. Push ke branch `main`; workflow `.github/workflows/deploy-infinityfree.yml` akan
   mengunggah aplikasi. Berkas `.env` **tidak** ikut terunggah — buat `.env` di hosting
   lewat File Manager sesuai nilai yang sama.

## Perintah

```bash
composer dev        # server + queue + log + vite
npm run dev         # frontend saja
npm run build       # aset produksi
composer test       # config:clear lalu php artisan test
vendor/bin/pint     # format kode
```

## Struktur singkat

```
app/Http/Controllers   controller per fitur
app/Models             model Eloquent
resources/views        halaman publik, admin, dan komponen Blade
resources/css          app.css (admin) & public.css (tema publik)
routes/web.php         seluruh rute (tanpa API)
public/                aset publik, template surat, unggahan lama
```

## Catatan

- Unggahan baru disimpan di `storage/app/public` dan diakses lewat `storage:link`.
  Sebagian data lama masih berada di `public/galeri`, `public/news`, dan
  `public/storage/upload` selama proses migrasi.
- Jangan menampilkan NIK/KK warga di halaman publik. Statistik penduduk hanya
  dalam bentuk agregat.
- Panduan kontribusi agen ada di `AGENTS.md`.
