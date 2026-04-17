-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: cartsystem
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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

--
-- Table structure for table `cakesales`
--

DROP TABLE IF EXISTS `cakesales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cakesales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `time` datetime NOT NULL DEFAULT current_timestamp(),
  `ChocolateCake` int(100) NOT NULL,
  `StrawberryCake` int(100) NOT NULL,
  `OreoCake` int(100) NOT NULL,
  `CaramelCake` int(100) NOT NULL,
  `TiramisuCake` int(100) NOT NULL,
  `Cheesecake` int(100) NOT NULL,
  `Macarons` int(100) NOT NULL,
  `YamCupcake` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cakesales`
--

LOCK TABLES `cakesales` WRITE;
/*!40000 ALTER TABLE `cakesales` DISABLE KEYS */;
INSERT INTO `cakesales` VALUES (5,'2026-04-04 11:01:58',20,20,20,20,20,20,20,20);
/*!40000 ALTER TABLE `cakesales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cart`
--

DROP TABLE IF EXISTS `cart`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cart` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` varchar(100) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `qty` int(10) NOT NULL,
  `total_price` varchar(100) NOT NULL,
  `product_code` varchar(50) NOT NULL,
  `userid` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cart`
--

LOCK TABLES `cart` WRITE;
/*!40000 ALTER TABLE `cart` DISABLE KEYS */;
INSERT INTO `cart` VALUES (38,3,'Mango Peach Pearl Milk Tea','35000','image\\Mango.jpg',1,'35000','p03',19),(39,2,'Watermelon Pearl Milk Tea','35000','image\\Watermelon-pearl.jpg',1,'35000','p02',14),(40,4,'Blueberry Pearl Milk Tea ','35000','image/blueberry.jpg',1,'35000','p04',19),(41,2,'Watermelon Pearl Milk Tea','35000','image/Watermelon-pearl.jpg',1,'35000','p02',19);
/*!40000 ALTER TABLE `cart` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chatbot`
--

DROP TABLE IF EXISTS `chatbot`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chatbot` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `queries` varchar(300) NOT NULL,
  `replies` varchar(300) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chatbot`
--

LOCK TABLES `chatbot` WRITE;
/*!40000 ALTER TABLE `chatbot` DISABLE KEYS */;
INSERT INTO `chatbot` VALUES (1,'hi | hello | heyyy | who are you | whats your name? | what is your name?','Hello there! I am BakeryBot, here to assist you in your doubts.'),(2,'How many staff do you have? | How many staff are there in your bakery store?','We have 30 staff currently working in Bake n Take. '),(3,'What is your operating hours? | Whats your operating hours? | What are your operating hours | What time does your shop closes? ','Monday to Friday         10am - 6pm '),(4,'How long will the delivery take? | How long for delivery? | How long is delivery? | delivery timeframe','For deliveries within 5km radius, your orders will be delivered within 45 minutes upon placing order!'),(5,'Do you offer pick up services? | Do you accept pick ups? | Do you have pick up in your store? | Do you allow pick up?','Yes, for pick ups, customers are required to walk in for purchase.'),(6,'Are your ingredients fresh? | How fresh are your ingredients? | Do you bake your cakes fresh? | Are your cakes freshly baked?','Yes, we bake our cakes and pastries using fresh ingredients everyday.'),(7,'How to contact you regarding other enquiry? | Whats your email address? | How to send you an email?','You can always contact us at our home page (Contact Us) section by sending us an email =)'),(8,'Do you offer membership? | Do you have membership feature?','We do not offer any membership feature as of now due to the website still being in development stage. '),(9,'Is it possible to order customized cakes? | Can I order customized cakes? | customize cakes','No, all cakes are standardized at 1kg. '),(10,'Where is your retail store located? | Where is your retail shop? ','Our bakery shop is located at 4 different locations which are Sri Petaling, Kuchai Lama, Bukit Jalil and Taman Gembira');
/*!40000 ALTER TABLE `chatbot` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inventory`
--

DROP TABLE IF EXISTS `inventory`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inventory` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `quantity` varchar(100) NOT NULL,
  `item` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inventory`
--

LOCK TABLES `inventory` WRITE;
/*!40000 ALTER TABLE `inventory` DISABLE KEYS */;
/*!40000 ALTER TABLE `inventory` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pmode` varchar(255) NOT NULL,
  `products` varchar(255) NOT NULL,
  `amount_paid` int(255) NOT NULL,
  `order_timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `deliver_timestamp` timestamp NULL DEFAULT NULL,
  `order_status` enum('Pending','Delivered','Cancelled') NOT NULL DEFAULT 'Pending',
  `userid` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `userid` (`userid`),
  CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`userid`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (2,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','cod','Mango Peach Pearl Milk Tea(1)',6,'2026-04-03 15:09:08','2026-04-04 03:28:19','Delivered',19),(3,'Lan','lan@example.com','123','123 str','vnpay','Tea(1)',35000,'2026-04-04 02:03:50','2026-04-04 04:01:19','Delivered',19),(4,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Mango Peach Pearl Milk Tea(1)',35000,'2026-04-04 02:08:35',NULL,'',19),(5,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Strawberry Cake(1),Caramel Cake(1)',240000,'2026-04-04 02:09:19',NULL,'Pending',19),(6,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Caramel Cake(1)',120000,'2026-04-04 02:11:26',NULL,'Pending',19),(7,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Strawberry Cake(1)',120000,'2026-04-04 02:24:14',NULL,'Pending',19),(8,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Blueberry Pearl Milk Tea (1)',35000,'2026-04-04 02:29:22',NULL,'Pending',19),(9,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Delight Taro Pearl Milk Tea (1)',40000,'2026-04-04 02:30:33',NULL,'Pending',19),(10,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Matcha Pearl Milk Tea (1)',40000,'2026-04-04 02:41:07',NULL,'Pending',19),(11,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Caramel Cake(1)',120000,'2026-04-04 02:43:22',NULL,'Pending',19),(12,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','vnpay','Mango Peach Pearl Milk Tea(1)',35000,'2026-04-04 02:45:15',NULL,'Pending',19),(13,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','cod','Mango Peach Pearl Milk Tea(1),Strawberry Cake(1)',155000,'2026-04-04 02:53:09',NULL,'',19),(14,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','bank_transfer','Horlicks Pearl Milk Tea (1)',40000,'2026-04-04 03:07:22','2026-04-04 03:44:26','Cancelled',19),(15,'Lân','hoanglanlenguyen24@gmail.com','0905145383','132 Cần Giuộc','bank_transfer','Blueberry Pearl Milk Tea (1)',35000,'2026-04-04 03:12:32','2026-04-04 03:56:37','',19);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product`
--

DROP TABLE IF EXISTS `product`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `product` (
  `product_id` int(11) NOT NULL AUTO_INCREMENT,
  `product_name` varchar(100) NOT NULL,
  `product_price` int(50) NOT NULL,
  `product_image` varchar(255) NOT NULL,
  `product_code` varchar(10) NOT NULL,
  `status` enum('Available','Sold Out') NOT NULL DEFAULT 'Available',
  PRIMARY KEY (`product_id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product`
--

LOCK TABLES `product` WRITE;
/*!40000 ALTER TABLE `product` DISABLE KEYS */;
INSERT INTO `product` VALUES (1,'Original Pearl Milk Tea',35000,'image/Pearl_milktea.jpg','p01','Available'),(2,'Watermelon Pearl Milk Tea',35000,'image/Watermelon-pearl.jpg','p02','Available'),(3,'Mango Peach Pearl Milk Tea',35000,'image/Mango.jpg','p03','Available'),(4,'Blueberry Pearl Milk Tea ',35000,'image/blueberry.jpg','p04','Available'),(5,'Indi Beetroot Pearl Milk Tea',35000,'image/beetroot.jpg','p05','Available'),(6,'Apricotilas Pearl Milk Tea ',35000,'image/aprico.jpg','p06','Available'),(7,'Matcha Pearl Milk Tea ',40000,'image/matcha.jpg','p07','Available'),(8,'Green Melon Pearl Milk Tea ',40000,'image/green-melon.jpg','p08','Available'),(9,'Horlicks Pearl Milk Tea ',40000,'image/holicks.jpg','p09','Available'),(10,'Chocolate Pearl Milk Tea ',40000,'image/chocolate.jpg','p10','Available'),(11,'Delight Taro Pearl Milk Tea ',40000,'image/Taro.jpg','p11','Available'),(12,'Pure Celery Pearl Milk Tea ',40000,'image/selery.jpg','p12','Available'),(13,'Strawberry Pearl Milk Tea ',45000,'image/straw.jpg','p13','Available'),(14,'Honeydew Pearl Milk Tea ',45000,'image/honeydew.jpg','p14','Available'),(15,'Dragon Fruit Pearl Milk Tea ',45000,'image/dragon-fruit.jpg','p15','Available'),(16,'Burnt Roasted Pearl Milk Tea ',45000,'image/burnt.jpg','p16','Available'),(17,'Oreo Cake',120000,'image/cake6.png','p17','Available'),(18,'Chocolate Cake',120000,'image/cake2(1).png','p18','Available'),(19,'Strawberry Cake',120000,'image/cake3(1).png','p19','Available'),(20,'Caramel Cake',120000,'image/cake7(1).png','p20','Available'),(21,'Tiramisu Cake',120000,'image/cake5(1).png','p21','Available'),(22,'Cheesecake',120000,'image/cake4(1).png','p22','Available'),(23,'Macarons',180000,'image/cake8(1).png','p23','Available'),(24,'Yam Cupcake',150000,'image/yam.jpg','p24','Available');
/*!40000 ALTER TABLE `product` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sales`
--

DROP TABLE IF EXISTS `sales`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sales` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `time` datetime NOT NULL DEFAULT current_timestamp(),
  `original` int(100) NOT NULL,
  `watermelon` int(100) NOT NULL,
  `mango` int(100) NOT NULL,
  `blueberry` int(100) NOT NULL,
  `apricot` int(100) NOT NULL,
  `matcha` int(100) NOT NULL,
  `horlicks` int(100) NOT NULL,
  `chocolate` int(100) NOT NULL,
  `taro` int(100) NOT NULL,
  `roasted` int(100) NOT NULL,
  `strawberry` int(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sales`
--

LOCK TABLES `sales` WRITE;
/*!40000 ALTER TABLE `sales` DISABLE KEYS */;
INSERT INTO `sales` VALUES (5,'2026-04-04 11:13:21',10,10,5,5,3,3,10,10,16,16,5);
/*!40000 ALTER TABLE `sales` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(100) NOT NULL,
  `joined` timestamp NOT NULL DEFAULT current_timestamp(),
  `cardholder` varchar(100) DEFAULT NULL,
  `cardnumber` varchar(255) DEFAULT NULL,
  `expiryMonth` int(100) DEFAULT NULL,
  `cvv` int(100) DEFAULT NULL,
  `address` varchar(255) NOT NULL,
  `gender` varchar(50) NOT NULL,
  `position` varchar(100) DEFAULT NULL,
  `verified` int(50) NOT NULL DEFAULT 1,
  `token` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=Customer, 2=Staff, 3=Owner',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (13,'Admin','hoanglanlenguyen2404@gmail.com','0934938806','2026-04-03 08:06:19',NULL,NULL,NULL,NULL,'57 Nguyen Dang','Male',NULL,1,'ea05eb9787cd47190d1c1ebbab9be5716d0296b68b5a59fa533201277eba22251c928c3b234294c5b925eb5c5d852cba5a96','$2y$10$5wMOMR4ZLywA6U1qX9vlaO.dfQU6yURBufVW2llQjAuckVxo6X8HG',3),(14,'Staff01','staff01@email.com','0123456789','2026-04-03 13:34:16',NULL,NULL,NULL,NULL,'456 Điện Biên Phủ','Female','Cake Designer',1,'58e6205b2db6ab1afa4f2b154107ad79','$2y$10$QRYVQqNWSJ9U/QCWAJogr.j4/jcF/UTgIrpcBDxLGfcViVtORj8f2',2),(19,'Lân','hoanglanlenguyen24@gmail.com','0905145383','2026-04-03 14:27:03',NULL,NULL,NULL,NULL,'132 Cần Giuộc','Male',NULL,1,'cff6380b5f2fd77b5590a8c562b433757ac97c15174dc382d39592063f89f7e7924ba2d1f21ad581dd34508207d6f8c5e46c','$2y$10$rzvRwOu4CMpJYNjLlqK1P.4iuPUp8RHeBa8dmheGFR.L5tOFLkyS2',1);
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

-- Dump completed on 2026-04-08 17:58:12
