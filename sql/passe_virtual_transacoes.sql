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
-- Table structure for table `transacoes`
--

DROP TABLE IF EXISTS `transacoes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transacoes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_usuario` int NOT NULL,
  `tipo` enum('recarga','pagamento_passagem') NOT NULL,
  `valor` decimal(10,2) NOT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `data_transacao` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `status` varchar(20) DEFAULT 'aprovado',
  PRIMARY KEY (`id`),
  KEY `id_usuario` (`id_usuario`),
  CONSTRAINT `transacoes_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `transacoes`
--

LOCK TABLES `transacoes` WRITE;
/*!40000 ALTER TABLE `transacoes` DISABLE KEYS */;
INSERT INTO `transacoes` VALUES (1,4,'recarga',1.00,'Recarga via PIX','2025-09-04 17:57:30','aprovado'),(2,4,'recarga',2.02,'Recarga via PIX','2025-09-04 18:28:13','aprovado'),(3,2,'recarga',12.00,'Recarga via PIX','2025-09-24 17:43:18','aprovado'),(4,2,'recarga',1.00,'Recarga via PIX','2025-09-29 16:31:51','aprovado'),(5,6,'recarga',10.00,'Recarga via PIX','2025-11-17 17:22:46','aprovado'),(6,6,'recarga',10.00,'Recarga via PIX','2025-11-17 17:23:12','aprovado'),(7,6,'recarga',11.00,'Recarga via PIX','2025-11-17 17:23:14','aprovado'),(8,6,'recarga',12.00,'Recarga via PIX','2025-11-17 17:23:15','aprovado'),(9,6,'recarga',21.00,'Recarga via PIX','2025-11-17 17:23:16','aprovado'),(10,6,'recarga',21.00,'Recarga via PIX','2025-11-17 17:23:17','aprovado'),(11,6,'recarga',20000.00,'Recarga via PIX','2025-11-17 19:05:28','aprovado'),(12,8,'recarga',20.00,'Recarga via PIX','2025-11-24 18:51:58','aprovado'),(13,8,'recarga',20.00,'Recarga via PIX','2025-11-24 20:07:19','aprovado'),(14,8,'recarga',20.00,'Recarga via PIX','2025-11-24 20:11:44','aprovado'),(15,8,'recarga',20.00,'Recarga via PIX','2025-11-24 20:11:55','aprovado'),(16,8,'recarga',100.00,'Recarga via PIX','2025-11-24 20:11:57','aprovado'),(17,8,'recarga',100.00,'Recarga via PIX','2025-11-24 20:12:16','aprovado'),(18,8,'recarga',50.00,'Recarga via PIX','2025-11-24 20:12:18','aprovado'),(19,8,'recarga',20.00,'Recarga via PIX','2025-11-24 20:12:20','aprovado'),(20,8,'recarga',10.00,'Recarga via PIX','2025-11-24 20:12:21','aprovado');
/*!40000 ALTER TABLE `transacoes` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-11-24 17:42:59
