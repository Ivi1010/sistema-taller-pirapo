-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: taller_confeccion_pirapo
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
-- Table structure for table `aporte_municipal`
--

DROP TABLE IF EXISTS `aporte_municipal`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `aporte_municipal` (
  `id_aporte` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `fecha_aporte` date NOT NULL,
  `monto` decimal(14,2) NOT NULL,
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id_aporte`),
  CONSTRAINT `chk_aporte_monto` CHECK (`monto` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aporte_municipal`
--

LOCK TABLES `aporte_municipal` WRITE;
/*!40000 ALTER TABLE `aporte_municipal` DISABLE KEYS */;
INSERT INTO `aporte_municipal` VALUES (1,'2026-11-04',300000.00,'Aporte para el pago de la máquina Recta industrial'),(2,'2026-11-20',1000000.00,'Aporte para la caja del taller'),(3,'2026-12-08',300000.00,'Aporte por cargar el almacen');
/*!40000 ALTER TABLE `aporte_municipal` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `atributo_producto`
--

DROP TABLE IF EXISTS `atributo_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `atributo_producto` (
  `id_atributo` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_atributo` varchar(100) NOT NULL,
  `tipo_dato` enum('Texto','Numero','Fecha','Booleano') NOT NULL DEFAULT 'Texto',
  `nivel_aplicacion` enum('Producto','Variante') NOT NULL DEFAULT 'Variante',
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_atributo`),
  UNIQUE KEY `uq_atributo_producto_nombre` (`nombre_atributo`)
) ENGINE=InnoDB AUTO_INCREMENT=93 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `atributo_producto`
--

LOCK TABLES `atributo_producto` WRITE;
/*!40000 ALTER TABLE `atributo_producto` DISABLE KEYS */;
INSERT INTO `atributo_producto` VALUES (1,'Composición','Texto','Variante',1),(2,'Tipo de tela','Texto','Variante',1),(3,'Ancho','Numero','Variante',1),(4,'Material','Texto','Variante',1),(5,'Tipo de tijera','Texto','Variante',1),(6,'Tipo de aguja','Texto','Variante',1),(7,'Grosor','Texto','Variante',1),(8,'Tipo de regla','Texto','Variante',1),(9,'Longitud','Numero','Variante',1),(10,'Tipo de papel','Texto','Variante',1),(11,'Gramaje','Numero','Variante',1),(12,'Tipo de cierre','Texto','Variante',1),(13,'Diámetro','Numero','Variante',1),(14,'Tipo de hilo','Texto','Variante',1),(15,'Tipo de botón','Texto','Variante',1),(16,'Tipo de encaje','Texto','Variante',1),(17,'Tipo de cinta','Texto','Variante',1),(18,'Tipo de elástico','Texto','Variante',1),(19,'Tipo de pretina','Texto','Variante',1),(86,'Diseño','Texto','Variante',1),(88,'Máquina compatible','Texto','Variante',1),(89,'Tamaño','Texto','Variante',1),(90,'Uso','Texto','Variante',1),(91,'Modelo','Texto','Variante',1),(92,'Forma','Texto','Variante',1);
/*!40000 ALTER TABLE `atributo_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria_atributo`
--

DROP TABLE IF EXISTS `categoria_atributo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categoria_atributo` (
  `id_categoria` int(10) unsigned NOT NULL,
  `id_atributo` int(10) unsigned NOT NULL,
  `obligatorio` tinyint(1) NOT NULL DEFAULT 0,
  `orden` int(10) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_categoria`,`id_atributo`),
  KEY `fk_categoria_atributo_atributo` (`id_atributo`),
  CONSTRAINT `fk_categoria_atributo_atributo` FOREIGN KEY (`id_atributo`) REFERENCES `atributo_producto` (`id_atributo`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_categoria_atributo_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categoria_producto` (`id_categoria`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria_atributo`
--

LOCK TABLES `categoria_atributo` WRITE;
/*!40000 ALTER TABLE `categoria_atributo` DISABLE KEYS */;
INSERT INTO `categoria_atributo` VALUES (1,1,0,1),(1,2,0,2),(1,3,0,3),(1,4,0,4),(1,86,0,5),(2,4,0,2),(2,5,0,1),(2,89,0,3),(2,90,0,4),(3,4,0,3),(3,6,0,1),(3,7,0,2),(3,90,0,4),(4,4,0,3),(4,8,0,1),(4,9,0,2),(5,3,0,3),(5,9,0,4),(5,10,0,1),(5,11,0,2),(5,89,0,5),(6,4,0,3),(6,9,0,2),(6,12,0,1),(6,89,0,4),(6,91,0,5),(7,4,0,3),(7,7,0,2),(7,14,0,1),(7,88,0,4),(8,4,0,3),(8,13,0,2),(8,15,0,1),(8,89,0,4),(8,92,0,5),(9,1,0,3),(9,3,0,2),(9,4,0,4),(9,16,0,1),(9,86,0,5),(10,3,0,2),(10,4,0,3),(10,17,0,1),(10,86,0,4),(11,1,0,3),(11,3,0,2),(11,4,0,4),(11,18,0,1),(12,1,0,3),(12,3,0,2),(12,4,0,4),(12,19,0,1),(13,4,0,2),(13,9,0,1),(13,89,0,3);
/*!40000 ALTER TABLE `categoria_atributo` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `categoria_producto`
--

DROP TABLE IF EXISTS `categoria_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categoria_producto` (
  `id_categoria` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_categoria` varchar(50) NOT NULL,
  PRIMARY KEY (`id_categoria`),
  UNIQUE KEY `nombre_categoria` (`nombre_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categoria_producto`
--

LOCK TABLES `categoria_producto` WRITE;
/*!40000 ALTER TABLE `categoria_producto` DISABLE KEYS */;
INSERT INTO `categoria_producto` VALUES (3,'Aguja'),(8,'Botones'),(6,'Cierre'),(10,'Cintas'),(13,'Cintas métricas'),(11,'Elásticos'),(9,'Encajes'),(7,'Hilos'),(5,'Papel'),(12,'Pretinas'),(4,'Reglas'),(1,'Telas'),(2,'Tijeras');
/*!40000 ALTER TABLE `categoria_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `color`
--

DROP TABLE IF EXISTS `color`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `color` (
  `id_color` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_color` varchar(50) NOT NULL,
  `codigo_hex` varchar(7) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_color`),
  UNIQUE KEY `nombre_color` (`nombre_color`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `color`
--

LOCK TABLES `color` WRITE;
/*!40000 ALTER TABLE `color` DISABLE KEYS */;
INSERT INTO `color` VALUES (1,'Blanco',NULL,1),(2,'Azul','#00178a',1),(3,'Rojo',NULL,1),(4,'Amarillo','#fdf626',1);
/*!40000 ALTER TABLE `color` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `compra`
--

DROP TABLE IF EXISTS `compra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `compra` (
  `id_compra` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_persona` int(10) unsigned DEFAULT NULL,
  `fecha_compra` date NOT NULL,
  `total` decimal(14,2) NOT NULL DEFAULT 0.00,
  PRIMARY KEY (`id_compra`),
  KEY `idx_compra_persona` (`id_persona`),
  CONSTRAINT `fk_compra_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON UPDATE CASCADE,
  CONSTRAINT `chk_compra_total` CHECK (`total` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `compra`
--

LOCK TABLES `compra` WRITE;
/*!40000 ALTER TABLE `compra` DISABLE KEYS */;
INSERT INTO `compra` VALUES (16,10,'2026-12-03',165000.00);
/*!40000 ALTER TABLE `compra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cuenta_cobrar`
--

DROP TABLE IF EXISTS `cuenta_cobrar`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cuenta_cobrar` (
  `id_cuenta_cobrar` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_venta` int(10) unsigned NOT NULL,
  `fecha_generacion` date NOT NULL,
  `monto_total` decimal(14,2) NOT NULL,
  `saldo_pendiente` decimal(14,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  PRIMARY KEY (`id_cuenta_cobrar`),
  UNIQUE KEY `uk_cuenta_venta` (`id_venta`),
  CONSTRAINT `fk_cuenta_cobrar_venta` FOREIGN KEY (`id_venta`) REFERENCES `venta` (`id_venta`) ON UPDATE CASCADE,
  CONSTRAINT `chk_cuenta_monto_total` CHECK (`monto_total` >= 0),
  CONSTRAINT `chk_cuenta_saldo` CHECK (`saldo_pendiente` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cuenta_cobrar`
--

LOCK TABLES `cuenta_cobrar` WRITE;
/*!40000 ALTER TABLE `cuenta_cobrar` DISABLE KEYS */;
INSERT INTO `cuenta_cobrar` VALUES (4,6,'2026-12-03',53000.00,8000.00,'Pendiente');
/*!40000 ALTER TABLE `cuenta_cobrar` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `curso`
--

DROP TABLE IF EXISTS `curso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `curso` (
  `id_curso` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_curso` varchar(50) NOT NULL,
  `descripcion` text DEFAULT NULL,
  PRIMARY KEY (`id_curso`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `curso`
--

LOCK TABLES `curso` WRITE;
/*!40000 ALTER TABLE `curso` DISABLE KEYS */;
INSERT INTO `curso` VALUES (1,'Curso básico de confección','Curso inicial de confección y costura.'),(2,'Curso intermedio de confección','Curso intermedio de confección y costura'),(3,'Curso avanzado de confecciÃ³n','Curso avanzado de confecciÃ³n y costura');
/*!40000 ALTER TABLE `curso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_compra`
--

DROP TABLE IF EXISTS `detalle_compra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalle_compra` (
  `id_detalle_compra` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_compra` int(10) unsigned NOT NULL,
  `id_producto` int(10) unsigned NOT NULL,
  `id_variante` int(10) unsigned DEFAULT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `precio` decimal(14,2) NOT NULL,
  `id_presentacion` int(10) unsigned DEFAULT NULL,
  `cantidad_base` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id_detalle_compra`),
  KEY `fk_detalle_compra_compra` (`id_compra`),
  KEY `fk_detalle_compra_producto` (`id_producto`),
  KEY `fk_detalle_compra_presentacion` (`id_presentacion`),
  KEY `idx_detalle_compra_variante` (`id_variante`),
  CONSTRAINT `fk_detalle_compra_compra` FOREIGN KEY (`id_compra`) REFERENCES `compra` (`id_compra`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_compra_presentacion` FOREIGN KEY (`id_presentacion`) REFERENCES `presentacion_producto` (`id_presentacion`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_compra_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_compra_variante` FOREIGN KEY (`id_variante`) REFERENCES `producto_variante` (`id_variante`) ON UPDATE CASCADE,
  CONSTRAINT `chk_detalle_compra_cantidad` CHECK (`cantidad` > 0),
  CONSTRAINT `chk_detalle_compra_precio` CHECK (`precio` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_compra`
--

LOCK TABLES `detalle_compra` WRITE;
/*!40000 ALTER TABLE `detalle_compra` DISABLE KEYS */;
INSERT INTO `detalle_compra` VALUES (17,16,12,5,3.00,15000.00,23,30.00),(18,16,13,6,4.00,30000.00,42,40.00);
/*!40000 ALTER TABLE `detalle_compra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `detalle_venta`
--

DROP TABLE IF EXISTS `detalle_venta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `detalle_venta` (
  `id_detalle_venta` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_venta` int(10) unsigned NOT NULL,
  `id_producto` int(10) unsigned NOT NULL,
  `id_variante` int(10) unsigned DEFAULT NULL,
  `id_presentacion` int(10) unsigned DEFAULT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `precio` decimal(14,2) NOT NULL,
  `porcentaje_descuento` decimal(5,2) NOT NULL DEFAULT 0.00,
  `monto_descuento` decimal(14,2) NOT NULL DEFAULT 0.00,
  `cantidad_base` decimal(12,2) DEFAULT NULL,
  PRIMARY KEY (`id_detalle_venta`),
  KEY `fk_detalle_venta_venta` (`id_venta`),
  KEY `fk_detalle_venta_producto` (`id_producto`),
  KEY `fk_detalle_venta_presentacion` (`id_presentacion`),
  KEY `idx_detalle_venta_variante` (`id_variante`),
  CONSTRAINT `fk_detalle_venta_presentacion` FOREIGN KEY (`id_presentacion`) REFERENCES `presentacion_producto` (`id_presentacion`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_venta_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_venta_variante` FOREIGN KEY (`id_variante`) REFERENCES `producto_variante` (`id_variante`) ON UPDATE CASCADE,
  CONSTRAINT `fk_detalle_venta_venta` FOREIGN KEY (`id_venta`) REFERENCES `venta` (`id_venta`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `chk_detalle_venta_cantidad` CHECK (`cantidad` > 0),
  CONSTRAINT `chk_detalle_venta_precio` CHECK (`precio` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `detalle_venta`
--

LOCK TABLES `detalle_venta` WRITE;
/*!40000 ALTER TABLE `detalle_venta` DISABLE KEYS */;
INSERT INTO `detalle_venta` VALUES (6,6,12,5,22,2.00,1500.00,0.00,0.00,2.00),(7,6,13,6,42,2.00,25000.00,0.00,0.00,20.00);
/*!40000 ALTER TABLE `detalle_venta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gasto`
--

DROP TABLE IF EXISTS `gasto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `gasto` (
  `id_gasto` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_aporte` int(10) unsigned NOT NULL,
  `fecha_gasto` date NOT NULL,
  `descripcion` text DEFAULT NULL,
  `monto` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id_gasto`),
  KEY `fk_gasto_aporte` (`id_aporte`),
  CONSTRAINT `fk_gasto_aporte` FOREIGN KEY (`id_aporte`) REFERENCES `aporte_municipal` (`id_aporte`) ON UPDATE CASCADE,
  CONSTRAINT `chk_gasto_monto` CHECK (`monto` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gasto`
--

LOCK TABLES `gasto` WRITE;
/*!40000 ALTER TABLE `gasto` DISABLE KEYS */;
INSERT INTO `gasto` VALUES (1,1,'2026-11-04','Compra de agujas de mano fina',50000.00),(2,1,'2026-11-18','Compra de un foco para la sala de confección',25000.00),(3,3,'2026-12-08','Compra de 1 rollo de seda fria',100000.00);
/*!40000 ALTER TABLE `gasto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `inscripcion`
--

DROP TABLE IF EXISTS `inscripcion`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `inscripcion` (
  `id_inscripcion` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_persona` int(10) unsigned NOT NULL,
  `id_curso` int(10) unsigned NOT NULL,
  `fecha_inscripcion` date NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activa',
  PRIMARY KEY (`id_inscripcion`),
  KEY `fk_inscripcion_persona` (`id_persona`),
  KEY `fk_inscripcion_curso` (`id_curso`),
  CONSTRAINT `fk_inscripcion_curso` FOREIGN KEY (`id_curso`) REFERENCES `curso` (`id_curso`) ON UPDATE CASCADE,
  CONSTRAINT `fk_inscripcion_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `inscripcion`
--

LOCK TABLES `inscripcion` WRITE;
/*!40000 ALTER TABLE `inscripcion` DISABLE KEYS */;
INSERT INTO `inscripcion` VALUES (1,7,3,'2026-03-05','Inactiva'),(2,9,3,'2026-03-05','Activa'),(3,11,1,'2026-12-11','Activa');
/*!40000 ALTER TABLE `inscripcion` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marca`
--

DROP TABLE IF EXISTS `marca`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `marca` (
  `id_marca` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_marca` varchar(80) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_marca`),
  UNIQUE KEY `nombre_marca` (`nombre_marca`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marca`
--

LOCK TABLES `marca` WRITE;
/*!40000 ALTER TABLE `marca` DISABLE KEYS */;
INSERT INTO `marca` VALUES (1,'Schmetz',1),(2,'Organ',1);
/*!40000 ALTER TABLE `marca` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `mensualidad`
--

DROP TABLE IF EXISTS `mensualidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `mensualidad` (
  `id_mensualidad` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_inscripcion` int(10) unsigned NOT NULL,
  `mes` int(11) NOT NULL,
  `anio` int(11) DEFAULT NULL,
  `monto` decimal(14,2) NOT NULL,
  `fecha_vencimiento` date DEFAULT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pendiente',
  PRIMARY KEY (`id_mensualidad`),
  KEY `fk_mensualidad_inscripcion` (`id_inscripcion`),
  CONSTRAINT `fk_mensualidad_inscripcion` FOREIGN KEY (`id_inscripcion`) REFERENCES `inscripcion` (`id_inscripcion`) ON UPDATE CASCADE,
  CONSTRAINT `chk_mensualidad_mes` CHECK (`mes` between 1 and 12),
  CONSTRAINT `chk_mensualidad_monto` CHECK (`monto` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mensualidad`
--

LOCK TABLES `mensualidad` WRITE;
/*!40000 ALTER TABLE `mensualidad` DISABLE KEYS */;
INSERT INTO `mensualidad` VALUES (1,2,1,2026,10000.00,'2026-08-10','Pagada'),(2,2,2,2026,10000.00,'2026-08-10','Pagada'),(3,2,3,2026,10000.00,'2026-03-10','Pagada'),(4,2,4,2026,10000.00,'2026-04-10','Pagada'),(5,2,5,2026,10000.00,'2026-05-10','Pagada'),(6,2,6,2026,10000.00,'2026-06-10','Pagada'),(7,2,7,2026,10000.00,'2026-07-10','Pagada'),(8,2,8,2026,10000.00,'2026-08-10','Pagada'),(9,2,9,2026,10000.00,'2026-09-10','Pagada'),(10,2,10,2026,10000.00,'2026-10-10','Pagada'),(11,2,11,2026,10000.00,'2026-11-10','Pagada');
/*!40000 ALTER TABLE `mensualidad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `movimiento_inventario`
--

DROP TABLE IF EXISTS `movimiento_inventario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `movimiento_inventario` (
  `id_movimiento` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_producto` int(10) unsigned NOT NULL,
  `id_variante` int(10) unsigned DEFAULT NULL,
  `id_detalle_compra` int(10) unsigned DEFAULT NULL,
  `id_detalle_venta` int(10) unsigned DEFAULT NULL,
  `tipo_movimiento` varchar(20) NOT NULL,
  `cantidad` decimal(10,2) NOT NULL,
  `fecha` date NOT NULL,
  PRIMARY KEY (`id_movimiento`),
  KEY `fk_movimiento_producto` (`id_producto`),
  KEY `fk_movimiento_detalle_compra` (`id_detalle_compra`),
  KEY `fk_movimiento_detalle_venta` (`id_detalle_venta`),
  KEY `idx_movimiento_variante` (`id_variante`),
  CONSTRAINT `fk_movimiento_detalle_compra` FOREIGN KEY (`id_detalle_compra`) REFERENCES `detalle_compra` (`id_detalle_compra`) ON UPDATE CASCADE,
  CONSTRAINT `fk_movimiento_detalle_venta` FOREIGN KEY (`id_detalle_venta`) REFERENCES `detalle_venta` (`id_detalle_venta`) ON UPDATE CASCADE,
  CONSTRAINT `fk_movimiento_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON UPDATE CASCADE,
  CONSTRAINT `fk_movimiento_variante` FOREIGN KEY (`id_variante`) REFERENCES `producto_variante` (`id_variante`) ON UPDATE CASCADE,
  CONSTRAINT `chk_movimiento_cantidad` CHECK (`cantidad` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `movimiento_inventario`
--

LOCK TABLES `movimiento_inventario` WRITE;
/*!40000 ALTER TABLE `movimiento_inventario` DISABLE KEYS */;
INSERT INTO `movimiento_inventario` VALUES (30,12,5,17,NULL,'Entrada',30.00,'2026-12-03'),(31,13,6,18,NULL,'Entrada',40.00,'2026-12-03'),(32,12,5,NULL,6,'Salida',2.00,'2026-12-03'),(33,13,6,NULL,7,'Salida',20.00,'2026-12-03'),(34,12,5,NULL,NULL,'Entrada',3.00,'2026-12-07'),(35,11,2,NULL,NULL,'Entrada',10000.00,'2026-12-08');
/*!40000 ALTER TABLE `movimiento_inventario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pago_compra`
--

DROP TABLE IF EXISTS `pago_compra`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pago_compra` (
  `id_pago_compra` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_compra` int(10) unsigned NOT NULL,
  `fecha_pago` date NOT NULL,
  `monto_pagado` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id_pago_compra`),
  KEY `idx_pago_compra_compra` (`id_compra`),
  CONSTRAINT `fk_pago_compra_compra` FOREIGN KEY (`id_compra`) REFERENCES `compra` (`id_compra`) ON UPDATE CASCADE,
  CONSTRAINT `chk_pago_compra_monto` CHECK (`monto_pagado` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pago_compra`
--

LOCK TABLES `pago_compra` WRITE;
/*!40000 ALTER TABLE `pago_compra` DISABLE KEYS */;
INSERT INTO `pago_compra` VALUES (12,16,'2026-12-03',65000.00),(13,16,'2026-12-03',20000.00),(14,16,'2026-12-07',30000.00);
/*!40000 ALTER TABLE `pago_compra` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pago_cuenta`
--

DROP TABLE IF EXISTS `pago_cuenta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pago_cuenta` (
  `id_pago_cuenta` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_cuenta_cobrar` int(10) unsigned NOT NULL,
  `fecha_pago` date NOT NULL,
  `monto_pagado` decimal(14,2) NOT NULL,
  PRIMARY KEY (`id_pago_cuenta`),
  KEY `fk_pago_cuenta` (`id_cuenta_cobrar`),
  CONSTRAINT `fk_pago_cuenta` FOREIGN KEY (`id_cuenta_cobrar`) REFERENCES `cuenta_cobrar` (`id_cuenta_cobrar`) ON UPDATE CASCADE,
  CONSTRAINT `chk_pago_cuenta_monto` CHECK (`monto_pagado` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pago_cuenta`
--

LOCK TABLES `pago_cuenta` WRITE;
/*!40000 ALTER TABLE `pago_cuenta` DISABLE KEYS */;
INSERT INTO `pago_cuenta` VALUES (5,4,'2026-12-03',30000.00),(6,4,'2026-12-03',15000.00);
/*!40000 ALTER TABLE `pago_cuenta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pago_mensualidad`
--

DROP TABLE IF EXISTS `pago_mensualidad`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `pago_mensualidad` (
  `id_pago` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_mensualidad` int(10) unsigned NOT NULL,
  `fecha_pago` date NOT NULL,
  `monto_pagado` decimal(14,2) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Pagado',
  `motivo_anulacion` varchar(255) DEFAULT NULL,
  `fecha_anulacion` date DEFAULT NULL,
  PRIMARY KEY (`id_pago`),
  KEY `fk_pago_mensualidad` (`id_mensualidad`),
  CONSTRAINT `fk_pago_mensualidad` FOREIGN KEY (`id_mensualidad`) REFERENCES `mensualidad` (`id_mensualidad`) ON UPDATE CASCADE,
  CONSTRAINT `chk_pago_mensualidad_monto` CHECK (`monto_pagado` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pago_mensualidad`
--

LOCK TABLES `pago_mensualidad` WRITE;
/*!40000 ALTER TABLE `pago_mensualidad` DISABLE KEYS */;
INSERT INTO `pago_mensualidad` VALUES (1,1,'2026-08-19',10000.00,'Pagado',NULL,NULL),(2,2,'2026-08-19',10000.00,'Pagado',NULL,NULL),(3,3,'2026-08-26',10000.00,'Pagado',NULL,NULL),(4,4,'2026-09-01',10000.00,'Anulado','La alumna no pago por este mes','2026-10-21'),(5,5,'2026-09-01',10000.00,'Pagado',NULL,NULL),(6,6,'2026-09-01',10000.00,'Anulado','Se registró una mensualidad de mas','2026-09-02'),(7,4,'2026-11-19',10000.00,'Pagado',NULL,NULL),(8,6,'2026-12-08',10000.00,'Pagado',NULL,NULL),(9,7,'2026-12-08',10000.00,'Pagado',NULL,NULL),(10,8,'2026-12-08',10000.00,'Pagado',NULL,NULL),(11,9,'2026-12-08',10000.00,'Pagado',NULL,NULL),(12,10,'2026-12-08',10000.00,'Pagado',NULL,NULL),(13,11,'2026-12-08',10000.00,'Pagado',NULL,NULL);
/*!40000 ALTER TABLE `pago_mensualidad` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `persona`
--

DROP TABLE IF EXISTS `persona`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `persona` (
  `id_persona` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `cedula` varchar(20) DEFAULT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `apellido` varchar(50) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` varchar(100) DEFAULT NULL,
  `tipo_persona` varchar(20) NOT NULL DEFAULT 'Fisica',
  `razon_social` varchar(150) DEFAULT NULL,
  `ruc` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id_persona`),
  UNIQUE KEY `cedula` (`cedula`),
  UNIQUE KEY `uk_persona_ruc` (`ruc`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `persona`
--

LOCK TABLES `persona` WRITE;
/*!40000 ALTER TABLE `persona` DISABLE KEYS */;
INSERT INTO `persona` VALUES (7,'6172800','Meliza Dahiana','Sosa Rios','0982766810','Pirapó','Fisica',NULL,NULL),(8,'5677810','Blanca Lisandra','Perez Arzamendia','0984566789','Hohenau','Fisica',NULL,NULL),(9,'4768541','Veronica Ester','Rios Trinidad','0984496960','Pirapó','Fisica',NULL,NULL),(10,NULL,NULL,NULL,'0984775655','Vella Vista','Juridica','Ñanduti textiles','2200300-1'),(11,'8766543','Ignacia','Vera Ramirez','0985776891','Vacay','Fisica',NULL,NULL),(12,NULL,NULL,NULL,'0982444354','Pilar','Juridica','Textiles Pilar','5432678-2');
/*!40000 ALTER TABLE `persona` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `persona_rol`
--

DROP TABLE IF EXISTS `persona_rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `persona_rol` (
  `id_persona_rol` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_persona` int(10) unsigned NOT NULL,
  `id_rol` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id_persona_rol`),
  UNIQUE KEY `uk_persona_rol` (`id_persona`,`id_rol`),
  KEY `fk_persona_rol_rol` (`id_rol`),
  CONSTRAINT `fk_persona_rol_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `fk_persona_rol_rol` FOREIGN KEY (`id_rol`) REFERENCES `rol` (`id_rol`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `persona_rol`
--

LOCK TABLES `persona_rol` WRITE;
/*!40000 ALTER TABLE `persona_rol` DISABLE KEYS */;
INSERT INTO `persona_rol` VALUES (13,7,1),(6,8,2),(14,9,1),(16,10,3),(17,11,1),(18,12,3);
/*!40000 ALTER TABLE `persona_rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `presentacion_producto`
--

DROP TABLE IF EXISTS `presentacion_producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `presentacion_producto` (
  `id_presentacion` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_producto` int(10) unsigned NOT NULL,
  `id_variante` int(10) unsigned DEFAULT NULL,
  `nombre_presentacion` varchar(100) NOT NULL,
  `factor_conversion` decimal(12,4) NOT NULL,
  `precio_venta` decimal(14,2) NOT NULL DEFAULT 0.00,
  `permite_contenido_variable` tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id_presentacion`),
  UNIQUE KEY `uq_presentacion_variante` (`id_producto`,`id_variante`,`nombre_presentacion`,`factor_conversion`),
  KEY `idx_presentacion_producto` (`id_producto`),
  KEY `idx_presentacion_variante` (`id_variante`),
  CONSTRAINT `fk_presentacion_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON UPDATE CASCADE,
  CONSTRAINT `fk_presentacion_variante` FOREIGN KEY (`id_variante`) REFERENCES `producto_variante` (`id_variante`) ON UPDATE CASCADE,
  CONSTRAINT `CONSTRAINT_1` CHECK (`factor_conversion` > 0),
  CONSTRAINT `CONSTRAINT_2` CHECK (`precio_venta` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=57 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `presentacion_producto`
--

LOCK TABLES `presentacion_producto` WRITE;
/*!40000 ALTER TABLE `presentacion_producto` DISABLE KEYS */;
INSERT INTO `presentacion_producto` VALUES (4,7,1,'Metro',100.0000,25000.00,0),(11,9,3,'Unidad',1.0000,1000.00,1),(12,9,3,'Paquete',10.0000,10000.00,1),(13,9,3,'Paquete',25.0000,25000.00,0),(16,10,4,'unidad',1.0000,50.00,1),(17,10,4,'paquete',10.0000,500000.00,0),(22,12,5,'unidad',1.0000,1500.00,0),(23,12,5,'cantidad',10.0000,12000.00,0),(39,11,2,'Metro',100.0000,15000.00,0),(40,11,2,'1 Fardo',20.0000,30000.00,0),(41,13,6,'metros',5.0000,30000.00,0),(42,13,6,'metros',10.0000,25000.00,0),(43,14,7,'unidad',1.0000,4000.00,0),(44,14,7,'paquete',10.0000,20000.00,0),(45,14,7,'Paquete',25.0000,45000.00,0),(55,7,1,'Centímetro',1.0000,250.00,0),(56,11,2,'Centímetro',1.0000,150.00,0);
/*!40000 ALTER TABLE `presentacion_producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto`
--

DROP TABLE IF EXISTS `producto`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `producto` (
  `id_producto` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_categoria` int(10) unsigned NOT NULL,
  `id_unidad_base` int(10) unsigned DEFAULT NULL,
  `nombre_producto` varchar(100) NOT NULL,
  PRIMARY KEY (`id_producto`),
  UNIQUE KEY `uq_producto_nombre` (`nombre_producto`),
  KEY `fk_producto_categoria` (`id_categoria`),
  KEY `fk_producto_unidad_base` (`id_unidad_base`),
  CONSTRAINT `fk_producto_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categoria_producto` (`id_categoria`) ON UPDATE CASCADE,
  CONSTRAINT `fk_producto_unidad_base` FOREIGN KEY (`id_unidad_base`) REFERENCES `unidad_medida` (`id_unidad`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto`
--

LOCK TABLES `producto` WRITE;
/*!40000 ALTER TABLE `producto` DISABLE KEYS */;
INSERT INTO `producto` VALUES (7,1,3,'Tela de algodon'),(9,3,1,'Aguja de mano (fino)'),(10,4,1,'Regla de trasado'),(11,1,3,'Tela polar'),(12,5,1,'Papel sulfito blanco'),(13,1,3,'Seda Fría'),(14,3,1,'Aguja de OverlocK');
/*!40000 ALTER TABLE `producto` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `producto_variante`
--

DROP TABLE IF EXISTS `producto_variante`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `producto_variante` (
  `id_variante` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_producto` int(10) unsigned NOT NULL,
  `id_marca` int(10) unsigned DEFAULT NULL,
  `id_color` int(10) unsigned DEFAULT NULL,
  `codigo_variante` varchar(50) DEFAULT NULL,
  `descripcion_variante` varchar(150) DEFAULT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_variante`),
  UNIQUE KEY `codigo_variante` (`codigo_variante`),
  KEY `idx_variante_producto` (`id_producto`),
  KEY `idx_variante_marca` (`id_marca`),
  KEY `idx_variante_color` (`id_color`),
  CONSTRAINT `fk_variante_color` FOREIGN KEY (`id_color`) REFERENCES `color` (`id_color`) ON UPDATE CASCADE,
  CONSTRAINT `fk_variante_marca` FOREIGN KEY (`id_marca`) REFERENCES `marca` (`id_marca`) ON UPDATE CASCADE,
  CONSTRAINT `fk_variante_producto` FOREIGN KEY (`id_producto`) REFERENCES `producto` (`id_producto`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `producto_variante`
--

LOCK TABLES `producto_variante` WRITE;
/*!40000 ALTER TABLE `producto_variante` DISABLE KEYS */;
INSERT INTO `producto_variante` VALUES (1,7,NULL,NULL,'PROD-0007','Variante inicial',1),(2,11,NULL,NULL,'PROD-0011','Variante inicial',1),(3,9,NULL,NULL,'PROD-0009','Variante inicial',1),(4,10,NULL,NULL,'PROD-0010','Variante inicial',1),(5,12,NULL,NULL,'PROD-0012','Variante inicial',1),(6,13,NULL,NULL,NULL,'20',1),(7,14,1,NULL,'B‑27','Aguja de la maquina de Overlock',1),(8,14,2,NULL,'DCx27',NULL,1),(9,9,1,NULL,NULL,NULL,1);
/*!40000 ALTER TABLE `producto_variante` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `regla_descuento`
--

DROP TABLE IF EXISTS `regla_descuento`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `regla_descuento` (
  `id_regla` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_categoria` int(10) unsigned NOT NULL,
  `cantidad_minima_cm` decimal(12,2) NOT NULL,
  `porcentaje` decimal(5,2) NOT NULL,
  `estado` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id_regla`),
  UNIQUE KEY `uq_regla_categoria_cantidad` (`id_categoria`,`cantidad_minima_cm`),
  KEY `idx_regla_categoria` (`id_categoria`),
  CONSTRAINT `fk_regla_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `categoria_producto` (`id_categoria`) ON UPDATE CASCADE,
  CONSTRAINT `chk_regla_cantidad` CHECK (`cantidad_minima_cm` > 0),
  CONSTRAINT `chk_regla_porcentaje` CHECK (`porcentaje` > 0 and `porcentaje` <= 100)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `regla_descuento`
--

LOCK TABLES `regla_descuento` WRITE;
/*!40000 ALTER TABLE `regla_descuento` DISABLE KEYS */;
INSERT INTO `regla_descuento` VALUES (1,1,500.00,10.00,1);
/*!40000 ALTER TABLE `regla_descuento` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol`
--

DROP TABLE IF EXISTS `rol`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rol` (
  `id_rol` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) NOT NULL,
  PRIMARY KEY (`id_rol`),
  UNIQUE KEY `nombre_rol` (`nombre_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol`
--

LOCK TABLES `rol` WRITE;
/*!40000 ALTER TABLE `rol` DISABLE KEYS */;
INSERT INTO `rol` VALUES (1,'Alumna'),(2,'Cliente'),(3,'Proveedor');
/*!40000 ALTER TABLE `rol` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rol_acceso`
--

DROP TABLE IF EXISTS `rol_acceso`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rol_acceso` (
  `id_rol_acceso` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_rol` varchar(50) NOT NULL,
  PRIMARY KEY (`id_rol_acceso`),
  UNIQUE KEY `nombre_rol` (`nombre_rol`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rol_acceso`
--

LOCK TABLES `rol_acceso` WRITE;
/*!40000 ALTER TABLE `rol_acceso` DISABLE KEYS */;
INSERT INTO `rol_acceso` VALUES (1,'Administrador'),(2,'Encargada de Alumnas'),(3,'Encargada de Ventas');
/*!40000 ALTER TABLE `rol_acceso` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `unidad_medida`
--

DROP TABLE IF EXISTS `unidad_medida`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `unidad_medida` (
  `id_unidad` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_unidad` varchar(50) NOT NULL,
  `abreviatura` varchar(10) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  PRIMARY KEY (`id_unidad`),
  UNIQUE KEY `nombre_unidad` (`nombre_unidad`),
  UNIQUE KEY `abreviatura` (`abreviatura`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `unidad_medida`
--

LOCK TABLES `unidad_medida` WRITE;
/*!40000 ALTER TABLE `unidad_medida` DISABLE KEYS */;
INSERT INTO `unidad_medida` VALUES (1,'Unidad','un','Activo'),(2,'Metro','m','Activo'),(3,'Centímetro','cm','Activo'),(4,'Kilogramo','kg','Activo'),(5,'Gramo','g','Activo'),(6,'Litro','L','Activo'),(7,'Mililitro','ml','Activo');
/*!40000 ALTER TABLE `unidad_medida` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `usuario`
--

DROP TABLE IF EXISTS `usuario`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `usuario` (
  `id_usuario` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_usuario` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `estado` varchar(20) NOT NULL DEFAULT 'Activo',
  `id_rol_acceso` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id_usuario`),
  UNIQUE KEY `nombre_usuario` (`nombre_usuario`),
  KEY `fk_usuario_rol_acceso` (`id_rol_acceso`),
  CONSTRAINT `fk_usuario_rol_acceso` FOREIGN KEY (`id_rol_acceso`) REFERENCES `rol_acceso` (`id_rol_acceso`) ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `usuario`
--

LOCK TABLES `usuario` WRITE;
/*!40000 ALTER TABLE `usuario` DISABLE KEYS */;
INSERT INTO `usuario` VALUES (3,'encargada','$2y$10$jVjXvXqbTQmSku92ggap2u5lHARhw1sYMjsTNimAixrPt3FDPs2Jm','Activo',1),(4,'MeliSosa','$2y$10$qFErzKmtFMIfiafU/aaoz.Xtw5VLPSGCPViWJj2O5WpIk2jnKis66','Activo',2);
/*!40000 ALTER TABLE `usuario` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `variante_atributo_valor`
--

DROP TABLE IF EXISTS `variante_atributo_valor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `variante_atributo_valor` (
  `id_variante_atributo` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_variante` int(10) unsigned NOT NULL,
  `id_atributo` int(10) unsigned NOT NULL,
  `valor` varchar(255) NOT NULL,
  PRIMARY KEY (`id_variante_atributo`),
  UNIQUE KEY `uq_variante_atributo_valor` (`id_variante`,`id_atributo`),
  KEY `fk_vav_atributo` (`id_atributo`),
  CONSTRAINT `fk_vav_atributo` FOREIGN KEY (`id_atributo`) REFERENCES `atributo_producto` (`id_atributo`) ON UPDATE CASCADE,
  CONSTRAINT `fk_vav_variante` FOREIGN KEY (`id_variante`) REFERENCES `producto_variante` (`id_variante`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `variante_atributo_valor`
--

LOCK TABLES `variante_atributo_valor` WRITE;
/*!40000 ALTER TABLE `variante_atributo_valor` DISABLE KEYS */;
/*!40000 ALTER TABLE `variante_atributo_valor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `venta`
--

DROP TABLE IF EXISTS `venta`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `venta` (
  `id_venta` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `id_persona` int(10) unsigned NOT NULL,
  `fecha_venta` date NOT NULL,
  `total` decimal(14,2) NOT NULL DEFAULT 0.00,
  `estado_pago` varchar(20) NOT NULL DEFAULT 'Pagado',
  PRIMARY KEY (`id_venta`),
  KEY `fk_venta_persona` (`id_persona`),
  CONSTRAINT `fk_venta_persona` FOREIGN KEY (`id_persona`) REFERENCES `persona` (`id_persona`) ON UPDATE CASCADE,
  CONSTRAINT `chk_venta_total` CHECK (`total` >= 0)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `venta`
--

LOCK TABLES `venta` WRITE;
/*!40000 ALTER TABLE `venta` DISABLE KEYS */;
INSERT INTO `venta` VALUES (6,7,'2026-12-03',53000.00,'Parcial');
/*!40000 ALTER TABLE `venta` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'taller_confeccion_pirapo'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-08 10:09:16
