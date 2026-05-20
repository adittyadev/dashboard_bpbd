/*
SQLyog Ultimate v11.11 (64 bit)
MySQL - 8.0.30 : Database - db_kontingensi_bencana
*********************************************************************
*/

/*!40101 SET NAMES utf8 */;

/*!40101 SET SQL_MODE=''*/;

/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_kontingensi_bencana` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_kontingensi_bencana`;

/*Table structure for table `album_petas` */

DROP TABLE IF EXISTS `album_petas`;

CREATE TABLE `album_petas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `judul_peta` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `album_petas_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `album_petas_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `album_petas` */

insert  into `album_petas`(`id`,`ancaman_id`,`judul_peta`,`gambar`,`deskripsi`,`created_at`,`updated_at`) values (1,1,'Peta Tsunami','album-peta/5i8PHHXTTsQj3vjSHwaw1awblpRknUtNczZNw1bO.jpg','Peta Tsunami','2026-05-16 17:26:48','2026-05-16 17:26:48');

/*Table structure for table `ancamans` */

DROP TABLE IF EXISTS `ancamans`;

CREATE TABLE `ancamans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `bencana_id` bigint unsigned NOT NULL,
  `nama_ancaman` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `magnitudo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tinggi_gelombang` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `penduduk_terdampak` bigint NOT NULL DEFAULT '0',
  `korban_jiwa` bigint NOT NULL DEFAULT '0',
  `pengungsi` bigint NOT NULL DEFAULT '0',
  `status` enum('normal','siaga','awas','darurat') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `radius_erupsi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tinggi_kolom_abu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arah_abu` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_gunung` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aktivitas_vulkanik` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `ancamans_bencana_id_foreign` (`bencana_id`),
  CONSTRAINT `ancamans_bencana_id_foreign` FOREIGN KEY (`bencana_id`) REFERENCES `bencanas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `ancamans` */

insert  into `ancamans`(`id`,`bencana_id`,`nama_ancaman`,`magnitudo`,`tinggi_gelombang`,`penduduk_terdampak`,`korban_jiwa`,`pengungsi`,`status`,`created_at`,`updated_at`,`radius_erupsi`,`tinggi_kolom_abu`,`arah_abu`,`status_gunung`,`aktivitas_vulkanik`) values (1,1,'Tsunami Mentawai Barat','8.9 SR','12 Meter',25000,1200,15000,'darurat','2026-05-16 15:03:26','2026-05-16 15:03:26',NULL,NULL,NULL,NULL,NULL),(2,2,'Gunung Merapi','8.9 SR','12 Meter',10,5,12,'normal','2026-05-17 18:17:24','2026-05-17 18:17:24',NULL,NULL,NULL,NULL,NULL);

/*Table structure for table `asumsi_dampaks` */

DROP TABLE IF EXISTS `asumsi_dampaks`;

CREATE TABLE `asumsi_dampaks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `asumsi_dampaks_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `asumsi_dampaks_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `asumsi_dampaks` */

insert  into `asumsi_dampaks`(`id`,`ancaman_id`,`kategori`,`deskripsi`,`created_at`,`updated_at`) values (1,1,'Aspek Kependudukan','Asumsi jumlah penduduk yang akan terdampak langsung di 5 Kabupaten dan 2 \r\nKota adalah sekitar 761.315 jiwa. Asumsi jumlah penduduk meninggal, hilang, \r\npindah, mengungsi dan luka- luka sudah memperhitungkan peningkatan \r\nkapasitas yang dilakukan dan juga mempertimbangkan faktor kerentanan. Karena \r\ndi beberapa daerah belum adanya infrastruktur pendukung evakuasi seperti jalan \r\nevakuasi ke arah Timur, gedung-gedung penyelamat ataupun bukit buatan serta \r\nmengasumsikan juga bahwa beberapa jembatan akan rusak dan menghambat \r\nproses evakuasi.','2026-05-16 18:42:59','2026-05-16 18:42:59');

/*Table structure for table `bencanas` */

DROP TABLE IF EXISTS `bencanas`;

CREATE TABLE `bencanas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_bencana` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_bencana` enum('tsunami','gunung_api') COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `bencanas` */

insert  into `bencanas`(`id`,`nama_bencana`,`jenis_bencana`,`deskripsi`,`status`,`created_at`,`updated_at`) values (1,'Tsunami Mentawai','tsunami','Tsunami Mentawai','aktif','2026-05-16 14:57:21','2026-05-16 14:57:21'),(2,'Gunung Merapi','gunung_api','doufiaoyifayf','aktif','2026-05-17 18:16:51','2026-05-17 18:16:51');

/*Table structure for table `cache` */

DROP TABLE IF EXISTS `cache`;

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache` */

/*Table structure for table `cache_locks` */

DROP TABLE IF EXISTS `cache_locks`;

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `cache_locks` */

/*Table structure for table `dokumens` */

DROP TABLE IF EXISTS `dokumens`;

CREATE TABLE `dokumens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `judul` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_dokumen` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_dokumen` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `dokumens_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `dokumens_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `dokumens` */

/*Table structure for table `failed_jobs` */

DROP TABLE IF EXISTS `failed_jobs`;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `failed_jobs` */

/*Table structure for table `fasilitas_terdampaks` */

DROP TABLE IF EXISTS `fasilitas_terdampaks`;

CREATE TABLE `fasilitas_terdampaks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `kategori` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_wilayah` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jumlah` int NOT NULL DEFAULT '0',
  `satuan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fasilitas_terdampaks_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `fasilitas_terdampaks_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `fasilitas_terdampaks` */

insert  into `fasilitas_terdampaks`(`id`,`ancaman_id`,`kategori`,`nama_wilayah`,`jumlah`,`satuan`,`keterangan`,`created_at`,`updated_at`) values (1,1,'Sekolah','Kecamatan Padang Barat',5,'Gedung','Beberapa ruang kelas rusak akibat genangan air','2026-05-16 18:45:17','2026-05-16 18:45:17');

/*Table structure for table `jaringan_komunikasis` */

DROP TABLE IF EXISTS `jaringan_komunikasis`;

CREATE TABLE `jaringan_komunikasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_instansi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis_komunikasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `frekuensi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kontak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `jaringan_komunikasis_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `jaringan_komunikasis_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jaringan_komunikasis` */

insert  into `jaringan_komunikasis`(`id`,`ancaman_id`,`nama_instansi`,`jenis_komunikasi`,`frekuensi`,`kontak`,`keterangan`,`created_at`,`updated_at`) values (1,1,'BPBD Prov Sumatera Barat','Radio HT','145.500 MHz','0751-123456','Digunakan untuk koordinasi utama antar posko.','2026-05-16 18:41:29','2026-05-16 18:41:29');

/*Table structure for table `job_batches` */

DROP TABLE IF EXISTS `job_batches`;

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `job_batches` */

/*Table structure for table `jobs` */

DROP TABLE IF EXISTS `jobs`;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `jobs` */

/*Table structure for table `logistiks` */

DROP TABLE IF EXISTS `logistiks`;

CREATE TABLE `logistiks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_logistik` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` int NOT NULL DEFAULT '0',
  `satuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status_ketersediaan` enum('aman','menipis','habis') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aman',
  `persentase` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `logistiks_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `logistiks_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `logistiks` */

insert  into `logistiks`(`id`,`ancaman_id`,`nama_logistik`,`jumlah`,`satuan`,`status_ketersediaan`,`persentase`,`created_at`,`updated_at`) values (1,1,'Beras',500,'Kg','aman',85,'2026-05-16 18:23:57','2026-05-16 18:23:57');

/*Table structure for table `migrations` */

DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `migrations` */

insert  into `migrations`(`id`,`migration`,`batch`) values (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_05_16_141958_create_bencanas_table',1),(5,'2026_05_16_141959_create_ancamans_table',1),(6,'2026_05_16_141959_create_skenario_kejadians_table',1),(7,'2026_05_16_142001_create_wilayah_terdampaks_table',1),(8,'2026_05_16_142002_create_album_petas_table',1),(9,'2026_05_16_142002_create_peta_rawans_table',1),(10,'2026_05_16_142004_create_jaringan_komunikasis_table',1),(11,'2026_05_16_142004_create_struktur_komandos_table',1),(12,'2026_05_16_142048_create_operasi_tanggap_darurats_table',1),(13,'2026_05_16_142104_create_logistiks_table',1),(14,'2026_05_16_142108_create_asumsi_dampaks_table',1),(15,'2026_05_16_142110_create_posko_komandos_table',1),(16,'2026_05_16_142112_create_titik_evakuasis_table',1),(17,'2026_05_16_142113_create_fasilitas_terdampaks_table',1),(18,'2026_05_16_142115_create_dokumens_table',1);

/*Table structure for table `operasi_tanggap_darurats` */

DROP TABLE IF EXISTS `operasi_tanggap_darurats`;

CREATE TABLE `operasi_tanggap_darurats` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_fase` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tindakan` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `operasi_tanggap_darurats_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `operasi_tanggap_darurats_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `operasi_tanggap_darurats` */

insert  into `operasi_tanggap_darurats`(`id`,`ancaman_id`,`nama_fase`,`tindakan`,`created_at`,`updated_at`) values (1,1,'Tanggap Darurat','Melakukan kaji cepat lintas sektor pada tahap krisis \r\nsetelah terjadinya tsunami (kondisi dinyatakan aman \r\nsetelah PD4 dikeluarkan)','2026-05-16 18:21:23','2026-05-16 18:21:23');

/*Table structure for table `password_reset_tokens` */

DROP TABLE IF EXISTS `password_reset_tokens`;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `password_reset_tokens` */

/*Table structure for table `peta_rawans` */

DROP TABLE IF EXISTS `peta_rawans`;

CREATE TABLE `peta_rawans` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_lokasi` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `level_risiko` enum('rendah','sedang','tinggi') COLLATE utf8mb4_unicode_ci NOT NULL,
  `warna_marker` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `peta_rawans_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `peta_rawans_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `peta_rawans` */

insert  into `peta_rawans`(`id`,`ancaman_id`,`nama_lokasi`,`latitude`,`longitude`,`level_risiko`,`warna_marker`,`created_at`,`updated_at`) values (1,1,'Pantai Padang',-0.94376000,100.35106000,'tinggi','#ff0000','2026-05-16 17:05:06','2026-05-16 17:05:06');

/*Table structure for table `posko_komandos` */

DROP TABLE IF EXISTS `posko_komandos`;

CREATE TABLE `posko_komandos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_posko` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jenis_posko` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `posko_komandos_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `posko_komandos_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `posko_komandos` */

insert  into `posko_komandos`(`id`,`ancaman_id`,`nama_posko`,`jenis_posko`,`latitude`,`longitude`,`alamat`,`created_at`,`updated_at`) values (1,1,'Pusdalops BPBD Padang','Posko Utama',-0.92645876,100.41289254,'Jl. Dr. Moh. Hatta No.113, Ps. Ambacang, Kec. Kuranji, Kota Padang, Sumatera Barat 25176','2026-05-16 17:58:16','2026-05-16 17:58:16'),(3,1,'Pos Komando','Posko Utama',-0.91617790,100.45902600,'Komplek Universitas Andalas di Limau Manis Kecamatan \r\nPauh, Kota Padang','2026-05-16 19:46:25','2026-05-16 19:46:25');

/*Table structure for table `sessions` */

DROP TABLE IF EXISTS `sessions`;

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `sessions` */

insert  into `sessions`(`id`,`user_id`,`ip_address`,`user_agent`,`payload`,`last_activity`) values ('hFuu0Rq4VhDUihlglsrKETHGag1Ofy1rxW2lLfCQ',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36','YTozOntzOjY6Il90b2tlbiI7czo0MDoiUkh1MDlzcFBIemRxVEo0WjhoSHlrdU93a0F6TGlnTkZGN3gzWlpSOCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9kYXNoYm9hcmQtdHN1bmFtaSI7czo1OiJyb3V0ZSI7czoxNzoiZGFzaGJvYXJkLnRzdW5hbWkiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19',1779244101);

/*Table structure for table `skenario_kejadians` */

DROP TABLE IF EXISTS `skenario_kejadians`;

CREATE TABLE `skenario_kejadians` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `waktu_kejadian` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lokasi` text COLLATE utf8mb4_unicode_ci,
  `pemicu` text COLLATE utf8mb4_unicode_ci,
  `jarak` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gelombang_pertama` text COLLATE utf8mb4_unicode_ci,
  `gelombang_lanjutan` text COLLATE utf8mb4_unicode_ci,
  `landaan_tsunami` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `durasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `peringatan_dini` text COLLATE utf8mb4_unicode_ci,
  `cakupan_wilayah` text COLLATE utf8mb4_unicode_ci,
  `video_url` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `jenis_erupsi` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `potensi_lahar` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `arah_luncuran` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `skenario_kejadians_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `skenario_kejadians_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `skenario_kejadians` */

insert  into `skenario_kejadians`(`id`,`ancaman_id`,`waktu_kejadian`,`lokasi`,`pemicu`,`jarak`,`gelombang_pertama`,`gelombang_lanjutan`,`landaan_tsunami`,`durasi`,`peringatan_dini`,`cakupan_wilayah`,`video_url`,`created_at`,`updated_at`,`jenis_erupsi`,`potensi_lahar`,`arah_luncuran`) values (1,1,'16 Mei 2026, 02:35 WIB','Pesisir Barat Sumatera Barat meliputi Kota Padang, Kabupaten Pesisir Selatan, dan Kepulauan Mentawai.','Gempa bumi megathrust berkekuatan M 8.9 akibat pergeseran lempeng Indo-Australia dan Eurasia di zona subduksi Mentawai.','145 Km dari pusat gempa ke garis pantai Kota Padang.','Gelombang pertama diperkirakan tiba dalam waktu 25 menit dengan tinggi 3–5 meter di wilayah pesisir Padang dan Pariaman.','Gelombang lanjutan terjadi sebanyak 3 kali dalam interval 10–15 menit dengan tinggi mencapai 7 meter di beberapa titik pesisir.','Maksimal landaan tsunami mencapai 2.5 Km dari bibir pantai menuju pemukiman warga.','1 Jam 20 Menit','BMKG mengeluarkan peringatan dini tsunami 5 menit setelah gempa terjadi melalui sirine, SMS blast, televisi, radio, dan aplikasi mobile.','Kota Padang, Kota Pariaman, Kabupaten Padang Pariaman, Kabupaten Pesisir Selatan, dan Kepulauan Mentawai.','https://youtu.be/iSOdNTnkKu0?si=wHzamhmNJcjBUpoi','2026-05-16 16:51:35','2026-05-16 16:51:35',NULL,NULL,NULL);

/*Table structure for table `struktur_komandos` */

DROP TABLE IF EXISTS `struktur_komandos`;

CREATE TABLE `struktur_komandos` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_bidang` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pimpinan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tugas` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `struktur_komandos_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `struktur_komandos_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `struktur_komandos` */

insert  into `struktur_komandos`(`id`,`ancaman_id`,`nama_bidang`,`pimpinan`,`tugas`,`created_at`,`updated_at`) values (1,1,'Komando Utama','Andi Pratama, S.H','Mengkoordinasikan seluruh kegiatan tanggap darurat dan pengambilan keputusan di lapangan.','2026-05-16 18:01:01','2026-05-16 18:01:01'),(2,1,'Bidang Evakuasi','Budi Santoso','Mengatur proses evakuasi warga menuju titik aman dan memastikan jalur evakuasi berjalan lancar.','2026-05-16 18:01:42','2026-05-16 18:01:42'),(3,1,'Bidang Kesehatan','dr. Rina Amelia','Menangani korban luka, menyediakan layanan kesehatan, dan mengatur distribusi obat-obatan.','2026-05-16 18:02:18','2026-05-16 18:02:18'),(4,1,'Bidang Logistik','Dedi Kurniawan','Mengelola distribusi makanan, air bersih, selimut, dan kebutuhan pengungsi lainnya.','2026-05-16 18:02:47','2026-05-16 18:02:47'),(5,1,'Bidang Komunikasi','Fajar Hidayat','Menyampaikan informasi resmi kepada masyarakat dan menjaga komunikasi antar posko.','2026-05-16 18:03:21','2026-05-16 18:03:21');

/*Table structure for table `titik_evakuasis` */

DROP TABLE IF EXISTS `titik_evakuasis`;

CREATE TABLE `titik_evakuasis` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_tempat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kapasitas` int NOT NULL DEFAULT '0',
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `status` enum('aktif','tidak_aktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `titik_evakuasis_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `titik_evakuasis_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `titik_evakuasis` */

insert  into `titik_evakuasis`(`id`,`ancaman_id`,`nama_tempat`,`kapasitas`,`latitude`,`longitude`,`alamat`,`status`,`created_at`,`updated_at`) values (1,1,'Lapangan Imam Bonjol',2500,-0.95228319,100.36243858,'Jl. Imam Bonjol, Padang Barat, Kota Padang','aktif','2026-05-16 17:31:38','2026-05-16 17:31:38');

/*Table structure for table `users` */

DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `users` */

/*Table structure for table `wilayah_terdampaks` */

DROP TABLE IF EXISTS `wilayah_terdampaks`;

CREATE TABLE `wilayah_terdampaks` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `ancaman_id` bigint unsigned NOT NULL,
  `nama_wilayah` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah_penduduk` bigint NOT NULL DEFAULT '0',
  `mengungsi` bigint NOT NULL DEFAULT '0',
  `meninggal` bigint NOT NULL DEFAULT '0',
  `hilang` bigint NOT NULL DEFAULT '0',
  `luka_berat` bigint NOT NULL DEFAULT '0',
  `luka_sedang` bigint NOT NULL DEFAULT '0',
  `luka_ringan` bigint NOT NULL DEFAULT '0',
  `wna_terdampak` bigint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `wilayah_terdampaks_ancaman_id_foreign` (`ancaman_id`),
  CONSTRAINT `wilayah_terdampaks_ancaman_id_foreign` FOREIGN KEY (`ancaman_id`) REFERENCES `ancamans` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

/*Data for the table `wilayah_terdampaks` */

insert  into `wilayah_terdampaks`(`id`,`ancaman_id`,`nama_wilayah`,`jumlah_penduduk`,`mengungsi`,`meninggal`,`hilang`,`luka_berat`,`luka_sedang`,`luka_ringan`,`wna_terdampak`,`created_at`,`updated_at`) values (1,1,'Kecamatan Padang Barat',45230,18750,245,78,320,540,1250,14,'2026-05-16 16:57:26','2026-05-16 16:57:26');

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;
