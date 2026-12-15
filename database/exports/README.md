# Ekspor database untuk Hostinger

Gunakan phpMyAdmin dari hPanel Hostinger untuk mengimpor atau memperbarui database.

| Berkas | Isi | Kapan dipakai |
| --- | --- | --- |
| `hostinger-install.sql` | Struktur tabel + data awal + skema terbaru | Instalasi baru / database masih kosong |
| `hostinger-upgrade.sql` | Menambah kolom/tabel baru yang belum ada, tanpa menghapus data | Database lama yang sudah berisi data |

## Langkah impor (instalasi baru)

1. Buat database MySQL dari hPanel Hostinger, lalu catat `DB_HOST`, `DB_DATABASE`,
   `DB_USERNAME`, dan `DB_PASSWORD`.
2. Buka phpMyAdmin untuk database tersebut.
3. Pilih tab **Import**, unggah `hostinger-install.sql`, lalu **Go/Kirim**.
4. Pastikan tabel `users`, `roles`, `residents`, dan `migrations` terisi.

## Jika database lama sudah berisi data

**Jangan impor `hostinger-install.sql`** karena berkas tersebut berisi `DROP TABLE`
dan dapat menghapus data lama.

1. Backup database terlebih dahulu: phpMyAdmin > **Export** > **Go**.
2. Buka phpMyAdmin > database desa > tab **SQL**.
3. Tempel seluruh isi `hostinger-upgrade.sql`, lalu **Go**.
   File ini hanya menambah kolom yang belum ada dan aman dijalankan berulang kali.
4. Buka `/admin/perangkat-desa` untuk menguji unggah foto perangkat desa.

> Berkas SQL dibuat dari hasil migrasi Laravel dan kompatibel dengan MySQL/MariaDB
> yang digunakan Hostinger. Jangan mengubahnya manual.
