-- MySQL dump 10.13  Distrib 8.0.33, for Win64 (x86_64)
--
-- Host: localhost    Database: passe_virtual
-- ------------------------------------------------------
-- Server version	8.0.33

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `recargas`
--

DROP TABLE IF EXISTS `recargas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recargas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `metodo_pagamento` enum('pix','cartao','boleto') DEFAULT 'pix',
  `data_recarga` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` enum('pendente','confirmada','cancelada') DEFAULT 'confirmada',
  `data_criacao` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `recargas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recargas`
--

LOCK TABLES `recargas` WRITE;
/*!40000 ALTER TABLE `recargas` DISABLE KEYS */;
INSERT INTO `recargas` VALUES (1,4,1.00,'pix','2025-09-04 17:57:30','confirmada','2025-11-24 15:34:49'),(2,4,2.02,'pix','2025-09-04 18:28:13','confirmada','2025-11-24 15:34:49'),(3,2,12.00,'pix','2025-09-24 17:43:18','confirmada','2025-11-24 15:34:49'),(4,2,1.00,'pix','2025-09-29 16:31:51','confirmada','2025-11-24 15:34:49'),(5,6,10.00,'pix','2025-11-17 17:22:46','confirmada','2025-11-24 15:34:49'),(6,6,10.00,'pix','2025-11-17 17:23:12','confirmada','2025-11-24 15:34:49'),(7,6,11.00,'pix','2025-11-17 17:23:14','confirmada','2025-11-24 15:34:49'),(8,6,12.00,'pix','2025-11-17 17:23:15','confirmada','2025-11-24 15:34:49'),(9,6,21.00,'pix','2025-11-17 17:23:16','confirmada','2025-11-24 15:34:49'),(10,6,21.00,'pix','2025-11-17 17:23:17','confirmada','2025-11-24 15:34:49'),(11,6,20000.00,'pix','2025-11-17 19:05:28','confirmada','2025-11-24 15:34:49'),(12,8,19.99,'pix','2025-11-24 18:51:58','confirmada','2025-11-24 15:51:58'),(13,8,1000.00,'pix','2025-11-24 20:07:19','confirmada','2025-11-24 17:07:19'),(14,8,20.00,'pix','2025-11-24 20:11:44','confirmada','2025-11-24 17:11:44'),(15,8,20.00,'pix','2025-11-24 20:11:55','confirmada','2025-11-24 17:11:55'),(16,8,100.00,'pix','2025-11-24 20:11:57','confirmada','2025-11-24 17:11:57'),(17,8,100.00,'pix','2025-11-24 20:12:16','confirmada','2025-11-24 17:12:16'),(18,8,50.00,'pix','2025-11-24 20:12:18','confirmada','2025-11-24 17:12:18'),(19,8,20.00,'pix','2025-11-24 20:12:20','confirmada','2025-11-24 17:12:20'),(20,8,10.00,'pix','2025-11-24 20:12:21','confirmada','2025-11-24 17:12:21');
/*!40000 ALTER TABLE `recargas` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-24 17:42:58
