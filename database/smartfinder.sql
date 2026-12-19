-- MySQL dump 10.13  Distrib 8.4.11, for macos13.7 (x86_64)
--
-- Host: 127.0.0.1    Database: smartfinder
-- ------------------------------------------------------
-- Server version	8.4.11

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

--
-- Table structure for table `community_post_comments`
--

DROP TABLE IF EXISTS `community_post_comments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `community_post_comments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_comment_post` (`post_id`),
  KEY `fk_comment_user` (`user_id`),
  CONSTRAINT `fk_comment_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comment_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `community_post_comments`
--

LOCK TABLES `community_post_comments` WRITE;
/*!40000 ALTER TABLE `community_post_comments` DISABLE KEYS */;
INSERT INTO `community_post_comments` VALUES (1,1,4,'Struktur ini yang saya pakai juga, jadi lebih aman.','2026-12-18 00:57:57','2026-12-18 00:57:57'),(2,1,1,'Komentar uji otomatis','2026-12-18 08:06:44','2026-12-18 08:06:44'),(3,2,9,'Komentar dari pengujian browser','2026-12-18 08:11:12','2026-12-18 08:11:12');
/*!40000 ALTER TABLE `community_post_comments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `community_post_likes`
--

DROP TABLE IF EXISTS `community_post_likes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `community_post_likes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_like` (`post_id`,`user_id`),
  KEY `fk_like_user` (`user_id`),
  CONSTRAINT `fk_like_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_like_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `community_post_likes`
--

LOCK TABLES `community_post_likes` WRITE;
/*!40000 ALTER TABLE `community_post_likes` DISABLE KEYS */;
INSERT INTO `community_post_likes` VALUES (1,1,2,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(2,2,3,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(3,2,4,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(4,3,4,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(5,3,5,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(6,3,6,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(7,4,5,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(8,4,6,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(9,4,7,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(10,4,8,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(11,5,6,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(12,6,7,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(13,6,8,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(14,7,8,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(15,7,1,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(16,7,2,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(17,8,1,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(18,8,2,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(19,8,3,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(20,8,4,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(21,1,1,'2026-12-18 08:06:44','2026-12-18 08:06:44'),(22,9,9,'2026-12-18 08:11:11','2026-12-18 08:11:11');
/*!40000 ALTER TABLE `community_post_likes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `community_posts`
--

DROP TABLE IF EXISTS `community_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `community_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `category` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` datetime DEFAULT NULL,
  `group_schedule` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_post_user` (`user_id`),
  CONSTRAINT `fk_post_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `community_posts`
--

LOCK TABLES `community_posts` WRITE;
/*!40000 ALTER TABLE `community_posts` DISABLE KEYS */;
INSERT INTO `community_posts` VALUES (1,3,'diskusi','Web Development','Tips struktur folder proyek PHP native','Saya biasa memisahkan folder app, public, views, dan database. Dengan cara ini file yang boleh diakses browser hanya ada di public/. Bagaimana struktur kalian?',NULL,NULL,NULL,'2026-12-17 22:57:57','2026-12-17 22:57:57'),(2,2,'qa','Basis Data','Kapan sebaiknya pakai JOIN dibanding query terpisah?','Untuk relasi one-to-many sederhana saya masih bingung memilih antara JOIN atau dua query terpisah. Ada patokan praktisnya?',NULL,NULL,NULL,'2026-12-17 15:57:57','2026-12-17 15:57:57'),(3,4,'materi','UI/UX','Checklist desain antarmuka untuk tugas kampus','Saya rangkum poin penting: hierarki visual, kontras teks minimal 4.5:1, jarak konsisten, dan navigasi yang bisa diprediksi.',NULL,NULL,NULL,'2026-12-17 08:57:57','2026-12-17 08:57:57'),(4,5,'study_group','Machine Learning','Grup belajar dasar machine learning','Rencana belajar 4 minggu: regresi, klasifikasi, evaluasi model, lalu mini project. Jadwal Sabtu pagi.',NULL,NULL,'Setiap Sabtu, 09.00 - 11.00','2026-12-17 01:57:57','2026-12-17 01:57:57'),(5,6,'event','Digital Marketing','Webinar gratis: personal branding mahasiswa','Acara daring membahas cara membangun portofolio dan personal branding sejak semester awal.',NULL,'2026-12-28 07:57:57',NULL,'2026-12-16 18:57:57','2026-12-16 18:57:57'),(6,1,'diskusi','Web Development','Belajar PHP native dulu atau langsung framework?','Dosen menyarankan memahami PHP native sebelum framework. Menurut saya ini masuk akal karena dasar seperti routing, session, dan query terasa lebih jelas.',NULL,NULL,NULL,'2026-12-16 11:57:57','2026-12-16 11:57:57'),(7,7,'qa','Cyber Security','Cara aman menyimpan password di database','Gunakan password_hash() dan password_verify() bawaan PHP. Jangan pernah menyimpan password dalam bentuk teks biasa.',NULL,NULL,NULL,'2026-12-16 04:57:57','2026-12-16 04:57:57'),(8,8,'diskusi','Bahasa Inggris','Latihan speaking 15 menit setiap hari','Saya coba rutin berbicara 15 menit setiap hari sambil merekam suara sendiri. Ada yang mau ikut tantangan ini?',NULL,NULL,NULL,'2026-12-15 21:57:57','2026-12-15 21:57:57'),(9,1,'diskusi','Web Development','Uji posting baru','Isi uji otomatis',NULL,NULL,NULL,'2026-12-18 01:06:44','2026-12-18 01:06:44'),(10,9,'diskusi','Web Development','Postingan uji dari browser','Isi postingan yang dibuat melalui pengujian otomatis browser.',NULL,NULL,NULL,'2026-12-18 01:11:29','2026-12-18 01:11:29');
/*!40000 ALTER TABLE `community_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_one_id` bigint unsigned NOT NULL,
  `user_two_id` bigint unsigned NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_conv_one` (`user_one_id`),
  KEY `fk_conv_two` (`user_two_id`),
  CONSTRAINT `fk_conv_one` FOREIGN KEY (`user_one_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_conv_two` FOREIGN KEY (`user_two_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversations`
--

LOCK TABLES `conversations` WRITE;
/*!40000 ALTER TABLE `conversations` DISABLE KEYS */;
INSERT INTO `conversations` VALUES (1,1,2,'2026-12-18 08:12:33','2026-12-18 00:57:57','2026-12-18 08:12:33');
/*!40000 ALTER TABLE `conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `event_participants`
--

DROP TABLE IF EXISTS `event_participants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `event_participants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_event` (`post_id`,`user_id`),
  KEY `fk_ev_user` (`user_id`),
  CONSTRAINT `fk_ev_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ev_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `event_participants`
--

LOCK TABLES `event_participants` WRITE;
/*!40000 ALTER TABLE `event_participants` DISABLE KEYS */;
/*!40000 ALTER TABLE `event_participants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_conversation_members`
--

DROP TABLE IF EXISTS `group_conversation_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_conversation_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_conversation_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'member',
  `joined_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_group_member` (`group_conversation_id`,`user_id`),
  KEY `fk_gm_user` (`user_id`),
  CONSTRAINT `fk_gm_group` FOREIGN KEY (`group_conversation_id`) REFERENCES `group_conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_gm_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_conversation_members`
--

LOCK TABLES `group_conversation_members` WRITE;
/*!40000 ALTER TABLE `group_conversation_members` DISABLE KEYS */;
INSERT INTO `group_conversation_members` VALUES (1,1,5,'admin','2026-12-18 08:06:44','2026-12-18 08:06:44','2026-12-18 08:06:44'),(2,1,1,'member','2026-12-18 08:06:44','2026-12-18 08:06:44','2026-12-18 08:06:44');
/*!40000 ALTER TABLE `group_conversation_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_conversations`
--

DROP TABLE IF EXISTS `group_conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `study_group_post_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_by` bigint unsigned NOT NULL,
  `last_message_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_group_post` (`study_group_post_id`),
  KEY `fk_group_creator` (`created_by`),
  CONSTRAINT `fk_group_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_group_post` FOREIGN KEY (`study_group_post_id`) REFERENCES `community_posts` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_conversations`
--

LOCK TABLES `group_conversations` WRITE;
/*!40000 ALTER TABLE `group_conversations` DISABLE KEYS */;
INSERT INTO `group_conversations` VALUES (1,4,'Grup belajar dasar machine learning','Rencana belajar 4 minggu: regresi, klasifikasi, evaluasi model, lalu mini project. Jadwal Sabtu pagi.',5,'2026-12-18 08:12:46','2026-12-18 08:06:44','2026-12-18 08:12:46');
/*!40000 ALTER TABLE `group_conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_messages`
--

DROP TABLE IF EXISTS `group_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group_conversation_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'text',
  `message` text COLLATE utf8mb4_unicode_ci,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_grpmsg_group` (`group_conversation_id`),
  KEY `fk_grpmsg_sender` (`sender_id`),
  CONSTRAINT `fk_grpmsg_group` FOREIGN KEY (`group_conversation_id`) REFERENCES `group_conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_grpmsg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_messages`
--

LOCK TABLES `group_messages` WRITE;
/*!40000 ALTER TABLE `group_messages` DISABLE KEYS */;
INSERT INTO `group_messages` VALUES (1,1,1,'text','Pesan grup dari pengujian',NULL,'2026-12-18 08:12:46','2026-12-18 08:12:46');
/*!40000 ALTER TABLE `group_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `learning_topics`
--

DROP TABLE IF EXISTS `learning_topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `learning_topics` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `icon` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'book',
  `color` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#7c3aed',
  `bg` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#ede9fe',
  `member` int NOT NULL DEFAULT '0',
  `materi` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `learning_topics`
--

LOCK TABLES `learning_topics` WRITE;
/*!40000 ALTER TABLE `learning_topics` DISABLE KEYS */;
INSERT INTO `learning_topics` VALUES (1,'Web Development','code','#0891b2','#cffafe',312,78,'2026-12-18 00:57:57'),(2,'Basis Data','database','#8b5cf6','#ede9fe',187,47,'2026-12-18 00:57:57'),(3,'UI/UX','layout','#db2777','#fce7f3',201,50,'2026-12-18 00:57:57'),(4,'Machine Learning','cpu','#2563EB','#dbeafe',264,66,'2026-12-18 00:57:57'),(5,'Digital Marketing','trending-up','#059669','#d1fae5',156,39,'2026-12-18 00:57:57'),(6,'Cyber Security','shield-check','#dc2626','#fee2e2',142,36,'2026-12-18 00:57:57'),(7,'Bahasa Inggris','book','#7c3aed','#ede9fe',198,50,'2026-12-18 00:57:57'),(8,'Desain Grafis','layout','#ea580c','#ffedd5',175,44,'2026-12-18 00:57:57');
/*!40000 ALTER TABLE `learning_topics` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mahasiswa` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jurusan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `skill` text COLLATE utf8mb4_unicode_ci,
  `minat_belajar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jadwal_kosong` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `program_studi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `universitas` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provinsi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto_profil` longtext COLLATE utf8mb4_unicode_ci,
  `topik_minat` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `keahlian_custom` text COLLATE utf8mb4_unicode_ci,
  `profile_completed` tinyint(1) NOT NULL DEFAULT '0',
  `reset_code` varchar(6) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reset_code_expires_at` timestamp NULL DEFAULT NULL,
  `angkatan` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `portfolio_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_profile_public` tinyint(1) NOT NULL DEFAULT '1',
  `is_online_visible` tinyint(1) NOT NULL DEFAULT '1',
  `message_permission` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Semua orang',
  `tingkat_kemampuan` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `waktu_belajar` text COLLATE utf8mb4_unicode_ci,
  `github_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram_link` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_online` tinyint(1) NOT NULL DEFAULT '0',
  `last_seen` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`),
  KEY `fk_mahasiswa_user` (`user_id`),
  CONSTRAINT `fk_mahasiswa_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mahasiswa`
--

LOCK TABLES `mahasiswa` WRITE;
/*!40000 ALTER TABLE `mahasiswa` DISABLE KEYS */;
INSERT INTO `mahasiswa` VALUES (1,1,'Nabil Faza','nabil','nabil@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','0812','Manajemen Informatika','Web Development,Basis Data,UI/UX','Web Development,Basis Data,UI/UX','Senin pagi','Manajemen Informatika','Universitas Negeri Surabaya','Jawa Timur',NULL,'Web Development,Basis Data,UI/UX','Web Development,Basis Data,UI/UX',1,NULL,NULL,'2025','Bio uji',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,1,'2026-12-18 08:12:19','2026-12-18 00:57:57','2026-12-18 08:06:44'),(2,2,'Ayu Lestari','ayu','ayu@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081246327969','Sistem Informasi','Basis Data,Digital Marketing','Basis Data,Digital Marketing','Selasa siang','Sistem Informasi','Universitas Airlangga','Jawa Timur',NULL,'Basis Data,Digital Marketing','Basis Data,Digital Marketing',1,NULL,NULL,'2024','Suka belajar bareng dan diskusi data.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(3,3,'Bagas Pratama','bagas','bagas@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081237889517','Teknik Informatika','Web Development,Cyber Security','Web Development,Cyber Security','Rabu malam','Teknik Informatika','Institut Teknologi Sepuluh Nopember','Jawa Timur',NULL,'Web Development,Cyber Security','Web Development,Cyber Security',1,NULL,NULL,'2024','Backend enthusiast, suka tantangan CTF.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(4,4,'Citra Dewi','citra','citra@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081261277936','Desain Komunikasi Visual','Desain Grafis,UI/UX','Desain Grafis,UI/UX','Kamis sore','Desain Komunikasi Visual','Universitas Negeri Malang','Jawa Timur',NULL,'Desain Grafis,UI/UX','Desain Grafis,UI/UX',1,NULL,NULL,'2025','Fokus di desain antarmuka dan ilustrasi digital.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(5,5,'Dimas Saputra','dimas','dimas@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081268855260','Statistika','Machine Learning,Basis Data','Machine Learning,Basis Data','Jumat pagi','Statistika','Universitas Brawijaya','Jawa Timur',NULL,'Machine Learning,Basis Data','Machine Learning,Basis Data',1,NULL,NULL,'2023','Belajar analisis data dan machine learning.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(6,6,'Eka Putri','eka','eka@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081268423749','Manajemen','Digital Marketing,Bahasa Inggris','Digital Marketing,Bahasa Inggris','Sabtu pagi','Manajemen','Universitas Jember','Jawa Timur',NULL,'Digital Marketing,Bahasa Inggris','Digital Marketing,Bahasa Inggris',1,NULL,NULL,'2024','Tertarik pemasaran digital dan public speaking.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(7,7,'Fajar Ramadhan','fajar','fajar@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081242458368','Teknik Komputer','Cyber Security,Web Development','Cyber Security,Web Development','Senin pagi','Teknik Komputer','Politeknik Elektronika Negeri Surabaya','Jawa Timur',NULL,'Cyber Security,Web Development','Cyber Security,Web Development',1,NULL,NULL,'2025','Suka jaringan komputer dan keamanan sistem.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(8,8,'Gita Anggraini','gita','gita@smartfinder.test','$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa','081252878786','Pendidikan Bahasa Inggris','Bahasa Inggris,Desain Grafis','Bahasa Inggris,Desain Grafis','Selasa siang','Pendidikan Bahasa Inggris','Universitas Negeri Surabaya','Jawa Timur',NULL,'Bahasa Inggris,Desain Grafis','Bahasa Inggris,Desain Grafis',1,NULL,NULL,'2023','Aktif di komunitas debat bahasa Inggris.',NULL,1,1,'Semua orang','Menengah','Malam hari (19.00 - 22.00)',NULL,NULL,NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(9,9,'Uji Otomatis','uji_otomatis','uji@smartfinder.test','$2y$12$zY8WEzGvJdwW2fsEEXmyHulDoHBV.JXGIHZ7uExXqPn5VLLt7LuJG','081200001111','Manajemen Informatika','','',NULL,'Manajemen Informatika','Universitas Indonesia (UI)','DKI Jakarta',NULL,'',NULL,1,NULL,NULL,NULL,NULL,NULL,1,1,'Semua orang',NULL,NULL,NULL,NULL,NULL,0,'2026-12-18 08:12:16','2026-12-18 01:10:15','2026-12-18 08:11:05');
/*!40000 ALTER TABLE `mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `materials`
--

DROP TABLE IF EXISTS `materials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `materials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pdf',
  `description` text COLLATE utf8mb4_unicode_ci,
  `file_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_material_user` (`user_id`),
  CONSTRAINT `fk_material_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `materials`
--

LOCK TABLES `materials` WRITE;
/*!40000 ALTER TABLE `materials` DISABLE KEYS */;
INSERT INTO `materials` VALUES (1,1,'Modul Dasar PHP Native','Web Development','pdf','Pengenalan variabel, fungsi, dan superglobals $_POST/$_GET.',NULL,NULL,'https://www.php.net/manual/en/','2026-12-18 00:57:57','2026-12-18 00:57:57'),(2,3,'Slide Normalisasi Database','Basis Data','pdf','Normalisasi 1NF sampai 3NF beserta contoh kasus.',NULL,NULL,'https://www.w3schools.com/sql/','2026-12-18 00:57:57','2026-12-18 00:57:57'),(3,4,'Rekaman Kelas Figma Dasar','UI/UX','video','Membuat komponen dan auto layout di Figma.',NULL,NULL,'https://www.youtube.com/','2026-12-18 00:57:57','2026-12-18 00:57:57'),(4,5,'Notebook Regresi Linear','Machine Learning','link','Contoh regresi sederhana dengan Python.',NULL,NULL,'https://scikit-learn.org/','2026-12-18 00:57:57','2026-12-18 00:57:57');
/*!40000 ALTER TABLE `materials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `receiver_id` bigint unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachment` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_msg_conv` (`conversation_id`),
  KEY `fk_msg_sender` (`sender_id`),
  KEY `fk_msg_receiver` (`receiver_id`),
  CONSTRAINT `fk_msg_conv` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_msg_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_msg_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,1,2,1,'Halo, mau belajar bareng basis data minggu ini?',NULL,1,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(2,1,1,2,'Boleh, nanti saya kabari jadwalnya.',NULL,0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(3,1,1,2,'Pesan uji',NULL,0,NULL,'2026-12-18 08:06:44','2026-12-18 08:06:44'),(4,1,1,2,'Pesan uji dari browser',NULL,0,NULL,'2026-12-18 08:12:33','2026-12-18 08:12:33');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned DEFAULT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `target_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_notif_user` (`user_id`),
  KEY `fk_notif_sender` (`sender_id`),
  CONSTRAINT `fk_notif_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_notif_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES (1,1,2,'invitation','Undangan belajar baru','Ayu Lestari mengajakmu belajar Basis Data.','/notifikasi',0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(2,1,2,'like','Postinganmu disukai','Bagas Pratama menyukai postinganmu di komunitas.','/komunitas',0,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(3,1,2,'comment','Komentar baru','Citra Dewi mengomentari diskusimu.','/komunitas',1,NULL,'2026-12-18 00:57:57','2026-12-18 00:57:57'),(4,3,1,'community_like','Nabil Faza Al-Musyaffa menyukai postingan kamu','Tips struktur folder proyek PHP native','/komunitas/1',0,NULL,'2026-12-18 08:06:44','2026-12-18 08:06:44'),(5,3,1,'community_comment','Nabil Faza Al-Musyaffa mengomentari postingan kamu','Komentar uji otomatis','/komunitas/1',0,NULL,'2026-12-18 08:06:44','2026-12-18 08:06:44'),(6,5,1,'study_group_join','Nabil Faza Al-Musyaffa bergabung ke study group kamu','Grup belajar dasar machine learning','/obrolan/group/1',0,NULL,'2026-12-18 08:06:44','2026-12-18 08:06:44'),(7,1,9,'community_like','Uji Otomatis menyukai postingan kamu','Uji posting baru','/komunitas/9',0,NULL,'2026-12-18 08:11:11','2026-12-18 08:11:11'),(8,2,9,'community_answer','Uji Otomatis menjawab pertanyaan kamu','Komentar dari pengujian browser','/komunitas/2',0,NULL,'2026-12-18 08:11:12','2026-12-18 08:11:12'),(9,5,1,'group_message','Nabil Faza mengirim pesan di Grup belajar dasar machine learning','Pesan grup dari pengujian','/obrolan/group/1',0,NULL,'2026-12-18 08:12:46','2026-12-18 08:12:46');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saved_posts`
--

DROP TABLE IF EXISTS `saved_posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `saved_posts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_saved` (`post_id`,`user_id`),
  KEY `fk_saved_user` (`user_id`),
  CONSTRAINT `fk_saved_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_saved_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saved_posts`
--

LOCK TABLES `saved_posts` WRITE;
/*!40000 ALTER TABLE `saved_posts` DISABLE KEYS */;
/*!40000 ALTER TABLE `saved_posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `study_group_members`
--

DROP TABLE IF EXISTS `study_group_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `study_group_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `post_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'joined',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_member` (`post_id`,`user_id`),
  KEY `fk_member_user` (`user_id`),
  CONSTRAINT `fk_member_post` FOREIGN KEY (`post_id`) REFERENCES `community_posts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_member_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `study_group_members`
--

LOCK TABLES `study_group_members` WRITE;
/*!40000 ALTER TABLE `study_group_members` DISABLE KEYS */;
INSERT INTO `study_group_members` VALUES (1,4,1,'joined','2026-12-18 08:06:44','2026-12-18 08:06:44');
/*!40000 ALTER TABLE `study_group_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `study_invitations`
--

DROP TABLE IF EXISTS `study_invitations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `study_invitations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `sender_id` bigint unsigned NOT NULL,
  `receiver_id` bigint unsigned NOT NULL,
  `conversation_id` bigint unsigned DEFAULT NULL,
  `topic` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','accepted','rejected','cancelled') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_inv_sender` (`sender_id`),
  KEY `fk_inv_receiver` (`receiver_id`),
  KEY `fk_inv_conv` (`conversation_id`),
  CONSTRAINT `fk_inv_conv` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_inv_receiver` FOREIGN KEY (`receiver_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_inv_sender` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `study_invitations`
--

LOCK TABLES `study_invitations` WRITE;
/*!40000 ALTER TABLE `study_invitations` DISABLE KEYS */;
/*!40000 ALTER TABLE `study_invitations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `google_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_online` tinyint(1) NOT NULL DEFAULT '0',
  `last_seen` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Nabil Faza','nabil@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 08:06:44'),(2,'Ayu Lestari','ayu@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(3,'Bagas Pratama','bagas@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(4,'Citra Dewi','citra@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(5,'Dimas Saputra','dimas@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(6,'Eka Putri','eka@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(7,'Fajar Ramadhan','fajar@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(8,'Gita Anggraini','gita@smartfinder.test',NULL,'$2y$12$36z77RQheC0xZu1QrlqrfOyV5swE5mWVNoQvvAkUP4mgRF3jTHWXa',NULL,NULL,NULL,0,'2026-12-18 00:57:57','2026-12-18 00:57:57','2026-12-18 00:57:57'),(9,'Uji Otomatis','uji@smartfinder.test',NULL,'$2y$12$zY8WEzGvJdwW2fsEEXmyHulDoHBV.JXGIHZ7uExXqPn5VLLt7LuJG',NULL,NULL,NULL,0,NULL,'2026-12-18 01:10:15','2026-12-18 01:10:15');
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

-- Dump completed on 2026-12-18 15:14:52
