-- MariaDB dump 10.19  Distrib 10.5.18-MariaDB, for Linux (x86_64)
--
-- Host: localhost    Database: spfuel
-- ------------------------------------------------------
-- Server version	10.5.18-MariaDB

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
-- Table structure for table `cards`
--

DROP TABLE IF EXISTS `cards`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cards` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `rfid` varchar(20) NOT NULL,
  `registered` tinyint(1) NOT NULL,
  `claimed` tinyint(1) NOT NULL DEFAULT 0,
  `date` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cards`
--

LOCK TABLES `cards` WRITE;
/*!40000 ALTER TABLE `cards` DISABLE KEYS */;
INSERT INTO `cards` VALUES (19,'123432',0,1,'2024-09-19 04:57:08'),(20,'12341234',0,1,'2024-09-26 11:23:43'),(21,'12341234',0,1,'2024-09-26 11:24:26'),(22,'12341234',0,1,'2024-09-26 11:28:11'),(24,'123123123',0,1,'2024-09-26 11:38:45'),(25,'123412341',0,1,'2024-09-26 11:51:41'),(26,'123412342',0,1,'2024-09-26 11:54:22'),(27,'123412342',0,1,'2024-09-26 12:32:47'),(28,'123412342',0,1,'2024-09-26 17:14:42'),(29,'123123321',0,1,'2024-09-26 17:21:55'),(30,'123123321',0,1,'2024-09-26 17:25:55'),(31,'123123321',0,1,'2024-09-26 17:26:39'),(32,'123123321',0,1,'2024-09-26 17:26:54'),(33,'123123321',0,1,'2024-09-26 17:27:07'),(34,'123123321',0,1,'2024-09-26 17:28:34'),(35,'123123321',0,1,'2024-09-26 17:30:04'),(36,'123123321',0,1,'2024-09-26 17:31:08'),(37,'123123321',0,1,'2024-09-26 17:37:48'),(38,'123123321',0,1,'2024-09-26 17:38:29');
/*!40000 ALTER TABLE `cards` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `clients`
--

DROP TABLE IF EXISTS `clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `clients` (
  `clientld` int(11) NOT NULL AUTO_INCREMENT,
  `clientNames` varchar(50) NOT NULL,
  `clientPhone` varchar(15) NOT NULL,
  `cEmail` varchar(70) NOT NULL,
  `clientvehicleType` varchar(50) NOT NULL,
  `clientVehiclePlate` varchar(10) NOT NULL,
  `fuelConsumed` varchar(50) NOT NULL,
  `fuelLitle` varchar(15) NOT NULL,
  `fuelPrice` varchar(50) NOT NULL,
  `paymentStatus` varchar(50) NOT NULL DEFAULT 'no_payment',
  `supervisorAccount` varchar(100) NOT NULL,
  `spBranch` varchar(50) NOT NULL,
  `total` varchar(50) NOT NULL,
  `doneby` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `rfid` varchar(50) NOT NULL DEFAULT '',
  PRIMARY KEY (`clientld`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
INSERT INTO `clients` VALUES (1,'Nkurunziza Chance','0789239908','muhirejean3@gmail.com','Car','RAF 45 X','Premium','100','3000','payment_approved','muhire@sp.com','Rubavu','300000','germain@sp.com','2022-05-10',''),(2,'Mboneza Patrick','0789239908','muhire@gmail.com','Car','0789239908','Diesel','30','1140','no_payment','muhire@sp.com','Rubavu','34200','germain@sp.com','2022-05-12',''),(3,'Uwineza Jolie','0789239908','muhiejean3@gmail.com','Car','RAF 904 X','Kerosene','23','840','no_payment','muhire@sp.com','Rubavu','19320','germain@sp.com','2022-05-18',''),(4,'Baraka Gedeon','0789239908','belovedmhr@gmail.com','Car','RAA 450 T','Premium','23','3000','no_payment','muhire@sp.com','Rubavu','69000','germain@sp.com','2022-05-20',''),(5,'Uwase Noela','0726085304','belovedmhr@gmail.com','Car','RAF 678 C','Premium','23','3000','no_payment','muhire@sp.com','Rubavu','69000','germain@sp.com','2022-05-25',''),(6,'Baziga Thomas','0789239908','muhirejean3@gmail.com','Motorcycle','RD 098 R','Premium','23','3000','no_payment','muhire@sp.com','Rubavu','69000','germain@sp.com','2022-05-16',''),(7,'Baziga Thomas','0789239908','muhirejean3@gmail.com','Motorcycle','RD 098 R','Premium','1','3000','no_payment','muhire@sp.com','Rubavu','3000','germain@sp.com','2024-09-19',''),(8,'RURWANGWA Paul','0788123121','paul@gmail.com','Car','RAA 123 V','Diesel','2','1140','no_payment','muhire@sp.com','Rubavu','2280','germain@sp.com','2024-09-19','123434BNC'),(9,'RURWANGWA Paul','0788123121','paul@gmail.com','Car','RAA 123 V','Kerosene','1','840','no_payment','muhire@sp.com','Rubavu','840','germain@sp.com','2024-09-19','123434BNC'),(10,'Jovit MANIRAKIZA','0788123212','jovit@gmail.com','Car','RAA 123 B','Kerosene','1','840','payment_approved','muhire@sp.com','Rubavu','840','germain@sp.com','2024-09-19','123432'),(11,'Jovit MANIRAKIZA','0788123212','jovit@gmail.com','Car','RAA 123 B','Kerosene','2','840','payment_approved','muhire@sp.com','Rubavu','1680','germain@sp.com','2024-09-19','123432');
/*!40000 ALTER TABLE `clients` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `fuelatsp`
--

DROP TABLE IF EXISTS `fuelatsp`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `fuelatsp` (
  `flId` int(11) NOT NULL AUTO_INCREMENT,
  `flName` varchar(100) NOT NULL,
  `flUnitPrice` varchar(50) NOT NULL,
  `flQuantity` varchar(20) NOT NULL,
  `flRemaining` varchar(20) NOT NULL,
  `flStatus` varchar(50) NOT NULL,
  `fldoneBy` varchar(100) NOT NULL,
  `appliedOn` varchar(100) NOT NULL,
  `flDate` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`flId`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fuelatsp`
--

LOCK TABLES `fuelatsp` WRITE;
/*!40000 ALTER TABLE `fuelatsp` DISABLE KEYS */;
INSERT INTO `fuelatsp` VALUES (1,'Premium','3000','1000','770','full_tanked','muhire@sp.com','','2024-09-19 03:28:29'),(2,'Kerosene','840','1000','973','full_tanked','muhire@sp.com','','2024-09-19 04:57:18'),(3,'Diesel','1140','1000','918','full_tanked','muhire@sp.com','','2024-09-19 04:17:03'),(4,'Premium','3000','1000','770','full_tanked','muhire@sp.com','','2024-09-19 03:28:29'),(5,'Kerosene','840','1000','973','full_tanked','muhire@sp.com','','2024-09-19 04:57:18'),(6,'Diesel','1140','1000','918','full_tanked','muhire@sp.com','','2024-09-19 04:17:03');
/*!40000 ALTER TABLE `fuelatsp` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `recharges`
--

DROP TABLE IF EXISTS `recharges`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `recharges` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `cardId` varchar(50) NOT NULL,
  `previous` varchar(50) NOT NULL,
  `amount` varchar(50) NOT NULL,
  `supervisorAccount` varchar(100) NOT NULL,
  `spBranch` varchar(50) NOT NULL,
  `doneby` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recharges`
--

LOCK TABLES `recharges` WRITE;
/*!40000 ALTER TABLE `recharges` DISABLE KEYS */;
INSERT INTO `recharges` VALUES (1,'123123321','0','5000','muhire@sp.com','Rubavu','germain@sp.com','2024-09-26');
/*!40000 ALTER TABLE `recharges` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `remaaining`
--

DROP TABLE IF EXISTS `remaaining`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `remaaining` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `fuelName` varchar(50) NOT NULL,
  `Quantity` varchar(50) NOT NULL,
  `user` varchar(50) NOT NULL,
  `date` varchar(50) NOT NULL,
  `dateAndTime` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `totalAmount` varchar(50) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `remaaining`
--

LOCK TABLES `remaaining` WRITE;
/*!40000 ALTER TABLE `remaaining` DISABLE KEYS */;
/*!40000 ALTER TABLE `remaaining` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `spmanager`
--

DROP TABLE IF EXISTS `spmanager`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `spmanager` (
  `md` int(11) NOT NULL AUTO_INCREMENT,
  `ManagerUsername` varchar(100) NOT NULL,
  `ManagerPassword` varchar(100) NOT NULL,
  `managerFullName` varchar(100) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`md`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `spmanager`
--

LOCK TABLES `spmanager` WRITE;
/*!40000 ALTER TABLE `spmanager` DISABLE KEYS */;
INSERT INTO `spmanager` VALUES (1,'manager','manager@sp','MISIGARO JC','2022-02-21 14:29:04');
/*!40000 ALTER TABLE `spmanager` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `userId` int(11) NOT NULL AUTO_INCREMENT,
  `userfullNames` varchar(50) NOT NULL,
  `userPhone` varchar(15) NOT NULL,
  `userGender` varchar(100) NOT NULL,
  `userName` varchar(50) NOT NULL,
  `userPassword` varchar(50) NOT NULL,
  `userRole` varchar(50) NOT NULL,
  `userStatus` varchar(50) NOT NULL DEFAULT 'no_action',
  `userAssignedBranch` varchar(50) NOT NULL,
  `accountOwner` varchar(50) NOT NULL DEFAULT 'you',
  `SupervisedBy` varchar(50) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`userId`),
  UNIQUE KEY `userName` (`userName`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (4,'Muhire Jean','0789239908','Male','muhire@sp.com','muhire@123','Supervisor','no_action','Rubavu','you','manager','2022-05-15 15:55:25'),(5,'Nkinzingabo Germain','0789499724','Male','germain@sp.com','germain@123','Pump Attendant','no_action','Rubavu','you','muhire@sp.com','2022-05-15 16:09:00');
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

-- Dump completed on 2024-09-30 11:50:19
