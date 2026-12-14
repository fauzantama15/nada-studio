
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

/*!40000 DROP DATABASE IF EXISTS `db_uas_251011700016`*/;

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `db_uas_251011700016` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `db_uas_251011700016`;
DROP TABLE IF EXISTS `alat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `alat` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `kode_alat` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `nama_alat` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jenis` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `kondisi` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `merk` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `harga_sewa` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `alat_kode_alat_unique` (`kode_alat`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `alat` WRITE;
/*!40000 ALTER TABLE `alat` DISABLE KEYS */;
INSERT INTO `alat` VALUES (1,'ALT001','alat/gitar_elektrik.jpg','Gitar Elektrik Semi Hollow','Gitar','Baik','Tersedia','Fender',150000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(2,'ALT002','alat/gitar_akustik.jpg','Gitar Akustik FG800','Gitar','Baik','Tersedia','Yamaha',75000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(3,'ALT003','alat/bass_elektrik.jpg','Bass Elektrik SR300E','Bass','Baik','Disewakan','Ibanez',120000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(4,'ALT004','alat/synth_analog.jpg','Synth Analog 61 Tuts','Keyboard','Baik','Tersedia','Oberheim',200000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(5,'ALT005','alat/piano_digital.jpg','Digital Piano FP30X','Keyboard','Baik','Tersedia','Roland',250000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(6,'ALT006','alat/drum_akustik.jpg','Drum Set AQ2 Stage','Drum','Baik','Tersedia','Sonor',450000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(7,'ALT007','alat/drum_elektrik.jpg','TD17KVX Drum Kit','Drum','Perlu Servis','Diperbaiki','Roland',300000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(8,'ALT008','alat/amplifier.jpg','Combo Twin Reverb','Amplifier','Perlu Servis','Tersedia','Fender',180000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(9,'ALT009','alat/mikrofon.jpg','Vokal Dinamis SM58','Mikrofon','Baik','Tersedia','Shure',50000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(10,'ALT010','alat/cajon.jpg','Cajon Flamenco','Perkusi','Baik','Tersedia','Meinl',60000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(11,'ALT011','alat/pedal.jpg','Phase Shifter PH3','Aksesori','Baik','Tersedia','Boss',45000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(12,'ALT012','alat/kabel_instrumen.jpg','Kabel Instrumen 6 Meter','Aksesori','Rusak Ringan','Nonaktif','Planet Waves',25000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(13,'ALT013','alat/mikrofon.jpg','Vokal Karbon C1','Mikrofon','Baik','Disewakan','Behringer',55000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(14,'ALT014','alat/pedal.jpg','Overdrive ST9','Aksesori','Rusak Ringan','Diperbaiki','Ibanez',40000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(15,'ALT015','alat/cajon.jpg','Cajon Snare Birch','Perkusi','Baik','Tersedia','Tama',65000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(16,'ALT016','alat/gitar_akustik.jpg','Gitar Klasik C40','Gitar','Baik','Tersedia','Yamaha',60000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(17,'ALT017','alat/synth_analog.jpg','Mini Synth 37 Tuts','Keyboard','Baik','Disewakan','Korg',175000,'2026-12-14 08:27:23','2026-12-14 08:27:23'),(18,'ALT018','alat/drum_elektrik.jpg','Sampling Pad SPD30','Perkusi','Rusak Berat','Nonaktif','Roland',90000,'2026-12-14 08:27:23','2026-12-14 08:27:23');
/*!40000 ALTER TABLE `alat` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'2026_12_14_000100_create_alat_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'admin','Fauzan Tama Filiang','$2y$12$YYcr2nkPDpm.pwt7ak3.ce9TZst3MpRBH1k8AjG411gt/3riW4DpO',NULL,'2026-12-14 08:27:23','2026-12-14 08:27:23');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

