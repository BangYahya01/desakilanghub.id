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

-- 3) Catat migrasi agar `php artisan migrate` tidak mengulanginya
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

-- Selesai. Buka /admin/perangkat-desa untuk mencoba unggah foto.
