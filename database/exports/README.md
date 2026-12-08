# Ekspor database untuk InfinityFree

InfinityFree tidak menyediakan SSH/CLI dan memblokir koneksi MySQL dari luar, sehingga
migrasi tidak bisa dijalankan dari komputer lokal. Impor berkas SQL berikut lewat
**phpMyAdmin** di Control Panel InfinityFree.

| Berkas | Isi | Kapan dipakai |
| --- | --- | --- |
| `infinityfree-full.sql` | Struktur tabel + data awal (role, akun admin, contoh aduan, perangkat desa) | Instalasi baru / database masih kosong |
| `infinityfree-schema.sql` | Struktur tabel saja (tanpa data) | Membuat database baru yang akan diisi dump data lama |
| `infinityfree-upgrade.sql` | Menambah kolom/tabel baru yang belum ada, tanpa menghapus data | Database lama yang sudah berisi data |

## Langkah impor (instalasi baru)

1. Buat database MySQL di Control Panel InfinityFree, catat `DB_HOST`, `DB_DATABASE`,
   `DB_USERNAME`, dan `DB_PASSWORD`.
2. Buka **phpMyAdmin** untuk database tersebut.
3. Pilih tab **Import**, unggah `infinityfree-full.sql`, lalu **Go/Kirim**.
4. Pastikan tabel `users`, `roles`, `residents`, dan `migrations` terisi.

## Jika database lama sudah berisi data

**Jangan impor `infinityfree-schema.sql` atau `infinityfree-full.sql`** — keduanya berisi
`DROP TABLE` dan akan menghapus data lama.

1. Backup dulu: phpMyAdmin > **Export** > **Go**.
2. Buka phpMyAdmin > database desa > tab **SQL**.
3. Tempel seluruh isi `infinityfree-upgrade.sql`, lalu **Go**.
   File ini hanya menambah kolom yang belum ada dan aman dijalankan berulang kali.
4. Buka `/admin/perangkat-desa` untuk menguji unggah foto perangkat desa.

> Berkas ini dihasilkan dari `php artisan migrate --seed` di MariaDB 10.4 lokal
> (kompatibel dengan MySQL 8 yang dipakai InfinityFree). Jangan mengubahnya manual.
