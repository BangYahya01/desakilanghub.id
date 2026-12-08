
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `complaint_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaint_messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `complaint_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `sender_role` enum('Admin','User') NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaint_messages_complaint_id_foreign` (`complaint_id`),
  KEY `complaint_messages_user_id_foreign` (`user_id`),
  CONSTRAINT `complaint_messages_complaint_id_foreign` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE,
  CONSTRAINT `complaint_messages_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `complaint_messages` WRITE;
/*!40000 ALTER TABLE `complaint_messages` DISABLE KEYS */;
/*!40000 ALTER TABLE `complaint_messages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `complaints`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `complaints` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `resident_id` bigint(20) unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `status` enum('new','processing','completed') NOT NULL DEFAULT 'new',
  `photo_prof` varchar(255) DEFAULT NULL,
  `report_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `complaints_resident_id_foreign` (`resident_id`),
  CONSTRAINT `complaints_resident_id_foreign` FOREIGN KEY (`resident_id`) REFERENCES `residents` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `complaints` WRITE;
/*!40000 ALTER TABLE `complaints` DISABLE KEYS */;
INSERT INTO `complaints` VALUES (1,1,'sampah Menumpuk pak kades','halo pak kades, sampah numpuk nih','new',NULL,'2026-12-08 02:06:24','2026-12-08 02:06:24','2026-12-08 02:06:24');
/*!40000 ALTER TABLE `complaints` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `finances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `finances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `type` enum('income','expense') NOT NULL,
  `date` date NOT NULL,
  `source` varchar(255) DEFAULT NULL,
  `purpose` varchar(255) DEFAULT NULL,
  `amount` decimal(15,2) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `finances` WRITE;
/*!40000 ALTER TABLE `finances` DISABLE KEYS */;
/*!40000 ALTER TABLE `finances` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `galleries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `galleries` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) DEFAULT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `galleries` WRITE;
/*!40000 ALTER TABLE `galleries` DISABLE KEYS */;
/*!40000 ALTER TABLE `galleries` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_11_21_084117_create_residents_table',1),(5,'2025_12_05_124003_create_complaints_table',1),(6,'2025_12_07_000000_create_finances_table',1),(7,'2025_12_08_000001_create_news_table',1),(8,'2025_12_08_100000_create_complaint_messages_table',1),(9,'2025_12_17_040207_create_galleries_table',1),(10,'2026_11_24_000000_create_village_documents_table',1),(11,'2026_11_25_000000_create_village_profiles_table',1),(12,'2026_11_25_000001_create_village_officials_table',1),(13,'2026_12_07_000000_add_population_count_to_village_profiles_table',1),(14,'2026_12_08_200000_add_photo_path_to_village_officials_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `news`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `news` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `summary` varchar(500) DEFAULT NULL,
  `content` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `news` WRITE;
/*!40000 ALTER TABLE `news` DISABLE KEYS */;
/*!40000 ALTER TABLE `news` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `residents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `residents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `nik` varchar(16) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `birth_date` date NOT NULL,
  `birth_place` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `religion` varchar(255) DEFAULT NULL,
  `marital_status` enum('single','married','divorced','widowed') NOT NULL,
  `occupation` varchar(100) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `status` enum('active','moved','deceased') NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `residents` WRITE;
/*!40000 ALTER TABLE `residents` DISABLE KEYS */;
INSERT INTO `residents` VALUES (1,'123456789098765','Penduduk 1','male','2005-01-01','Kilang','Kilang',NULL,'single',NULL,NULL,'active','2026-12-08 02:06:24','2026-12-08 02:06:24');
/*!40000 ALTER TABLE `residents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `roles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'Admin','2026-12-08 02:06:23','2026-12-08 02:06:23'),(2,'User','2026-12-08 02:06:23','2026-12-08 02:06:23');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `status` enum('submitted','approved','rejected') NOT NULL DEFAULT 'submitted',
  `role_id` bigint(20) unsigned NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_id_foreign` (`role_id`),
  CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin DesaKilang','admin@gmail.com',NULL,'$2y$12$8xwoqpjfDi6/Z.VbtKqr2.JnHD.QX.02nbgKWoiaT/h8h8y1ar362','approved',1,NULL,'2026-12-08 02:06:23','2026-12-08 02:06:23'),(2,'Penduduk 1','penduduk1@gmail.com',NULL,'$2y$12$8O/74vQTmCaUqrmKZUKtR.TgVGLFGraxPqRHz4D.nVituZ3ZUjAoG','approved',2,NULL,'2026-12-08 02:06:24','2026-12-08 02:06:24');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `village_documents`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `village_documents` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category` varchar(50) NOT NULL,
  `title` varchar(255) NOT NULL,
  `year` smallint(5) unsigned DEFAULT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `published` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `village_documents_category_year_index` (`category`,`year`),
  KEY `village_documents_published_index` (`published`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `village_documents` WRITE;
/*!40000 ALTER TABLE `village_documents` DISABLE KEYS */;
/*!40000 ALTER TABLE `village_documents` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `village_officials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `village_officials` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `photo_path` varchar(255) DEFAULT NULL,
  `category` varchar(30) NOT NULL DEFAULT 'lain',
  `period` varchar(255) DEFAULT NULL,
  `sort_order` smallint(5) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `village_officials` WRITE;
/*!40000 ALTER TABLE `village_officials` DISABLE KEYS */;
INSERT INTO `village_officials` (`id`,`name`,`position`,`category`,`period`,`sort_order`,`created_at`,`updated_at`) VALUES (3,'WIRIYADI, S.AP','PJ Kepala Desa','kepala_desa',NULL,1,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(4,'LALU HERIANTO, S.Pd','Sekretaris Desa','sekretaris',NULL,2,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(5,'L. ABDURRAHMAN, S.Ag','Kaur Keuangan','kaur',NULL,10,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(6,'SUHERMAN, S.Pd','Kaur Perencanaan','kaur',NULL,11,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(7,'ROBI WAHYU ALBAIHAKI','Kasi Pelayanan','kaur',NULL,12,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(8,'BAIQ SUMINGGAH','Kasi Pemerintahan','kaur',NULL,13,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(9,'LALU ZAKARIA, SP','Kasi Kesejahteraan','kaur',NULL,14,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(10,'ARIFIN','Kawil Kilang Utara','kadus',NULL,20,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(11,'MARZOAN','Kawil Kilang Selatan','kadus',NULL,21,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(12,'SUDIRMAN','Kawil Bendung Utara','kadus',NULL,22,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(13,'ALI ROSIDI, S.Pd','Kawil Gunung Malang','kadus',NULL,23,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(14,'SAHARUDIN, S.TP','Kawil Lengkok','kadus',NULL,24,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(15,'LALU HISBULLAH, S.Pd','Kawil Pulesari','kadus',NULL,25,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(16,'DEDI RAMSIDI, S.HI','Kawil Otak Desa','kadus',NULL,26,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(17,'MAHUSIN, S.Pd','Kawil Mekar Jaya','kadus',NULL,27,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(18,'LALU HIDAYAT, S.HUT','Operator Desa','lembaga',NULL,30,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(19,'ISNA DETRIANA','Staf Keuangan','lembaga',NULL,31,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(20,'BAIQ LILI YULIANI','Pendamping Posyandu','lembaga',NULL,32,'2026-12-08 02:06:24','2026-12-08 02:06:24'),(21,'KENUR','Pekemit','lembaga',NULL,33,'2026-12-08 02:06:24','2026-12-08 02:06:24');
/*!40000 ALTER TABLE `village_officials` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `village_profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `village_profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `village_name` varchar(255) NOT NULL DEFAULT 'Desa Kilang',
  `district` varchar(255) DEFAULT NULL,
  `regency` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `history` longtext DEFAULT NULL,
  `vision` text DEFAULT NULL,
  `mission` text DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `hamlets_count` smallint(5) unsigned DEFAULT NULL,
  `families_count` int(10) unsigned DEFAULT NULL,
  `population_count` int(10) unsigned DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `office_hours_weekday` varchar(255) DEFAULT NULL,
  `office_hours_weekend` varchar(255) DEFAULT NULL,
  `map_embed` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `village_profiles` WRITE;
/*!40000 ALTER TABLE `village_profiles` DISABLE KEYS */;
INSERT INTO `village_profiles` VALUES (1,'Desa Kilang','Montong Gading','Lombok Timur','Nusa Tenggara Barat','Berdasarkan buku sejarah (Takepan) dan dari informasi / cerita para Leluhur yang lazim disebut Pengelingsir, bahwa kata Kilang berasal dari kata “Ke-Ilang” atau hilang. Konon pada zamannya Raden Pulasari (Raden Satria Jagad) merupakan orang pertama yang menempati wilayah ini, saat itu beliau adalah sosok pemuda sakti yang rendah hati dan beliau anak bungsu dari 9 bersaudara. Tulisan sejarah mencatat bahwa Raden Pulasari mengembara ke hutan utara hanya seorang diri dan hilang beberapa waktu lamanya. Kemudian untuk mengetahui keberadaan dari beliau diutuslah beberapa orang yang terdiri dari para Punggawa Kerajaan berikut hulubalang dan Tukang Falak untuk menemukannya. Dari pencarian tersebut di suatu tempat beliau pernah tampak tetapi setelah dikitari ternyata hilang lagi, lalu muncullah kata “Ke-Ilang”. Kemudian diadakan lagi pencarian sampai akhirnya beliau ditemukan di rumpun bambu petung yang sampai sekarang orang menyebutnya Kebon Nyangget karena letaknya yang persis di atas tebing terjal.\n\nSaat itu Raden Pulasari diminta pulang oleh para punggawa yang ditugaskan namun beliau bersikeras ingin tetap tinggal. Setelah matur pawikan atau pemberitahuan diperintahkanlah para utusan untuk membawa serta 33 orang prajurit dan ikut serta seorang bibinya untuk kembali lagi ke wilayah utara dimana Raden Pulasari ditemukan dengan tujuan agar dapat membentuk pemukiman berikut Pemerintahan sendiri.\n\nDalam perjalanan sejarahnya Raden Pulasari adalah Raja Kilang dengan menguasai wilayah dari Selatan membujur ke Utara (Bumbang-Orong taker Perian Taer-aer dan hutannya) dan sebagai pusat pemerintahannya di Peresak Kilang (Kilang Selatan). Pada masa pemerintahannya beliau terkenal sebagai sosok yang arif dan bijaksana.','Terwujudnya Desa Kilang yang Mandiri, Sejahtera, dan Berbudaya','Meningkatkan kualitas sumber daya manusia melalui pendidikan dan pelatihan\nMengembangkan potensi ekonomi lokal untuk meningkatkan kesejahteraan masyarakat\nMempertahankan dan melestarikan nilai-nilai budaya dan adat istiadat\nMeningkatkan pelayanan publik yang transparan dan akuntabel\nMembangun infrastruktur desa yang mendukung pembangunan berkelanjutan','190 Ha',9,NULL,NULL,'Kantor Desa Kilang, Kecamatan Montong Gading, Kabupaten Lombok Timur, Nusa Tenggara Barat','0838-3167-1252','desakilang@gmail.com','Senin – Kamis 08.00 – 16.00 WITA','Jumat – Sabtu 08.00 – 11.00 WITA',NULL,'2026-12-08 02:06:23','2026-12-08 02:06:23');
/*!40000 ALTER TABLE `village_profiles` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

