-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: voltcart
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_name_unique` (`name`),
  UNIQUE KEY `brands_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Apple','apple','2026-12-13 11:41:36','2026-12-13 11:41:36'),(2,'ASUS','asus','2026-12-13 11:41:36','2026-12-13 11:41:36'),(3,'Lenovo','lenovo','2026-12-13 11:41:36','2026-12-13 11:41:36'),(4,'Acer','acer','2026-12-13 11:41:36','2026-12-13 11:41:36'),(5,'Dell','dell','2026-12-13 11:41:36','2026-12-13 11:41:36'),(6,'HP','hp','2026-12-13 11:41:36','2026-12-13 11:41:36'),(7,'Samsung','samsung','2026-12-13 11:41:36','2026-12-13 11:41:36'),(8,'Xiaomi','xiaomi','2026-12-13 11:41:36','2026-12-13 11:41:36'),(9,'OPPO','oppo','2026-12-13 11:41:36','2026-12-13 11:41:36'),(10,'realme','realme','2026-12-13 11:41:36','2026-12-13 11:41:36'),(11,'Logitech','logitech','2026-12-13 11:41:36','2026-12-13 11:41:36'),(12,'Keychron','keychron','2026-12-13 11:41:36','2026-12-13 11:41:36'),(13,'Sony','sony','2026-12-13 11:41:36','2026-12-13 11:41:36'),(14,'Western Digital','western-digital','2026-12-13 11:41:36','2026-12-13 11:41:36'),(15,'Anker','anker','2026-12-13 11:41:36','2026-12-13 11:41:36'),(16,'UGREEN','ugreen','2026-12-13 11:41:36','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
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
-- Table structure for table `cart_items`
--

DROP TABLE IF EXISTS `cart_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cart_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `cart_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cart_items_cart_id_product_id_unique` (`cart_id`,`product_id`),
  KEY `cart_items_product_id_foreign` (`product_id`),
  CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `cart_items_quantity_positive` CHECK ((`quantity` >= 1))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart_items`
--

LOCK TABLES `cart_items` WRITE;
/*!40000 ALTER TABLE `cart_items` DISABLE KEYS */;
/*!40000 ALTER TABLE `cart_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `carts`
--

DROP TABLE IF EXISTS `carts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `carts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `session_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `coupon_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `carts_user_id_unique` (`user_id`),
  UNIQUE KEY `carts_session_id_unique` (`session_id`),
  KEY `carts_coupon_id_foreign` (`coupon_id`),
  CONSTRAINT `carts_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE SET NULL,
  CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `carts_one_owner` CHECK (((`user_id` is null) <> (`session_id` is null)))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `carts`
--

LOCK TABLES `carts` WRITE;
/*!40000 ALTER TABLE `carts` DISABLE KEYS */;
/*!40000 ALTER TABLE `carts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Điện thoại','smartphones','Các dòng smartphone chính hãng từ Apple, Samsung, Xiaomi, OPPO, realme.',1,1,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(2,'Laptop','laptops','Laptop văn phòng, học tập, lập trình và gaming chính hãng.',2,1,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(3,'Phụ kiện','accessories','Tai nghe, chuột, bàn phím cơ, sạc nhanh, hub chuyển đổi và ổ cứng di động.',3,1,'2026-12-13 11:41:36','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `conversations`
--

DROP TABLE IF EXISTS `conversations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `conversations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `last_message_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `conversations_user_id_unique` (`user_id`),
  KEY `conversations_last_message_at_index` (`last_message_at`),
  CONSTRAINT `conversations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `conversations`
--

LOCK TABLES `conversations` WRITE;
/*!40000 ALTER TABLE `conversations` DISABLE KEYS */;
INSERT INTO `conversations` VALUES (1,4,'2026-12-12 09:29:00','2026-12-13 11:41:36','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `conversations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `coupons`
--

DROP TABLE IF EXISTS `coupons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `coupons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount_amount` bigint unsigned NOT NULL,
  `min_order_amount` bigint unsigned NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `coupons_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `coupons`
--

LOCK TABLES `coupons` WRITE;
/*!40000 ALTER TABLE `coupons` DISABLE KEYS */;
INSERT INTO `coupons` VALUES (1,'VOLT200K',200000,3000000,1,'2026-12-13 11:41:36','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `coupons` ENABLE KEYS */;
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
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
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
  `attempts` tinyint unsigned NOT NULL,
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
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `conversation_id` bigint unsigned NOT NULL,
  `sender_id` bigint unsigned NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `messages_sender_id_foreign` (`sender_id`),
  KEY `messages_conversation_id_id_index` (`conversation_id`,`id`),
  CONSTRAINT `messages_conversation_id_foreign` FOREIGN KEY (`conversation_id`) REFERENCES `conversations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

LOCK TABLES `messages` WRITE;
/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES (1,1,4,'Chào shop, iPhone 15 128GB còn màu đen không ạ?',1,'2026-12-12 02:15:00','2026-12-13 11:41:36'),(2,1,1,'Chào anh, màu đen hiện còn hàng. Anh đặt trước 17h hôm nay thì mai giao ạ.',1,'2026-12-12 02:22:00','2026-12-13 11:41:36'),(3,1,4,'Mã VOLT200K dùng được cho máy này không shop?',0,'2026-12-12 02:29:00','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_16_000001_create_brands_table',1),(5,'2026_11_16_000001_create_categories_table',1),(6,'2026_11_16_000002_create_products_table',1),(7,'2026_11_16_000003_create_product_images_table',1),(8,'2026_11_16_000004_create_product_specifications_table',1),(9,'2026_11_19_000001_create_coupons_table',1),(10,'2026_11_19_000002_create_orders_table',1),(11,'2026_11_19_000003_create_order_items_table',1),(12,'2026_11_19_000004_create_carts_table',1),(13,'2026_11_19_000005_create_cart_items_table',1),(14,'2026_12_12_223858_create_chat_tables',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `product_id` bigint unsigned NOT NULL,
  `product_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` bigint unsigned NOT NULL,
  `quantity` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `order_items_order_id_product_id_unique` (`order_id`,`product_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `order_items_quantity_positive` CHECK ((`quantity` >= 1))
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,3,'MacBook Air M3 13 inch 16GB 512GB',30890000,1),(2,1,42,'Hub chuyển đổi USB-C UGREEN 7 trong 1',590000,1),(3,2,26,'iPhone 16 128GB',21990000,1),(4,3,13,'Lenovo IdeaPad Slim 5 Ryzen 5 16GB 512GB',14790000,1),(5,3,34,'Chuột không dây Logitech MX Master 3S',2290000,1),(6,4,31,'Xiaomi Redmi Note 14 Pro 256GB',7490000,1),(7,5,27,'Samsung Galaxy S25 Ultra 256GB',31990000,1),(8,5,41,'Củ sạc nhanh UGREEN Nexode 65W GaN 3 cổng',620000,1),(9,6,35,'Bàn phím cơ Keychron K2 Pro Bluetooth',2190000,1),(10,6,43,'Cáp sạc nhanh UGREEN USB-C to USB-C 100W 2m',160000,2),(11,7,7,'ASUS Vivobook 15 OLED i5-13500H 16GB 512GB',18490000,1),(12,8,21,'Dell Inspiron 15 3530 i5-1334U 16GB 512GB',16190000,1),(13,8,38,'Ổ cứng di động Samsung T7 Shield 1TB',2690000,1),(14,9,36,'Tai nghe Apple AirPods 4 Chống Ồn Chủ Động',4490000,1),(15,10,11,'Lenovo LOQ 15IAX9 i5-12450HX RTX 4050',22490000,1),(16,11,37,'Tai nghe chụp tai Sony WH-1000XM5',7490000,1),(17,11,40,'Sạc dự phòng Anker PowerCore 20000mAh 30W',1090000,1),(18,12,29,'Samsung Galaxy A55 5G 128GB',8990000,1),(19,13,39,'SSD NVMe WD Black SN770 1TB PCIe Gen4',1990000,1),(20,14,24,'iPhone 16 Pro Max 256GB',32990000,1),(21,15,23,'HP Pavilion 15 i5-1335U 16GB 512GB',16690000,1);
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `coupon_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `shipping_address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_method` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `discount` bigint unsigned NOT NULL DEFAULT '0',
  `shipping_fee` bigint unsigned NOT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_code_unique` (`code`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_coupon_id_foreign` (`coupon_id`),
  KEY `orders_created_at_index` (`created_at`),
  KEY `orders_status_index` (`status`),
  CONSTRAINT `orders_coupon_id_foreign` FOREIGN KEY (`coupon_id`) REFERENCES `coupons` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `orders_discount_needs_coupon` CHECK (((`coupon_id` is not null) or (`discount` = 0))),
  CONSTRAINT `orders_payment_allowed` CHECK ((`payment_method` in (_utf8mb4'cod',_utf8mb4'bank_transfer'))),
  CONSTRAINT `orders_status_allowed` CHECK ((`status` in (_utf8mb4'pending',_utf8mb4'confirmed',_utf8mb4'shipping',_utf8mb4'completed',_utf8mb4'cancelled')))
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'VC-20261115-0001',2,1,'Huỳnh Nhật Hòa','hoa.member@example.com','0900000001','10 Đường Mẫu, Quận 8, TP.HCM','bank_transfer',200000,30000,'completed','2026-11-15 02:15:00','2026-11-15 02:15:00'),(2,'VC-20261118-0001',NULL,1,'Trần Quốc Bảo','bao.tran@example.com','0909123456','125 Lê Lợi, Quận 1, TP.HCM','cod',200000,30000,'completed','2026-11-18 03:15:00','2026-11-18 03:15:00'),(3,'VC-20261121-0001',3,1,'Nguyễn Công Thành','thanh.member@example.com','0900000002','48 Nguyễn Huệ, Quận 1, TP.HCM','bank_transfer',200000,30000,'completed','2026-11-21 04:15:00','2026-11-21 04:15:00'),(4,'VC-20261123-0001',4,NULL,'Lê Hoàng Nam','nam.le@example.com','0900000003','310 Cách Mạng Tháng 8, Quận 3, TP.HCM','cod',0,30000,'cancelled','2026-11-23 05:15:00','2026-11-23 05:15:00'),(5,'VC-20261125-0001',5,1,'Phạm Gia Huy','huy.pham@example.com','0900000004','89 Phan Văn Trị, Gò Vấp, TP.HCM','bank_transfer',200000,30000,'completed','2026-11-25 06:15:00','2026-11-25 06:15:00'),(6,'VC-20261128-0001',2,NULL,'Huỳnh Nhật Hòa','hoa.member@example.com','0900000001','10 Đường Mẫu, Quận 8, TP.HCM','cod',0,30000,'completed','2026-11-28 07:15:00','2026-11-28 07:15:00'),(7,'VC-20261130-0001',NULL,1,'Nguyễn Thị Mai','mai.nguyen@example.com','0912345678','72 Nguyễn Thị Minh Khai, Quận 3, TP.HCM','cod',200000,30000,'completed','2026-11-30 08:15:00','2026-11-30 08:15:00'),(8,'VC-20261203-0001',4,1,'Lê Hoàng Nam','nam.le@example.com','0900000003','310 Cách Mạng Tháng 8, Quận 3, TP.HCM','bank_transfer',200000,30000,'completed','2026-12-03 09:15:00','2026-12-03 09:15:00'),(9,'VC-20261205-0001',3,1,'Nguyễn Công Thành','thanh.member@example.com','0900000002','48 Nguyễn Huệ, Quận 1, TP.HCM','cod',200000,30000,'completed','2026-12-05 02:15:00','2026-12-05 02:15:00'),(10,'VC-20261207-0001',5,1,'Phạm Gia Huy','huy.pham@example.com','0900000004','89 Phan Văn Trị, Gò Vấp, TP.HCM','bank_transfer',200000,30000,'shipping','2026-12-07 03:15:00','2026-12-07 03:15:00'),(11,'VC-20261209-0001',2,1,'Huỳnh Nhật Hòa','hoa.member@example.com','0900000001','10 Đường Mẫu, Quận 8, TP.HCM','bank_transfer',200000,30000,'shipping','2026-12-09 04:15:00','2026-12-09 04:15:00'),(12,'VC-20261210-0001',4,1,'Lê Hoàng Nam','nam.le@example.com','0900000003','310 Cách Mạng Tháng 8, Quận 3, TP.HCM','cod',200000,30000,'confirmed','2026-12-10 05:15:00','2026-12-10 05:15:00'),(13,'VC-20261211-0001',NULL,NULL,'Võ Minh Trí','tri.vo@example.com','0987654321','15 Võ Văn Ngân, Thủ Đức, TP.HCM','cod',0,30000,'cancelled','2026-12-11 06:15:00','2026-12-11 06:15:00'),(14,'VC-20261212-0001',2,1,'Huỳnh Nhật Hòa','hoa.member@example.com','0900000001','10 Đường Mẫu, Quận 8, TP.HCM','cod',200000,30000,'pending','2026-12-12 07:15:00','2026-12-12 07:15:00'),(15,'VC-20261212-0002',3,1,'Nguyễn Công Thành','thanh.member@example.com','0900000002','48 Nguyễn Huệ, Quận 1, TP.HCM','bank_transfer',200000,30000,'confirmed','2026-12-12 08:15:00','2026-12-12 08:15:00');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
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
-- Table structure for table `product_images`
--

DROP TABLE IF EXISTS `product_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alt_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_images_product_id_foreign` (`product_id`),
  CONSTRAINT `product_images_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
INSERT INTO `product_images` VALUES (1,1,'products/macbook-air-m3-13-8gb-256gb.jpg','MacBook Air M3 13 inch 8GB 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(2,2,'products/macbook-air-m3-13-16gb-256gb.jpg','MacBook Air M3 13 inch 16GB 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(3,3,'products/macbook-air-m3-13-16gb-512gb.jpg','MacBook Air M3 13 inch 16GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(4,4,'products/macbook-pro-14-m4-16gb-512gb.jpg','MacBook Pro 14 M4 16GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(5,5,'products/macbook-pro-14-m4-24gb-1tb.jpg','MacBook Pro 14 M4 24GB 1TB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(6,6,'products/asus-vivobook-15-oled-8gb-512gb.jpg','ASUS Vivobook 15 OLED i5-13500H 8GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(7,7,'products/asus-vivobook-15-oled-16gb-512gb.jpg','ASUS Vivobook 15 OLED i5-13500H 16GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(8,8,'products/asus-rog-strix-g16-i7-rtx4060.jpg','ASUS ROG Strix G16 i7-13650HX RTX 4060',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(9,9,'products/asus-rog-strix-g16-i9-rtx4070.jpg','ASUS ROG Strix G16 i9-14900HX RTX 4070',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(10,10,'products/lenovo-loq-15-i5-rtx3050.jpg','Lenovo LOQ 15IAX9 i5-12450HX RTX 3050',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(11,11,'products/lenovo-loq-15-i5-rtx4050.jpg','Lenovo LOQ 15IAX9 i5-12450HX RTX 4050',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(12,12,'products/lenovo-loq-15-i7-rtx4060.jpg','Lenovo LOQ 15IRX9 i7-13650HX RTX 4060',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(13,13,'products/lenovo-ideapad-slim-5-r5-512gb.jpg','Lenovo IdeaPad Slim 5 Ryzen 5 16GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(14,14,'products/lenovo-ideapad-slim-5-r7-1tb.jpg','Lenovo IdeaPad Slim 5 Ryzen 7 16GB 1TB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(15,15,'products/lenovo-legion-slim-5-16-r7-rtx4060.jpg','Lenovo Legion Slim 5 16ARP9 Ryzen 7 RTX 4060',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(16,16,'products/lenovo-legion-5-16irx9-i7-rtx4060.jpg','Lenovo Legion 5 16IRX9 i7-14650HX RTX 4060',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(17,17,'products/lenovo-legion-pro-5-16irx9-i9-rtx4070.jpg','Lenovo Legion Pro 5 16IRX9 i9-14900HX RTX 4070',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(18,18,'products/acer-nitro-v-15-rtx3050.jpg','Acer Nitro V 15 i5-13420H RTX 3050',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(19,19,'products/acer-nitro-v-15-rtx4050.jpg','Acer Nitro V 15 i5-13420H RTX 4050',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(20,20,'products/dell-inspiron-15-3530-8gb-512gb.jpg','Dell Inspiron 15 3530 i5-1334U 8GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(21,21,'products/dell-inspiron-15-3530-16gb-512gb.jpg','Dell Inspiron 15 3530 i5-1334U 16GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(22,22,'products/hp-pavilion-15-8gb-512gb.jpg','HP Pavilion 15 i5-1335U 8GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(23,23,'products/hp-pavilion-15-16gb-512gb.jpg','HP Pavilion 15 i5-1335U 16GB 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(24,24,'products/iphone-16-pro-max-256gb.jpg','iPhone 16 Pro Max 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(25,25,'products/iphone-16-pro-max-512gb.jpg','iPhone 16 Pro Max 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(26,26,'products/iphone-16-128gb.jpg','iPhone 16 128GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(27,27,'products/samsung-galaxy-s25-ultra-256gb.jpg','Samsung Galaxy S25 Ultra 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(28,28,'products/samsung-galaxy-s25-ultra-512gb.jpg','Samsung Galaxy S25 Ultra 512GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(29,29,'products/samsung-galaxy-a55-5g-128gb.jpg','Samsung Galaxy A55 5G 128GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(30,30,'products/xiaomi-15-256gb.jpg','Xiaomi 15 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(31,31,'products/xiaomi-redmi-note-14-pro-256gb.jpg','Xiaomi Redmi Note 14 Pro 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(32,32,'products/oppo-reno13-f-5g-256gb.jpg','OPPO Reno13 F 5G 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(33,33,'products/realme-13-plus-5g-256gb.jpg','realme 13+ 5G 256GB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(34,34,'products/logitech-mx-master-3s.jpg','Chuột không dây Logitech MX Master 3S',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(35,35,'products/keychron-k2-pro.jpg','Bàn phím cơ Keychron K2 Pro Bluetooth',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(36,36,'products/apple-airpods-4-anc.jpg','Tai nghe Apple AirPods 4 Chống Ồn Chủ Động',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(37,37,'products/sony-wh-1000xm5.jpg','Tai nghe chụp tai Sony WH-1000XM5',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(38,38,'products/samsung-t7-shield-1tb.jpg','Ổ cứng di động Samsung T7 Shield 1TB',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(39,39,'products/wd-black-sn770-1tb.jpg','SSD NVMe WD Black SN770 1TB PCIe Gen4',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(40,40,'products/anker-powercore-20000mah-30w.jpg','Sạc dự phòng Anker PowerCore 20000mAh 30W',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(41,41,'products/ugreen-nexode-65w-gan.jpg','Củ sạc nhanh UGREEN Nexode 65W GaN 3 cổng',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(42,42,'products/ugreen-usb-c-hub-7-in-1.jpg','Hub chuyển đổi USB-C UGREEN 7 trong 1',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36'),(43,43,'products/ugreen-usb-c-100w-2m.jpg','Cáp sạc nhanh UGREEN USB-C to USB-C 100W 2m',1,0,'2026-12-13 11:41:36','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_specifications`
--

DROP TABLE IF EXISTS `product_specifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_specifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `label` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` smallint unsigned NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_specifications_product_id_label_unique` (`product_id`,`label`),
  CONSTRAINT `product_specifications_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=231 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_specifications`
--

LOCK TABLES `product_specifications` WRITE;
/*!40000 ALTER TABLE `product_specifications` DISABLE KEYS */;
INSERT INTO `product_specifications` VALUES (1,1,'Hãng sản xuất','Apple',1),(2,1,'Danh mục','Laptop',2),(3,1,'RAM','8GB',3),(4,1,'Bộ nhớ / Ổ cứng','256GB',4),(5,1,'Màn hình','13.6 inch Liquid Retina',5),(6,1,'Bảo hành','12 tháng chính hãng',6),(7,2,'Hãng sản xuất','Apple',1),(8,2,'Danh mục','Laptop',2),(9,2,'RAM','16GB',3),(10,2,'Bộ nhớ / Ổ cứng','256GB',4),(11,2,'Màn hình','13.6 inch Liquid Retina',5),(12,2,'Bảo hành','12 tháng chính hãng',6),(13,3,'Hãng sản xuất','Apple',1),(14,3,'Danh mục','Laptop',2),(15,3,'RAM','16GB',3),(16,3,'Bộ nhớ / Ổ cứng','512GB',4),(17,3,'Màn hình','13.6 inch Liquid Retina',5),(18,3,'Bảo hành','12 tháng chính hãng',6),(19,4,'Hãng sản xuất','Apple',1),(20,4,'Danh mục','Laptop',2),(21,4,'RAM','16GB',3),(22,4,'Bộ nhớ / Ổ cứng','512GB',4),(23,4,'Màn hình','14.2 inch Mini-LED 120Hz',5),(24,4,'Bảo hành','12 tháng chính hãng',6),(25,5,'Hãng sản xuất','Apple',1),(26,5,'Danh mục','Laptop',2),(27,5,'RAM','24GB',3),(28,5,'Bộ nhớ / Ổ cứng','1TB',4),(29,5,'Màn hình','14.2 inch Mini-LED 120Hz',5),(30,5,'Bảo hành','12 tháng chính hãng',6),(31,6,'Hãng sản xuất','ASUS',1),(32,6,'Danh mục','Laptop',2),(33,6,'RAM','8GB',3),(34,6,'Bộ nhớ / Ổ cứng','512GB',4),(35,6,'Màn hình','15.6 inch OLED FHD',5),(36,6,'Bảo hành','12 tháng chính hãng',6),(37,7,'Hãng sản xuất','ASUS',1),(38,7,'Danh mục','Laptop',2),(39,7,'RAM','16GB',3),(40,7,'Bộ nhớ / Ổ cứng','512GB',4),(41,7,'Màn hình','15.6 inch OLED FHD',5),(42,7,'Bảo hành','12 tháng chính hãng',6),(43,8,'Hãng sản xuất','ASUS',1),(44,8,'Danh mục','Laptop',2),(45,8,'RAM','16GB',3),(46,8,'Bộ nhớ / Ổ cứng','512GB',4),(47,8,'Màn hình','16 inch IPS 165Hz',5),(48,8,'Bảo hành','12 tháng chính hãng',6),(49,9,'Hãng sản xuất','ASUS',1),(50,9,'Danh mục','Laptop',2),(51,9,'RAM','32GB',3),(52,9,'Bộ nhớ / Ổ cứng','1TB',4),(53,9,'Màn hình','16 inch IPS 240Hz',5),(54,9,'Bảo hành','12 tháng chính hãng',6),(55,10,'Hãng sản xuất','Lenovo',1),(56,10,'Danh mục','Laptop',2),(57,10,'RAM','16GB',3),(58,10,'Bộ nhớ / Ổ cứng','512GB',4),(59,10,'Màn hình','15.6 inch IPS 144Hz',5),(60,10,'Bảo hành','12 tháng chính hãng',6),(61,11,'Hãng sản xuất','Lenovo',1),(62,11,'Danh mục','Laptop',2),(63,11,'RAM','16GB',3),(64,11,'Bộ nhớ / Ổ cứng','512GB',4),(65,11,'Màn hình','15.6 inch IPS 144Hz',5),(66,11,'Bảo hành','12 tháng chính hãng',6),(67,12,'Hãng sản xuất','Lenovo',1),(68,12,'Danh mục','Laptop',2),(69,12,'RAM','16GB',3),(70,12,'Bộ nhớ / Ổ cứng','512GB',4),(71,12,'Màn hình','15.6 inch IPS 144Hz',5),(72,12,'Bảo hành','12 tháng chính hãng',6),(73,13,'Hãng sản xuất','Lenovo',1),(74,13,'Danh mục','Laptop',2),(75,13,'RAM','16GB',3),(76,13,'Bộ nhớ / Ổ cứng','512GB',4),(77,13,'Màn hình','14 inch IPS FHD+',5),(78,13,'Bảo hành','12 tháng chính hãng',6),(79,14,'Hãng sản xuất','Lenovo',1),(80,14,'Danh mục','Laptop',2),(81,14,'RAM','16GB',3),(82,14,'Bộ nhớ / Ổ cứng','1TB',4),(83,14,'Màn hình','14 inch OLED FHD+',5),(84,14,'Bảo hành','12 tháng chính hãng',6),(85,15,'Hãng sản xuất','Lenovo',1),(86,15,'Danh mục','Laptop',2),(87,15,'RAM','16GB',3),(88,15,'Bộ nhớ / Ổ cứng','512GB',4),(89,15,'Màn hình','16 inch IPS 165Hz',5),(90,15,'Bảo hành','12 tháng chính hãng',6),(91,16,'Hãng sản xuất','Lenovo',1),(92,16,'Danh mục','Laptop',2),(93,16,'RAM','16GB',3),(94,16,'Bộ nhớ / Ổ cứng','1TB',4),(95,16,'Màn hình','16 inch WQXGA 165Hz',5),(96,16,'Bảo hành','12 tháng chính hãng',6),(97,17,'Hãng sản xuất','Lenovo',1),(98,17,'Danh mục','Laptop',2),(99,17,'RAM','32GB',3),(100,17,'Bộ nhớ / Ổ cứng','1TB',4),(101,17,'Màn hình','16 inch WQXGA 240Hz',5),(102,17,'Bảo hành','12 tháng chính hãng',6),(103,18,'Hãng sản xuất','Acer',1),(104,18,'Danh mục','Laptop',2),(105,18,'RAM','16GB',3),(106,18,'Bộ nhớ / Ổ cứng','512GB',4),(107,18,'Màn hình','15.6 inch IPS 144Hz',5),(108,18,'Bảo hành','12 tháng chính hãng',6),(109,19,'Hãng sản xuất','Acer',1),(110,19,'Danh mục','Laptop',2),(111,19,'RAM','16GB',3),(112,19,'Bộ nhớ / Ổ cứng','512GB',4),(113,19,'Màn hình','15.6 inch IPS 144Hz',5),(114,19,'Bảo hành','12 tháng chính hãng',6),(115,20,'Hãng sản xuất','Dell',1),(116,20,'Danh mục','Laptop',2),(117,20,'RAM','8GB',3),(118,20,'Bộ nhớ / Ổ cứng','512GB',4),(119,20,'Màn hình','15.6 inch WVA 120Hz',5),(120,20,'Bảo hành','12 tháng chính hãng',6),(121,21,'Hãng sản xuất','Dell',1),(122,21,'Danh mục','Laptop',2),(123,21,'RAM','16GB',3),(124,21,'Bộ nhớ / Ổ cứng','512GB',4),(125,21,'Màn hình','15.6 inch WVA 120Hz',5),(126,21,'Bảo hành','12 tháng chính hãng',6),(127,22,'Hãng sản xuất','HP',1),(128,22,'Danh mục','Laptop',2),(129,22,'RAM','8GB',3),(130,22,'Bộ nhớ / Ổ cứng','512GB',4),(131,22,'Màn hình','15.6 inch IPS FHD',5),(132,22,'Bảo hành','12 tháng chính hãng',6),(133,23,'Hãng sản xuất','HP',1),(134,23,'Danh mục','Laptop',2),(135,23,'RAM','16GB',3),(136,23,'Bộ nhớ / Ổ cứng','512GB',4),(137,23,'Màn hình','15.6 inch IPS FHD',5),(138,23,'Bảo hành','12 tháng chính hãng',6),(139,24,'Hãng sản xuất','Apple',1),(140,24,'Danh mục','Điện thoại',2),(141,24,'RAM','8GB',3),(142,24,'Bộ nhớ / Ổ cứng','256GB',4),(143,24,'Màn hình','6.9 inch OLED 120Hz',5),(144,24,'Bảo hành','12 tháng chính hãng',6),(145,25,'Hãng sản xuất','Apple',1),(146,25,'Danh mục','Điện thoại',2),(147,25,'RAM','8GB',3),(148,25,'Bộ nhớ / Ổ cứng','512GB',4),(149,25,'Màn hình','6.9 inch OLED 120Hz',5),(150,25,'Bảo hành','12 tháng chính hãng',6),(151,26,'Hãng sản xuất','Apple',1),(152,26,'Danh mục','Điện thoại',2),(153,26,'RAM','8GB',3),(154,26,'Bộ nhớ / Ổ cứng','128GB',4),(155,26,'Màn hình','6.1 inch OLED 60Hz',5),(156,26,'Bảo hành','12 tháng chính hãng',6),(157,27,'Hãng sản xuất','Samsung',1),(158,27,'Danh mục','Điện thoại',2),(159,27,'RAM','12GB',3),(160,27,'Bộ nhớ / Ổ cứng','256GB',4),(161,27,'Màn hình','6.9 inch AMOLED 120Hz',5),(162,27,'Bảo hành','12 tháng chính hãng',6),(163,28,'Hãng sản xuất','Samsung',1),(164,28,'Danh mục','Điện thoại',2),(165,28,'RAM','12GB',3),(166,28,'Bộ nhớ / Ổ cứng','512GB',4),(167,28,'Màn hình','6.9 inch AMOLED 120Hz',5),(168,28,'Bảo hành','12 tháng chính hãng',6),(169,29,'Hãng sản xuất','Samsung',1),(170,29,'Danh mục','Điện thoại',2),(171,29,'RAM','8GB',3),(172,29,'Bộ nhớ / Ổ cứng','128GB',4),(173,29,'Màn hình','6.6 inch AMOLED 120Hz',5),(174,29,'Bảo hành','12 tháng chính hãng',6),(175,30,'Hãng sản xuất','Xiaomi',1),(176,30,'Danh mục','Điện thoại',2),(177,30,'RAM','12GB',3),(178,30,'Bộ nhớ / Ổ cứng','256GB',4),(179,30,'Màn hình','6.36 inch AMOLED 120Hz',5),(180,30,'Bảo hành','12 tháng chính hãng',6),(181,31,'Hãng sản xuất','Xiaomi',1),(182,31,'Danh mục','Điện thoại',2),(183,31,'RAM','8GB',3),(184,31,'Bộ nhớ / Ổ cứng','256GB',4),(185,31,'Màn hình','6.67 inch AMOLED 120Hz',5),(186,31,'Bảo hành','12 tháng chính hãng',6),(187,32,'Hãng sản xuất','OPPO',1),(188,32,'Danh mục','Điện thoại',2),(189,32,'RAM','8GB',3),(190,32,'Bộ nhớ / Ổ cứng','256GB',4),(191,32,'Màn hình','6.67 inch AMOLED 120Hz',5),(192,32,'Bảo hành','12 tháng chính hãng',6),(193,33,'Hãng sản xuất','realme',1),(194,33,'Danh mục','Điện thoại',2),(195,33,'RAM','8GB',3),(196,33,'Bộ nhớ / Ổ cứng','256GB',4),(197,33,'Màn hình','6.67 inch AMOLED 120Hz',5),(198,33,'Bảo hành','12 tháng chính hãng',6),(199,34,'Hãng sản xuất','Logitech',1),(200,34,'Danh mục','Phụ kiện',2),(201,34,'Bảo hành','12 tháng chính hãng',3),(202,35,'Hãng sản xuất','Keychron',1),(203,35,'Danh mục','Phụ kiện',2),(204,35,'Bảo hành','12 tháng chính hãng',3),(205,36,'Hãng sản xuất','Apple',1),(206,36,'Danh mục','Phụ kiện',2),(207,36,'Bảo hành','12 tháng chính hãng',3),(208,37,'Hãng sản xuất','Sony',1),(209,37,'Danh mục','Phụ kiện',2),(210,37,'Bảo hành','12 tháng chính hãng',3),(211,38,'Hãng sản xuất','Samsung',1),(212,38,'Danh mục','Phụ kiện',2),(213,38,'Bộ nhớ / Ổ cứng','1TB',3),(214,38,'Bảo hành','12 tháng chính hãng',4),(215,39,'Hãng sản xuất','Western Digital',1),(216,39,'Danh mục','Phụ kiện',2),(217,39,'Bộ nhớ / Ổ cứng','1TB',3),(218,39,'Bảo hành','12 tháng chính hãng',4),(219,40,'Hãng sản xuất','Anker',1),(220,40,'Danh mục','Phụ kiện',2),(221,40,'Bảo hành','12 tháng chính hãng',3),(222,41,'Hãng sản xuất','UGREEN',1),(223,41,'Danh mục','Phụ kiện',2),(224,41,'Bảo hành','12 tháng chính hãng',3),(225,42,'Hãng sản xuất','UGREEN',1),(226,42,'Danh mục','Phụ kiện',2),(227,42,'Bảo hành','12 tháng chính hãng',3),(228,43,'Hãng sản xuất','UGREEN',1),(229,43,'Danh mục','Phụ kiện',2),(230,43,'Bảo hành','12 tháng chính hãng',3);
/*!40000 ALTER TABLE `product_specifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `brand_id` bigint unsigned NOT NULL,
  `ram_gb` smallint unsigned DEFAULT NULL,
  `storage_gb` smallint unsigned DEFAULT NULL,
  `screen_size` decimal(3,1) DEFAULT NULL,
  `guest_price` bigint unsigned NOT NULL,
  `member_price` bigint unsigned NOT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_brand_id_foreign` (`brand_id`),
  KEY `products_ram_gb_index` (`ram_gb`),
  KEY `products_guest_price_index` (`guest_price`),
  KEY `products_status_index` (`status`),
  CONSTRAINT `products_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE RESTRICT,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=44 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,2,'MacBook Air M3 13 inch 8GB 256GB','macbook-air-m3-13-8gb-256gb',1,8,256,13.6,24990000,23990000,15,'Ban tieu chuan mong nhe 1.24kg, phu hop go van ban, hoc tap va luot web hang ngay.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(2,2,'MacBook Air M3 13 inch 16GB 256GB','macbook-air-m3-13-16gb-256gb',1,16,256,13.6,27990000,26990000,14,'Nang cap len 16GB RAM giup mo nhieu tab Chrome, code va chay Docker muot hon.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(3,2,'MacBook Air M3 13 inch 16GB 512GB','macbook-air-m3-13-16gb-512gb',1,16,512,13.6,31990000,30890000,9,'Ban 16GB RAM kem o cung 512GB rong rai, luu duoc nhieu du an va file nang.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(4,2,'MacBook Pro 14 M4 16GB 512GB','macbook-pro-14-m4-16gb-512gb',1,16,512,14.2,39990000,38490000,8,'Man hinh 120Hz chuan mau, co san cong HDMI va khe the nho SD tien trinh chieu.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(5,2,'MacBook Pro 14 M4 24GB 1TB','macbook-pro-14-m4-24gb-1tb',1,24,1024,14.2,47990000,46290000,5,'Cau hinh cao 24GB RAM va 1TB SSD, dap ung tot dung video 4K va chay may ao.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(6,2,'ASUS Vivobook 15 OLED i5-13500H 8GB 512GB','asus-vivobook-15-oled-8gb-512gb',2,8,512,15.6,16990000,16290000,18,'Man hinh OLED mau den sau, ban phim co cum phim so tien nhap lieu.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(7,2,'ASUS Vivobook 15 OLED i5-13500H 16GB 512GB','asus-vivobook-15-oled-16gb-512gb',2,16,512,15.6,18490000,17690000,15,'Ban 16GB RAM san trong may, chay da nhiem va chinh anh Photoshop on dinh.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(8,2,'ASUS ROG Strix G16 i7-13650HX RTX 4060','asus-rog-strix-g16-i7-rtx4060',2,16,512,16.0,34990000,33490000,7,'Laptop gaming tan nhiet 3 quat, card RTX 4060 choi muot cac tua game AAA.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(9,2,'ASUS ROG Strix G16 i9-14900HX RTX 4070','asus-rog-strix-g16-i9-rtx4070',2,32,1024,16.0,45990000,44290000,2,'Ban nang cap chip i9, 32GB RAM va man 240Hz cho game thu va do hoa 3D nang.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(10,2,'Lenovo LOQ 15IAX9 i5-12450HX RTX 3050','lenovo-loq-15-i5-rtx3050',3,16,512,15.6,20990000,19990000,15,'May gaming tam trung de nang cap them SSD, phu hop sinh vien ky thuat va IT.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(11,2,'Lenovo LOQ 15IAX9 i5-12450HX RTX 4050','lenovo-loq-15-i5-rtx4050',3,16,512,15.6,23490000,22490000,11,'Len card RTX 4050 co DLSS 3 giup giu muc FPS cao khi choi game ban sung.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(12,2,'Lenovo LOQ 15IRX9 i7-13650HX RTX 4060','lenovo-loq-15-i7-rtx4060',3,16,512,15.6,28990000,27790000,9,'Ban chip i7 ket hop RTX 4060, render video va chay tac vu nang nhanh hon han.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(13,2,'Lenovo IdeaPad Slim 5 Ryzen 5 16GB 512GB','lenovo-ideapad-slim-5-r5-512gb',3,16,512,14.0,15490000,14790000,19,'Vo nhom chac chan, ban phim go em, pin dung lien tuc duoc 7-8 tieng.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(14,2,'Lenovo IdeaPad Slim 5 Ryzen 7 16GB 1TB','lenovo-ideapad-slim-5-r7-1tb',3,16,1024,14.0,19490000,18590000,11,'Ban chip Ryzen 7 kem o cung 1TB va man hinh OLED hien thi sac net hon.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(15,2,'Lenovo Legion Slim 5 16ARP9 Ryzen 7 RTX 4060','lenovo-legion-slim-5-16-r7-rtx4060',3,16,512,16.0,31990000,30690000,9,'Thiet ke vo nhom mong gon, chip Ryzen 7 kem RTX 4060 choi game AAA va dung phim on dinh.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(16,2,'Lenovo Legion 5 16IRX9 i7-14650HX RTX 4060','lenovo-legion-5-16irx9-i7-rtx4060',3,16,1024,16.0,36990000,35490000,7,'Man hinh 2.5K 165Hz chuan mau 100% sRGB, tan nhiet ColdFront mat me khi tai nang lau dai.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(17,2,'Lenovo Legion Pro 5 16IRX9 i9-14900HX RTX 4070','lenovo-legion-pro-5-16irx9-i9-rtx4070',3,32,1024,16.0,46990000,45190000,4,'Cau hinh dau bang chip i9, 32GB RAM va RTX 4070, man 240Hz danh cho game thu va do hoa 3D.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(18,2,'Acer Nitro V 15 i5-13420H RTX 3050','acer-nitro-v-15-rtx3050',4,16,512,15.6,20490000,19590000,14,'Thiet ke gon gang, he thong 2 quat tan nhiet on trong tam gia 20 trieu.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(19,2,'Acer Nitro V 15 i5-13420H RTX 4050','acer-nitro-v-15-rtx4050',4,16,512,15.6,23990000,22890000,11,'Card do hoa RTX 4050 manh hon, choi tot PUBG PC va cac game eSports o 144Hz.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(20,2,'Dell Inspiron 15 3530 i5-1334U 8GB 512GB','dell-inspiron-15-3530-8gb-512gb',5,8,512,15.6,15490000,14790000,22,'May van phong ben bi, man hinh 120Hz cuon trang va luot web muot mat.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(21,2,'Dell Inspiron 15 3530 i5-1334U 16GB 512GB','dell-inspiron-15-3530-16gb-512gb',5,16,512,15.6,16990000,16190000,17,'Ban nang san 16GB RAM, mo nhieu file Excel va VS Code khong bi giat.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(22,2,'HP Pavilion 15 i5-1335U 8GB 512GB','hp-pavilion-15-8gb-512gb',6,8,512,15.6,15990000,15290000,17,'Vo mau bac gon dep, loa B&O nghe ro, may chay em it on quat.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(23,2,'HP Pavilion 15 i5-1335U 16GB 512GB','hp-pavilion-15-16gb-512gb',6,16,512,15.6,17490000,16690000,14,'Ban 16GB RAM dung lau dai 3-4 nam cho nhu cau hoc tap va lam viec van phong.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(24,1,'iPhone 16 Pro Max 256GB','iphone-16-pro-max-256gb',1,8,256,6.9,33990000,32990000,14,'Khung titan nhe, chip A18 Pro chay game nang muot, camera zoom quang 5x chup xa ro net.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(25,1,'iPhone 16 Pro Max 512GB','iphone-16-pro-max-512gb',1,8,512,6.9,39990000,38690000,10,'Ban bo nho 512GB quay video 4K thoai mai, co nut Camera Control bam chup nhanh.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(26,1,'iPhone 16 128GB','iphone-16-128gb',1,8,128,6.1,21990000,20990000,23,'Kich thuoc gon cam vua tay, cong USB-C tien sac chung cap voi laptop, pin du dung ca ngay.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(27,1,'Samsung Galaxy S25 Ultra 256GB','samsung-galaxy-s25-ultra-256gb',7,12,256,6.9,33490000,31990000,11,'Kem but S Pen ghi chu nhanh, man hinh chong choi tot, camera 200MP chup dem it nhieu.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(28,1,'Samsung Galaxy S25 Ultra 512GB','samsung-galaxy-s25-ultra-512gb',7,12,512,6.9,36990000,35490000,8,'Ban 512GB luu tru rong, chay Snapdragon doi moi it nong khi choi game lien tuc.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(29,1,'Samsung Galaxy A55 5G 128GB','samsung-galaxy-a55-5g-128gb',7,8,128,6.6,9490000,8990000,29,'Vien kim loai cung cap, pin 5000mAh trau va khang nuoc IP67, phu hop dung lau dai.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(30,1,'Xiaomi 15 256GB','xiaomi-15-256gb',8,12,256,6.4,22990000,21890000,16,'May nho gon de bo tui, cum camera Leica chup mau tu nhien, sac nhanh 90W day pin nhanh.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(31,1,'Xiaomi Redmi Note 14 Pro 256GB','xiaomi-redmi-note-14-pro-256gb',8,8,256,6.7,7990000,7490000,35,'Man hinh cong vien mong, kinh cuong luc ben, cau hinh on trong phan khuc duoi 8 trieu.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(32,1,'OPPO Reno13 F 5G 256GB','oppo-reno13-f-5g-256gb',9,8,256,6.7,9290000,8790000,22,'Thiet ke mong nhe, pin 5800mAh dung 2 ngay moi can sac, camera selfie ro net.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(33,1,'realme 13+ 5G 256GB','realme-13-plus-5g-256gb',10,8,256,6.7,8990000,8490000,19,'Tan nhiet buong hoi giu may mat khi choi Lien Quan, PUBG o muc khung hinh cao.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(34,3,'Chuột không dây Logitech MX Master 3S','logitech-mx-master-3s',11,NULL,NULL,NULL,2490000,2290000,24,'Nut bam giam tieng on, con lan kim loai cuon nhanh, ket noi cung luc 3 may tinh.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(35,3,'Bàn phím cơ Keychron K2 Pro Bluetooth','keychron-k2-pro',12,NULL,NULL,NULL,2390000,2190000,17,'Layout 75% gon ban, ho tro hot-swap va co nut gat chuyen nhanh Windows/macOS.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(36,3,'Tai nghe Apple AirPods 4 Chống Ồn Chủ Động','apple-airpods-4-anc',1,NULL,NULL,NULL,4790000,4490000,27,'Dang earbud deo lau khong bi bi tai, co chong on chu dong ANC va hop sac USB-C.',1,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(37,3,'Tai nghe chụp tai Sony WH-1000XM5','sony-wh-1000xm5',13,NULL,NULL,NULL,7990000,7490000,11,'Chong on tot khi hoc bai o quan ca phe, pin 30 tieng, trong luong nhe deo em dau.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(38,3,'Ổ cứng di động Samsung T7 Shield 1TB','samsung-t7-shield-1tb',7,NULL,1024,NULL,2890000,2690000,19,'Boc cao su chong soc va khang nuoc IP65, toc do doc ghi 1050MB/s chep file nhanh.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(39,3,'SSD NVMe WD Black SN770 1TB PCIe Gen4','wd-black-sn770-1tb',14,NULL,1024,NULL,1990000,1890000,22,'Toc do doc len toi 5150MB/s, giup khoi dong Windows va load game nhanh hon ro ret.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(40,3,'Sạc dự phòng Anker PowerCore 20000mAh 30W','anker-powercore-20000mah-30w',15,NULL,NULL,NULL,1190000,1090000,39,'Dung luong thuc cao, ho tro sac nhanh PD 30W cho dien thoai va co man hinh bao % pin.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(41,3,'Củ sạc nhanh UGREEN Nexode 65W GaN 3 cổng','ugreen-nexode-65w-gan',16,NULL,NULL,NULL,690000,620000,44,'Cong nghe GaN nho gon it nong, 2 cong Type-C va 1 USB-A sac duoc ca laptop mong nhe.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(42,3,'Hub chuyển đổi USB-C UGREEN 7 trong 1','ugreen-usb-c-hub-7-in-1',16,NULL,NULL,NULL,650000,590000,39,'Mo rong cong HDMI 4K, khe the SD/TF, 2 cong USB 3.0 va ho tro sac nhanh PD 100W.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36'),(43,3,'Cáp sạc nhanh UGREEN USB-C to USB-C 100W 2m','ugreen-usb-c-100w-2m',16,NULL,NULL,NULL,190000,160000,58,'Day boc du chong roi, dai 2m thoai mai cam sac tu xa, ho tro cong suat toi da 100W.',0,'active','2026-12-13 11:41:36','2026-12-13 11:41:36');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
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
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'customer',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_role_index` (`role`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Admin VoltCart','admin@voltcart.vn',NULL,'$2y$12$YRytmLuStU4dwdw7mA2t8.UHhHuCKWeGSRrWKeUt.wsWNY2TGTAty','0901234567','02 Võ Oanh, Bình Thạnh, TP.HCM','admin','active',NULL,'2026-12-13 11:41:35','2026-12-13 11:41:35'),(2,'Huỳnh Nhật Hòa','hoa.member@example.com',NULL,'$2y$12$T.aMHNAHoQVywxyBd1dQdO8gGacaRj3oWHogfeIUY3HES7t1Gh6fC','0900000001','10 Đường Mẫu, Quận 8, TP.HCM','customer','active',NULL,'2026-12-13 11:41:35','2026-12-13 11:41:35'),(3,'Nguyễn Công Thành','thanh.member@example.com',NULL,'$2y$12$uEZ4cocR789x2kwWyX2Jpuxo2Z0SQrG.IsmjVhdpBbcdJKE2ZfV2C','0900000002','48 Nguyễn Huệ, Quận 1, TP.HCM','customer','active',NULL,'2026-12-13 11:41:35','2026-12-13 11:41:35'),(4,'Lê Hoàng Nam','nam.le@example.com',NULL,'$2y$12$bITnCmJe8fa0bYaU6smy4uAVhUSs2.Uk6Lr8qXCZB9wqtzrBIrdTm','0900000003','310 Cách Mạng Tháng 8, Quận 3, TP.HCM','customer','active',NULL,'2026-12-13 11:41:35','2026-12-13 11:41:35'),(5,'Phạm Gia Huy','huy.pham@example.com',NULL,'$2y$12$FKsskHmoWOx7HXpAKmBe/esfLRzxRHXWncsrCLZU5G48dia9oUqE.','0900000004','89 Phan Văn Trị, Gò Vấp, TP.HCM','customer','active',NULL,'2026-12-13 11:41:35','2026-12-13 11:41:35');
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

-- Dump completed on 2026-12-13 18:41:48
