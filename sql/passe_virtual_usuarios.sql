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
-- Table structure for table `usuarios`
--

DROP TABLE IF EXISTS `usuarios`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `usuarios` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `tipo_passe` enum('comum','estudante','idoso','professor') DEFAULT 'comum',
  `telefone` varchar(20) DEFAULT NULL,
  `nascimento` date DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `saldo` decimal(10,2) DEFAULT '0.00',
  `foto` varchar(255) DEFAULT NULL,
  `data_cadastro` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role` varchar(20) NOT NULL DEFAULT 'usuario',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `cpf` (`cpf`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuarios`
--

LOCK TABLES `usuarios` WRITE;
/*!40000 ALTER TABLE `usuarios` DISABLE KEYS */;
INSERT INTO `usuarios` VALUES (1,'Conta Teste','teste@passevirtual.com','e10adc3949ba59abbe56e057f20f883e','12345678900','comum',NULL,NULL,NULL,110.00,NULL,'2025-08-25 17:27:45','usuario'),(2,'Gustavo Felix','gustavof@gmail.com','25d55ad283aa400af464c76d713c07ad','12345678909','estudante',NULL,NULL,NULL,13.00,NULL,'2025-08-27 17:15:37','usuario'),(4,'rico','dharllanponto@gmail.com','e10adc3949ba59abbe56e057f20f883e','1111111111111111','professor',NULL,NULL,NULL,3.02,NULL,'2025-08-27 17:17:04','usuario'),(5,'Lealdabeeed','leal71@gmail.com','$2y$10$qr7wiOzUaCfC4cGIvbso3ehgerxIx/Ia0zfGm01oUQos0OLOBggD.','52255789209','estudante','19981162892','1999-11-21','16',0.00,NULL,'2025-09-24 17:46:32','usuario'),(6,'nao e lealk','leal123#999@gmail.com','$2y$10$.yX16DoH7A/mjcNotk3Z1u3MZcti34nThK/So8ucCRTnUpGnU/JBS','09089076509','estudante','199855198653','1999-01-21','rua pua pereira',20085.00,NULL,'2025-11-13 18:30:57','usuario'),(7,'kaio barbosa silva','kaio123@gmail.com','$2y$10$fw51zbOF9sY715vCXgto4OtfMY.rZzOEbz1bovXh6dTF14S6fbMwy','12356789098','estudante','129981162892','1999-01-01','rua barbstk',0.00,NULL,'2025-11-24 16:22:18','usuario'),(8,'Dharllan Rickelmy Barbosa Silva','dharllanrickelmy3@gmail.com','$2y$10$Q0QiHTtNfy1WM1nujRxosuKr.1jDISobCSaEkb33.YNKzu8PE69IS','12356099098','estudante','129931162892','1999-10-31','rua barbstkkk',360.00,NULL,'2025-11-24 16:54:41','admin'),(9,'kaio bafrbosa silva','kaio1223@gmail.com','$2y$10$VAioiYBrJQC/9M6LzL06i.N58IFaWzS024y5nMqd9SUL5r4bM2rYS','12356299098','comum','129981162822','1999-10-31','rua ba2rbstk',0.00,NULL,'2025-11-24 20:28:50','usuario');
/*!40000 ALTER TABLE `usuarios` ENABLE KEYS */;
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
