# Ekspor database untuk InfinityFree

InfinityFree tidak menyediakan SSH/CLI dan memblokir koneksi MySQL dari luar, sehingga
migrasi tidak bisa dijalankan dari komputer lokal. Impor berkas SQL berikut lewat
**phpMyAdmin** di Control Panel InfinityFree.

| Berkas | Isi | Kapan dipakai |
| --- | --- | --- |
| `infinityfree-full.sql` | Struktur tabel + data awal (role, akun admin, contoh aduan, perangkat desa) | Instalasi baru / database masih kosong |
| `infinityfree-schema.sql` | Struktur tabel saja (tanpa data) | Akan memulihkan data lama dari dump database sebelumnya |

## Langkah impor (instalasi baru)

1. Buat database MySQL di Control Panel InfinityFree, catat `DB_HOST`, `DB_DATABASE`,
   `DB_USERNAME`, dan `DB_PASSWORD`.
2. Buka **phpMyAdmin** untuk database tersebut.
3. Pilih tab **Import**, unggah `infinityfree-full.sql`, lalu **Go/Kirim**.
4. Pastikan tabel `users`, `roles`, `residents`, dan `migrations` terisi.

## Jika punya data lama

1. Impor `infinityfree-schema.sql` terlebih dahulu.
2. Impor dump data lama Anda (struktur tabel lama akan ditimpa oleh dump tersebut;
   pastikan dump lama sudah dibuat dengan skema yang sama).
3. Periksa tabel `migrations`; jalankan migrasi baru secara manual jika ada.

> Berkas ini dihasilkan dari `php artisan migrate --seed` di MariaDB 10.4 lokal
> (kompatibel dengan MySQL 8 yang dipakai InfinityFree). Jangan mengubahnya manual.
