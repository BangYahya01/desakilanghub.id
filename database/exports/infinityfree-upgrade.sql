-- ============================================================
-- Upgrade database InfinityFree TANPA menghapus data lama
-- ------------------------------------------------------------
-- Jalankan file ini di phpMyAdmin (tab SQL) pada database desa.
-- Aman dijalankan berulang kali: kolom hanya ditambah jika belum ada.
-- WAJIB backup database (phpMyAdmin > Export) sebelum menjalankan.
-- ============================================================

-- 1) village_profiles.population_count — kolom lama, dipertahankan agar
--    kompatibel. Aplikasi kini menghitung jumlah penduduk dari tabel residents.
SET @has_population_count := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'village_profiles'
      AND COLUMN_NAME = 'population_count'
);

SET @sql := IF(
    @has_population_count = 0,
    'ALTER TABLE `village_profiles` ADD COLUMN `population_count` INT UNSIGNED NULL DEFAULT NULL AFTER `families_count`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 2) village_officials.photo_path (migrasi 2026_12_08)
SET @has_photo_path := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'village_officials'
      AND COLUMN_NAME = 'photo_path'
);

SET @sql := IF(
    @has_photo_path = 0,
    'ALTER TABLE `village_officials` ADD COLUMN `photo_path` VARCHAR(255) NULL DEFAULT NULL AFTER `position`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 3) Tabel navigation_items (migrasi 2026_12_08_210000)
--    Menu header publik kini dapat diubah dari /admin/navigasi.
CREATE TABLE IF NOT EXISTS `navigation_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `label` varchar(60) NOT NULL,
  `url` varchar(255) NOT NULL DEFAULT '/',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `open_in_new_tab` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @has_navigation_items := (SELECT COUNT(*) FROM `navigation_items`);

INSERT INTO `navigation_items` (`label`, `url`, `sort_order`, `is_active`, `open_in_new_tab`, `created_at`, `updated_at`)
SELECT d.label, d.url, d.sort_order, d.is_active, d.open_in_new_tab, NOW(), NOW()
FROM (
    SELECT 'Beranda' AS label, '/' AS url, 1 AS sort_order, 1 AS is_active, 0 AS open_in_new_tab
    UNION ALL SELECT 'Profil', '/profil-desa', 2, 1, 0
    UNION ALL SELECT 'Pemerintahan', '/pemerintah-desa', 3, 1, 0
    UNION ALL SELECT 'Layanan', '/layanan-desa', 4, 1, 0
    UNION ALL SELECT 'Transparansi', '/transparansi', 5, 1, 0
    UNION ALL SELECT 'Berita', '/berita', 6, 1, 0
    UNION ALL SELECT 'Galeri', '/galeri-desa', 7, 1, 0
    UNION ALL SELECT 'Kontak', '/kontak-operasional', 8, 1, 0
) AS d
WHERE @has_navigation_items = 0;

-- 4) Tabel homepage_settings (migrasi 2026_12_08_220000)
--    Konten hero + kartu statistik beranda.
CREATE TABLE IF NOT EXISTS `homepage_settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `eyebrow` varchar(120) DEFAULT NULL,
  `title` varchar(120) NOT NULL DEFAULT 'Desa Kilang',
  `subtitle` text DEFAULT NULL,
  `hero_image_path` varchar(255) DEFAULT NULL,
  `primary_button_label` varchar(60) DEFAULT NULL,
  `primary_button_url` varchar(255) DEFAULT NULL,
  `secondary_button_label` varchar(60) DEFAULT NULL,
  `secondary_button_url` varchar(255) DEFAULT NULL,
  `stat_one_label` varchar(40) DEFAULT NULL,
  `stat_one_value` varchar(40) DEFAULT NULL,
  `stat_two_label` varchar(40) DEFAULT NULL,
  `stat_two_value` varchar(40) DEFAULT NULL,
  `stat_three_label` varchar(40) DEFAULT NULL,
  `stat_three_value` varchar(40) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kolom foto latar hero (migrasi 2026_12_08_230000)
SET @has_hero_image_path := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'homepage_settings'
      AND COLUMN_NAME = 'hero_image_path'
);

SET @sql := IF(
    @has_hero_image_path = 0,
    'ALTER TABLE `homepage_settings` ADD COLUMN `hero_image_path` VARCHAR(255) NULL DEFAULT NULL AFTER `subtitle`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_homepage_settings := (SELECT COUNT(*) FROM `homepage_settings`);
INSERT INTO `homepage_settings`
    (`eyebrow`, `title`, `subtitle`, `primary_button_label`, `primary_button_url`,
     `secondary_button_label`, `secondary_button_url`,
     `stat_one_label`, `stat_one_value`, `stat_two_label`, `stat_two_value`,
     `stat_three_label`, `stat_three_value`, `created_at`, `updated_at`)
SELECT
    'Pemerintah Kabupaten Lombok Timur', 'Desa Kilang',
    'Kecamatan Montong Gading — satu pintu untuk profil desa, layanan warga, transparansi anggaran, berita, dan dokumentasi kegiatan dalam satu rute.',
    'Masuk ke Dashboard', '/login', 'Jelajahi Rute Desa', '#rute',
    'Dusun', NULL, 'Luas Wilayah', NULL, 'Rute Layanan', NULL, NOW(), NOW()
FROM (SELECT 1) AS dummy
WHERE @has_homepage_settings = 0;

-- 5) Tabel homepage_stops (migrasi 2026_12_08_220001)
--    Kartu Rute Layanan pada beranda.
CREATE TABLE IF NOT EXISTS `homepage_stops` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(100) NOT NULL,
  `tag` varchar(60) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `icon` varchar(50) NOT NULL DEFAULT 'fa-route',
  `href` varchar(255) NOT NULL DEFAULT '/',
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `open_in_new_tab` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET @has_homepage_stops := (SELECT COUNT(*) FROM `homepage_stops`);

INSERT INTO `homepage_stops` (`title`, `tag`, `description`, `icon`, `href`, `sort_order`, `is_active`, `open_in_new_tab`, `created_at`, `updated_at`)
SELECT d.title, d.tag, d.description, d.icon, d.href, d.sort_order, 1, 0, NOW(), NOW()
FROM (
    SELECT 'Profil Desa' AS title, 'Informasi Umum' AS tag, 'Sejarah, visi & misi, kondisi geografis, demografi, dan peta wilayah desa.' AS description, 'fa-home' AS icon, '/profil-desa' AS href, 1 AS sort_order
    UNION ALL SELECT 'Pemerintahan', 'Kelembagaan', 'Struktur organisasi, perangkat desa, BPD, dan lembaga kemasyarakatan.', 'fa-users', '/pemerintah-desa', 2
    UNION ALL SELECT 'Layanan Desa', 'Pelayanan', 'Panduan persyaratan, alur pelayanan, dan unduh formulir surat desa.', 'fa-concierge-bell', '/layanan-desa', 3
    UNION ALL SELECT 'Transparansi & PPID', 'Informasi Publik', 'Realisasi APBDes, dokumen RPJMDes/RKPDes, peraturan desa, dan DIP.', 'fa-balance-scale', '/transparansi', 4
    UNION ALL SELECT 'Berita & Informasi', 'Kabar Desa', 'Kabar terbaru, pengumuman, dan agenda kegiatan Desa Kilang.', 'fa-newspaper', '/berita', 5
    UNION ALL SELECT 'Galeri Desa', 'Dokumentasi', 'Dokumentasi foto kegiatan pemerintahan dan masyarakat desa.', 'fa-images', '/galeri-desa', 6
    UNION ALL SELECT 'Kontak & Jam Pelayanan', 'Bantuan', 'Alamat kantor, nomor telepon, email, dan jam pelayanan desa.', 'fa-address-book', '/kontak-operasional', 7
) AS d
WHERE @has_homepage_stops = 0;

-- 6) Tabel letter_templates (migrasi 2026_12_10_000000)
--    Template surat dengan editor berformat (HTML terbatas, bukan HTML mentah).
CREATE TABLE IF NOT EXISTS `letter_templates` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Kolom judul cetak surat (migrasi 2026_12_10_000001).
-- Ditambahkan terpisah agar tabel letter_templates lama ikut terbarui.
SET @has_letter_title := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'letter_templates'
      AND COLUMN_NAME = 'title'
);

SET @sql := IF(
    @has_letter_title = 0,
    'ALTER TABLE `letter_templates` ADD COLUMN `title` VARCHAR(150) NULL DEFAULT NULL AFTER `name`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 7) Logo kop surat (migrasi 2026_12_10_000002)
--    Logo diunggah di /admin/profil-desa, bukan dari file Word.
SET @has_profile_logo := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'village_profiles'
      AND COLUMN_NAME = 'logo_path'
);

SET @sql := IF(
    @has_profile_logo = 0,
    'ALTER TABLE `village_profiles` ADD COLUMN `logo_path` VARCHAR(255) NULL DEFAULT NULL AFTER `province`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 8) Persyaratan surat + status publik (migrasi 2026_12_11_000000)
--    Persyaratan diisi dari panel admin /admin/surat, satu butir per baris.
SET @has_letter_requirements := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'letter_templates'
      AND COLUMN_NAME = 'requirements'
);

SET @sql := IF(
    @has_letter_requirements = 0,
    'ALTER TABLE `letter_templates` ADD COLUMN `requirements` TEXT NULL DEFAULT NULL AFTER `description`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SET @has_letter_is_public := (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'letter_templates'
      AND COLUMN_NAME = 'is_public'
);

SET @sql := IF(
    @has_letter_is_public = 0,
    'ALTER TABLE `letter_templates` ADD COLUMN `is_public` TINYINT(1) NOT NULL DEFAULT 1 AFTER `requirements`',
    'SELECT 1'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- 9) Catat migrasi agar `php artisan migrate` tidak mengulanginya
SET @next_batch := (SELECT COALESCE(MAX(`batch`), 0) + 1 FROM `migrations`);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_07_000000_add_population_count_to_village_profiles_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_07_000000_add_population_count_to_village_profiles_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_08_200000_add_photo_path_to_village_officials_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_08_200000_add_photo_path_to_village_officials_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_08_210000_create_navigation_items_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_08_210000_create_navigation_items_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_08_220000_create_homepage_settings_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_08_220000_create_homepage_settings_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_08_220001_create_homepage_stops_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_08_220001_create_homepage_stops_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_08_230000_add_hero_image_path_to_homepage_settings_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_08_230000_add_hero_image_path_to_homepage_settings_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_10_000000_create_letter_templates_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_10_000000_create_letter_templates_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_10_000001_add_title_to_letter_templates_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_10_000001_add_title_to_letter_templates_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_10_000002_add_logo_path_to_village_profiles_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_10_000002_add_logo_path_to_village_profiles_table'
);

INSERT INTO `migrations` (`migration`, `batch`)
SELECT '2026_12_11_000000_add_requirements_to_letter_templates_table', @next_batch
WHERE NOT EXISTS (
    SELECT 1 FROM `migrations`
    WHERE `migration` = '2026_12_11_000000_add_requirements_to_letter_templates_table'
);

-- 10) Data awal daftar surat + persyaratan.
--     Satu butir persyaratan per baris, dipisahkan newline (\n).
--     Hanya surat yang belum ada (nama berbeda) yang ditambahkan, jadi
--     aman dijalankan berulang kali dan tidak menimpa data lama.
INSERT INTO `letter_templates`
    (`name`, `category`, `description`, `requirements`, `is_active`, `is_public`, `created_at`, `updated_at`)
SELECT d.name, d.category, d.description, d.requirements, 1, 1, NOW(), NOW()
FROM (
    SELECT 'Surat Keterangan Domisili' AS name, 'Kependudukan' AS category,
           'Surat keterangan tempat tinggal warga desa.' AS description,
           CONCAT('Membawa KTP asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa') AS requirements
    UNION ALL SELECT 'Surat Keterangan Tidak Mampu (SKTM)', 'Kependudukan',
           'Surat keterangan bagi warga yang tidak mampu.',
           CONCAT('Membawa KTP asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa fotokopi DTKS atau data DTKS dari RT/RW\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Keterangan Kelahiran', 'Kependudukan',
           'Surat keterangan kelahiran anak yang lahir di Desa Kilang.',
           CONCAT('Membawa KTP orang tua asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa Surat Keterangan Lahir dari Bidan atau rumah sakit\n',
                  'Membawa akta nikah asli dan fotokopi\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Keterangan Kematian', 'Kependudukan',
           'Surat keterangan kematian warga desa.',
           CONCAT('Membawa KTP ahli waris asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa Surat Keterangan Lahir dan Surat Keterangan Kematian dari rumah sakit atau Bidan\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Keterangan Usaha', 'Administrasi',
           'Surat keterangan bagi pemilik usaha di wilayah desa.',
           CONCAT('Membawa KTP pemilik usaha asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa fotokopi izin usaha atau NIB\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Pengantar KTP dan KK', 'Administrasi',
           'Surat pengantar untuk pembuatan atau penggantian KTP dan KK.',
           CONCAT('Membawa KTP asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa fotokopi ijazah terakhir\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Pernyataan Ahli Waris', 'Umum',
           'Surat pernyataan status ahli waris.',
           CONCAT('Membawa KTP asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa fotokopi surat wasiat dan akta kematian\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Izin Usaha Kecil', 'Perizinan',
           'Surat rekomendasi atau izin usaha kecil di wilayah desa.',
           CONCAT('Membawa KTP pemilik usaha asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa denah lokasi usaha\n',
                  'Membawa fotokopi NPWP bila tersedia\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Rekomendasi Izin Bangunan (IMB)', 'Perizinan',
           'Surat rekomendasi Izin Mendirikan Bangunan.',
           CONCAT('Membawa KTP pemilik bangunan asli dan fotokopi\n',
                  'Membawa sertifikat tanah asli dan fotokopi\n',
                  'Membawa gambar denah dan rancangan bangunan\n',
                  'Membawa fotokopi NPWP bila tersedia\n',
                  'Mengisi formulir yang disediakan kantor desa')
    UNION ALL SELECT 'Surat Pengantar Beasiswa dan Bantuan Sosial', 'Sosial',
           'Surat pengantar pengajuan beasiswa atau bantuan sosial.',
           CONCAT('Membawa KTP asli dan fotokopi\n',
                  'Membawa Kartu Keluarga (KK) asli dan fotokopi\n',
                  'Membawa fotokopi rapor atau ijazah terakhir\n',
                  'Membawa fotokopi DTKS bila penerima bantuan sosial\n',
                  'Membawa surat pengantar dari RT/RW setempat\n',
                  'Mengisi formulir yang disediakan kantor desa')
) AS d
WHERE NOT EXISTS (
    SELECT 1 FROM `letter_templates` AS t
    WHERE t.`name` = d.name
);

-- Selesai. Buka /admin/navigasi, /admin/beranda, /admin/profil-desa, dan /admin/surat
-- untuk mengatur tampilan publik, logo kop surat, dan daftar syarat surat.
