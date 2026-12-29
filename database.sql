-- MySQL dump 10.13  Distrib 8.4.13, for Linux (x86_64)
--
-- Host: localhost    Database: covoitgo
-- ------------------------------------------------------
-- Server version	8.4.13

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
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `trip_id` int NOT NULL,
  `seats` int NOT NULL,
  `status` enum('pending','confirmed','cancelled') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `trip_id` (`trip_id`),
  CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`trip_id`) REFERENCES `trips` (`id`),
  CONSTRAINT `reservations_chk_1` CHECK ((`seats` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (1,2,1,2,'confirmed','2026-12-22 15:10:15'),(2,3,1,1,'confirmed','2026-12-22 15:10:15'),(3,5,2,1,'pending','2026-12-22 15:10:15'),(4,6,3,2,'confirmed','2026-12-22 15:10:15'),(5,1,4,1,'confirmed','2026-12-22 15:10:15'),(6,8,5,2,'cancelled','2026-12-22 15:10:15'),(7,9,6,1,'confirmed','2026-12-22 15:10:15'),(8,10,7,2,'confirmed','2026-12-22 15:10:15'),(9,11,8,1,'pending','2026-12-22 15:10:15'),(10,4,9,2,'confirmed','2026-12-22 15:10:15'),(11,2,10,1,'confirmed','2026-12-22 15:10:15'),(12,3,11,2,'confirmed','2026-12-22 15:10:15'),(13,7,12,1,'pending','2026-12-22 15:10:15'),(14,8,13,2,'confirmed','2026-12-22 15:10:15'),(15,6,14,1,'cancelled','2026-12-22 15:10:15'),(16,5,15,2,'confirmed','2026-12-22 15:10:15'),(17,1,16,1,'confirmed','2026-12-22 15:10:15'),(18,9,17,3,'pending','2026-12-22 15:10:15'),(19,10,18,2,'confirmed','2026-12-22 15:10:15'),(20,11,19,1,'confirmed','2026-12-22 15:10:15'),(21,4,20,2,'confirmed','2026-12-22 15:10:15'),(22,7,1,1,'confirmed','2026-12-22 15:10:15'),(23,8,3,1,'pending','2026-12-22 15:10:15'),(24,2,5,2,'confirmed','2026-12-22 15:10:15'),(25,3,8,2,'cancelled','2026-12-22 15:10:15');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reviews` (
  `id` int NOT NULL AUTO_INCREMENT,
  `reservation_id` int NOT NULL,
  `rating` int NOT NULL,
  `comment` text,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `reservation_id` (`reservation_id`),
  CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`),
  CONSTRAINT `rating_check` CHECK ((`rating` between 1 and 5))
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,1,5,'Excellent driver and comfortable trip','2026-12-22 15:20:31'),(2,2,4,'Good experience and friendly driver','2026-12-22 15:20:31'),(3,4,5,'Very punctual and professional','2026-12-22 15:20:31'),(4,5,3,'The trip was good but slightly delayed','2026-12-22 15:20:31'),(5,7,4,'Clean car and safe driving','2026-12-22 15:20:31'),(6,8,5,'Amazing experience','2026-12-22 15:20:31'),(7,10,2,'The driver arrived late','2026-12-22 15:20:31'),(8,11,4,'Good service and reasonable price','2026-12-22 15:20:31'),(9,12,5,'Very comfortable journey','2026-12-22 15:20:31'),(10,14,3,'Average experience','2026-12-22 15:20:31');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `trips`
--

DROP TABLE IF EXISTS `trips`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `trips` (
  `id` int NOT NULL AUTO_INCREMENT,
  `driver_id` int NOT NULL,
  `departure_city` varchar(100) NOT NULL,
  `arrival_city` varchar(100) NOT NULL,
  `departure_date` date NOT NULL,
  `departure_time` time NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `total_seats` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `driver_id` (`driver_id`),
  CONSTRAINT `trips_ibfk_1` FOREIGN KEY (`driver_id`) REFERENCES `users` (`id`),
  CONSTRAINT `trips_chk_1` CHECK ((`price` > 0)),
  CONSTRAINT `trips_chk_2` CHECK ((`total_seats` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `trips`
--

LOCK TABLES `trips` WRITE;
/*!40000 ALTER TABLE `trips` DISABLE KEYS */;
INSERT INTO `trips` VALUES (1,1,'Casablanca','Safi','2026-12-25','08:30:00',100.00,4),(2,2,'Rabat','Casablanca','2026-12-26','09:00:00',40.00,3),(3,3,'Marrakech','Agadir','2026-12-27','07:15:00',90.00,4),(4,4,'Mohammedia','Rabat','2026-12-28','10:00:00',30.00,2),(5,5,'Tanger','Tetouan','2026-12-29','14:30:00',35.00,3),(6,6,'Fes','Meknes','2026-12-30','11:45:00',25.00,4),(7,7,'Safi','Marrakech','2026-12-31','06:30:00',60.00,3),(8,8,'Agadir','Casablanca','2027-01-01','08:00:00',180.00,4),(9,9,'Rabat','Tanger','2027-01-02','12:30:00',120.00,3),(10,10,'Oujda','Fes','2027-01-03','07:00:00',130.00,4),(11,11,'El Jadida','Casablanca','2027-01-04','09:30:00',45.00,2),(12,1,'Safi','Mohammedia','2027-01-05','15:00:00',110.00,3),(13,3,'Marrakech','Casablanca','2027-01-06','16:45:00',90.00,4),(14,5,'Tanger','Rabat','2027-01-07','10:15:00',115.00,3),(15,7,'Safi','Essaouira','2027-01-08','08:45:00',55.00,4),(16,2,'Casablanca','Marrakech','2027-01-09','13:00:00',85.00,2),(17,4,'Mohammedia','Safi','2027-01-10','07:30:00',105.00,4),(18,6,'Fes','Rabat','2027-01-11','14:00:00',75.00,3),(19,9,'Rabat','Casablanca','2027-01-12','17:30:00',35.00,4),(20,1,'Casablanca','Safi','2027-01-13','09:00:00',95.00,3),(21,14,'Casablanca','Mohammedia','2027-12-01','14:34:00',70.00,2);
/*!40000 ALTER TABLE `trips` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'amine','amine@email.com','0643769432','123456','2026-12-22 14:59:52'),(2,'Youssef Amrani','youssef@example.com','0600000001','test1234','2026-12-22 15:02:43'),(3,'Sara El Alami','sara@example.com','0600000002','test1234','2026-12-22 15:02:43'),(4,'Hamza Benali','hamza@example.com','0600000003','test1234','2026-12-22 15:02:43'),(5,'Salma Idrissi','salma@example.com','0600000004','test1234','2026-12-22 15:02:43'),(6,'Omar Alaoui','omar@example.com','0600000005','test1234','2026-12-22 15:02:43'),(7,'Imane Tazi','imane@example.com','0600000006','test1234','2026-12-22 15:02:43'),(8,'Mehdi Karim','mehdi@example.com','0600000007','test1234','2026-12-22 15:02:43'),(9,'Nour El Fassi','nour@example.com','0600000008','test1234','2026-12-22 15:02:43'),(10,'Anas Khalid','anas@example.com','0600000009','test1234','2026-12-22 15:02:43'),(11,'Aya Mansouri','aya@example.com','0600000010','test1234','2026-12-22 15:02:43'),(13,'tester','tester@email.com','0632459823','$2y$12$kJLSH6OBd3VUpqA7It/.P.FOXr/pFVPehn77LNsHQ.rqD8W.Jbb6S','2026-12-27 17:38:19'),(14,'Anasse','anasse@email.com','06324346588','$2y$12$tB8qglwtVNRBx40D.D5s4ew7wzokbw9d8EHoYgOO71tKPjwPYfMfK','2026-12-27 22:20:50');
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

-- Dump completed on 2026-12-29 11:13:01
