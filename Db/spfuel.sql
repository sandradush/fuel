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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cards`
--

LOCK TABLES `cards` WRITE;
/*!40000 ALTER TABLE `cards` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `clients`
--

LOCK TABLES `clients` WRITE;
/*!40000 ALTER TABLE `clients` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fuelatsp`
--

LOCK TABLES `fuelatsp` WRITE;
/*!40000 ALTER TABLE `fuelatsp` DISABLE KEYS */;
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recharges`
--

LOCK TABLES `recharges` WRITE;
/*!40000 ALTER TABLE `recharges` DISABLE KEYS */;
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
  `spBranch` varchar(50) NOT NULL,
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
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

-- Dump completed on 2025-02-22 16:15:49
