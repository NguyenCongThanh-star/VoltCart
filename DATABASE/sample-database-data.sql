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
INSERT INTO `categories` VALUES (1,'Điện thoại','dien-thoai','Các dòng smartphone chính hãng từ Apple, Samsung, Xiaomi, OPPO, vivo, realme.',0,1,'2026-12-05 04:03:30','2026-12-05 04:03:30'),(2,'Laptop','laptop','Laptop văn phòng, học tập, lập trình và gaming chính hãng.',0,1,'2026-12-05 04:03:30','2026-12-05 04:03:30'),(3,'Phụ kiện','phu-kien','Tai nghe, chuột, bàn phím cơ, sạc nhanh và ổ cứng di động.',0,1,'2026-12-05 04:03:30','2026-12-05 04:03:30');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_16_000001_create_categories_table',1),(5,'2026_11_16_000002_create_products_table',1),(6,'2026_11_16_000003_create_product_images_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_images`
--

LOCK TABLES `product_images` WRITE;
/*!40000 ALTER TABLE `product_images` DISABLE KEYS */;
/*!40000 ALTER TABLE `product_images` ENABLE KEYS */;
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
  `brand` varchar(60) COLLATE utf8mb4_unicode_ci NOT NULL,
  `ram_gb` smallint unsigned DEFAULT NULL,
  `storage_gb` smallint unsigned DEFAULT NULL,
  `screen_size` decimal(3,1) DEFAULT NULL,
  `guest_price` bigint unsigned NOT NULL,
  `member_price` bigint unsigned NOT NULL,
  `stock` int unsigned NOT NULL DEFAULT '0',
  `description` text COLLATE utf8mb4_unicode_ci,
  `specifications` text COLLATE utf8mb4_unicode_ci,
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `products_slug_unique` (`slug`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_brand_index` (`brand`),
  KEY `products_ram_gb_index` (`ram_gb`),
  KEY `products_guest_price_index` (`guest_price`),
  KEY `products_status_index` (`status`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,2,'MacBook Air M3 13 inch 8GB 256GB','macbook-air-m3-13-8gb-256gb','Apple',8,256,13.6,24990000,23990000,15,'Ban tieu chuan mong nhe 1.24kg, phu hop go van ban, hoc tap va luot web hang ngay.','Hang: Apple\nRAM: 8GB\nO cung: 256GB\nMan hinh: 13.6 inch Liquid Retina',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(2,2,'MacBook Air M3 13 inch 16GB 256GB','macbook-air-m3-13-16gb-256gb','Apple',16,256,13.6,27990000,26990000,14,'Nang cap len 16GB RAM giup mo nhieu tab Chrome, code va chay Docker muot hon.','Hang: Apple\nRAM: 16GB\nO cung: 256GB\nMan hinh: 13.6 inch Liquid Retina',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(3,2,'MacBook Air M3 13 inch 16GB 512GB','macbook-air-m3-13-16gb-512gb','Apple',16,512,13.6,31990000,30890000,10,'Ban 16GB RAM kem o cung 512GB rong rai, luu duoc nhieu du an va file nang.','Hang: Apple\nRAM: 16GB\nO cung: 512GB\nMan hinh: 13.6 inch Liquid Retina',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(4,2,'MacBook Pro 14 M4 16GB 512GB','macbook-pro-14-m4-16gb-512gb','Apple',16,512,14.2,39990000,38490000,8,'Man hinh 120Hz chuan mau, co san cong HDMI va khe the nho SD tien trinh chieu.','Hang: Apple\nRAM: 16GB\nO cung: 512GB\nMan hinh: 14.2 inch Mini-LED 120Hz',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(5,2,'MacBook Pro 14 M4 24GB 1TB','macbook-pro-14-m4-24gb-1tb','Apple',24,1024,14.2,47990000,46290000,5,'Cau hinh cao 24GB RAM va 1TB SSD, dap ung tot dung video 4K va chay may ao.','Hang: Apple\nRAM: 24GB\nO cung: 1TB\nMan hinh: 14.2 inch Mini-LED 120Hz',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(6,2,'ASUS Vivobook 15 OLED i5-13500H 8GB 512GB','asus-vivobook-15-oled-8gb-512gb','ASUS',8,512,15.6,16990000,16290000,18,'Man hinh OLED mau den sau, ban phim co cum phim so tien nhap lieu.','Hang: ASUS\nRAM: 8GB\nO cung: 512GB\nMan hinh: 15.6 inch OLED FHD',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(7,2,'ASUS Vivobook 15 OLED i5-13500H 16GB 512GB','asus-vivobook-15-oled-16gb-512gb','ASUS',16,512,15.6,18490000,17690000,16,'Ban 16GB RAM san trong may, chay da nhiem va chinh anh Photoshop on dinh.','Hang: ASUS\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch OLED FHD',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(8,2,'ASUS ROG Strix G16 i7-13650HX RTX 4060','asus-rog-strix-g16-i7-rtx4060','ASUS',16,512,16.0,34990000,33490000,7,'Laptop gaming tan nhiet 3 quat, card RTX 4060 choi muot cac tua game AAA.','Hang: ASUS\nRAM: 16GB\nO cung: 512GB\nMan hinh: 16 inch IPS 165Hz',1,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(9,2,'ASUS ROG Strix G16 i9-14900HX RTX 4070','asus-rog-strix-g16-i9-rtx4070','ASUS',32,1024,16.0,45990000,44290000,4,'Ban nang cap chip i9, 32GB RAM va man 240Hz cho game thu va do hoa 3D nang.','Hang: ASUS\nRAM: 32GB\nO cung: 1TB\nMan hinh: 16 inch IPS 240Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(10,2,'Lenovo LOQ 15IAX9 i5-12450HX RTX 3050','lenovo-loq-15-i5-rtx3050','Lenovo',16,512,15.6,20990000,19990000,15,'May gaming tam trung de nang cap them SSD, phu hop sinh vien ky thuat va IT.','Hang: Lenovo\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS 144Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(11,2,'Lenovo LOQ 15IAX9 i5-12450HX RTX 4050','lenovo-loq-15-i5-rtx4050','Lenovo',16,512,15.6,23490000,22490000,12,'Len card RTX 4050 co DLSS 3 giup giu muc FPS cao khi choi game ban sung.','Hang: Lenovo\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS 144Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(12,2,'Lenovo LOQ 15IRX9 i7-13650HX RTX 4060','lenovo-loq-15-i7-rtx4060','Lenovo',16,512,15.6,28990000,27790000,9,'Ban chip i7 ket hop RTX 4060, render video va chay tac vu nang nhanh hon han.','Hang: Lenovo\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS 144Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(13,2,'Lenovo IdeaPad Slim 5 Ryzen 5 16GB 512GB','lenovo-ideapad-slim-5-r5-512gb','Lenovo',16,512,14.0,15490000,14790000,20,'Vo nhom chac chan, ban phim go em, pin dung lien tuc duoc 7-8 tieng.','Hang: Lenovo\nRAM: 16GB\nO cung: 512GB\nMan hinh: 14 inch IPS FHD+',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(14,2,'Lenovo IdeaPad Slim 5 Ryzen 7 16GB 1TB','lenovo-ideapad-slim-5-r7-1tb','Lenovo',16,1024,14.0,19490000,18590000,11,'Ban chip Ryzen 7 kem o cung 1TB va man hinh OLED hien thi sac net hon.','Hang: Lenovo\nRAM: 16GB\nO cung: 1TB\nMan hinh: 14 inch OLED FHD+',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(15,2,'Acer Nitro V 15 i5-13420H RTX 3050','acer-nitro-v-15-rtx3050','Acer',16,512,15.6,20490000,19590000,14,'Thiet ke gon gang, he thong 2 quat tan nhiet on trong tam gia 20 trieu.','Hang: Acer\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS 144Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(16,2,'Acer Nitro V 15 i5-13420H RTX 4050','acer-nitro-v-15-rtx4050','Acer',16,512,15.6,23990000,22890000,11,'Card do hoa RTX 4050 manh hon, choi tot PUBG PC va cac game eSports o 144Hz.','Hang: Acer\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS 144Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(17,2,'Dell Inspiron 15 3530 i5-1334U 8GB 512GB','dell-inspiron-15-3530-8gb-512gb','Dell',8,512,15.6,15490000,14790000,22,'May van phong ben bi, man hinh 120Hz cuon trang va luot web muot mat.','Hang: Dell\nRAM: 8GB\nO cung: 512GB\nMan hinh: 15.6 inch WVA 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(18,2,'Dell Inspiron 15 3530 i5-1334U 16GB 512GB','dell-inspiron-15-3530-16gb-512gb','Dell',16,512,15.6,16990000,16190000,18,'Ban nang san 16GB RAM, mo nhieu file Excel va VS Code khong bi giat.','Hang: Dell\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch WVA 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(19,2,'HP Pavilion 15 i5-1335U 8GB 512GB','hp-pavilion-15-8gb-512gb','HP',8,512,15.6,15990000,15290000,17,'Vo mau bac gon dep, loa B&O nghe ro, may chay em it on quat.','Hang: HP\nRAM: 8GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS FHD',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(20,2,'HP Pavilion 15 i5-1335U 16GB 512GB','hp-pavilion-15-16gb-512gb','HP',16,512,15.6,17490000,16690000,15,'Ban 16GB RAM dung lau dai 3-4 nam cho nhu cau hoc tap va lam viec van phong.','Hang: HP\nRAM: 16GB\nO cung: 512GB\nMan hinh: 15.6 inch IPS FHD',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(21,1,'iPhone 16 Pro Max 256GB','iphone-16-pro-max-256gb','Apple',8,256,6.9,33990000,32990000,15,'Khung titan nhe, chip A18 Pro chay game nang muot, camera zoom quang 5x chup xa ro net.','Hang: Apple\nRAM: 8GB\nO cung: 256GB\nMan hinh: 6.9 inch OLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(22,1,'iPhone 16 Pro Max 512GB','iphone-16-pro-max-512gb','Apple',8,512,6.9,39990000,38690000,10,'Ban bo nho 512GB quay video 4K thoai mai, co nut Camera Control bam chup nhanh.','Hang: Apple\nRAM: 8GB\nO cung: 512GB\nMan hinh: 6.9 inch OLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(23,1,'iPhone 16 128GB','iphone-16-128gb','Apple',8,128,6.1,21990000,20990000,24,'Kich thuoc gon cam vua tay, cong USB-C tien sac chung cap voi laptop, pin du dung ca ngay.','Hang: Apple\nRAM: 8GB\nO cung: 128GB\nMan hinh: 6.1 inch OLED 60Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(24,1,'Samsung Galaxy S25 Ultra 256GB','samsung-galaxy-s25-ultra-256gb','Samsung',12,256,6.9,33490000,31990000,12,'Kem but S Pen ghi chu nhanh, man hinh chong choi tot, camera 200MP chup dem it nhieu.','Hang: Samsung\nRAM: 12GB\nO cung: 256GB\nMan hinh: 6.9 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(25,1,'Samsung Galaxy S25 Ultra 512GB','samsung-galaxy-s25-ultra-512gb','Samsung',12,512,6.9,36990000,35490000,8,'Ban 512GB luu tru rong, chay Snapdragon doi moi it nong khi choi game lien tuc.','Hang: Samsung\nRAM: 12GB\nO cung: 512GB\nMan hinh: 6.9 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(26,1,'Samsung Galaxy A55 5G 128GB','samsung-galaxy-a55-5g-128gb','Samsung',8,128,6.6,9490000,8990000,30,'Vien kim loai cung cap, pin 5000mAh trau va khang nuoc IP67, phu hop dung lau dai.','Hang: Samsung\nRAM: 8GB\nO cung: 128GB\nMan hinh: 6.6 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(27,1,'Xiaomi 15 256GB','xiaomi-15-256gb','Xiaomi',12,256,6.4,22990000,21890000,16,'May nho gon de bo tui, cum camera Leica chup mau tu nhien, sac nhanh 90W day pin nhanh.','Hang: Xiaomi\nRAM: 12GB\nO cung: 256GB\nMan hinh: 6.36 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(28,1,'Xiaomi Redmi Note 14 Pro 256GB','xiaomi-redmi-note-14-pro-256gb','Xiaomi',8,256,6.7,7990000,7490000,35,'Man hinh cong vien mong, kinh cuong luc ben, cau hinh on trong phan khuc duoi 8 trieu.','Hang: Xiaomi\nRAM: 8GB\nO cung: 256GB\nMan hinh: 6.67 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(29,1,'OPPO Reno13 F 5G 256GB','oppo-reno13-f-5g-256gb','OPPO',8,256,6.7,9290000,8790000,22,'Thiet ke mong nhe, pin 5800mAh dung 2 ngay moi can sac, camera selfie ro net.','Hang: OPPO\nRAM: 8GB\nO cung: 256GB\nMan hinh: 6.67 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(30,1,'realme 13+ 5G 256GB','realme-13-plus-5g-256gb','realme',8,256,6.7,8990000,8490000,19,'Tan nhiet buong hoi giu may mat khi choi Lien Quan, PUBG o muc khung hinh cao.','Hang: realme\nRAM: 8GB\nO cung: 256GB\nMan hinh: 6.67 inch AMOLED 120Hz',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(31,3,'Chuột không dây Logitech MX Master 3S','logitech-mx-master-3s','Logitech',NULL,NULL,NULL,2490000,2290000,25,'Nut bam giam tieng on, con lan kim loai cuon nhanh, ket noi cung luc 3 may tinh.','Hang: Logitech',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(32,3,'Bàn phím cơ Keychron K2 Pro Bluetooth','keychron-k2-pro','Keychron',NULL,NULL,NULL,2390000,2190000,18,'Layout 75% gon ban, ho tro hot-swap va co nut gat chuyen nhanh Windows/macOS.','Hang: Keychron',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(33,3,'Tai nghe Apple AirPods 4 Chống Ồn Chủ Động','apple-airpods-4-anc','Apple',NULL,NULL,NULL,4790000,4490000,28,'Dang earbud deo lau khong bi bi tai, co chong on chu dong ANC va hop sac USB-C.','Hang: Apple',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(34,3,'Tai nghe chụp tai Sony WH-1000XM5','sony-wh-1000xm5','Sony',NULL,NULL,NULL,7990000,7490000,12,'Chong on tot khi hoc bai o quan ca phe, pin 30 tieng, trong luong nhe deo em dau.','Hang: Sony',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(35,3,'Ổ cứng di động Samsung T7 Shield 1TB','samsung-t7-shield-1tb','Samsung',NULL,1024,NULL,2890000,2690000,20,'Boc cao su chong soc va khang nuoc IP65, toc do doc ghi 1050MB/s chep file nhanh.','Hang: Samsung\nO cung: 1TB',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(36,3,'SSD NVMe WD Black SN770 1TB PCIe Gen4','wd-black-sn770-1tb','Western Digital',NULL,1024,NULL,1990000,1890000,22,'Toc do doc len toi 5150MB/s, giup khoi dong Windows va load game nhanh hon ro ret.','Hang: Western Digital\nO cung: 1TB',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(37,3,'Sạc dự phòng Anker PowerCore 20000mAh 30W','anker-powercore-20000mah-30w','Anker',NULL,NULL,NULL,1190000,1090000,40,'Dung luong thuc cao, ho tro sac nhanh PD 30W cho dien thoai va co man hinh bao % pin.','Hang: Anker',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(38,3,'Củ sạc nhanh UGREEN Nexode 65W GaN 3 cổng','ugreen-nexode-65w-gan','UGREEN',NULL,NULL,NULL,690000,620000,45,'Cong nghe GaN nho gon it nong, 2 cong Type-C va 1 USB-A sac duoc ca laptop mong nhe.','Hang: UGREEN',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(39,3,'Hub chuyển đổi USB-C UGREEN 7 trong 1','ugreen-usb-c-hub-7-in-1','UGREEN',NULL,NULL,NULL,650000,590000,40,'Mo rong cong HDMI 4K, khe the SD/TF, 2 cong USB 3.0 va ho tro sac nhanh PD 100W.','Hang: UGREEN',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30'),(40,3,'Cáp sạc nhanh UGREEN USB-C to USB-C 100W 2m','ugreen-usb-c-100w-2m','UGREEN',NULL,NULL,NULL,190000,160000,60,'Day boc du chong roi, dai 2m thoai mai cam sac tu xa, ho tro cong suat toi da 100W.','Hang: UGREEN',0,'active','2026-12-05 04:03:30','2026-12-05 04:03:30');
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
INSERT INTO `users` VALUES (1,'Admin VoltCart','admin@voltcart.vn',NULL,'$2y$12$h8.KKFw2wbzrFrZVvpv7Zuzc66u.Q8BbtI3EuUvRTk70K6EoyztsC','0901234567','02 Vo Oanh, Binh Thanh, TP.HCM','admin','active',NULL,'2026-12-05 04:03:29','2026-12-05 04:03:29'),(2,'Huynh Nhat Hoa','bitmap1701@gmail.com',NULL,'$2y$12$Ehcedr0npfL1/tNXjmcLn.LLl.QiIZkcXMPULqlku4ixBSEZygKMy','0917751107','1130/20 Pham The Hien, Quan 8, TP.HCM','customer','active',NULL,'2026-12-05 04:03:29','2026-12-05 04:03:29'),(3,'Nguyen Cong Thanh','congthanhthcs@gmail.com',NULL,'$2y$12$BPnifU7feAF2az.qhQ0bneMBwCw408i2DE6XtA2H1Exw8aYlXeJqa','0978564651','48 Nguyen Hue, Quan 1, TP.HCM','customer','active',NULL,'2026-12-05 04:03:29','2026-12-05 04:03:29'),(4,'Le Hoang Nam','nam.le@gmail.com',NULL,'$2y$12$A/eJzlBLXPMV7K.bXEz9wuUmvPtB9noDDX.XhwyoCpAN4MVPkeD9u','0938112233','310 Cach Mang Thang 8, Quan 3, TP.HCM','customer','active',NULL,'2026-12-05 04:03:29','2026-12-05 04:03:29'),(5,'Pham Gia Huy','huy.pham@gmail.com',NULL,'$2y$12$mPixtCePo8exLO.r/1DVJe34jzoTH6HZ2V53qgfrbKJ79Rq7TpuDG','0977556677','89 Phan Van Tri, Go Vap, TP.HCM','customer','active',NULL,'2026-12-05 04:03:29','2026-12-05 04:03:29');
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

-- Dump completed on 2026-12-05 11:04:49
