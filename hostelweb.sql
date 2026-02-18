/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.11.10-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: u316420239_hostel
-- ------------------------------------------------------
-- Server version	10.11.10-MariaDB-log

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
-- Table structure for table `admin_cred`
--

DROP TABLE IF EXISTS `admin_cred`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_cred` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `admin_name` varchar(150) NOT NULL,
  `admin_pass` varchar(255) NOT NULL,
  `profile` varchar(255) DEFAULT NULL,
  `user_email` varchar(255) NOT NULL,
  PRIMARY KEY (`sr_no`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_cred`
--

/*!40000 ALTER TABLE `admin_cred` DISABLE KEYS */;
INSERT INTO `admin_cred` VALUES
(2,'hostel','$2y$10$99maHsljGxn.xRZrB1Y89OmI54Jq7K0bf6VpS.zThtKh6Yxg.kZGG','shutterstock_1815171704@2x.png','hostel@gmail.com');
/*!40000 ALTER TABLE `admin_cred` ENABLE KEYS */;

--
-- Table structure for table `admin_notifications`
--

DROP TABLE IF EXISTS `admin_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `admin_notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `booking_no` varchar(255) NOT NULL,
  `source_table` enum('reservations','room_reservation') NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=110 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admin_notifications`
--

/*!40000 ALTER TABLE `admin_notifications` DISABLE KEYS */;
INSERT INTO `admin_notifications` VALUES
(21,'New reservation submitted with Booking No. GM RES-20250125-142.',1,'2025-01-25 12:19:14','GM RES-20250125-142','room_reservation'),
(22,'New reservation submitted with Booking No. GM RES-20250125-143.',1,'2025-01-25 12:48:07','GM RES-20250125-143','room_reservation'),
(23,'New reservation submitted with Booking No. GM RES-20250126-144.',1,'2025-01-26 12:27:47','GM RES-20250126-144','room_reservation'),
(24,'New reservation submitted with Booking No. GM RES-20250127-145.',1,'2025-01-27 08:05:00','GM RES-20250127-145','room_reservation'),
(25,'New reservation submitted with Booking No. EV RES-20250127-1.',1,'2025-01-27 12:34:23','EV RES-20250127-1','reservations'),
(26,'New reservation submitted with Booking No. GM RES-20250128-146.',1,'2025-01-28 04:57:04','GM RES-20250128-146','room_reservation'),
(27,'New reservation submitted with Booking No. EV RES-20250128-81.',1,'2025-01-28 04:58:34','EV RES-20250128-81','reservations'),
(28,'New reservation submitted with Booking No. EV RES-20250128-82.',1,'2025-01-28 04:59:10','EV RES-20250128-82','reservations'),
(29,'New reservation submitted with Booking No. GM RES-20250128-147.',1,'2025-01-28 05:05:02','GM RES-20250128-147','room_reservation'),
(30,'New reservation submitted with Booking No. EV RES-20250128-83.',1,'2025-01-28 09:42:18','EV RES-20250128-83','reservations'),
(31,'New reservation submitted with Booking No. EV RES-20250128-84.',1,'2025-01-28 11:23:25','EV RES-20250128-84','reservations'),
(32,'New reservation submitted with Booking No. GM RES-20250128-148.',1,'2025-01-28 11:32:33','GM RES-20250128-148','room_reservation'),
(33,'New reservation submitted with Booking No. EV RES-20250128-85.',1,'2025-01-28 11:35:15','EV RES-20250128-85','reservations'),
(34,'New reservation submitted with Booking No. GM RES-20250128-149.',1,'2025-01-28 11:36:47','GM RES-20250128-149','room_reservation'),
(35,'New reservation submitted with Booking No. GM RES-20250128-150.',1,'2025-01-28 11:46:36','GM RES-20250128-150','room_reservation'),
(36,'New reservation submitted with Booking No. GM RES-20250128-151.',1,'2025-01-28 12:17:00','GM RES-20250128-151','room_reservation'),
(37,'New reservation submitted with Booking No. EV RES-20250128-84.',1,'2025-01-28 12:17:03','EV RES-20250128-84','reservations'),
(38,'New reservation submitted with Booking No. EV RES-20250128-87.',1,'2025-01-28 12:28:42','EV RES-20250128-87','reservations'),
(39,'New reservation submitted with Booking No. EV RES-20250128-88.',1,'2025-01-28 13:18:59','EV RES-20250128-88','reservations'),
(40,'New reservation submitted with Booking No. EV RES-20250129-89.',1,'2025-01-29 00:55:16','EV RES-20250129-89','reservations'),
(41,'New reservation submitted with Booking No. EV RES-20250130-90.',1,'2025-01-29 19:05:20','EV RES-20250130-90','reservations'),
(42,'New reservation submitted with Booking No. GM RES-20250130-152.',1,'2025-01-29 23:47:52','GM RES-20250130-152','room_reservation'),
(43,'New reservation submitted with Booking No. EV RES-20250130-90.',1,'2025-01-30 14:25:29','EV RES-20250130-90','reservations'),
(44,'New reservation submitted with Booking No. GM RES-20250130-153.',1,'2025-01-30 14:27:58','GM RES-20250130-153','room_reservation'),
(45,'New reservation submitted with Booking No. GM RES-20250131-154.',1,'2025-01-31 04:08:54','GM RES-20250131-154','room_reservation'),
(46,'New reservation submitted with Booking No. EV RES-20250131-92.',1,'2025-01-31 06:31:14','EV RES-20250131-92','reservations'),
(47,'New reservation submitted with Booking No. GM RES-20250131-155.',1,'2025-01-31 06:33:22','GM RES-20250131-155','room_reservation'),
(48,'New reservation submitted with Booking No. EV RES-20250131-93.',1,'2025-01-31 08:39:01','EV RES-20250131-93','reservations'),
(49,'New reservation submitted with Booking No. GM RES-20250131-156.',1,'2025-01-31 09:00:29','GM RES-20250131-156','room_reservation'),
(50,'New reservation submitted with Booking No. EV RES-20250203-94.',1,'2025-02-03 11:39:52','EV RES-20250203-94','reservations'),
(51,'New reservation submitted with Booking No. EV RES-20250203-95.',1,'2025-02-03 11:41:57','EV RES-20250203-95','reservations'),
(52,'New reservation submitted with Booking No. GM RES-20250212-157.',1,'2025-02-12 00:20:55','GM RES-20250212-157','room_reservation'),
(53,'New reservation submitted with Booking No. GM RES-20250220-158.',1,'2025-02-19 23:36:23','GM RES-20250220-158','room_reservation'),
(54,'New reservation submitted with Booking No. GM RES-20250220-159.',1,'2025-02-19 23:56:04','GM RES-20250220-159','room_reservation'),
(55,'New reservation submitted with Booking No. EV RES-20250224-0001.',1,'2025-02-24 07:25:26','EV RES-20250224-0001','reservations'),
(56,'New reservation submitted with Booking No. GM RES-20250224-160.',1,'2025-02-24 07:27:29','GM RES-20250224-160','room_reservation'),
(57,'New reservation submitted with Booking No. GM RES-20250224-161.',0,'2025-02-24 07:41:11','GM RES-20250224-161','room_reservation'),
(58,'New reservation submitted with Booking No. EV RES-20250224-0002.',1,'2025-02-24 07:43:06','EV RES-20250224-0002','reservations'),
(60,'New reservation submitted with Booking No. GM RES-20250224-163.',0,'2025-02-24 08:33:41','GM RES-20250224-163','room_reservation'),
(61,'New reservation submitted with Booking No. EV RES-20250224-0003.',0,'2025-02-24 08:36:28','EV RES-20250224-0003','reservations'),
(62,'New reservation submitted with Booking No. GM RES-20250224-164.',0,'2025-02-24 09:18:42','GM RES-20250224-164','room_reservation'),
(63,'New reservation submitted with Booking No. GM RES-20250224-165.',0,'2025-02-24 09:31:30','GM RES-20250224-165','room_reservation'),
(64,'New reservation submitted with Booking No. GM RES-20250224-166.',0,'2025-02-24 09:32:52','GM RES-20250224-166','room_reservation'),
(65,'New reservation submitted with Booking No. GM RES-20250224-167.',0,'2025-02-24 09:34:11','GM RES-20250224-167','room_reservation'),
(66,'New reservation submitted with Booking No. GM RES-20250224-168.',0,'2025-02-24 09:35:56','GM RES-20250224-168','room_reservation'),
(67,'New reservation submitted with Booking No. GM RES-20250224-169.',0,'2025-02-24 09:36:37','GM RES-20250224-169','room_reservation'),
(68,'New reservation submitted with Booking No. GM RES-20250224-170.',0,'2025-02-24 09:37:38','GM RES-20250224-170','room_reservation'),
(69,'New reservation submitted with Booking No. EV RES-20250224-0004.',0,'2025-02-24 09:38:49','EV RES-20250224-0004','reservations'),
(70,'New reservation submitted with Booking No. EV RES-20250224-0005.',0,'2025-02-24 09:39:55','EV RES-20250224-0005','reservations'),
(71,'New reservation submitted with Booking No. EV RES-20250224-0006.',0,'2025-02-24 09:40:58','EV RES-20250224-0006','reservations'),
(72,'New reservation submitted with Booking No. EV RES-20250224-0007.',0,'2025-02-24 10:17:16','EV RES-20250224-0007','reservations'),
(73,'New reservation submitted with Booking No. EV RES-20250224-0008.',1,'2025-02-24 10:18:03','EV RES-20250224-0008','reservations'),
(74,'New reservation submitted with Booking No. EV RES-20250224-0009.',1,'2025-02-24 10:18:47','EV RES-20250224-0009','reservations'),
(75,'New reservation submitted with Booking No. EV RES-20250225-0010.',0,'2025-02-25 00:10:16','EV RES-20250225-0010','reservations'),
(76,'New reservation submitted with Booking No. EV RES-20250225-0010.',0,'2025-02-25 00:10:17','EV RES-20250225-0010','reservations'),
(77,'New reservation submitted with Booking No. EV RES-20250225-0011.',0,'2025-02-25 01:13:15','EV RES-20250225-0011','reservations'),
(78,'New reservation submitted with Booking No. EV RES-20250227-0012.',0,'2025-02-27 03:50:03','EV RES-20250227-0012','reservations'),
(79,'New reservation submitted with Booking No. EV RES-20250227-0013.',0,'2025-02-27 03:51:24','EV RES-20250227-0013','reservations'),
(80,'New reservation submitted with Booking No. GM RES-20250227-171.',1,'2025-02-27 03:55:58','GM RES-20250227-171','room_reservation'),
(81,'New reservation submitted with Booking No. GM RES-20250227-172.',1,'2025-02-27 04:22:15','GM RES-20250227-172','room_reservation'),
(82,'New reservation submitted with Booking No. EV RES-20250227-0014.',0,'2025-02-27 05:08:52','EV RES-20250227-0014','reservations'),
(83,'New reservation submitted with Booking No. GM RES-20250227-173.',0,'2025-02-27 05:10:08','GM RES-20250227-173','room_reservation'),
(84,'New reservation submitted with Booking No. EV RES-20250227-0015.',0,'2025-02-27 05:29:14','EV RES-20250227-0015','reservations'),
(85,'New reservation submitted with Booking No. GM RES-20250227-174.',0,'2025-02-27 05:32:09','GM RES-20250227-174','room_reservation'),
(86,'New reservation submitted with Booking No. GM RES-20250227-175.',0,'2025-02-27 05:32:59','GM RES-20250227-175','room_reservation'),
(87,'New reservation submitted with Booking No. EV RES-20250227-0016.',0,'2025-02-27 05:36:06','EV RES-20250227-0016','reservations'),
(88,'New reservation submitted with Booking No. EV RES-20250227-0017.',0,'2025-02-27 06:07:04','EV RES-20250227-0017','reservations'),
(89,'New reservation submitted with Booking No. EV RES-20250227-0018.',0,'2025-02-27 06:26:40','EV RES-20250227-0018','reservations'),
(90,'New reservation submitted with Booking No. EV RES-20250227-0019.',1,'2025-02-27 08:08:57','EV RES-20250227-0019','reservations'),
(91,'New reservation submitted with Booking No. GM RES-20250227-176.',1,'2025-02-27 08:09:36','GM RES-20250227-176','room_reservation'),
(92,'New reservation submitted with Booking No. GM RES-20250303-177.',0,'2025-03-03 06:54:26','GM RES-20250303-177','room_reservation'),
(93,'New reservation submitted with Booking No. EV RES-20250303-0020.',0,'2025-03-03 06:58:33','EV RES-20250303-0020','reservations'),
(94,'New reservation submitted with Booking No. EV RES-20250303-0021.',0,'2025-03-03 07:00:42','EV RES-20250303-0021','reservations'),
(95,'New reservation submitted with Booking No. EV RES-20250303-0022.',0,'2025-03-03 07:19:45','EV RES-20250303-0022','reservations'),
(96,'New reservation submitted with Booking No. EV RES-20250304-0023.',0,'2025-03-04 03:34:07','EV RES-20250304-0023','reservations'),
(97,'New reservation submitted with Booking No. GM RES-20250309-178.',0,'2025-03-09 10:12:59','GM RES-20250309-178','room_reservation'),
(98,'New reservation submitted with Booking No. GM RES-20250309-179.',0,'2025-03-09 10:19:40','GM RES-20250309-179','room_reservation'),
(99,'New reservation submitted with Booking No. EV RES-20250309-0024.',0,'2025-03-09 11:58:21','EV RES-20250309-0024','reservations'),
(100,'New reservation submitted with Booking No. EV RES-20250309-0024.',0,'2025-03-09 11:58:48','EV RES-20250309-0024','reservations'),
(101,'New reservation submitted with Booking No. GM RES-20250309-180.',0,'2025-03-09 12:20:11','GM RES-20250309-180','room_reservation'),
(102,'New reservation submitted with Booking No. EV RES-20250314-0025.',1,'2025-03-14 08:12:06','EV RES-20250314-0025','reservations'),
(103,'New reservation submitted with Booking No. GM RES-20250314-181.',1,'2025-03-14 08:13:51','GM RES-20250314-181','room_reservation');
/*!40000 ALTER TABLE `admin_notifications` ENABLE KEYS */;

--
-- Table structure for table `banguet`
--

DROP TABLE IF EXISTS `banguet`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `banguet` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(500) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banguet`
--

/*!40000 ALTER TABLE `banguet` DISABLE KEYS */;
INSERT INTO `banguet` VALUES
(3,'IMG_70840.png','THEATER TYPE','In this type of setup, rows of rectangle meeting tables or banquet tables with skirting and banquet chairs are facing a stage or screen. This style is ideal for events where attendees will be sitting and watching for an extended period.'),
(9,'IMG_69154.png','BOARDROOM TYPE','It&#039;s referred to as the boardroom setup because it looks like all the standard boardrooms and conference rooms in corporate office spaces. If you have the space in your hotel, a boardroom setup in a smaller banquet hall is ideal as a standing de'),
(10,'IMG_99683.png','U-SHAPE TYPE','U-shaped floor plans layout tables and seating to form a &quot;U&quot; toward the front of the room where the speaker will lead a discussion. U-shaped floor plans are good for smaller gatherings in rectangle-shaped rooms.'),
(11,'IMG_90306.png','WEDDING STYLE','A banquet is a formal meal held for a large group of people. Banquets are typically held for special occasions like wedding receptions, recognition ceremonies, or large conferences. Many different banquet styles exist including buffet, reception, caf'),
(12,'IMG_93068.png','HERRING BONE TYPE','This style is very similar to Classroom, however with a Herringbone seating arrangement, each consecutive row of chairs and tables are angled inwards. Positives: – All of the seats are angled inward towards the podium. – All of the seats are facing f'),
(13,'IMG_87503.png','HOLLOW SQUARE TYPE','The hollow square layout is similar to the u-shape floor plan but simply closes off the fourth side to form a closed square or rectangle. It also has an open space in the middle of the table.'),
(14,'IMG_23903.png','CLASSROOM TYPE','The classroom setup is a simple and easy setup with rows of rectangular tables and chairs on either side. This setup works for a banquet event with a speaker. That said, it can also be used for a banquet that is devoted to the full course meal and socializing with the other guests.'),
(15,'IMG_64307.png','T-SHAPE TYPE','This type of seating is followed in conferences, where the top table is laid down and there is one spring attached with the top table.');
/*!40000 ALTER TABLE `banguet` ENABLE KEYS */;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `chat_messages` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `sender` enum('user','admin') NOT NULL,
  `message` text NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `timestamp` datetime DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `chat_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_reg` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_messages`
--

/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` VALUES
(76,'user','','images/chat/add.JPG','2025-01-25 01:34:54',29,1),
(77,'admin','okay',NULL,'2025-01-25 01:35:11',29,1),
(78,'user','hi',NULL,'2025-01-25 17:20:19',29,1),
(79,'admin','hello',NULL,'2025-01-25 17:20:28',29,1),
(80,'user','hi',NULL,'2025-01-26 12:12:34',30,1),
(81,'user','','images/chat/add.JPG','2025-01-26 12:13:24',30,1),
(82,'user','hi',NULL,'2025-01-26 22:48:44',29,1),
(83,'user','Hi',NULL,'2025-01-27 01:44:39',29,1),
(84,'user','Hello po',NULL,'2025-01-27 08:05:45',29,1),
(85,'user','Hi',NULL,'2025-01-28 04:59:45',34,1),
(86,'admin','ollrH',NULL,'2025-01-28 05:04:07',34,1),
(87,'user','hi',NULL,'2025-01-30 22:48:26',29,1),
(88,'admin','hello',NULL,'2025-01-30 22:48:36',29,1),
(89,'user','','images/chat/IMG_2235.jpeg','2025-02-24 07:43:32',34,1),
(90,'user','','images/chat/hostel.JPG','2025-02-24 11:43:59',30,1),
(91,'user','HIgh',NULL,'2025-02-28 05:23:53',44,1),
(92,'user','Hi! I booked EV RES-20250315-0027 for March 30, 8:00 AM - 10:00 AM. Can it be approved ASAP? It\'s a rush event. Thanks!',NULL,'2025-03-15 10:27:54',29,1),
(93,'admin','Hi! I\'ll check your request now. Please wait a moment.',NULL,'2025-03-15 10:28:19',29,1),
(94,'admin','It\'s under review. If all is good, we’ll approve it shortly.',NULL,'2025-03-15 10:28:28',29,1),
(95,'user','Thanks!',NULL,'2025-03-15 10:28:40',29,1),
(96,'admin','No problem! I’ll update you soon. 😊',NULL,'2025-03-15 10:28:56',29,0),
(97,'user','okay',NULL,'2025-03-15 10:29:05',29,1),
(98,'user','hi can someone assist me?',NULL,'2025-03-15 10:29:45',43,1),
(99,'user','hi can someone assist me?',NULL,'2025-03-15 10:30:30',34,1),
(100,'user','Good day Admin',NULL,'2025-03-16 09:22:07',44,1);
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;

--
-- Table structure for table `contact_details`
--

DROP TABLE IF EXISTS `contact_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `contact_details` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `address` varchar(50) NOT NULL,
  `gmap` varchar(100) NOT NULL,
  `pn1` bigint(20) NOT NULL,
  `pn2` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `fb` varchar(100) NOT NULL,
  `iframe` varchar(300) NOT NULL,
  PRIMARY KEY (`sr_no`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contact_details`
--

/*!40000 ALTER TABLE `contact_details` DISABLE KEYS */;
INSERT INTO `contact_details` VALUES
(1,'3J8G MFC, Nasugbu, Batangas','https://maps.app.goo.gl/kdGkPGPSZvNGX2ur9',908754767,'4355566','hostel.nasugbu@g.batstate-u.edu.ph','https://web.facebook.com','https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d247691.37575470193!2d120.626131!3d14.066679!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x33bd96a403666c7d:0x397173d7eb8f7cf9!2sBatangas State University, Nasugbu Campus!5e0!3m2!1sen!2sph!4v1725632299713!5m2!1sen!2sph');
/*!40000 ALTER TABLE `contact_details` ENABLE KEYS */;

--
-- Table structure for table `facilities`
--

DROP TABLE IF EXISTS `facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `facilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `icon` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(550) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `facilities`
--

/*!40000 ALTER TABLE `facilities` DISABLE KEYS */;
INSERT INTO `facilities` VALUES
(12,'IMG_73410.svg','TV','Enjoy your favorite shows, movies, and entertainment in the comfort of your room or the shared lounge area. Our televisions are equipped with cable channels and clear displays, ensuring a relaxing and enjoyable viewing experience for all our guests. Perfect for unwinding after a busy day or catching up on the latest news and events.'),
(13,'IMG_43730.svg','WIFI','Stay connected during your stay with our reliable, high-speed WiFi. Whether you\'re catching up on work, streaming your favorite shows, or staying in touch with loved ones, our internet connection ensures a seamless online experience. Available in all rooms and common areas for your convenience, free of charge!'),
(20,'IMG_27868.svg','AIRCON','Experience ultimate comfort with our air-conditioned rooms, designed to keep you cool and relaxed throughout your stay. Whether you\'re escaping the summer heat or just want a refreshing atmosphere, our air conditioning ensures a pleasant and cozy environment for every guest.'),
(21,'IMG_95046.svg','HEATER','Our hostel provides high-quality heating systems in all rooms to ensure you stay cozy during colder months. Whether you&#039;re relaxing after a day of exploring or enjoying a peaceful night&#039;s sleep, our heaters maintain the perfect temperature for your comfort.'),
(24,'IMG_46915.svg','STATIONARY BIKE','Perfect for guests who want to stay active during their stay, this exercise bike features adjustable resistance levels to suit different fitness goals. Whether you&#039;re aiming for a light warm-up or an intense cardio session, the stationary bike provides a comfortable and efficient way to work out.');
/*!40000 ALTER TABLE `facilities` ENABLE KEYS */;

--
-- Table structure for table `features`
--

DROP TABLE IF EXISTS `features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `features` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `features`
--

/*!40000 ALTER TABLE `features` DISABLE KEYS */;
INSERT INTO `features` VALUES
(20,'2 Extra Single Bed'),
(21,'5 Single Beds'),
(22,'2 Queen Size Bed'),
(23,'12 Double-Deck Beds'),
(24,'3 Extra Single Beds');
/*!40000 ALTER TABLE `features` ENABLE KEYS */;

--
-- Table structure for table `function_room_reviews`
--

DROP TABLE IF EXISTS `function_room_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `function_room_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` between 1 and 5),
  `review` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `reservation_id` (`reservation_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `function_room_reviews_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `function_room_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_reg` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `function_room_reviews`
--

/*!40000 ALTER TABLE `function_room_reviews` DISABLE KEYS */;
INSERT INTO `function_room_reviews` VALUES
(28,111,43,5,'Excellent service, highly recommended!','2025-03-09 11:08:48');
/*!40000 ALTER TABLE `function_room_reviews` ENABLE KEYS */;

--
-- Table structure for table `hidden_users`
--

DROP TABLE IF EXISTS `hidden_users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hidden_users` (
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hidden_users`
--

/*!40000 ALTER TABLE `hidden_users` DISABLE KEYS */;
INSERT INTO `hidden_users` VALUES
(25),
(29);
/*!40000 ALTER TABLE `hidden_users` ENABLE KEYS */;

--
-- Table structure for table `hostel`
--

DROP TABLE IF EXISTS `hostel`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hostel` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(150) NOT NULL,
  PRIMARY KEY (`sr_no`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hostel`
--

/*!40000 ALTER TABLE `hostel` DISABLE KEYS */;
INSERT INTO `hostel` VALUES
(6,'IMG_36905.png'),
(7,'IMG_88715.png'),
(11,'IMG_89818.jpg');
/*!40000 ALTER TABLE `hostel` ENABLE KEYS */;

--
-- Table structure for table `liabilities`
--

DROP TABLE IF EXISTS `liabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `liabilities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservation_no` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `notes` text DEFAULT NULL,
  `date_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `liabilities`
--

/*!40000 ALTER TABLE `liabilities` DISABLE KEYS */;
/*!40000 ALTER TABLE `liabilities` ENABLE KEYS */;

--
-- Table structure for table `messages`
--

DROP TABLE IF EXISTS `messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `messages` (
  `msg_id` int(11) NOT NULL AUTO_INCREMENT,
  `incoming_msg_id` int(255) NOT NULL,
  `outgoing_msg_id` int(255) NOT NULL,
  `msg` varchar(1000) NOT NULL,
  PRIMARY KEY (`msg_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `messages`
--

/*!40000 ALTER TABLE `messages` DISABLE KEYS */;
INSERT INTO `messages` VALUES
(2,22,22,'test'),
(3,23,22,'test'),
(4,23,22,'asdfg'),
(5,0,24,'fff');
/*!40000 ALTER TABLE `messages` ENABLE KEYS */;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `notifications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_user_id` (`user_id`),
  CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `user_reg` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=355 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES
(230,29,'Your reservation with Booking No. GM RES-20250125-140 has been submitted successfully.',1,'2025-01-25 01:33:54'),
(231,29,'Your reservation with Booking No. GM RES-20250125-140 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-25 01:34:19'),
(232,29,'Your reservation with Booking No. GM RES-20250125-141 has been submitted successfully.',1,'2025-01-25 02:43:14'),
(233,29,'Your reservation with Booking No. GM RES-20250125-142 has been submitted successfully.',1,'2025-01-25 12:19:14'),
(234,29,'Your reservation with Booking No. GM RES-20250125-142 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-25 12:19:36'),
(235,29,'Your reservation with Booking No. GM RES-20250125-143 has been submitted successfully.',1,'2025-01-25 12:48:07'),
(236,29,'Your reservation with Booking No. GM RES-20250125-143 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-25 12:48:23'),
(237,29,'Your reservation with Booking No. GM RES-20250125-140 has been updated. Status changed to: <span style=\'color: red;\'>Denied</span>',1,'2025-01-25 17:23:51'),
(238,29,'Your reservation with Booking No. GM RES-20250125-140 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-25 17:32:28'),
(239,29,'You have a new liability. Click here to view details.',1,'2025-01-26 12:15:00'),
(240,29,'Your reservation with Booking No. GM RES-20250126-144 has been submitted successfully.',1,'2025-01-26 12:27:47'),
(241,29,'You have a new liability. Click here to view details.',1,'2025-01-26 22:45:15'),
(242,29,'Your reservation with Booking No. GM RES-20250127-145 has been submitted successfully.',1,'2025-01-27 08:05:00'),
(243,29,'Your reservation with Booking No. EV RES-20250127-1 has been submitted successfully.',1,'2025-01-27 12:34:23'),
(244,29,'Your reservation with Booking No. EV RES-20250127-1 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-27 12:35:27'),
(245,29,'Your reservation with Booking No. EV RES-20250127-1 has been updated. Payment status updated to: <span style=\'color: green;\'>PAID</span>',1,'2025-01-27 12:35:27'),
(246,29,'Your reservation with Booking No. GM RES-20250128-146 has been submitted successfully.',1,'2025-01-28 04:57:04'),
(247,34,'Your reservation with Booking No. EV RES-20250128-81 has been submitted successfully.',1,'2025-01-28 04:58:34'),
(248,29,'Your reservation with Booking No. EV RES-20250128-82 has been submitted successfully.',1,'2025-01-28 04:59:10'),
(249,34,'Your reservation with Booking No. GM RES-20250128-147 has been submitted successfully.',1,'2025-01-28 05:05:02'),
(250,34,'Your reservation with Booking No. GM RES-20250128-147 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-28 05:06:11'),
(251,34,'Your reservation with Booking No. GM RES-20250128-147 has been updated. Payment status updated to: <span style=\'color: green;\'>PAID</span>',1,'2025-01-28 05:06:11'),
(252,32,'Your reservation with Booking No. EV RES-20250128-83 has been submitted successfully.',0,'2025-01-28 09:42:18'),
(253,30,'Your reservation with Booking No. EV RES-20250128-84 has been submitted successfully.',1,'2025-01-28 11:23:25'),
(254,30,'Your reservation with Booking No. GM RES-20250128-148 has been submitted successfully.',1,'2025-01-28 11:32:33'),
(255,29,'Your reservation with Booking No. EV RES-20250128-85 has been submitted successfully.',1,'2025-01-28 11:35:15'),
(256,29,'Your reservation with Booking No. GM RES-20250128-149 has been submitted successfully.',1,'2025-01-28 11:36:47'),
(257,32,'Your reservation with Booking No. EV RES-20250128-83 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',0,'2025-01-28 11:39:40'),
(258,34,'Your reservation with Booking No. EV RES-20250128-81 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-28 11:44:29'),
(259,32,'Your reservation with Booking No. GM RES-20250128-150 has been submitted successfully.',0,'2025-01-28 11:46:36'),
(260,32,'Your reservation with Booking No. GM RES-20250128-150 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',0,'2025-01-28 11:47:21'),
(261,30,'Your reservation with Booking No. GM RES-20250128-151 has been submitted successfully.',1,'2025-01-28 12:17:00'),
(262,35,'Your reservation with Booking No. EV RES-20250128-84 has been submitted successfully.',0,'2025-01-28 12:17:03'),
(263,35,'Your reservation with Booking No. EV RES-20250128-84 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',0,'2025-01-28 12:18:47'),
(264,35,'Your reservation with Booking No. EV RES-20250128-84 has been updated. Payment status updated to: <span style=\'color: green;\'>PAID</span>',0,'2025-01-28 12:18:47'),
(265,30,'Your reservation with Booking No. EV RES-20250128-87 has been submitted successfully.',1,'2025-01-28 12:28:42'),
(266,30,'Your reservation with Booking No. EV RES-20250128-88 has been submitted successfully.',1,'2025-01-28 13:18:59'),
(267,34,'Your reservation with Booking No. EV RES-20250129-89 has been submitted successfully.',1,'2025-01-29 00:55:16'),
(268,34,'Your reservation with Booking No. EV RES-20250129-89 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',0,'2025-01-29 03:00:44'),
(269,34,'You have a new liability. Click here to view details.',0,'2025-01-29 16:17:29'),
(270,29,'Your reservation with Booking No. EV RES-20250130-90 has been submitted successfully.',1,'2025-01-29 19:05:20'),
(271,29,'Your reservation with Booking No. GM RES-20250125-141 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-29 19:23:59'),
(273,30,'Your reservation with Booking No. GM RES-20250128-151 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-29 20:29:53'),
(274,30,'Your reservation with Booking No. GM RES-20250128-151 has been updated. Payment status updated to: <span style=\'color: green;\'>PAID</span>',1,'2025-01-29 20:29:53'),
(275,29,'Your reservation with Booking No. GM RES-20250130-152 has been submitted successfully.',1,'2025-01-29 23:47:52'),
(276,29,'You have a new liability. Click here to view details.',1,'2025-01-29 23:49:39'),
(277,30,'Your reservation with Booking No. EV RES-20250128-87 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-01-30 12:02:44'),
(278,30,'Your reservation with Booking No. EV RES-20250130-90 has been submitted successfully.',1,'2025-01-30 14:25:29'),
(279,30,'Your reservation with Booking No. GM RES-20250130-153 has been submitted successfully.',1,'2025-01-30 14:27:58'),
(280,30,'Your reservation with Booking No. GM RES-20250131-154 has been submitted successfully.',1,'2025-01-31 04:08:54'),
(281,34,'Your reservation with Booking No. EV RES-20250131-92 has been submitted successfully.',0,'2025-01-31 06:31:14'),
(282,34,'Your reservation with Booking No. EV RES-20250131-92 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',0,'2025-01-31 06:32:09'),
(283,34,'Your reservation with Booking No. EV RES-20250131-92 has been updated. Payment status updated to: <span style=\'color: green;\'>PAID</span>',0,'2025-01-31 06:32:09'),
(284,34,'Your reservation with Booking No. GM RES-20250131-155 has been submitted successfully.',0,'2025-01-31 06:33:22'),
(285,34,'Your reservation with Booking No. GM RES-20250131-155 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',0,'2025-01-31 06:33:45'),
(286,34,'Your reservation with Booking No. GM RES-20250131-155 has been updated. Payment status updated to: <span style=\'color: green;\'>PAID</span>',0,'2025-01-31 06:33:45'),
(287,30,'Your reservation with Booking No. EV RES-20250131-93 has been submitted successfully.',1,'2025-01-31 08:39:01'),
(288,30,'Your reservation with Booking No. GM RES-20250131-156 has been submitted successfully.',1,'2025-01-31 09:00:29'),
(289,30,'Your reservation with Booking No. EV RES-20250131-93 has been updated. Status changed to: <span style=\'color: gray;\'>Canceled</span>',1,'2025-01-31 09:14:24'),
(290,29,'Your reservation with Booking No. EV RES-20250203-94 has been submitted successfully.',1,'2025-02-03 11:39:52'),
(291,30,'Your reservation with Booking No. EV RES-20250203-95 has been submitted successfully.',1,'2025-02-03 11:41:57'),
(292,30,'Your reservation with Booking No. EV RES-20250130-90 has been updated. Status changed to: <span style=\'color: green;\'>Approved</span>',1,'2025-02-03 15:49:08'),
(293,29,'You have a new liability. Click here to view details.',1,'2025-02-08 00:01:15'),
(294,34,'Your reservation with Booking No. GM RES-20250212-157 has been submitted successfully.',1,'2025-02-12 00:20:55'),
(295,29,'Your reservation with Booking No. GM RES-20250220-158 has been submitted successfully.',1,'2025-02-19 23:36:23'),
(296,29,'Your reservation with Booking No. GM RES-20250220-159 has been submitted successfully.',0,'2025-02-19 23:56:04'),
(297,30,'Your reservation with Booking No. EV RES-20250224-0001 has been submitted successfully.',1,'2025-02-24 07:25:26'),
(298,30,'Your reservation with Booking No. GM RES-20250224-160 has been submitted successfully.',1,'2025-02-24 07:27:29'),
(299,34,'Your reservation with Booking No. GM RES-20250224-161 has been submitted successfully.',0,'2025-02-24 07:41:11'),
(300,34,'Your reservation with Booking No. EV RES-20250224-0002 has been submitted successfully.',0,'2025-02-24 07:43:06'),
(301,34,'Your reservation with Booking No. GM RES-20250224-162 has been submitted successfully.',0,'2025-02-24 07:50:47'),
(302,30,'Your reservation with Booking No. GM RES-20250224-163 has been submitted successfully.',1,'2025-02-24 08:33:41'),
(303,30,'Your reservation with Booking No. EV RES-20250224-0003 has been submitted successfully.',1,'2025-02-24 08:36:28'),
(304,30,'Your reservation with Booking No. GM RES-20250224-164 has been submitted successfully.',1,'2025-02-24 09:18:42'),
(305,34,'Your reservation with Booking No. GM RES-20250224-165 has been submitted successfully.',0,'2025-02-24 09:31:30'),
(306,34,'Your reservation with Booking No. GM RES-20250224-166 has been submitted successfully.',0,'2025-02-24 09:32:52'),
(307,34,'Your reservation with Booking No. GM RES-20250224-167 has been submitted successfully.',0,'2025-02-24 09:34:11'),
(308,34,'Your reservation with Booking No. GM RES-20250224-168 has been submitted successfully.',0,'2025-02-24 09:35:56'),
(309,34,'Your reservation with Booking No. GM RES-20250224-169 has been submitted successfully.',0,'2025-02-24 09:36:37'),
(310,34,'Your reservation with Booking No. GM RES-20250224-170 has been submitted successfully.',0,'2025-02-24 09:37:38'),
(311,34,'Your reservation with Booking No. EV RES-20250224-0004 has been submitted successfully.',0,'2025-02-24 09:38:49'),
(312,34,'Your reservation with Booking No. EV RES-20250224-0005 has been submitted successfully.',0,'2025-02-24 09:39:55'),
(313,34,'Your reservation with Booking No. EV RES-20250224-0006 has been submitted successfully.',0,'2025-02-24 09:40:58'),
(314,34,'Your reservation with Booking No. EV RES-20250224-0007 has been submitted successfully.',1,'2025-02-24 10:17:16'),
(315,34,'Your reservation with Booking No. EV RES-20250224-0008 has been submitted successfully.',1,'2025-02-24 10:18:03'),
(316,34,'Your reservation with Booking No. EV RES-20250224-0009 has been submitted successfully.',1,'2025-02-24 10:18:47'),
(317,29,'Your reservation with Booking No. EV RES-20250225-0010 has been submitted successfully.',0,'2025-02-25 00:10:16'),
(318,29,'Your reservation with Booking No. EV RES-20250225-0010 has been submitted successfully.',0,'2025-02-25 00:10:17'),
(319,29,'Your reservation with Booking No. EV RES-20250225-0011 has been submitted successfully.',0,'2025-02-25 01:13:15'),
(320,30,'Your reservation with Booking No. EV RES-20250227-0012 has been submitted successfully.',1,'2025-02-27 03:50:03'),
(321,34,'Your reservation with Booking No. EV RES-20250227-0013 has been submitted successfully.',1,'2025-02-27 03:51:24'),
(322,30,'Your reservation with Booking No. GM RES-20250227-171 has been submitted successfully.',1,'2025-02-27 03:55:58'),
(323,34,'Your reservation with Booking No. GM RES-20250227-172 has been submitted successfully.',1,'2025-02-27 04:22:15'),
(324,43,'Your reservation with Booking No. EV RES-20250227-0014 has been submitted successfully.',1,'2025-02-27 05:08:52'),
(325,43,'Your reservation with Booking No. GM RES-20250227-173 has been submitted successfully.',1,'2025-02-27 05:10:08'),
(326,43,'Your reservation with Booking No. EV RES-20250227-0015 has been submitted successfully.',0,'2025-02-27 05:29:14'),
(327,44,'Your reservation with Booking No. GM RES-20250227-174 has been submitted successfully.',0,'2025-02-27 05:32:09'),
(328,44,'Your reservation with Booking No. GM RES-20250227-175 has been submitted successfully.',0,'2025-02-27 05:32:59'),
(329,44,'Your reservation with Booking No. EV RES-20250227-0016 has been submitted successfully.',0,'2025-02-27 05:36:06'),
(330,44,'Your reservation with Booking No. EV RES-20250227-0017 has been submitted successfully.',0,'2025-02-27 06:07:04'),
(331,44,'Your reservation with Booking No. EV RES-20250227-0018 has been submitted successfully.',0,'2025-02-27 06:26:40'),
(332,30,'Your reservation with Booking No. EV RES-20250227-0019 has been submitted successfully.',1,'2025-02-27 08:08:57'),
(333,30,'Your reservation with Booking No. GM RES-20250227-176 has been submitted successfully.',1,'2025-02-27 08:09:36'),
(334,44,'Your reservation with Booking No. GM RES-20250303-177 has been submitted successfully.',0,'2025-03-03 06:54:26'),
(335,44,'Your reservation with Booking No. EV RES-20250303-0020 has been submitted successfully.',0,'2025-03-03 06:58:33'),
(336,30,'Your reservation with Booking No. EV RES-20250303-0021 has been submitted successfully.',1,'2025-03-03 07:00:42'),
(337,44,'Your reservation with Booking No. EV RES-20250303-0022 has been submitted successfully.',1,'2025-03-03 07:19:45'),
(338,30,'Your reservation with Booking No. EV RES-20250304-0023 has been submitted successfully.',1,'2025-03-04 03:34:07'),
(339,29,'Your reservation with Booking No. GM RES-20250309-178 has been submitted successfully.',0,'2025-03-09 10:12:59'),
(340,29,'Your reservation with Booking No. GM RES-20250309-179 has been submitted successfully.',0,'2025-03-09 10:19:40'),
(341,29,'Your reservation with Booking No. EV RES-20250309-0024 has been submitted successfully.',0,'2025-03-09 11:58:21'),
(342,30,'Your reservation with Booking No. EV RES-20250309-0024 has been submitted successfully.',1,'2025-03-09 11:58:48'),
(343,29,'Your reservation with Booking No. GM RES-20250309-180 has been submitted successfully.',0,'2025-03-09 12:20:11'),
(344,30,'Your reservation with Booking No. EV RES-20250314-0025 has been submitted successfully.',1,'2025-03-14 08:12:06'),
(345,30,'Your reservation with Booking No. GM RES-20250314-181 has been submitted successfully.',1,'2025-03-14 08:13:51'),
(346,43,'Your reservation with Booking No. EV RES-20250315-0026 has been submitted successfully.',0,'2025-03-15 08:01:43'),
(347,43,'Your reservation with Booking No. GM RES-20250315-182 has been submitted successfully.',1,'2025-03-15 08:03:29'),
(348,34,'Your reservation with Booking No. GM RES-20250315-183 has been submitted successfully.',0,'2025-03-15 08:05:16'),
(349,34,'Your reservation with Booking No. GM RES-20250315-184 has been submitted successfully.',0,'2025-03-15 08:08:19'),
(350,29,'Your reservation with Booking No. EV RES-20250315-0027 has been submitted successfully.',0,'2025-03-15 08:10:45'),
(351,30,'You have a new liability. Click here to view details.',1,'2025-03-15 08:56:13'),
(352,44,'You have a new liability. Click here to view details.',0,'2025-03-15 08:57:18'),
(353,30,'You have a new liability. Click here to view details.',1,'2025-03-15 08:57:46'),
(354,44,'Your reservation with Booking No. EV RES-20250316-0028 has been submitted successfully.',0,'2025-03-16 08:34:20');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;

--
-- Table structure for table `request`
--

DROP TABLE IF EXISTS `request`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `request` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `request`
--

/*!40000 ALTER TABLE `request` DISABLE KEYS */;
INSERT INTO `request` VALUES
(1,'Rectangular Table'),
(2,'Round Table'),
(3,'Basic Sound System'),
(4,'Mono Block Chair'),
(5,'Projector Screen');
/*!40000 ALTER TABLE `request` ENABLE KEYS */;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `function_no` varchar(4) NOT NULL,
  `date` date NOT NULL,
  `full_name` varchar(255) NOT NULL,
  `department` varchar(255) NOT NULL,
  `purpose` text NOT NULL,
  `room_type` varchar(255) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `doe` date NOT NULL,
  `toe` time NOT NULL,
  `end_of_event` time NOT NULL,
  `nop` int(11) NOT NULL,
  `vsetup` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `remarks` text DEFAULT NULL,
  `miscellaneous` text DEFAULT NULL,
  `banquet_type` varchar(255) NOT NULL,
  `booking_no` varchar(255) NOT NULL,
  `status` enum('Pending','Approved','Denied','Canceled') NOT NULL DEFAULT 'Pending',
  `payment_status` varchar(10) NOT NULL DEFAULT 'UNPAID',
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_doe_toe` (`doe`,`toe`)
) ENGINE=InnoDB AUTO_INCREMENT=126 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES
(100,34,'0005','2025-02-24','Roica Ellao','Cvf',' D f','ROOM D',' Gg ','2025-03-19','01:39:00','16:39:00',60,'Hrn','mariaroicalouisse.ellao@g.batstate-u.edu.ph','09940677596','','','THEATER TYPE','EV RES-20250224-0005','Approved','PAID','IMG_2153.png','2025-02-25 08:14:43','2025-02-27 07:39:22',0),
(101,34,'0006','2025-02-24','Roica Ellao','Hebe',' Dhr','ROOM C',' Frb','2031-02-24','17:40:00','10:44:00',30,'Bdbd','mariaroicalouisse.ellao@g.batstate-u.edu.ph','09940677596','','','HERRING BONE TYPE','EV RES-20250224-0006','Denied','PAID','IMG_2231.jpeg','2025-02-25 08:14:43','2025-02-27 05:20:45',0),
(102,34,'0007','2025-02-24','Roica Ellao','Jsns',' Jnxm','ROOM C','Jzizn','2025-03-19','18:16:00','06:17:00',30,'Sijx','mariaroicalouisse.ellao@g.batstate-u.edu.ph','09940677596','','','CLASSROOM TYPE','EV RES-20250224-0007','Denied','PAID','IMG_2221.jpeg','2025-02-25 08:14:43','2025-02-27 05:20:47',0),
(103,34,'0008','2025-02-24','Roica Ellao','Dci','Anx','ROOM B',' Jxk','2025-03-10','18:17:00','18:23:00',50,'Isns','mariaroicalouisse.ellao@g.batstate-u.edu.ph','09940677596','','','HERRING BONE TYPE','EV RES-20250224-0008','Canceled','UNPAID','IMG_2492.png','2025-02-25 08:14:43','2025-03-04 03:38:12',0),
(104,34,'0009','2025-02-24','Roica Ellao','Ksnd','Nenjd','ROOM A','Nejnd','2025-03-10','07:59:00','19:32:00',60,'Iwhidj','mariaroicalouisse.ellao@g.batstate-u.edu.ph','09940677596','','','U-SHAPE TYPE','EV RES-20250224-0009','Pending','UNPAID','IMG_2492.png','2025-02-25 08:14:43','2025-02-27 05:17:49',0),
(105,29,'0010','2025-02-25','Emmanuel Laparan','CICS','Anything','ROOM C','Career-Day','2025-02-28','08:01:00','11:09:00',30,'Theater','erllaparan06@gmail.com','9087547679','','Rectangular Table, Basic Sound System, Mono Block Chair, Projector Screen','T-SHAPE TYPE','EV RES-20250225-0010','Denied','UNPAID',NULL,'2025-02-25 08:14:43','2025-03-09 10:22:23',1),
(106,29,'0010','2025-02-25','Emmanuel Laparan','CICS','Anything','ROOM C','Career-Day','2025-02-28','08:01:00','11:09:00',30,'Theater','erllaparan06@gmail.com','9087547679','','Rectangular Table, Basic Sound System, Mono Block Chair, Projector Screen','T-SHAPE TYPE','EV RES-20250225-0010','Pending','UNPAID',NULL,'2025-02-25 08:14:43','2025-02-25 08:14:43',0),
(107,29,'0011','2025-02-25','Emmanuel Laparan','CICS','wer','ROOM E','sdf','2025-03-03','09:12:00','14:13:00',50,'Theater','erllaparan06@gmail.com','9087547679','','Rectangular Table','BOARDROOM TYPE','EV RES-20250225-0011','Pending','UNPAID',NULL,'2025-02-25 08:14:43','2025-02-25 08:14:43',0),
(108,30,'0012','2025-02-27','Francis Dave Laparan','fff','ffff','ROOM E, ROOM D','fff','2025-03-01','06:21:00','07:22:00',110,'ggg','erllaparan07@gmail.com','09129098657','ggg','Rectangular Table, Basic Sound System','THEATER TYPE','EV RES-20250227-0012','Canceled','PAID','Reg.JPG','2025-02-27 03:50:03','2025-02-27 09:32:45',1),
(109,34,'0013','2025-02-27','Roica Ellao','MAIN','NIAM','ROOM B, ROOM A','QWERTT','2025-02-25','12:50:00','20:50:00',110,'Bahzns','mariaroicalouisse.ellao@g.batstate-u.edu.ph','09940677596','','Rectangular Table, Round Table, Basic Sound System, Mono Block Chair, Projector Screen','HERRING BONE TYPE','EV RES-20250227-0013','Approved','PAID','IMG_2314.jpeg','2025-02-27 03:51:24','2025-02-27 05:28:49',0),
(110,43,'0014','2025-02-27','Aaron','Majka',' Sksl','ROOM C, ROOM B','Makks','2025-03-11','13:08:00','20:08:00',80,'Msks','roicanix@gmail.com','09940677514','','Basic Sound System, Projector Screen','T-SHAPE TYPE','EV RES-20250227-0014','Approved','UNPAID',NULL,'2025-02-27 05:08:52','2025-02-27 05:12:18',0),
(111,43,'0015','2025-02-27','Aaron','CICS','KANSK','ROOM C, ROOM B, ROOM A','JAISIS','2025-03-02','07:00:00','12:00:00',140,'Makanns','roicanix@gmail.com','09940677514','','Basic Sound System, Mono Block Chair, Projector Screen','THEATER TYPE','EV RES-20250227-0015','Approved','UNPAID',NULL,'2025-02-27 05:29:14','2025-02-27 05:31:52',0),
(112,44,'0016','2025-02-27','Jack Ender','Jeros2Pharmacy','Birthday Celebration','ROOM C, ROOM B, ROOM A','Jeros Birthday','2025-03-14','09:01:00','13:01:00',140,'T-Shape','izarjamesf28@gmail.com','09919463805','','Rectangular Table, Basic Sound System, Mono Block Chair, Projector Screen','T-SHAPE TYPE','EV RES-20250227-0016','Approved','PAID','rimuru.jpg','2025-02-27 05:36:06','2025-02-27 06:32:39',0),
(114,44,'0018','2025-02-27','Jack Ender','kahit ano','asdf','ROOM E, ROOM C, ROOM B','KAHIT ANO','2025-03-18','08:25:00','16:25:00',130,'Classroom','izarjamesf28@gmail.com','09919463805','','Mono Block Chair','CLASSROOM TYPE','EV RES-20250227-0018','Canceled','UNPAID',NULL,'2025-02-27 06:26:40','2025-02-27 06:34:48',0),
(115,30,'0019','2025-02-27','Francis Dave Laparan','dd','dd','ROOM D','ddd','2025-03-08','09:12:00','06:15:00',60,'dddd','erllaparan07@gmail.com','09129098657','dddd','Rectangular Table, Basic Sound System','THEATER TYPE','EV RES-20250227-0019','Canceled','UNPAID',NULL,'2025-02-27 08:08:57','2025-03-20 03:51:03',1),
(116,44,'0020','2025-03-03','Jack Ender','Dot Company ','Celebration ','ROOM D, ROOM C','Celebration ','2025-03-02','08:00:00','12:00:00',90,'Anything ','izarjamesf28@gmail.com','09919463805','','Rectangular Table, Mono Block Chair, Projector Screen','U-SHAPE TYPE','EV RES-20250303-0020','Approved','PAID','IMG20250103100307.jpg','2025-03-03 06:58:33','2025-03-03 07:38:07',1),
(117,30,'0021','2025-03-03','Francis Dave Laparan','None','None','ROOM E','Christmas party ','2025-03-05','15:00:00','16:00:00',50,'None','erllaparan07@gmail.com','09129098657','None','Rectangular Table, Basic Sound System','THEATER TYPE','EV RES-20250303-0021','Canceled','UNPAID',NULL,'2025-03-03 07:00:42','2025-03-04 04:16:05',1),
(118,44,'0022','2025-03-03','Jack Ender','gggdg','hshsh','ROOM C','shh','2025-03-05','16:19:00','17:20:00',30,'hshshs','izarjamesf28@gmail.com','09919463805','shshh','Rectangular Table, Basic Sound System','BOARDROOM TYPE','EV RES-20250303-0022','Pending','UNPAID',NULL,'2025-03-03 07:19:45','2025-03-03 07:19:45',0),
(119,30,'0023','2025-03-04','Francis Dave Laparan','ABSOLUTE','None','ROOM D','Christmas party ','2025-03-06','01:00:00','05:00:00',60,'None','erllaparan07@gmail.com','09129098657','None','Rectangular Table, Basic Sound System','WEDDING STYLE','EV RES-20250304-0023','Canceled','UNPAID',NULL,'2025-03-04 03:34:07','2025-03-14 08:19:15',1),
(120,29,'0024','2025-03-09','Emmanuel Laparan','Jeros Company','wedding','ROOM E','asd wedding','2025-03-10','10:00:00','18:30:00',50,'WEDDING','erllaparan06@gmail.com','9087547679','','Rectangular Table, Round Table, Basic Sound System, Mono Block Chair, Projector Screen','WEDDING STYLE','EV RES-20250309-0024','Pending','UNPAID',NULL,'2025-03-09 11:58:21','2025-03-09 11:58:21',0),
(121,30,'0024','2025-03-09','Francis Dave Laparan','None','None','ROOM E','Christmas party ','2025-03-12','22:58:00','12:58:00',50,'None','erllaparan07@gmail.com','09129098657','None','Rectangular Table, Basic Sound System','THEATER TYPE','EV RES-20250309-0024','Canceled','UNPAID',NULL,'2025-03-09 11:58:48','2025-03-20 03:50:53',1),
(122,30,'0025','2025-03-14','Francis Dave Laparan','none','none','ROOM E','hahaha','2025-03-15','18:11:00','18:13:00',50,'ssss','erllaparan07@gmail.com','09129098657','ssss','Rectangular Table, Basic Sound System','BOARDROOM TYPE','EV RES-20250314-0025','Canceled','UNPAID',NULL,'2025-03-14 08:12:06','2025-03-20 03:50:35',1),
(123,43,'0026','2025-03-15','Aaron','CICS','MEETING','ROOM C','CICS Yearly Meeting','2025-03-15','17:00:00','19:00:00',30,'classroom type','roicanix@gmail.com','09940677514','','Rectangular Table, Round Table, Basic Sound System, Mono Block Chair, Projector Screen','CLASSROOM TYPE','EV RES-20250315-0026','Pending','UNPAID',NULL,'2025-03-15 08:01:43','2025-03-15 08:01:43',0),
(124,29,'0027','2025-03-15','Emmanuel Laparan','CTE','CTE Meeting','ROOM D','CTE Yearly Meeting','2025-03-30','08:00:00','10:00:00',60,'classroom type','erllaparan06@gmail.com','9087547679','','Rectangular Table, Round Table, Basic Sound System, Mono Block Chair, Projector Screen','CLASSROOM TYPE','EV RES-20250315-0027','Pending','UNPAID',NULL,'2025-03-15 08:10:45','2025-03-15 08:10:45',0),
(125,44,'0028','2025-03-16','Jack Ender','BFP Nasugbu',' Anniversary Celebration','ROOM E, ROOM C','BFP Nasugbu Aniversary','2025-03-31','08:00:00','22:00:00',80,'specific','izarjamesf28@gmail.com','09919463805','','Rectangular Table, Round Table, Basic Sound System, Mono Block Chair, Projector Screen','HOLLOW SQUARE TYPE','EV RES-20250316-0028','Approved','PAID','Screenshot_16-3-2025_163443_bsuarasofhostel.tech.jpeg','2025-03-16 08:34:20','2025-03-16 08:37:22',0);
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;

--
-- Table structure for table `room_facilities`
--

DROP TABLE IF EXISTS `room_facilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_facilities` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `room_id` int(11) NOT NULL,
  `facilities_id` int(11) NOT NULL,
  PRIMARY KEY (`sr_no`),
  KEY `facilities id` (`facilities_id`),
  KEY `room id` (`room_id`),
  CONSTRAINT `facilities id` FOREIGN KEY (`facilities_id`) REFERENCES `facilities` (`id`) ON UPDATE NO ACTION,
  CONSTRAINT `room id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=339 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_facilities`
--

/*!40000 ALTER TABLE `room_facilities` DISABLE KEYS */;
INSERT INTO `room_facilities` VALUES
(324,24,12),
(325,24,13),
(328,25,12),
(329,25,13),
(330,26,12),
(331,26,13),
(332,29,13),
(335,27,12),
(336,27,13),
(337,28,12),
(338,28,13);
/*!40000 ALTER TABLE `room_facilities` ENABLE KEYS */;

--
-- Table structure for table `room_features`
--

DROP TABLE IF EXISTS `room_features`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_features` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `room_id` int(11) NOT NULL,
  `features_id` int(11) NOT NULL,
  PRIMARY KEY (`sr_no`),
  KEY `rm id` (`room_id`),
  KEY `feat id` (`features_id`),
  CONSTRAINT `feat id` FOREIGN KEY (`features_id`) REFERENCES `features` (`id`),
  CONSTRAINT `rm id` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON UPDATE NO ACTION
) ENGINE=InnoDB AUTO_INCREMENT=300 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_features`
--

/*!40000 ALTER TABLE `room_features` DISABLE KEYS */;
INSERT INTO `room_features` VALUES
(284,24,20),
(285,24,22),
(288,25,20),
(289,25,21),
(290,26,20),
(291,26,21),
(292,29,23),
(293,29,24),
(296,27,20),
(297,27,21),
(298,28,20),
(299,28,21);
/*!40000 ALTER TABLE `room_features` ENABLE KEYS */;

--
-- Table structure for table `room_guests`
--

DROP TABLE IF EXISTS `room_guests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_guests` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservation_id` int(11) NOT NULL,
  `guest_name` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `age` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `reservation_id` (`reservation_id`),
  CONSTRAINT `room_guests_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `room_reservation` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=254 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_guests`
--

/*!40000 ALTER TABLE `room_guests` DISABLE KEYS */;
INSERT INTO `room_guests` VALUES
(187,161,'Sc','1985-06-24',39),
(188,161,'Cd','2008-09-24',16),
(189,161,'Cd','2007-02-24',18),
(190,161,'Cws','2009-06-24',15),
(191,161,'Cfd','1987-09-24',37),
(192,162,'','0000-00-00',0),
(199,165,'Jsn','1963-03-24',61),
(200,166,'1','1988-01-01',37),
(201,166,'2','1975-08-02',49),
(202,166,'3','1979-10-03',45),
(203,166,'4','1974-10-04',50),
(204,166,'5','1987-11-05',37),
(218,171,'','0000-00-00',0),
(219,172,'Zc ','2004-09-27',20),
(220,172,'Rsxc','2025-02-27',0),
(221,172,'Accd','1990-12-27',34),
(222,172,'Ax d','2004-07-27',20),
(223,172,'Axxs','1999-05-27',25),
(224,173,'Kaisj','1994-11-27',30),
(225,173,'Xdjsj','1997-07-27',27),
(226,173,'Sjanz','1985-07-27',39),
(227,173,' Skkxj','1997-09-27',27),
(228,173,'Shwla','1992-11-27',32),
(229,174,'Miggy ','2000-01-01',25),
(230,174,'Marione','2001-02-02',24),
(231,174,'Jiciele','2002-03-03',22),
(232,174,'Marian','2005-04-04',19),
(233,174,'Marry','2006-05-05',18),
(234,175,'','0000-00-00',0),
(235,176,'','0000-00-00',0),
(236,177,'Def','1980-03-03',45),
(237,177,'Lef','1962-03-03',63),
(238,178,'xsdvbv','2022-12-22',2),
(239,179,'def','2024-04-09',0),
(240,179,'wse','2023-02-02',2),
(241,179,'we','2019-06-11',5),
(242,179,'wer','2019-07-24',5),
(243,179,'12we','2009-07-09',15),
(244,180,'df','1997-03-06',28),
(245,181,'dddd','2021-06-08',3),
(246,182,'roica','2000-08-12',24),
(247,182,'kinsay','2020-07-14',4),
(248,183,'aaron','1999-02-20',26),
(249,183,'kinsay','2020-07-14',4),
(250,184,'chloe','2011-06-02',13),
(251,184,'thirdy','2010-04-10',14),
(252,184,'oden','2016-01-27',9),
(253,184,'casius','2005-02-20',20);
/*!40000 ALTER TABLE `room_guests` ENABLE KEYS */;

--
-- Table structure for table `room_image`
--

DROP TABLE IF EXISTS `room_image`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_image` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `room_id` int(11) NOT NULL,
  `image` varchar(150) NOT NULL,
  `thumb` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`sr_no`),
  KEY `room_id` (`room_id`)
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_image`
--

/*!40000 ALTER TABLE `room_image` DISABLE KEYS */;
INSERT INTO `room_image` VALUES
(63,24,'IMG_15395.png',1),
(65,24,'IMG_11521.png',0),
(66,24,'IMG_91903.png',0),
(67,24,'IMG_54461.png',0),
(68,25,'IMG_27969.png',0),
(71,25,'IMG_67255.png',1),
(73,25,'IMG_53371.png',0),
(75,25,'IMG_64755.png',0),
(76,26,'IMG_79724.png',1),
(77,26,'IMG_52657.png',0),
(78,26,'IMG_96234.png',0),
(79,29,'IMG_91602.png',0),
(80,29,'IMG_90316.png',0),
(81,29,'IMG_41946.png',1),
(82,29,'IMG_20552.png',0),
(83,31,'IMG_24972.jfif',0),
(84,31,'IMG_74032.jfif',0),
(85,31,'IMG_82699.jfif',1),
(86,32,'IMG_38593.jfif',0),
(87,32,'IMG_32054.jfif',1),
(88,32,'IMG_93249.jfif',0),
(89,33,'IMG_27364.jfif',0),
(90,33,'IMG_71806.jfif',1),
(91,33,'IMG_71607.jfif',0),
(92,34,'IMG_19689.jfif',1),
(93,34,'IMG_98934.jfif',0),
(94,34,'IMG_30945.jfif',0),
(95,35,'IMG_16386.jfif',0),
(96,35,'IMG_64236.jfif',1),
(97,35,'IMG_74606.jfif',0),
(98,31,'IMG_94606.jfif',0),
(99,27,'IMG_40023.png',1),
(100,27,'IMG_65432.png',0),
(101,28,'IMG_84403.png',0),
(102,28,'IMG_60841.png',1);
/*!40000 ALTER TABLE `room_image` ENABLE KEYS */;

--
-- Table structure for table `room_reservation`
--

DROP TABLE IF EXISTS `room_reservation`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_reservation` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `booking_no` varchar(20) NOT NULL,
  `principal_guest_name` varchar(255) NOT NULL,
  `dob` date NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `arrival_date` date NOT NULL,
  `departure_date` date NOT NULL,
  `checkin_time` time NOT NULL,
  `checkout_time` time NOT NULL,
  `room_type` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `signature` varchar(255) DEFAULT NULL,
  `status` enum('Pending','Approved','Denied','Canceled') NOT NULL DEFAULT 'Pending',
  `payment_status` varchar(10) NOT NULL DEFAULT 'UNPAID',
  `attachment` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_reservation`
--

/*!40000 ALTER TABLE `room_reservation` DISABLE KEYS */;
INSERT INTO `room_reservation` VALUES
(161,34,'GM RES-20250224-161','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-02-25','2025-02-27','14:00:00','12:00:00','ROOM 304','','https://bsuarasofhostel.site/images/signature/1740382871_signature.png','Approved','PAID',NULL,'2025-02-25 08:14:43','2025-02-27 07:39:59',0),
(162,34,'GM RES-20250224-162','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-02-25','2025-02-28','14:00:00','12:00:00','DORMITORY','','https://bsuarasofhostel.site/images/signature/1740383447_IMG_2390.jpeg','Approved','PAID','IMG_2295.png','2025-02-25 08:14:43','2025-02-27 05:21:36',0),
(165,34,'GM RES-20250224-165','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-02-28','2025-03-01','14:00:00','12:00:00','ROOM 305','','https://bsuarasofhostel.site/images/signature/1740389490_signature.png','Approved','PAID','IMG_2331.jpeg','2025-02-25 08:14:43','2025-02-27 09:31:31',0),
(166,34,'GM RES-20250224-166','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-02-24','2025-02-25','14:00:00','12:00:00','ROOM 305','','https://bsuarasofhostel.site/images/signature/1740389572_signature.png','Pending','PAID','agile.png','2025-02-25 08:14:43','2025-02-27 09:10:13',0),
(171,30,'GM RES-20250227-171','Francis Dave Laparan','1999-01-25','erllaparan07@gmail.com','BALANOY','09129098657','2025-03-07','2025-03-08','14:00:00','12:00:00','ROOM 305','dddd','https://bsuarasofhostel.tech/images/signature/1740628558_signature.png','Approved','PAID','gclass.JPG','2025-02-27 03:55:58','2025-02-27 05:21:31',0),
(172,34,'GM RES-20250227-172','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-03-02','2025-03-03','14:00:00','12:00:00','ROOM 303','','https://bsuarasofhostel.tech/images/signature/1740630135_IMG_2314.jpeg','Pending','UNPAID','IMG_2492.png','2025-02-27 04:22:15','2025-02-27 04:23:10',0),
(173,43,'GM RES-20250227-173','Aaron','1999-02-20','roicanix@gmail.com','Gimalas','09940677514','2025-03-13','2025-03-16','14:00:00','12:00:00','ROOM 305','','https://bsuarasofhostel.tech/images/signature/1740633008_IMG_2496.png','Pending','UNPAID',NULL,'2025-02-27 05:10:08','2025-02-27 05:10:08',0),
(174,44,'GM RES-20250227-174','Jack Ender','2001-01-28','izarjamesf28@gmail.com','Lumbangan, Nasugbu, Batangas','09919463805','2025-03-09','2025-03-10','14:00:00','12:00:00','ROOM 305','','https://bsuarasofhostel.tech/images/signature/1740634329_signature.png','Canceled','UNPAID','rimuru1.jpg','2025-02-27 05:32:09','2025-03-16 10:06:38',1),
(175,44,'GM RES-20250227-175','Jack Ender','2001-01-28','izarjamesf28@gmail.com','Lumbangan, Nasugbu, Batangas','09919463805','2025-03-13','2025-03-14','14:00:00','12:00:00','ROOM 304','','https://bsuarasofhostel.tech/images/signature/1740634379_signature.png','Pending','UNPAID','index.jpg','2025-02-27 05:32:59','2025-02-27 05:37:37',0),
(176,30,'GM RES-20250227-176','Francis Dave Laparan','1999-01-25','erllaparan07@gmail.com','BALANOY','09129098657','2025-03-01','2025-03-07','14:00:00','12:00:00','DORMITORY','ddddd','https://bsuarasofhostel.tech/images/signature/1740643776_signature.png','Approved','UNPAID',NULL,'2025-02-27 08:09:36','2025-02-27 09:23:44',0),
(177,44,'GM RES-20250303-177','Jack Ender','2001-01-28','izarjamesf28@gmail.com','Lumbangan, Nasugbu, Batangas','09919463805','2025-03-19','2025-03-20','14:00:00','12:00:00','ROOM 304','','https://bsuarasofhostel.tech/images/signature/1740984866_signature.png','Pending','UNPAID',NULL,'2025-03-03 06:54:26','2025-03-03 06:54:26',0),
(178,29,'GM RES-20250309-178','Emmanuel Laparan','2000-07-06','erllaparan06@gmail.com','BALANOY','9087547679','2025-03-11','2025-03-13','14:00:00','12:00:00','DORMITORY','','https://bsuarasofhostel.tech/images/signature/1741515179_signature.png','Approved','UNPAID',NULL,'2025-03-09 10:12:59','2025-03-09 10:21:55',0),
(179,29,'GM RES-20250309-179','Emmanuel Laparan','2000-07-06','erllaparan06@gmail.com','BALANOY','9087547679','2025-03-17','2025-03-18','14:00:00','12:00:00','ROOM 304','','https://bsuarasofhostel.tech/images/signature/1741515580_signature.png','Approved','UNPAID',NULL,'2025-03-09 10:19:40','2025-03-09 10:22:02',0),
(180,29,'GM RES-20250309-180','Emmanuel Laparan','2000-07-06','erllaparan06@gmail.com','BALANOY','9087547679','2025-03-16','2025-03-18','14:00:00','12:00:00','DORMITORY','','https://bsuarasofhostel.tech/images/signature/1741522811_signature.png','Pending','UNPAID',NULL,'2025-03-09 12:20:11','2025-03-09 12:20:11',0),
(181,30,'GM RES-20250314-181','Francis Dave Laparan','1999-01-25','erllaparan07@gmail.com','BALANOY','09129098657','2025-03-20','2025-03-21','14:00:00','12:00:00','ROOM 305','ddd','https://bsuarasofhostel.tech/images/signature/1741940031_signature.png','Canceled','UNPAID',NULL,'2025-03-14 08:13:51','2025-03-14 08:15:31',0),
(182,43,'GM RES-20250315-182','Aaron','1999-02-20','roicanix@gmail.com','Gimalas','09940677514','2025-03-18','2025-03-19','14:00:00','12:00:00','ROOM 305','','https://bsuarasofhostel.tech/images/signature/1742025809_signature.png','Pending','UNPAID',NULL,'2025-03-15 08:03:29','2025-03-15 08:03:29',0),
(183,34,'GM RES-20250315-183','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-03-19','2025-03-20','14:00:00','12:00:00','ROOM 301','','https://bsuarasofhostel.tech/images/signature/1742025916_signature.png','Pending','UNPAID',NULL,'2025-03-15 08:05:16','2025-03-15 08:05:16',0),
(184,34,'GM RES-20250315-184','Roica Ellao','2000-08-12','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596','2025-03-21','2025-03-23','14:00:00','12:00:00','ROOM 304','','https://bsuarasofhostel.tech/images/signature/1742026099_signature.png','Pending','UNPAID',NULL,'2025-03-15 08:08:19','2025-03-15 08:08:19',0);
/*!40000 ALTER TABLE `room_reservation` ENABLE KEYS */;

--
-- Table structure for table `room_reviews`
--

DROP TABLE IF EXISTS `room_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reservation_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` int(1) NOT NULL CHECK (`rating` between 1 and 5),
  `review` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `reservation_id` (`reservation_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `room_reviews_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `room_reservation` (`id`) ON DELETE CASCADE,
  CONSTRAINT `room_reviews_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `user_reg` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=67 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_reviews`
--

/*!40000 ALTER TABLE `room_reviews` DISABLE KEYS */;
INSERT INTO `room_reviews` VALUES
(65,161,34,5,'nice accommodation! highly recommended.','2025-03-09 11:04:57'),
(66,165,34,5,'Smooth booking process, very convenient.','2025-03-09 11:09:42');
/*!40000 ALTER TABLE `room_reviews` ENABLE KEYS */;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `area` int(11) NOT NULL,
  `price` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `description` varchar(750) NOT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `removed` int(11) NOT NULL DEFAULT 0,
  `type_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_type_id` (`type_id`),
  CONSTRAINT `fk_type_id` FOREIGN KEY (`type_id`) REFERENCES `types_room` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES
(24,'ROOM 301',48,3500,4,'This room is thoughtfully designed to cater to the needs of families or small groups seeking a more comfortable and spacious stay. It provides a cozy and welcoming atmosphere, offering ample space for relaxation and bonding. Whether youre traveling with loved ones or a small group of friends, this room ensures a delightful and memorable experience, complete with the convenience and comfort you deserve.',1,0,9),
(25,'ROOM 302',36,4300,5,'This room is ideal for groups of friends or small teams who value comfort and privacy while enjoying a shared space. It offers individual sleeping arrangements, ensuring that everyone has their own cozy and personal area to relax and unwind after a busy day. Perfect for fostering connection and camaraderie, it’s a great choice for group trips, team-building activities, or casual getaways with close companions.',1,0,9),
(26,'ROOM 303',36,4300,5,'This room is perfect for group accommodations, making it an excellent choice for students, organization members, or large groups looking for a comfortable and convenient stay. It offers ample space and amenities designed to cater to the needs of multiple occupants, ensuring a pleasant and seamless experience for everyone. Whether you&amp;amp;amp;amp;#039;re planning a group retreat, educational trip, or team-building activity, this room provides the ideal environment for relaxation and camaraderie.',1,0,9),
(27,'ROOM 304',40,3000,5,'This room, like our other single-bed options, is thoughtfully designed to provide the perfect balance of comfort and privacy. It is ideal for groups or individuals who prefer their own dedicated sleeping spaces while still enjoying the convenience and warmth of shared accommodations. With its cozy atmosphere, well-maintained amenities, and practical layout, it ensures a restful and comfortable stay for everyone.',1,0,9),
(28,'ROOM 305',36,3000,5,'Similar to Room 304, this spacious and well-maintained room is designed to provide comfort and convenience. It features 5 single beds, making it ideal for accommodating up to 5 guests. For larger groups or those needing additional sleeping arrangements, there is an option to add 2 extra single beds. The room&amp;#039;s layout and amenities make it a perfect choice for student groups, small teams, or families traveling together. With ample space for relaxation and collaboration, it offers a cozy yet functional environment to meet your needs.',1,0,9),
(29,'DORMITORY',114,8000,12,'This room is designed to accommodate larger groups, making it an ideal choice for student delegations, sports teams, event participants, or any gathering that requires ample space and comfort. It offers a welcoming and functional environment, ensuring that all guests can relax and enjoy their stay, whether they are here for a team-building event, a competition, or a group excursion. With its spacious layout and thoughtful amenities, this room guarantees a memorable and hassle-free experience for everyone',1,0,9),
(31,'ROOM A',48,3000,60,'The largest room, perfect for hosting big events like seminars, conferences, or gatherings. It’s equipped with all the tech you need, like audiovisual equipment and ample seating, plus a stage area for presentations. Whether you’re hosting something formal or casual, the layout can be adjusted to fit your needs.',1,0,8),
(32,'ROOM B',36,3000,50,'Great for medium-sized events like workshops, training sessions, or corporate meetings. It comes with a flexible layout, whiteboards, and a projector, making it easy to interact and collaborate with your team or guests.',1,0,8),
(33,'ROOM C',36,3000,30,'A versatile space, ideal for smaller meetings, team discussions, or breakout sessions. It has a comfortable, professional feel and comes with the basic equipment like a projector, making it perfect for a productive and cozy meeting.',1,0,8),
(34,'ROOM D',42,3000,60,'This is a quiet, intimate room designed for smaller gatherings, like brainstorming sessions or team huddles. It’s simple but functional, providing a calm, distraction-free environment for focused discussions.',1,0,8),
(35,'ROOM E',36,3000,50,'The smallest and most private of the rooms, ideal for one-on-one meetings or interviews. It’s a peaceful, comfortable space that ensures you can have confidential conversations in a relaxed setting.',1,0,8),
(36,'ROOM F',444,444,44,'fsgggg',1,1,8);
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;

--
-- Table structure for table `settings`
--

DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `site_title` varchar(50) NOT NULL,
  `site_about` varchar(550) NOT NULL,
  `shutdown` tinyint(1) NOT NULL,
  PRIMARY KEY (`sr_no`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `settings`
--

/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES
(1,'BatStateU HOSTEL','The BatStateU ARASOF Nasugbu Hostel Reservation System is a web-based platform designed to simplify and streamline the reservation process for the university’s hostel facilities. It caters to both internal clients, such as BatStateU students and faculty, and external clients looking to book accommodations for events. This system ensures a user-friendly experience by automating bookings, providing real-time updates, and promoting efficient hostel management.',0);
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;

--
-- Table structure for table `team_details`
--

DROP TABLE IF EXISTS `team_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `team_details` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `picture` varchar(150) NOT NULL,
  PRIMARY KEY (`sr_no`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `team_details`
--

/*!40000 ALTER TABLE `team_details` DISABLE KEYS */;
INSERT INTO `team_details` VALUES
(9,'Emmanuel Laparan','Team_member_67485.jpg');
/*!40000 ALTER TABLE `team_details` ENABLE KEYS */;

--
-- Table structure for table `types_room`
--

DROP TABLE IF EXISTS `types_room`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `types_room` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `image` varchar(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `description` varchar(750) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `types_room`
--

/*!40000 ALTER TABLE `types_room` DISABLE KEYS */;
INSERT INTO `types_room` VALUES
(8,'IMG_32980.jpg','Function Rooms','Our function room is a versatile space designed to accommodate a wide range of events, from corporate meetings and seminars to parties, celebrations, and social gatherings. Featuring a modern and elegant design, the room is equipped with state-of-the-art audio-visual equipment, customizable seating arrangements, and high-speed internet to meet the needs of any occasion. Whether you’re planning an intimate gathering or a large-scale event, our function room offers the perfect blend of sophistication and functionality, ensuring a seamless and memorable experience for you and your guests.'),
(9,'IMG_75343.png','Guest Rooms','Our Guest Room is designed with comfort and relaxation in mind, providing the perfect space for individuals, couples, or small families seeking a cozy and private retreat. Featuring well-appointed furnishings, a comfortable bed, and modern amenities, this room ensures a peaceful and enjoyable stay. Whether you&#039;re here for a short visit or an extended trip, the Guest Room offers the ideal balance of functionality and elegance, making it your home away from home.');
/*!40000 ALTER TABLE `types_room` ENABLE KEYS */;

--
-- Table structure for table `user_message`
--

DROP TABLE IF EXISTS `user_message`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_message` (
  `sr_no` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` varchar(500) NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `seen` tinyint(4) NOT NULL DEFAULT 0,
  PRIMARY KEY (`sr_no`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_message`
--

/*!40000 ALTER TABLE `user_message` DISABLE KEYS */;
INSERT INTO `user_message` VALUES
(17,'Lucy Johnson','lucyjohnson.web@gmail.com','Re: Increase traffic to your website','Hello team, &quot;bsuarasofhostel.site&quot;\r\n\r\nWe can quickly promote your website We can place your website on top of the Natural Listings on Google, Yahoo and Bing.\r\n\r\nI’m an SEO Expert and I helped over 250 businesses rank on the (1st Page on Google). My rates are very affordable.\r\n\r\nWe can place your website on Google&#039;s 1st page. We will improve your website’s position on Google and get more traffic.\r\n\r\nPlease respond with your phone number, so we can schedule a follow-up call for you ','2025-01-28',1),
(19,'Demetrius Ferrier','ferrier.demetrius@googlemail.com','Hi bsuarasofhostel.site Administrator.','Need a way to get millions of people to view your ad without high expenses? More Info: http://zmhw96.formblastmarketing.top','2025-01-28',1),
(20,'Nitin Chaudhary','seo@rankinghat.co','Re: Want to attract more clients and customers?','Hello there,\r\n\r\nYour website&#039;s design is absolutely brilliant. The visuals really enhance your message and the content compels action. I&#039;ve forwarded it to a few of my contacts who I think could benefit from your services.\r\n\r\nWhen I was looking at your site &quot;www.bsuarasofhostel.site&quot;, though, I noticed some mistakes that you&#039;ve made re: search engine optimization (SEO) which may be leading to a decline in your organic SEO results.\r\n\r\nWould you like to fix it so that you ','2025-01-29',1),
(21,'Anky','letsgetuoptimize@gmail.com','Re: Increase google organic ranking &amp; SEO','Hey team bsuarasofhostel.site,\r\n\r\nI would like to discuss SEO!\r\n\r\nI can help your website to get on first page of Google and increase the number of leads and sales you are getting from your website.\r\n\r\nMay I send you a quote &amp; price list?\r\n\r\nBests Regards,\r\nAnky\r\nLets Get You Optimize\r\nAccounts Manager\r\nwww.letsgetuoptimize.com\r\nPhone No: +1 (949) 508-0277','2025-02-01',1),
(22,'Lucy Gordon','lucygordon.mkt@gmail.com','Re: Drive more qualified traffic','Hello bsuarasofhostel.site,\r\n\r\nLet me start with a question: do you have trouble generating leads and less website traffic?\r\n\r\nShould I send over more in-depth solutions for you to review?\r\n\r\nWell wishes,\r\nLucy Gordon | Digital Marketing Manager\r\n\r\n\r\n\r\nNote: - If you’re not Interested in our Services, send us  &quot;opt-out&quot;','2025-02-20',1),
(23,'Thank you for registering - it was incredible and ','xrum003@24red.ru','Thank you for registering - it was incredible and pleasant all the best http://bsuarasofhostel.site ladonna cucumber','Thank you for registering - it was incredible and pleasant all the best http://yandex.ru ladonna  cucumber','2025-02-24',1),
(24,'RobertNaw','aferinohis056@gmail.com','Hello    write about     prices','Hola, volia saber el seu preu.','2025-02-24',1),
(25,'RaymondNer','raymondCeattson@gmail.com','A revolutionary system of email delivery.','Good afternoon! bsuarasofhostel.tech \r\n \r\nConnect with potential customers in a compliant manner and without hassle with targeted communication. \r\nThis guarantees a secure and lawful approach, ensuring legitimate and transparent outreach. \r\nAs Contact Forms prioritize real messages, emails sent this way are handled differently than bulk emails. \r\nYou have the opportunity test our service at no cost. \r\nWe can dispatch up to 50,000 messages on your behalf. \r\n \r\nThe cost of sending one million mess','2025-03-25',0);
/*!40000 ALTER TABLE `user_message` ENABLE KEYS */;

--
-- Table structure for table `user_reg`
--

DROP TABLE IF EXISTS `user_reg`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `user_reg` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `phonenum` varchar(100) NOT NULL,
  `pincode` int(11) NOT NULL,
  `dob` date NOT NULL,
  `profile` varchar(100) NOT NULL,
  `password` varchar(200) NOT NULL,
  `is_verified` int(11) NOT NULL DEFAULT 0,
  `token` varchar(200) DEFAULT NULL,
  `t_expired` date DEFAULT NULL,
  `status` int(11) NOT NULL DEFAULT 1,
  `datentime` datetime NOT NULL DEFAULT current_timestamp(),
  `client_type` varchar(100) DEFAULT NULL,
  `unique_id` int(250) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_reg`
--

/*!40000 ALTER TABLE `user_reg` DISABLE KEYS */;
INSERT INTO `user_reg` VALUES
(23,'hostel','hostel@gmail.com','','',4213,'2024-12-01','IMG_53818.jpg','12345',1,NULL,NULL,1,'2024-12-11 09:04:01','ADMIN',23),
(29,'Emmanuel Laparan','erllaparan06@gmail.com','BALANOY','9087547679',4216,'2000-07-06','IMG_62125.jpg','$2y$10$gHQn5XW1YNXbzU6FdmCdJ.URIBTVDegL/gpv7bXYBqUdEyyDytHPq',1,'ea0dde7c3ec60200fbbf88c93a1d5d70',NULL,1,'2025-01-24 22:06:34','internal',0),
(30,'Francis Dave Laparan','erllaparan07@gmail.com','BALANOY','09129098657',4216,'1999-01-25','IMG_96358.jpg','$2y$10$wtaatNY7VFarPNPzg9ckOOBeM18cHiYt72h/bbzvEziYTdWAYkwFC',1,'fab834a2b867fff3edcb3e93a1b3a0ce',NULL,1,'2025-01-24 22:09:27','external',0),
(32,'Francia Masusi','franciamasusi8@gmail.com','Calatagan, Batangas','09096071297',4215,'2002-03-25','IMG_95655.jpg','$2y$10$.3a1S7W/Gxt67DtDPqlCLeQfJlvuaF9NJqdUsoM/BmKkQ./CmAE3K',1,'bc14d704ab1ebe6545abafd55f46e118',NULL,1,'2025-01-27 05:09:55','internal',0),
(34,'Roica Ellao','mariaroicalouisse.ellao@g.batstate-u.edu.ph','Gimalas','09940677596',4213,'2000-08-12','IMG_79466.jpg','$2y$10$0946gzx30SpsyOBb6u.0wO2nQcLyEP68TnibaaEqhb3km5y3S6g1y',1,'b2780c1e671a134251af19b83cd4a544',NULL,1,'2025-01-27 06:38:44','external',0),
(35,'Jethro laparan','jethrolaparan132@gmail.com','Prenza,Lian,Batangas','09518602538',4216,'2003-09-16','IMG_90211.jpg','$2y$10$Ypt1ivuIkGxxoY1dJttcjurHhS0ulLWLAc8QO0L0fMidFjExDoJya',1,'55663288333075ed92a5209a23cc904b',NULL,1,'2025-01-28 12:07:02','internal',0),
(36,'Kaito','redebrewerteng@gmail.com','Lian, Batangas','09555222255',4216,'2001-01-13','IMG_85754.jpg','$2y$10$9wjgLqiTtdArVLH.sY8Nx.769I9tgUxvGUiUlz3zr91EHDEUpl1qq',1,'6c8d1f51c4cf93a76b0f2c33d36206e2',NULL,1,'2025-01-28 12:23:53','internal',0),
(37,'Jonathan','jonathanlmyr@gmail.com','Nothing','09304257288',4215,'2003-10-01','IMG_33787.jpg','$2y$10$NOVtzu0nWIR/d.SdBAlZEePXzRNtdcBKO2yJxF0w62CL5Gp1aHfHq',0,'d06ba0e0c582279ef1cf1485474b4ba2',NULL,1,'2025-01-28 12:29:28','internal',0),
(38,'Joshua','izarjoshua829@gmail.com','Campo avejar lumbangan nasugbu batangas','09919463809',4231,'2006-01-16','IMG_44887.jpg','$2y$10$M20I.iKP2golVktCGGGm/OPH.85yYCfCpsmdB8hDCU4M1W3J3JRCK',1,'e54e07de02351a9183833b115952b969',NULL,1,'2025-01-28 12:31:44','external',0),
(39,'Ana Soleil Laguerta','anasoleil.laguerta@g.batstate-u.edu.ph','Brgy. Pob Cuatro Lian Batangas','09478713546',4216,'2000-07-05','IMG_58965.jpg','$2y$10$uCqxKe5gB/8vd/Ub7cANoeXA.28bgXJHD0/dzuVK3dXIH5wN8b5KO',0,'33d06e710a873fa7cc4d78ef877e89cb',NULL,1,'2025-01-28 15:19:10','external',0),
(40,'Jade Anne','annemontealegre1206@gmail.com','San Diego, Lian, Batangas','0926929834',4216,'2000-12-06','IMG_60245.jpg','$2y$10$1msoZ.2CuyHKx1uEs9kDs.U44jlIGFzSZbOPXD90JpmwGQx.zK1Wq',1,'cfac4e8bdef1487185337496c46ac337',NULL,1,'2025-01-28 15:22:15','external',0),
(41,'Boss aloy','johncarlodiaz49@gmail.com','balanoy prenza lian batangas','09283318873',4216,'2000-11-03','IMG_83833.jpg','$2y$10$5hQshhLg1x5aIFf3gYrdSOCsRyORQHofIC10lgx52WyT5INNBA.QO',0,'e25ed5ecce36cf9d8286ab592953b462',NULL,1,'2025-01-28 16:04:18','external',0),
(42,'James F, Izar','james.izar@g.batstate-u.edu.ph','Lumbangan Nasugbu Batangas','09919449203',4231,'2001-01-28','IMG_67629.jpg','$2y$10$Tgq1/Y0zINkekdLHgo.r3O8JfiOzBnyxNfhu3t.euEQKC8z8TiDWe',1,'b3f732c4d65e3ff72114d371e9f9ade2',NULL,1,'2025-01-28 16:30:26','internal',0),
(43,'Aaron','roicanix@gmail.com','Gimalas','09940677514',4213,'1999-02-20','IMG_83469.jpg','$2y$10$sUDD5tvi4Yp092rpQnJMheliOTvNcOJ0Vhdt5e7LTvLHvq0EkTNki',1,'540d3b36a4ff78a1943dbff24943d26a',NULL,1,'2025-02-27 04:59:15','internal',0),
(44,'Jack Ender','izarjamesf28@gmail.com','Lumbangan, Nasugbu, Batangas','09919463805',4231,'2001-01-28','IMG_45755.jpg','$2y$10$VtaJRj19tcc6ecxxsJQqeOTCYDwuB/P.RB9/PZ9VdcncEWlCLsY0u',1,'19f26f9025bad36a49ed3c9b0f4a0472',NULL,1,'2025-02-27 05:26:22','external',0);
/*!40000 ALTER TABLE `user_reg` ENABLE KEYS */;

--
-- Dumping routines for database 'u316420239_hostel'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-04-17  3:07:43
