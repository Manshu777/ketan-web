-- MySQL dump 10.13  Distrib 8.0.44, for macos26.0 (arm64)
--
-- Host: localhost    Database: ketangrover
-- ------------------------------------------------------
-- Server version	8.3.0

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
-- Table structure for table `activity_logs`
--

DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `properties` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_user_id_foreign` (`user_id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  CONSTRAINT `activity_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `activity_logs`
--

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `excerpt` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'photos',
  `cover_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `show_in_nav` tinyint(1) NOT NULL DEFAULT '1',
  `show_on_homepage` tinyint(1) NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `homepage_order` int unsigned NOT NULL DEFAULT '0',
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`),
  KEY `categories_parent_id_foreign` (`parent_id`),
  KEY `categories_is_active_index` (`is_active`),
  KEY `categories_show_in_nav_index` (`show_in_nav`),
  KEY `categories_show_on_homepage_index` (`show_on_homepage`),
  CONSTRAINT `categories_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,NULL,'Wedding Photography & Films','weddings','Ceremonies, portraits and films from the wedding day.','Ceremonies, portraits and films from the wedding day.','mixed','variants/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc/1400.webp',1,1,0,0,1,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(2,1,'Wedding Photography','wedding','The full wedding day, told in still photographs.','The full wedding day, told in still photographs.','photos','variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp',1,1,1,1,1,1,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(3,1,'Anand Karaj','anand-karaj','The Sikh wedding ceremony, photographed with patience.','The Sikh wedding ceremony, photographed with patience.','photos','variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/1400.webp',1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(4,1,'Hindu Wedding','hindu-wedding',NULL,'Photographs and films from Hindu Wedding, made with a cinematic, editorial eye.','photos','variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(5,1,'English Wedding','english-wedding',NULL,'Photographs and films from English Wedding, made with a cinematic, editorial eye.','photos','variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(6,1,'Roka Ceremony','roka-ceremony',NULL,'Photographs and films from Roka Ceremony, made with a cinematic, editorial eye.','photos','variants/library/3e7b7b1e-f9d8-42ae-9d32-6f2540d91437/1400.webp',1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(7,1,'Engagement Photography','engagement-photography',NULL,'Photographs and films from Engagement Photography, made with a cinematic, editorial eye.','photos','variants/library/166021dc-fef2-4c78-a3b3-71986143efe8/1400.webp',1,1,0,0,6,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(8,1,'Reception Photography','reception-photography',NULL,'Photographs and films from Reception Photography, made with a cinematic, editorial eye.','photos','variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp',1,1,0,0,7,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(9,1,'Pre-Wedding Shoots','pre-wedding','Time with a couple before the wedding rush.','Time with a couple before the wedding rush.','photos','variants/library/116572f0-a8ef-46db-add8-651726076b9c/1400.webp',1,1,1,1,8,2,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(10,1,'Pre-Wedding Videos','pre-wedding-videos',NULL,'Photographs and films from Pre-Wedding Videos, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,9,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(11,1,'Couple Portraits','couple-portraits',NULL,'Photographs and films from Couple Portraits, made with a cinematic, editorial eye.','photos','variants/library/166021dc-fef2-4c78-a3b3-71986143efe8/1400.webp',1,1,0,0,10,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(12,1,'Bridal Shoots','bridal-shoots','Bridal portraits, jewellery and the quiet hour before the ceremony.','Bridal portraits, jewellery and the quiet hour before the ceremony.','photos','variants/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360/1400.webp',1,1,1,1,11,3,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(13,1,'Cinematic Wedding Films','cinematic-wedding-films',NULL,'Photographs and films from Cinematic Wedding Films, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,12,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(14,1,'E-Wedding Invitations','e-wedding-invitations',NULL,'Photographs and films from E-Wedding Invitations, made with a cinematic, editorial eye.','mixed','variants/library/bb324bf9-6863-4c13-b35a-47e317128509/1400.webp',1,1,0,0,13,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(15,NULL,'Makeup & Beauty Photography','makeup-beauty','Beauty, bridal makeup and salon portraits.','Beauty, bridal makeup and salon portraits.','mixed','variants/library/f58bd429-9267-4356-90fb-459b644004c7/1400.webp',1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(16,15,'Makeup Shoots','makeup-shoots',NULL,'Photographs and films from Makeup Shoots, made with a cinematic, editorial eye.','photos','variants/library/f58bd429-9267-4356-90fb-459b644004c7/1400.webp',1,1,0,0,1,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(17,15,'Bridal Makeup Shoots','bridal-makeup',NULL,'Photographs and films from Bridal Makeup Shoots, made with a cinematic, editorial eye.','photos','variants/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360/1400.webp',1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(18,15,'Makeup Artist Portfolios','makeup-artist-portfolios',NULL,'Photographs and films from Makeup Artist Portfolios, made with a cinematic, editorial eye.','photos','variants/library/f58bd429-9267-4356-90fb-459b644004c7/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(19,15,'Beauty & Glamour Photography','beauty-glamour',NULL,'Photographs and films from Beauty & Glamour Photography, made with a cinematic, editorial eye.','photos','variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(20,15,'Salon Photography','salon-photography',NULL,'Photographs and films from Salon Photography, made with a cinematic, editorial eye.','photos','variants/library/f58bd429-9267-4356-90fb-459b644004c7/1400.webp',1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(21,15,'Hair & Makeup Close-ups','hair-makeup-closeups',NULL,'Photographs and films from Hair & Makeup Close-ups, made with a cinematic, editorial eye.','photos','variants/library/f58bd429-9267-4356-90fb-459b644004c7/1400.webp',1,1,0,0,6,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(22,NULL,'Fashion & Model Photography','fashion-model','Editorial fashion, portfolios and solo portraits.','Editorial fashion, portfolios and solo portraits.','mixed','variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(23,22,'Model Shoots','model-shoots','Portfolios and fashion pictures with room to move.','Portfolios and fashion pictures with room to move.','photos','variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp',1,1,1,1,1,4,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(24,22,'Model Portfolios','model-portfolios',NULL,'Photographs and films from Model Portfolios, made with a cinematic, editorial eye.','photos','variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/1400.webp',1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(25,22,'Fashion Photography','fashion-photography',NULL,'Photographs and films from Fashion Photography, made with a cinematic, editorial eye.','photos','variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(26,22,'Solo Shoots','solo-shoots',NULL,'Photographs and films from Solo Shoots, made with a cinematic, editorial eye.','photos','variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(27,NULL,'Baby & Family Photography','baby-family','Babies, maternity and the family gathered together.','Babies, maternity and the family gathered together.','mixed','variants/library/a397ccab-750f-41db-8fed-2c434da61d74/1400.webp',1,1,1,1,4,5,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(28,27,'Baby Shoots','baby-shoots',NULL,'Photographs and films from Baby Shoots, made with a cinematic, editorial eye.','photos','variants/library/a397ccab-750f-41db-8fed-2c434da61d74/1400.webp',1,1,0,0,1,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(29,27,'Baby Portraits','baby-portraits',NULL,'Photographs and films from Baby Portraits, made with a cinematic, editorial eye.','photos','variants/library/a397ccab-750f-41db-8fed-2c434da61d74/1400.webp',1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(30,27,'Maternity Photography','maternity-photography',NULL,'Photographs and films from Maternity Photography, made with a cinematic, editorial eye.','photos','variants/library/42948ad8-823d-4ba1-b97c-6edf00b0c6f9/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(31,27,'Family Shoots','family-shoots',NULL,'Photographs and films from Family Shoots, made with a cinematic, editorial eye.','photos','variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(32,27,'Family Portraits','family-portraits',NULL,'Photographs and films from Family Portraits, made with a cinematic, editorial eye.','photos','variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/1400.webp',1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(33,NULL,'Events & Celebrations','events','Birthdays, anniversaries and private celebrations.','Birthdays, anniversaries and private celebrations.','mixed','variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/1400.webp',1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(34,33,'Birthday Party Photography','birthday-photography','Birthday gatherings, cakes and the people who came.','Birthday gatherings, cakes and the people who came.','photos','variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/1400.webp',1,1,1,1,1,8,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(35,33,'Birthday Highlights Videos','birthday-highlights',NULL,'Photographs and films from Birthday Highlights Videos, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(36,33,'Anniversary Events','anniversary-events',NULL,'Photographs and films from Anniversary Events, made with a cinematic, editorial eye.','photos','variants/library/19f510ff-993f-4435-9007-733190088dda/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(37,33,'Cultural Celebrations','cultural-celebrations',NULL,'Photographs and films from Cultural Celebrations, made with a cinematic, editorial eye.','photos','variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(38,33,'Corporate Events','corporate-events',NULL,'Photographs and films from Corporate Events, made with a cinematic, editorial eye.','photos','variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp',1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(39,33,'Private Parties','private-parties',NULL,'Photographs and films from Private Parties, made with a cinematic, editorial eye.','photos','variants/library/19f510ff-993f-4435-9007-733190088dda/1400.webp',1,1,0,0,6,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(40,NULL,'Commercial Photography','commercial','Food, products, restaurants and brand pictures.','Food, products, restaurants and brand pictures.','mixed','variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/1400.webp',1,1,1,1,6,6,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(41,40,'Product Shoots','product-shoots',NULL,'Photographs and films from Product Shoots, made with a cinematic, editorial eye.','photos','variants/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6/1400.webp',1,1,0,0,1,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(42,40,'Food Photography','food-photography',NULL,'Photographs and films from Food Photography, made with a cinematic, editorial eye.','photos','variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/1400.webp',1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(43,40,'Restaurant Photography','restaurant-photography',NULL,'Photographs and films from Restaurant Photography, made with a cinematic, editorial eye.','photos','variants/library/281b4224-d34f-453a-840b-b4768ca03173/1400.webp',1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(44,40,'Commercial Photography','commercial-photography',NULL,'Photographs and films from Commercial Photography, made with a cinematic, editorial eye.','photos','variants/library/281b4224-d34f-453a-840b-b4768ca03173/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(45,40,'Brand Photography','brand-photography',NULL,'Photographs and films from Brand Photography, made with a cinematic, editorial eye.','photos','variants/library/281b4224-d34f-453a-840b-b4768ca03173/1400.webp',1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(46,40,'Business Branding','business-branding',NULL,'Photographs and films from Business Branding, made with a cinematic, editorial eye.','photos','variants/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6/1400.webp',1,1,0,0,6,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(47,40,'Social Media Content','social-media-content',NULL,'Photographs and films from Social Media Content, made with a cinematic, editorial eye.','photos','variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp',1,1,0,0,7,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(48,40,'Promotional Campaigns','promotional-campaigns',NULL,'Photographs and films from Promotional Campaigns, made with a cinematic, editorial eye.','photos','variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/1400.webp',1,1,0,0,8,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(49,NULL,'Videography & Cinematic Content','videography','Wedding films, highlights and promotional pictures that move.','Wedding films, highlights and promotional pictures that move.','videos','variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp',1,1,1,1,7,7,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(50,49,'Cinematic Photography','cinematic-photography',NULL,'Photographs and films from Cinematic Photography, made with a cinematic, editorial eye.','mixed','variants/library/87455b0c-7628-42c1-8af4-500d2caa3706/1400.webp',1,1,0,0,1,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(51,49,'Wedding Films','wedding-films',NULL,'Photographs and films from Wedding Films, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,2,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(52,49,'Highlight Videos','highlight-videos',NULL,'Photographs and films from Highlight Videos, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,3,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(53,49,'Pre-Wedding Films','pre-wedding-films',NULL,'Photographs and films from Pre-Wedding Films, made with a cinematic, editorial eye.','videos','variants/library/116572f0-a8ef-46db-add8-651726076b9c/1400.webp',1,1,0,0,4,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:44:52',NULL),(54,49,'Drone Videography','drone-videography',NULL,'Photographs and films from Drone Videography, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,5,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(55,49,'Song Shoots','song-shoots',NULL,'Photographs and films from Song Shoots, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,6,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(56,49,'Music Videos','music-videos',NULL,'Photographs and films from Music Videos, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,7,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(57,49,'Reels','reels',NULL,'Photographs and films from Reels, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,8,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(58,49,'Promotional Videos','promotional-videos',NULL,'Photographs and films from Promotional Videos, made with a cinematic, editorial eye.','videos',NULL,1,1,0,0,9,0,NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL);
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `category_media`
--

DROP TABLE IF EXISTS `category_media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `category_media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `media_id` bigint unsigned NOT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `category_media_category_id_media_id_unique` (`category_id`,`media_id`),
  KEY `category_media_media_id_foreign` (`media_id`),
  CONSTRAINT `category_media_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `category_media_media_id_foreign` FOREIGN KEY (`media_id`) REFERENCES `media` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=85 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `category_media`
--

LOCK TABLES `category_media` WRITE;
/*!40000 ALTER TABLE `category_media` DISABLE KEYS */;
INSERT INTO `category_media` VALUES (1,1,1,0,'2026-12-13 03:43:55','2026-12-13 03:43:55'),(2,4,2,0,'2026-12-13 03:43:58','2026-12-13 03:43:58'),(3,8,2,0,'2026-12-13 03:43:58','2026-12-13 03:43:58'),(4,2,2,0,'2026-12-13 03:43:58','2026-12-13 03:43:58'),(5,1,2,0,'2026-12-13 03:43:58','2026-12-13 03:43:58'),(6,3,3,0,'2026-12-13 03:44:00','2026-12-13 03:44:00'),(7,37,3,0,'2026-12-13 03:44:00','2026-12-13 03:44:00'),(8,5,3,0,'2026-12-13 03:44:00','2026-12-13 03:44:00'),(9,2,3,0,'2026-12-13 03:44:00','2026-12-13 03:44:00'),(10,11,4,0,'2026-12-13 03:44:02','2026-12-13 03:44:02'),(11,7,4,0,'2026-12-13 03:44:02','2026-12-13 03:44:02'),(12,2,4,0,'2026-12-13 03:44:02','2026-12-13 03:44:02'),(13,17,5,0,'2026-12-13 03:44:05','2026-12-13 03:44:05'),(14,12,5,0,'2026-12-13 03:44:05','2026-12-13 03:44:05'),(15,2,5,0,'2026-12-13 03:44:05','2026-12-13 03:44:05'),(16,3,6,0,'2026-12-13 03:44:07','2026-12-13 03:44:07'),(17,4,6,0,'2026-12-13 03:44:07','2026-12-13 03:44:07'),(18,6,6,0,'2026-12-13 03:44:07','2026-12-13 03:44:07'),(19,2,6,0,'2026-12-13 03:44:07','2026-12-13 03:44:07'),(20,5,7,0,'2026-12-13 03:44:09','2026-12-13 03:44:09'),(21,8,7,0,'2026-12-13 03:44:09','2026-12-13 03:44:09'),(22,2,7,0,'2026-12-13 03:44:09','2026-12-13 03:44:09'),(23,14,8,0,'2026-12-13 03:44:11','2026-12-13 03:44:11'),(24,7,8,0,'2026-12-13 03:44:11','2026-12-13 03:44:11'),(25,2,8,0,'2026-12-13 03:44:11','2026-12-13 03:44:11'),(26,36,9,0,'2026-12-13 03:44:14','2026-12-13 03:44:14'),(27,39,9,0,'2026-12-13 03:44:14','2026-12-13 03:44:14'),(28,8,9,0,'2026-12-13 03:44:14','2026-12-13 03:44:14'),(29,11,10,0,'2026-12-13 03:44:17','2026-12-13 03:44:17'),(30,9,10,0,'2026-12-13 03:44:17','2026-12-13 03:44:17'),(31,53,10,0,'2026-12-13 03:44:17','2026-12-13 03:44:17'),(32,50,11,0,'2026-12-13 03:44:19','2026-12-13 03:44:19'),(33,11,11,0,'2026-12-13 03:44:19','2026-12-13 03:44:19'),(34,9,11,0,'2026-12-13 03:44:19','2026-12-13 03:44:19'),(35,19,12,0,'2026-12-13 03:44:22','2026-12-13 03:44:22'),(36,24,12,0,'2026-12-13 03:44:22','2026-12-13 03:44:22'),(37,26,12,0,'2026-12-13 03:44:22','2026-12-13 03:44:22'),(38,21,13,0,'2026-12-13 03:44:25','2026-12-13 03:44:25'),(39,18,13,0,'2026-12-13 03:44:25','2026-12-13 03:44:25'),(40,16,13,0,'2026-12-13 03:44:25','2026-12-13 03:44:25'),(41,20,13,0,'2026-12-13 03:44:25','2026-12-13 03:44:25'),(42,19,14,0,'2026-12-13 03:44:28','2026-12-13 03:44:28'),(43,17,14,0,'2026-12-13 03:44:28','2026-12-13 03:44:28'),(44,16,14,0,'2026-12-13 03:44:28','2026-12-13 03:44:28'),(45,25,15,0,'2026-12-13 03:44:30','2026-12-13 03:44:30'),(46,23,15,0,'2026-12-13 03:44:30','2026-12-13 03:44:30'),(47,47,15,0,'2026-12-13 03:44:30','2026-12-13 03:44:30'),(48,24,16,0,'2026-12-13 03:44:33','2026-12-13 03:44:33'),(49,23,16,0,'2026-12-13 03:44:33','2026-12-13 03:44:33'),(50,26,16,0,'2026-12-13 03:44:33','2026-12-13 03:44:33'),(51,27,17,0,'2026-12-13 03:44:36','2026-12-13 03:44:36'),(52,29,17,0,'2026-12-13 03:44:36','2026-12-13 03:44:36'),(53,28,17,0,'2026-12-13 03:44:36','2026-12-13 03:44:36'),(54,27,18,0,'2026-12-13 03:44:38','2026-12-13 03:44:38'),(55,32,18,0,'2026-12-13 03:44:38','2026-12-13 03:44:38'),(56,31,18,0,'2026-12-13 03:44:38','2026-12-13 03:44:38'),(57,27,19,0,'2026-12-13 03:44:41','2026-12-13 03:44:41'),(58,30,19,0,'2026-12-13 03:44:41','2026-12-13 03:44:41'),(59,34,20,0,'2026-12-13 03:44:43','2026-12-13 03:44:43'),(60,33,20,0,'2026-12-13 03:44:43','2026-12-13 03:44:43'),(61,39,20,0,'2026-12-13 03:44:43','2026-12-13 03:44:43'),(62,40,21,0,'2026-12-13 03:44:45','2026-12-13 03:44:45'),(63,42,21,0,'2026-12-13 03:44:45','2026-12-13 03:44:45'),(64,48,21,0,'2026-12-13 03:44:45','2026-12-13 03:44:45'),(65,45,22,0,'2026-12-13 03:44:48','2026-12-13 03:44:48'),(66,44,22,0,'2026-12-13 03:44:48','2026-12-13 03:44:48'),(67,43,22,0,'2026-12-13 03:44:48','2026-12-13 03:44:48'),(68,46,23,0,'2026-12-13 03:44:50','2026-12-13 03:44:50'),(69,40,23,0,'2026-12-13 03:44:50','2026-12-13 03:44:50'),(70,41,23,0,'2026-12-13 03:44:50','2026-12-13 03:44:50'),(71,50,24,0,'2026-12-13 03:44:52','2026-12-13 03:44:52'),(72,38,24,0,'2026-12-13 03:44:52','2026-12-13 03:44:52'),(73,49,24,0,'2026-12-13 03:44:52','2026-12-13 03:44:52'),(74,13,25,0,'2026-12-13 03:44:53','2026-12-13 03:44:53'),(75,52,25,0,'2026-12-13 03:44:53','2026-12-13 03:44:53'),(76,51,25,0,'2026-12-13 03:44:53','2026-12-13 03:44:53'),(77,53,26,0,'2026-12-13 03:44:53','2026-12-13 03:44:53'),(78,10,26,0,'2026-12-13 03:44:53','2026-12-13 03:44:53'),(79,35,27,0,'2026-12-13 03:44:54','2026-12-13 03:44:54'),(80,56,28,0,'2026-12-13 03:44:54','2026-12-13 03:44:54'),(81,55,28,0,'2026-12-13 03:44:54','2026-12-13 03:44:54'),(82,54,29,0,'2026-12-13 03:44:55','2026-12-13 03:44:55'),(83,58,29,0,'2026-12-13 03:44:55','2026-12-13 03:44:55'),(84,57,29,0,'2026-12-13 03:44:55','2026-12-13 03:44:55');
/*!40000 ALTER TABLE `category_media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiries`
--

DROP TABLE IF EXISTS `enquiries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enquiries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `service` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `event_date` date DEFAULT NULL,
  `event_location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `budget` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'new',
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enquiries_created_at_index` (`created_at`),
  KEY `enquiries_email_index` (`email`),
  KEY `enquiries_status_index` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiries`
--

LOCK TABLES `enquiries` WRITE;
/*!40000 ALTER TABLE `enquiries` DISABLE KEYS */;
/*!40000 ALTER TABLE `enquiries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `enquiry_notes`
--

DROP TABLE IF EXISTS `enquiry_notes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `enquiry_notes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `enquiry_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `note` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `enquiry_notes_enquiry_id_foreign` (`enquiry_id`),
  KEY `enquiry_notes_user_id_foreign` (`user_id`),
  CONSTRAINT `enquiry_notes_enquiry_id_foreign` FOREIGN KEY (`enquiry_id`) REFERENCES `enquiries` (`id`) ON DELETE CASCADE,
  CONSTRAINT `enquiry_notes_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `enquiry_notes`
--

LOCK TABLES `enquiry_notes` WRITE;
/*!40000 ALTER TABLE `enquiry_notes` DISABLE KEYS */;
/*!40000 ALTER TABLE `enquiry_notes` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hero_slides`
--

DROP TABLE IF EXISTS `hero_slides`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `hero_slides` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `eyebrow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `primary_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secondary_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_sample` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hero_slides`
--

LOCK TABLES `hero_slides` WRITE;
/*!40000 ALTER TABLE `hero_slides` DISABLE KEYS */;
INSERT INTO `hero_slides` VALUES (1,'Professional Photographer & Visual Storyteller','Capturing Moments. Creating Timeless Memories.','Ketan Grover photographs weddings, portraits, fashion and films with a quiet, cinematic eye. The portrait on this slide is a sample and should be replaced with his own photograph.','variants/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc/1400.webp',NULL,'Sample hero photograph. Replace before launch.','Explore Portfolio','/photos','Book a Shoot','/contact',1,1,1,'2026-12-13 03:44:52','2026-12-13 03:44:52',NULL),(2,'Weddings','The day, held still.','Ceremonies, families and the small gestures between the big moments.','variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp',NULL,'Sample hero photograph. Replace before launch.','Explore Portfolio','/photos','Book a Shoot','/contact',1,1,2,'2026-12-13 03:44:52','2026-12-13 03:44:52',NULL),(3,'Films','Light, movement, memory.','Cinematic films for weddings, celebrations and brands.','variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp',NULL,'Sample hero photograph. Replace before launch.','Explore Portfolio','/photos','Book a Shoot','/contact',1,1,3,'2026-12-13 03:44:52','2026-12-13 03:44:52',NULL);
/*!40000 ALTER TABLE `hero_slides` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `homepage_sections`
--

DROP TABLE IF EXISTS `homepage_sections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `homepage_sections` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `eyebrow` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `heading` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` json DEFAULT NULL,
  `is_enabled` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `homepage_sections_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `homepage_sections`
--

LOCK TABLES `homepage_sections` WRITE;
/*!40000 ALTER TABLE `homepage_sections` DISABLE KEYS */;
INSERT INTO `homepage_sections` VALUES (1,'hero','Professional Photographer & Visual Storyteller','Capturing Moments. Creating Timeless Memories.','[]',1,1,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(2,'introduction','About Us','Photography Is Not Just About Pictures. It\'s About Preserving Feelings.','{\"body\": \"Ketan Grover photographs weddings, portraits and fashion, and creates films. We work quietly, watch the light, and stay with a moment until it feels true.\", \"link_url\": \"/about\", \"signature\": \"Ketan Grover\", \"link_label\": \"About Us\"}',1,2,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(3,'categories','Collections','Popular Photography','{\"intro\": \"Eight ways into the archive. Every collection can be reordered from the admin panel.\"}',1,3,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(4,'portfolio','Selected work','Featured Portfolio','[]',1,4,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(5,'films','Films','Cinematic Films','{\"intro\": \"Wedding films, highlights and promotional pictures that move. Press play only when you want the film.\"}',1,5,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(6,'photographer','The photographer','Ketan Grover','{\"body\": \"The photographs begin with attention. Ketan Grover looks for the gesture that explains the room: a parent’s hand, the pause before a vow, the laugh that was not posed.\", \"link_label\": \"Learn More\"}',1,6,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(7,'services','Services','What we photograph','[]',1,7,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(8,'testimonials','Kind words','Client Notes','[]',1,8,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(9,'instagram','Instagram','Follow Ketan Grover','[]',1,9,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(10,'booking','Book a shoot','Let\'s Create Something Beautiful.','{\"body\": \"Every picture tells a story. Let us capture yours.\"}',1,10,'2026-12-13 03:43:53','2026-12-13 03:43:53');
/*!40000 ALTER TABLE `homepage_sections` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `media`
--

DROP TABLE IF EXISTS `media`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `media` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'public',
  `original_disk` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'local',
  `original_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mime` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `extension` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `size` bigint unsigned NOT NULL DEFAULT '0',
  `width` int unsigned DEFAULT NULL,
  `height` int unsigned DEFAULT NULL,
  `variants` json DEFAULT NULL,
  `blur_data` text COLLATE utf8mb4_unicode_ci,
  `video_provider` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `video_url` text COLLATE utf8mb4_unicode_ci,
  `video_embed_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ready',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `is_sample` tinyint(1) NOT NULL DEFAULT '0',
  `show_in_instagram` tinyint(1) NOT NULL DEFAULT '0',
  `is_behind_the_scenes` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `media_slug_unique` (`slug`),
  KEY `media_type_index` (`type`),
  KEY `media_status_index` (`status`),
  KEY `media_is_featured_index` (`is_featured`),
  KEY `media_is_active_index` (`is_active`),
  KEY `media_is_sample_index` (`is_sample`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `media`
--

LOCK TABLES `media` WRITE;
/*!40000 ALTER TABLE `media` DISABLE KEYS */;
INSERT INTO `media` VALUES (1,'image','Ketan Grover portrait','ketan-grover-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample portrait of Ketan Grover. Replace this photograph.','r2','local','originals/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc.jpg','image/jpeg','jpg',507654,1400,2100,'{\"400\": \"variants/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc/400.webp\", \"800\": \"variants/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc/800.webp\", \"1200\": \"variants/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc/1200.webp\", \"1400\": \"variants/library/0ffddbc1-e9e0-44df-8999-d702eccf7dbc/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAJAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8ALicW0YOMszBVHqagvYdYtrYXBMRA5Kpg8fSp7u3WdISxx5cqtn8akuzcLbiE3sRkYnGQPu4onJphTimhtlcreWiTAYLDkehoqvpcYhsuDne7N+uP6UVqtjJ7luMiU+WD9/5c/WsfUJ5Aqw7CzjIByMflirQmwm7GSaz3YxOs4l2qMja4yVPsO571DVzSMrGhFdDy1iZdjINp9OOKKp2zAxhgDg9N3Winciw6N2YgHpUMqK0xcqCw4oopAOyRz6CiiigZ/9k=',NULL,NULL,NULL,NULL,'ready',0,1,1,0,0,1,'2026-12-13 03:43:55','2026-12-13 03:43:55',NULL),(2,'image','Wedding ceremony','wedding-ceremony','Sample photograph for the portfolio archive. Replace it before launch.','Sample wedding ceremony photograph','r2','local','originals/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471.jpg','image/jpeg','jpg',115615,1400,933,'{\"400\": \"variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/400.webp\", \"800\": \"variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/800.webp\", \"1200\": \"variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1200.webp\", \"1400\": \"variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A56N03qSMjqa6TTb+GOMAAKB+tcgGxVq1kkYsiHqvIqWik7HSatfxPGVwC2KK5++XySg3Mdyg89jRS5R8x//Z',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,2,'2026-12-13 03:43:58','2026-12-13 03:43:58',NULL),(3,'image','Wedding celebration','wedding-celebration','Sample photograph for the portfolio archive. Replace it before launch.','Sample wedding celebration photograph','r2','local','originals/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a.jpg','image/jpeg','jpg',199511,1400,935,'{\"400\": \"variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/400.webp\", \"800\": \"variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/800.webp\", \"1200\": \"variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/1200.webp\", \"1400\": \"variants/library/ae0fecc9-c591-4485-ab7b-4eb9d6456b8a/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A6CFAQASN2OQKfJJFFJGjthpMhefQZrAMMjRL9nYgoMFWbkmkurWeV4MeY7qTuBIwDjj6UtSrJG5PPEAoDDJOBnv9KKz9SsHnEflOoYJjOOh+uaKE7A0uh//Z',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,3,'2026-12-13 03:44:00','2026-12-13 03:44:00',NULL),(4,'image','Couple on the wedding day','couple-on-the-wedding-day','Sample photograph for the portfolio archive. Replace it before launch.','Sample wedding couple photograph','r2','local','originals/library/166021dc-fef2-4c78-a3b3-71986143efe8.jpg','image/jpeg','jpg',134307,1400,933,'{\"400\": \"variants/library/166021dc-fef2-4c78-a3b3-71986143efe8/400.webp\", \"800\": \"variants/library/166021dc-fef2-4c78-a3b3-71986143efe8/800.webp\", \"1200\": \"variants/library/166021dc-fef2-4c78-a3b3-71986143efe8/1200.webp\", \"1400\": \"variants/library/166021dc-fef2-4c78-a3b3-71986143efe8/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A2RcParztJbkH1H0/OqV3LLeREM5UHsBxV50MgLKNyN26kVm3QCKyoChHy8Gs2nc1i4peZUkBhU5ywbnc3eita21M/ZszrnaPmPHOO9FbKxiz/9k=',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,4,'2026-12-13 03:44:02','2026-12-13 03:44:02',NULL),(5,'image','Bridal portrait','bridal-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample bridal portrait','r2','local','originals/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360.jpg','image/jpeg','jpg',667157,1400,2100,'{\"400\": \"variants/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360/400.webp\", \"800\": \"variants/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360/800.webp\", \"1200\": \"variants/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360/1200.webp\", \"1400\": \"variants/library/d4c86dca-3bbe-43e3-9c55-8d7f853f7360/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAJAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A58GIOQ+7aOOKYsYZwiYAY9z0rVl0uII22cySHGE9gKrsYfNSIwnKkBjkggdx+FT5DGQKArBpgrcnIPUe1FaX9iKZEaIKG3A9eCOnSilYdkWre3S5Co4+bbgnPTtWXr1qLG5RlZm8zJJY57itrSgPK83ILP6HOBVXxOu5Ldv9oj8xVruyX2Gq7W9s7F5C0ceRg0VEt5AY2E24K0ZXJ560UOxMW+pSgd4oxLE5RvY9abdXUlzK7SkHGAB2FFFQjV7FWR2PGaKKKZB//9k=',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,5,'2026-12-13 03:44:05','2026-12-13 03:44:05',NULL),(6,'image','Wedding rituals','wedding-rituals','Sample photograph for the portfolio archive. Replace it before launch.','Sample wedding ritual photograph','r2','local','originals/library/3e7b7b1e-f9d8-42ae-9d32-6f2540d91437.jpg','image/jpeg','jpg',228797,1400,933,'{\"400\": \"variants/library/3e7b7b1e-f9d8-42ae-9d32-6f2540d91437/400.webp\", \"800\": \"variants/library/3e7b7b1e-f9d8-42ae-9d32-6f2540d91437/800.webp\", \"1200\": \"variants/library/3e7b7b1e-f9d8-42ae-9d32-6f2540d91437/1200.webp\", \"1400\": \"variants/library/3e7b7b1e-f9d8-42ae-9d32-6f2540d91437/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8Adb6rLJAiKuZR1J9KzbwPd3EkiICSeArCnQ3G29UvJ2IbGeOK0tOtt1rcz5O5pMqcdVHP9TRYLnLvaznJ8l+menT60Vau7k+fMq4VX4/QUU7WEf/Z',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,6,'2026-12-13 03:44:07','2026-12-13 03:44:07',NULL),(7,'image','Ceremony details','ceremony-details','Sample photograph for the portfolio archive. Replace it before launch.','Sample ceremony photograph','r2','local','originals/library/c3637686-2fec-4e73-ac75-a4d4cd514d63.jpg','image/jpeg','jpg',104858,1400,933,'{\"400\": \"variants/library/c3637686-2fec-4e73-ac75-a4d4cd514d63/400.webp\", \"800\": \"variants/library/c3637686-2fec-4e73-ac75-a4d4cd514d63/800.webp\", \"1200\": \"variants/library/c3637686-2fec-4e73-ac75-a4d4cd514d63/1200.webp\", \"1400\": \"variants/library/c3637686-2fec-4e73-ac75-a4d4cd514d63/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AbZJETNpdyoNs58yBjzszyPw/+vVCbS7qGdYGtkG44DKuc++fSreuS7LK3u4Rh2Bhdh2PX/GmzapIlkkIy0gUDByVI9azbaCye5jzae8UU8lx8pU4UA9ff6UVXnuppAySyM3bk0Vor9ST/9k=',NULL,NULL,NULL,NULL,'ready',0,1,1,0,1,7,'2026-12-13 03:44:09','2026-12-13 03:44:09',NULL),(8,'image','Wedding rings','wedding-rings','Sample photograph for the portfolio archive. Replace it before launch.','Sample photograph of wedding rings','r2','local','originals/library/bb324bf9-6863-4c13-b35a-47e317128509.jpg','image/jpeg','jpg',147257,1400,933,'{\"400\": \"variants/library/bb324bf9-6863-4c13-b35a-47e317128509/400.webp\", \"800\": \"variants/library/bb324bf9-6863-4c13-b35a-47e317128509/800.webp\", \"1200\": \"variants/library/bb324bf9-6863-4c13-b35a-47e317128509/1200.webp\", \"1400\": \"variants/library/bb324bf9-6863-4c13-b35a-47e317128509/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A0Qklw/P+rX35zSgAZCybTn3Gf8atQRBFxgH0J9KZLaMQJTJ86fdBWpbY0hsFoThiVPGMgUVLaI2WLEAZyQOn4UVSWgj/2Q==',NULL,NULL,NULL,NULL,'ready',0,1,1,0,0,8,'2026-12-13 03:44:11','2026-12-13 03:44:11',NULL),(9,'image','Reception table','reception-table','Sample photograph for the portfolio archive. Replace it before launch.','Sample reception table photograph','r2','local','originals/library/19f510ff-993f-4435-9007-733190088dda.jpg','image/jpeg','jpg',167994,1400,933,'{\"400\": \"variants/library/19f510ff-993f-4435-9007-733190088dda/400.webp\", \"800\": \"variants/library/19f510ff-993f-4435-9007-733190088dda/800.webp\", \"1200\": \"variants/library/19f510ff-993f-4435-9007-733190088dda/1200.webp\", \"1400\": \"variants/library/19f510ff-993f-4435-9007-733190088dda/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A0xbJIp8o7SRyF4z6H9KozO6xBQVm2kPnG4qQffnrirGlz77ONiRlQAxJxxV14VBknjA81kxn86m3VFbMzrfUIh+9EbBhwHDn+tFOvdOR4SIiiyk5PoSePwoqbPoD1Z//2Q==',NULL,NULL,NULL,NULL,'ready',0,1,1,0,0,9,'2026-12-13 03:44:14','2026-12-13 03:44:14',NULL),(10,'image','Pre-wedding portrait','pre-wedding-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample pre-wedding couple portrait','r2','local','originals/library/116572f0-a8ef-46db-add8-651726076b9c.jpg','image/jpeg','jpg',295569,1400,2100,'{\"400\": \"variants/library/116572f0-a8ef-46db-add8-651726076b9c/400.webp\", \"800\": \"variants/library/116572f0-a8ef-46db-add8-651726076b9c/800.webp\", \"1200\": \"variants/library/116572f0-a8ef-46db-add8-651726076b9c/1200.webp\", \"1400\": \"variants/library/116572f0-a8ef-46db-add8-651726076b9c/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAJAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AnksSoy1sy8j7vNTDS4yMiQAH1pdWvxp9mAZDJK5AVPX/AOtVaWPWDbCQvBGEUyF1wQwxnHNPnI9miVtMKHLEFfUUVBo+tQXe2C6UJcHgEcB/8DRVc5Ps0Z+n2a3ebq/kLswyiO56Z6mt+9itILRXnx5PQJvO3OCf6Vwaqx7mpHikW3Dsflzgc1g467nQpabGtrFlbbYbuweNUONwRuncGisRZCHBorRKyIbuSADbVhY1azkY9VxiiikwRTwMUUUVRJ//2Q==',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,10,'2026-12-13 03:44:17','2026-12-13 03:44:17',NULL),(11,'image','Couple walking','couple-walking','Sample photograph for the portfolio archive. Replace it before launch.','Sample couple photograph','r2','local','originals/library/87455b0c-7628-42c1-8af4-500d2caa3706.jpg','image/jpeg','jpg',337186,1400,933,'{\"400\": \"variants/library/87455b0c-7628-42c1-8af4-500d2caa3706/400.webp\", \"800\": \"variants/library/87455b0c-7628-42c1-8af4-500d2caa3706/800.webp\", \"1200\": \"variants/library/87455b0c-7628-42c1-8af4-500d2caa3706/1200.webp\", \"1400\": \"variants/library/87455b0c-7628-42c1-8af4-500d2caa3706/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A3UupCvARR6YJpxuXxkMD/wABrMguty7gcgdKf/aMhBYqSTwcVyqo+orlua62j95Ejgen/wBeisma8+UjPT3ooVWYrn//2Q==',NULL,NULL,NULL,NULL,'ready',0,1,1,0,1,11,'2026-12-13 03:44:19','2026-12-13 03:44:19',NULL),(12,'image','Editorial portrait','editorial-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample editorial portrait','r2','local','originals/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266.jpg','image/jpeg','jpg',416694,1400,1750,'{\"400\": \"variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/400.webp\", \"800\": \"variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/800.webp\", \"1200\": \"variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/1200.webp\", \"1400\": \"variants/library/a91ee0d9-cab1-4c1b-a381-8c0b813c2266/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAHgAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AnupVtoHkY4wOPc1y4uphcrcMxLKf8iuh1KIz+Um0su7JxVRrWFbJswfMWODWd7G0rtmnBLHcQrLEcq1FUtHRo45UIwu/I/KigtbGl0Oahu2I2/KNozzUqruXOc896huAXDA/hUNiHwoFQY70VBDvjG1WyB2NFNSQz//Z',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,12,'2026-12-13 03:44:22','2026-12-13 03:44:22',NULL),(13,'image','Makeup preparation','makeup-preparation','Sample photograph for the portfolio archive. Replace it before launch.','Sample makeup photograph','r2','local','originals/library/f58bd429-9267-4356-90fb-459b644004c7.jpg','image/jpeg','jpg',159519,1400,933,'{\"400\": \"variants/library/f58bd429-9267-4356-90fb-459b644004c7/400.webp\", \"800\": \"variants/library/f58bd429-9267-4356-90fb-459b644004c7/800.webp\", \"1200\": \"variants/library/f58bd429-9267-4356-90fb-459b644004c7/1200.webp\", \"1400\": \"variants/library/f58bd429-9267-4356-90fb-459b644004c7/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AjgtmmRI55TvUHkjOM4P9K23t3NtGLYKSvHzEqKx7WeJ1eF5Nqk/L8+T+Fa9pdxvEFidpAOMn/GobNIqyMfXUdLmJ1z8q4YjkCik1N3mu5InY+UvRQOpxRVR2JkrvQ//Z',NULL,NULL,NULL,NULL,'ready',0,1,1,0,1,13,'2026-12-13 03:44:25','2026-12-13 03:44:25',NULL),(14,'image','Beauty portrait','beauty-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample beauty photograph','r2','local','originals/library/b26a8215-0037-4913-877c-97363b96c191.jpg','image/jpeg','jpg',147483,1400,916,'{\"400\": \"variants/library/b26a8215-0037-4913-877c-97363b96c191/400.webp\", \"800\": \"variants/library/b26a8215-0037-4913-877c-97363b96c191/800.webp\", \"1200\": \"variants/library/b26a8215-0037-4913-877c-97363b96c191/1200.webp\", \"1400\": \"variants/library/b26a8215-0037-4913-877c-97363b96c191/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A3kHy5FYLaZqMmpGSS8KwrJuTkkYzkDHHat9O1VZ7eZn3Fg6Y5AJGfUY9TUlIgkaVb2Ly1+cHhh6d+f6UU6xgSOVmjgMWBjLL1Hpniikhy3P/2Q==',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,14,'2026-12-13 03:44:28','2026-12-13 03:44:28',NULL),(15,'image','Fashion editorial','fashion-editorial','Sample photograph for the portfolio archive. Replace it before launch.','Sample fashion photograph','r2','local','originals/library/1e9168d7-a02d-45c5-b114-de42e4df2697.jpg','image/jpeg','jpg',144475,1400,933,'{\"400\": \"variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/400.webp\", \"800\": \"variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/800.webp\", \"1200\": \"variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1200.webp\", \"1400\": \"variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A3QKzbq8kW4EURHJ4HGT/APW61oHkY/CsN/O+0sJYQiF2HmH6HFefSinc6W7aGsDnNFRRNkMD6UUopAz/2Q==',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,15,'2026-12-13 03:44:30','2026-12-13 03:44:30',NULL),(16,'image','Model portrait','model-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample model photograph','r2','local','originals/library/9692192f-ef7e-49b9-9bee-9ef6d6ec717f.jpg','image/jpeg','jpg',258122,1400,1938,'{\"400\": \"variants/library/9692192f-ef7e-49b9-9bee-9ef6d6ec717f/400.webp\", \"800\": \"variants/library/9692192f-ef7e-49b9-9bee-9ef6d6ec717f/800.webp\", \"1200\": \"variants/library/9692192f-ef7e-49b9-9bee-9ef6d6ec717f/1200.webp\", \"1400\": \"variants/library/9692192f-ef7e-49b9-9bee-9ef6d6ec717f/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAIQAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A6Bxk1RaVvtYUDMWMH61dZz5qoqbv7xz930qhNH5dyRvYpnO0fyrOtUlBJoVKCk3zEzpRVhkzyO9FdamcbgxqTFGlOAd77hz2wB/Sqsjea8zsOe3tVAWuoD/lrn6SGhxdecVQtxjI3Yz6nHevOneR6MdDSFy/lrggcDtRWNM9wszRqZRydoBI47cUVSbsS0rm2vaqGo/8fVt9aKKUdymR6x/qI/rRRRVx2Je5/9k=',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,16,'2026-12-13 03:44:33','2026-12-13 03:44:33',NULL),(17,'image','Baby portrait','baby-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample baby photograph','r2','local','originals/library/a397ccab-750f-41db-8fed-2c434da61d74.jpg','image/jpeg','jpg',87906,1400,933,'{\"400\": \"variants/library/a397ccab-750f-41db-8fed-2c434da61d74/400.webp\", \"800\": \"variants/library/a397ccab-750f-41db-8fed-2c434da61d74/800.webp\", \"1200\": \"variants/library/a397ccab-750f-41db-8fed-2c434da61d74/1200.webp\", \"1400\": \"variants/library/a397ccab-750f-41db-8fed-2c434da61d74/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AuJetdtMUcKsbFAF61JbtFDdREZEkn3gTnOBmtI6RaLliME9cHGah/s20imSWMNlMgZPAzUWZomrDm+ckEkZP5UU8JGdzLx60U7E3P//Z',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,17,'2026-12-13 03:44:36','2026-12-13 03:44:36',NULL),(18,'image','Family portrait','family-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample family photograph','r2','local','originals/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920.jpg','image/jpeg','jpg',174867,1400,934,'{\"400\": \"variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/400.webp\", \"800\": \"variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/800.webp\", \"1200\": \"variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/1200.webp\", \"1400\": \"variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8Az4Qkc4hM4csBgpnGa6K31FbUvC6OVQ4Urjn175rDv7Z7VrZootzp1Ycjjvj86sLuaNLkv5b+ZtYA5B4qNUCSNWTxBaxNtlVlbg44PBorEvtMe/dJ4JYwSuGGccjP+GKKvUg//9k=',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,18,'2026-12-13 03:44:38','2026-12-13 03:44:38',NULL),(19,'image','Maternity portrait','maternity-portrait','Sample photograph for the portfolio archive. Replace it before launch.','Sample maternity photograph','r2','local','originals/library/42948ad8-823d-4ba1-b97c-6edf00b0c6f9.jpg','image/jpeg','jpg',108933,1400,933,'{\"400\": \"variants/library/42948ad8-823d-4ba1-b97c-6edf00b0c6f9/400.webp\", \"800\": \"variants/library/42948ad8-823d-4ba1-b97c-6edf00b0c6f9/800.webp\", \"1200\": \"variants/library/42948ad8-823d-4ba1-b97c-6edf00b0c6f9/1200.webp\", \"1400\": \"variants/library/42948ad8-823d-4ba1-b97c-6edf00b0c6f9/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A0gQRkHj1pnnxbiAxYjqKfsyhQrge1J5SgECMH37mgBFkSTgUUzy2OMKEA7UUwP/Z',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,19,'2026-12-13 03:44:41','2026-12-13 03:44:41',NULL),(20,'image','Birthday celebration','birthday-celebration','Sample photograph for the portfolio archive. Replace it before launch.','Sample birthday photograph','r2','local','originals/library/39bb08c1-7bf3-478f-85f3-0d761765381a.jpg','image/jpeg','jpg',65020,1400,842,'{\"400\": \"variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/400.webp\", \"800\": \"variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/800.webp\", \"1200\": \"variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/1200.webp\", \"1400\": \"variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgADgAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A5tIS67gwx/KkMWP4lpqPsYHAOOxq6upOAAEUD0Aod+g1bqVJIWjAJIOTjg0UtxL5z7toH0FFNEn/2Q==',NULL,NULL,NULL,NULL,'ready',0,1,1,0,0,20,'2026-12-13 03:44:43','2026-12-13 03:44:43',NULL),(21,'image','Food photograph','food-photograph','Sample photograph for the portfolio archive. Replace it before launch.','Sample food photograph','r2','local','originals/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2.jpg','image/jpeg','jpg',379817,1400,933,'{\"400\": \"variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/400.webp\", \"800\": \"variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/800.webp\", \"1200\": \"variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/1200.webp\", \"1400\": \"variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AeGeOUb3Lq3BDAAioo5VL7d2xj3yMGqsly7ghnTPYDj8f/rVJutdsjrMhEnO0/fU+lY2di35E0txJ5mPM2gdB60VSXepWXCs/+2M4+lFUriP/2Q==',NULL,NULL,NULL,NULL,'ready',1,1,1,1,0,21,'2026-12-13 03:44:45','2026-12-13 03:44:45',NULL),(22,'image','Restaurant interior','restaurant-interior','Sample photograph for the portfolio archive. Replace it before launch.','Sample restaurant photograph','r2','local','originals/library/281b4224-d34f-453a-840b-b4768ca03173.jpg','image/jpeg','jpg',210667,1400,933,'{\"400\": \"variants/library/281b4224-d34f-453a-840b-b4768ca03173/400.webp\", \"800\": \"variants/library/281b4224-d34f-453a-840b-b4768ca03173/800.webp\", \"1200\": \"variants/library/281b4224-d34f-453a-840b-b4768ca03173/1200.webp\", \"1400\": \"variants/library/281b4224-d34f-453a-840b-b4768ca03173/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AtkJPM0ksiqNufLyMsRnn64xVeK1hEQwFcLn5CvTr+lU4LPfeYt76Ryrb1RU3BPTJzgmjUbm7trjfctAZYR1wQR6cButJ7FLyI7+GK5ljCFEkdgmxDnJJAz04/HFFT39pc3PkXcd7HJMAuEwF568evNFOLSFJNn//2Q==',NULL,NULL,NULL,NULL,'ready',1,1,1,0,0,22,'2026-12-13 03:44:48','2026-12-13 03:44:48',NULL),(23,'image','Product still','product-still','Sample photograph for the portfolio archive. Replace it before launch.','Sample product photograph','r2','local','originals/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6.jpg','image/jpeg','jpg',47070,1400,1017,'{\"400\": \"variants/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6/400.webp\", \"800\": \"variants/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6/800.webp\", \"1200\": \"variants/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6/1200.webp\", \"1400\": \"variants/library/00af9670-0e97-4ed5-ab0b-8e63268e4cc6/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEQAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8A6Sq0t/bxXS2zP++YZC4qyTgZ6+1QmBS4lZFaTscdKAJASFy3WinfWigAooooAKKKKAP/2Q==',NULL,NULL,NULL,NULL,'ready',0,1,1,0,0,23,'2026-12-13 03:44:50','2026-12-13 03:44:50',NULL),(24,'image','Cinematic still','cinematic-still','Sample photograph for the portfolio archive. Replace it before launch.','Sample cinematic photograph','r2','local','originals/library/5afd60de-6f14-4fc4-902e-02999c8c331c.jpg','image/jpeg','jpg',177295,1400,933,'{\"400\": \"variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/400.webp\", \"800\": \"variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/800.webp\", \"1200\": \"variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1200.webp\", \"1400\": \"variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp\"}','data:image/jpeg;base64,/9j/4AAQSkZJRgABAQEAYABgAAD//gA7Q1JFQVRPUjogZ2QtanBlZyB2MS4wICh1c2luZyBJSkcgSlBFRyB2ODApLCBxdWFsaXR5ID0gNDAK/9sAQwAUDg8SDw0UEhASFxUUGB4yIR4cHB49LC4kMklATEtHQEZFUFpzYlBVbVZFRmSIZW13e4GCgU5gjZeMfZZzfoF8/9sAQwEVFxceGh47ISE7fFNGU3x8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8fHx8/8AAEQgAEAAYAwEiAAIRAQMRAf/EAB8AAAEFAQEBAQEBAAAAAAAAAAABAgMEBQYHCAkKC//EALUQAAIBAwMCBAMFBQQEAAABfQECAwAEEQUSITFBBhNRYQcicRQygZGhCCNCscEVUtHwJDNicoIJChYXGBkaJSYnKCkqNDU2Nzg5OkNERUZHSElKU1RVVldYWVpjZGVmZ2hpanN0dXZ3eHl6g4SFhoeIiYqSk5SVlpeYmZqio6Slpqeoqaqys7S1tre4ubrCw8TFxsfIycrS09TV1tfY2drh4uPk5ebn6Onq8fLz9PX29/j5+v/EAB8BAAMBAQEBAQEBAQEAAAAAAAABAgMEBQYHCAkKC//EALURAAIBAgQEAwQHBQQEAAECdwABAgMRBAUhMQYSQVEHYXETIjKBCBRCkaGxwQkjM1LwFWJy0QoWJDThJfEXGBkaJicoKSo1Njc4OTpDREVGR0hJSlNUVVZXWFlaY2RlZmdoaWpzdHV2d3h5eoKDhIWGh4iJipKTlJWWl5iZmqKjpKWmp6ipqrKztLW2t7i5usLDxMXGx8jJytLT1NXW19jZ2uLj5OXm5+jp6vLz9PX29/j5+v/aAAwDAQACEQMRAD8AvRW1pKuUkU+2eaeLW0XkyJjp96uXW6ZhkHGPeprDUHikCysRGxOafMxWOnSG0xkOn50VSjmtbmHKDIHBG7BH4UVN2Ox//9k=',NULL,NULL,NULL,NULL,'ready',1,1,1,0,1,24,'2026-12-13 03:44:52','2026-12-13 03:44:52',NULL),(25,'video','Wedding film','wedding-film','Sample film. Upload Ketan Grover’s own film before launch.','Sample film thumbnail','r2','r2','videos/sample-wedding-film.mp4','video/mp4','mp4',19468,NULL,NULL,NULL,NULL,'upload','videos/sample-wedding-film.mp4',NULL,'variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp','ready',1,1,1,0,0,1,'2026-12-13 03:44:53','2026-12-13 03:44:53',NULL),(26,'video','Pre-wedding film','pre-wedding-film','Sample film. Upload Ketan Grover’s own film before launch.','Sample film thumbnail','r2','r2','videos/sample-pre-wedding-film.mp4','video/mp4','mp4',19468,NULL,NULL,NULL,NULL,'upload','videos/sample-pre-wedding-film.mp4',NULL,'variants/library/116572f0-a8ef-46db-add8-651726076b9c/1400.webp','ready',0,1,1,0,0,2,'2026-12-13 03:44:53','2026-12-13 03:44:53',NULL),(27,'video','Birthday highlights','birthday-highlights','Sample film. Upload Ketan Grover’s own film before launch.','Sample film thumbnail','r2','r2','videos/sample-birthday-highlights.mp4','video/mp4','mp4',19468,NULL,NULL,NULL,NULL,'upload','videos/sample-birthday-highlights.mp4',NULL,'variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/1400.webp','ready',0,1,1,0,0,3,'2026-12-13 03:44:54','2026-12-13 03:44:54',NULL),(28,'video','Music film','music-film','Sample film. Upload Ketan Grover’s own film before launch.','Sample film thumbnail','r2','r2','videos/sample-music-film.mp4','video/mp4','mp4',19468,NULL,NULL,NULL,NULL,'upload','videos/sample-music-film.mp4',NULL,'variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp','ready',0,1,1,0,0,4,'2026-12-13 03:44:54','2026-12-13 03:44:54',NULL),(29,'video','Promotional film','promotional-film','Sample film. Upload Ketan Grover’s own film before launch.','Sample film thumbnail','r2','r2','videos/sample-promotional-film.mp4','video/mp4','mp4',19468,NULL,NULL,NULL,NULL,'upload','videos/sample-promotional-film.mp4',NULL,'variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp','ready',0,1,1,0,0,5,'2026-12-13 03:44:55','2026-12-13 03:44:55',NULL),(30,'video','Sample YouTube link','sample-youtube-link','Inactive example of a YouTube film. Publish it only after replacing the link with Ketan Grover’s own video.','Sample YouTube thumbnail','r2','r2',NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,'youtube','https://www.youtube.com/watch?v=aqz-KE-bpKQ','aqz-KE-bpKQ','variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp','ready',0,0,1,0,0,20,'2026-12-13 03:44:55','2026-12-13 03:44:55',NULL),(31,'video','Sample Vimeo link','sample-vimeo-link','Inactive example of a Vimeo film. Replace the link before publishing.','Sample Vimeo thumbnail','r2','r2',NULL,NULL,NULL,0,NULL,NULL,NULL,NULL,'vimeo','https://vimeo.com/76979871','76979871',NULL,'ready',0,0,1,0,0,21,'2026-12-13 03:44:55','2026-12-13 03:44:55',NULL);
/*!40000 ALTER TABLE `media` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_12_11_100000_add_profile_fields_to_users_table',1),(5,'2026_12_11_100001_create_studio_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pages`
--

DROP TABLE IF EXISTS `pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` json DEFAULT NULL,
  `meta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `og_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pages_key_unique` (`key`),
  UNIQUE KEY `pages_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pages`
--

LOCK TABLES `pages` WRITE;
/*!40000 ALTER TABLE `pages` DISABLE KEYS */;
INSERT INTO `pages` VALUES (1,'about','About','about','{\"vision\": \"Photography recognised for quiet, luxurious storytelling across weddings, portraits and commercial work.\", \"journey\": \"Ketan’s journey is yours to write. Add the real path, cities and turning points from the About page in the admin panel. No invented milestones are published here.\", \"mission\": \"To make photographs and films that still feel like the people in them, years after the flowers have gone.\", \"approach\": \"We plan the light, then leave room for what nobody planned. Direction is gentle. Editing is strict.\", \"biography\": \"Ketan Grover photographs weddings, families, fashion and commercial work with a cinematic, editorial eye. The work is unhurried: watch first, then frame what feels honest. This biography is starter copy and should be replaced with Ketan Grover’s own story.\", \"equipment\": \"\", \"philosophy\": \"Photography is not just about pictures. It is about preserving feelings. We stay close enough to notice a look across a room, and far enough to let the day unfold.\", \"banner_title\": \"Photography for days worth keeping.\", \"studio_story\": \"Ketan Grover Photography was built for celebrations and portraits that deserve more than a hurried album. Ketan works across Indian weddings, pre-wedding stories, beauty, fashion, families and brand pictures, with films cut to the rhythm of the day rather than a template.\"}','About Ketan Grover','Meet Ketan Grover, a photographer and visual storyteller working across weddings, portraits, fashion and film.',NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(2,'privacy','Privacy Policy','privacy','{\"body\": \"This is starter privacy copy for Ketan Grover Photography and should be reviewed before launch.\\n\\nEnquiries sent through the website are stored so our team can reply. They include your name, email, phone number, event details and message. We do not sell this information.\\n\\nPhotographs of clients are published only with permission. You may ask for an enquiry to be updated or removed by emailing us.\\n\\nThe site may use analytics if a measurement ID is added in settings. Replace this page with a policy prepared for Ketan Grover Photography.\"}','Privacy Policy',NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(3,'terms','Terms & Conditions','terms','{\"body\": \"These are starter terms for Ketan Grover Photography and are not a substitute for professional advice.\\n\\nBookings are confirmed only after Ketan Grover Photography accepts an enquiry and any retainer that is agreed in writing. Dates are held once that confirmation is sent.\\n\\nCopyright in the photographs and films remains with Ketan Grover Photography unless a written agreement says otherwise. Clients receive an agreed licence for personal use.\\n\\nReplace this page with the correct booking terms before taking paid work through the website.\"}','Terms & Conditions',NULL,NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53');
/*!40000 ALTER TABLE `pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `services`
--

DROP TABLE IF EXISTS `services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_label` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cta_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `services_slug_unique` (`slug`),
  KEY `services_category_id_foreign` (`category_id`),
  CONSTRAINT `services_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `services`
--

LOCK TABLES `services` WRITE;
/*!40000 ALTER TABLE `services` DISABLE KEYS */;
INSERT INTO `services` VALUES (1,1,'Wedding Photography & Films','weddings','A considered Wedding Photography & Films service, shaped around the people, the place and the pace of the day.','variants/library/6376a3f3-3afa-4b56-bd3c-cf26f0030471/1400.webp','Enquire','/contact',1,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL),(2,15,'Makeup & Beauty Photography','makeup-beauty','A considered Makeup & Beauty Photography service, shaped around the people, the place and the pace of the day.','variants/library/b26a8215-0037-4913-877c-97363b96c191/1400.webp','Enquire','/contact',2,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL),(3,22,'Fashion & Model Photography','fashion-model','A considered Fashion & Model Photography service, shaped around the people, the place and the pace of the day.','variants/library/1e9168d7-a02d-45c5-b114-de42e4df2697/1400.webp','Enquire','/contact',3,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL),(4,27,'Baby & Family Photography','baby-family','A considered Baby & Family Photography service, shaped around the people, the place and the pace of the day.','variants/library/9236f0ce-2e03-4dd2-a844-61ab50b6f920/1400.webp','Enquire','/contact',4,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL),(5,33,'Events & Celebrations','events','A considered Events & Celebrations service, shaped around the people, the place and the pace of the day.','variants/library/39bb08c1-7bf3-478f-85f3-0d761765381a/1400.webp','Enquire','/contact',5,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL),(6,40,'Commercial Photography','commercial','A considered Commercial Photography service, shaped around the people, the place and the pace of the day.','variants/library/604e3aa4-66bd-47c5-a2f8-e4e6991693a2/1400.webp','Enquire','/contact',6,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL),(7,49,'Videography & Cinematic Content','videography','A considered Videography & Cinematic Content service, shaped around the people, the place and the pace of the day.','variants/library/5afd60de-6f14-4fc4-902e-02999c8c331c/1400.webp','Enquire','/contact',7,1,'2026-12-13 03:43:53','2026-12-13 03:44:55',NULL);
/*!40000 ALTER TABLE `services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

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

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `settings` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`key`),
  KEY `settings_group_index` (`group`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES ('address','general','Address to be added','2026-12-13 03:43:53','2026-12-13 03:43:53'),('city','general','India','2026-12-13 03:43:53','2026-12-13 03:43:53'),('color_beige','general','#E8DFD2','2026-12-13 03:43:53','2026-12-13 03:43:53'),('color_gold','general','#C9A66B','2026-12-13 03:43:53','2026-12-13 03:43:53'),('color_ink','general','#101010','2026-12-13 03:43:53','2026-12-13 03:43:53'),('color_ink_soft','general','#1C1C1C','2026-12-13 03:43:53','2026-12-13 03:43:53'),('color_ivory','general','#F8F5EF','2026-12-13 03:43:53','2026-12-13 03:43:53'),('color_muted','general','#929292','2026-12-13 03:43:53','2026-12-13 03:43:53'),('copyright_name','general','Ketan Grover Photography','2026-12-13 03:43:53','2026-12-13 03:43:53'),('email','general','hello@ketangrover.example','2026-12-13 03:43:53','2026-12-13 03:43:53'),('favicon','general','brand/favicon.svg','2026-12-13 03:43:53','2026-12-13 03:43:53'),('footer_text','general','Wedding, portrait, fashion and brand photography and films by Ketan Grover. We make quiet, cinematic pictures that still feel like the day itself.','2026-12-13 03:43:53','2026-12-13 03:43:53'),('ga_measurement_id','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('gsc_verification','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('hours','general','By appointment','2026-12-13 03:43:53','2026-12-13 03:43:53'),('instagram_token','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('logo_dark','general','brand/ketan-grover-logo.png','2026-12-13 03:43:53','2026-12-13 03:43:53'),('logo_light','general','brand/ketan-grover-logo.png','2026-12-13 03:43:53','2026-12-13 03:43:53'),('maps_embed_url','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('notify_email','general','hello@ketangrover.example','2026-12-13 03:43:53','2026-12-13 03:43:53'),('notify_enquiries','general','0','2026-12-13 03:43:53','2026-12-13 03:43:53'),('owner_name','general','Ketan Grover','2026-12-13 03:43:53','2026-12-13 03:43:53'),('owner_role','general','Photographer & Visual Storyteller','2026-12-13 03:43:53','2026-12-13 03:43:53'),('phone','general','+91 00000 00000','2026-12-13 03:43:53','2026-12-13 03:43:53'),('seo_description','general','Ketan Grover Photography creates cinematic wedding, portrait, fashion and commercial photographs and films across India.','2026-12-13 03:43:53','2026-12-13 03:43:53'),('seo_image','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('seo_title','general','Ketan Grover Photography','2026-12-13 03:43:53','2026-12-13 03:43:53'),('site_name','general','Ketan Grover Photography','2026-12-13 03:43:53','2026-12-13 03:43:53'),('stat_1_label','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('stat_1_value','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('stat_2_label','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('stat_2_value','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('stat_3_label','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('stat_3_value','general','','2026-12-13 03:43:53','2026-12-13 03:43:53'),('tagline','general','Every Picture Tells a Story. Let Us Capture Yours.','2026-12-13 03:43:53','2026-12-13 03:43:53'),('whatsapp','general','+91 00000 00000','2026-12-13 03:43:53','2026-12-13 03:43:53');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `social_links`
--

DROP TABLE IF EXISTS `social_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `social_links` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `platform` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `social_links`
--

LOCK TABLES `social_links` WRITE;
/*!40000 ALTER TABLE `social_links` DISABLE KEYS */;
INSERT INTO `social_links` VALUES (1,'instagram','Instagram','https://instagram.com/',1,1,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(2,'facebook','Facebook','https://facebook.com/',1,2,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(3,'youtube','YouTube','https://youtube.com/',1,3,'2026-12-13 03:43:53','2026-12-13 03:43:53'),(4,'whatsapp','WhatsApp','https://wa.me/910000000000',1,4,'2026-12-13 03:43:53','2026-12-13 03:43:53');
/*!40000 ALTER TABLE `social_links` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `team_members`
--

DROP TABLE IF EXISTS `team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `photo_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_members`
--

LOCK TABLES `team_members` WRITE;
/*!40000 ALTER TABLE `team_members` DISABLE KEYS */;
/*!40000 ALTER TABLE `team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `review` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `event_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` tinyint unsigned DEFAULT NULL,
  `is_sample` tinyint(1) NOT NULL DEFAULT '0',
  `is_approved` tinyint(1) NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` int unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'Aanya & Rohan',NULL,'They noticed the parts of the day we would have missed. The photographs feel like the room, not a performance.','Wedding',5,1,1,1,1,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(2,'Meher Kapoor',NULL,'Quiet direction, beautiful light, and pictures I still want to look at.','Bridal portrait',5,1,1,1,2,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(3,'The Malhotra family',NULL,'Nobody was asked to freeze. The pictures still feel like us.','Family portrait',5,1,1,1,3,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL),(4,'Leela Studio',NULL,'The food and the room were photographed with the same care as a portrait.','Commercial',5,1,1,1,4,'2026-12-13 03:43:53','2026-12-13 03:43:53',NULL);
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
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
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'editor',
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Ketan Grover','admin@ketangrover.test','2026-12-13 03:43:52','$2y$12$2Q14ER1yKwefQ4iWKJP0Ku2c0X.PJbeIDWGAMMPvdIqpJGwyBu6ue',NULL,'2026-12-13 03:43:52','2026-12-13 03:43:52','admin',NULL,NULL),(2,'Content Editor','editor@ketangrover.test','2026-12-13 03:43:52','$2y$12$4cexQueSYxkP7ANIad9Uf.ZAEgtg4bClBmYMzC7IxH7h9eWbs3zn.',NULL,'2026-12-13 03:43:53','2026-12-13 03:43:53','editor',NULL,NULL);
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

-- Dump completed on 2026-12-13 14:47:03
