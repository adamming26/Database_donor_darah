-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: localhost    Database: donor_darah_kdi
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
-- Current Database: `donor_darah_kdi`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `donor_darah_kdi` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `donor_darah_kdi`;

--
-- Table structure for table `donasi`
--

DROP TABLE IF EXISTS `donasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `donasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_respon` int NOT NULL,
  `id_fasilitas` int DEFAULT NULL,
  `tanggal_jadwal` datetime DEFAULT NULL,
  `status_donasi` enum('terjadwal','selesai','tidak dilanjutkan') DEFAULT 'terjadwal',
  `tanggal_selesai` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_respon` (`id_respon`),
  KEY `id_fasilitas` (`id_fasilitas`),
  CONSTRAINT `donasi_ibfk_1` FOREIGN KEY (`id_respon`) REFERENCES `respon_donor` (`id`),
  CONSTRAINT `donasi_ibfk_2` FOREIGN KEY (`id_fasilitas`) REFERENCES `fasilitas_kesehatan` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7057 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `donasi`
--

LOCK TABLES `donasi` WRITE;
/*!40000 ALTER TABLE `donasi` DISABLE KEYS */;
INSERT INTO `donasi` VALUES (7001,6001,2001,'2026-12-05 00:00:00','terjadwal',NULL),(7002,6002,2002,'2026-12-06 00:00:00','selesai','2026-12-06 00:00:00'),(7003,6003,2003,'2026-12-07 00:00:00','selesai','2026-12-07 00:00:00'),(7004,6004,2004,'2026-12-08 00:00:00','tidak dilanjutkan',NULL),(7005,6005,2005,'2026-12-09 00:00:00','selesai','2026-12-09 00:00:00'),(7006,6006,2006,'2026-12-10 00:00:00','selesai','2026-12-10 00:00:00'),(7007,6007,2007,'2026-12-11 00:00:00','terjadwal',NULL),(7008,6008,2008,'2026-12-12 00:00:00','selesai','2026-12-12 00:00:00'),(7009,6009,2009,'2026-12-13 00:00:00','selesai','2026-12-13 00:00:00'),(7010,6010,2010,'2026-12-14 00:00:00','terjadwal',NULL),(7011,6011,2011,'2026-12-15 00:00:00','selesai','2026-12-15 00:00:00'),(7012,6012,2012,'2026-12-16 00:00:00','selesai','2026-12-16 00:00:00'),(7013,6013,2013,'2026-12-17 00:00:00','terjadwal',NULL),(7014,6014,2014,'2026-12-18 00:00:00','selesai','2026-12-18 00:00:00'),(7015,6015,2015,'2026-12-19 00:00:00','selesai','2026-12-19 00:00:00'),(7016,6016,2016,'2026-12-20 00:00:00','tidak dilanjutkan',NULL),(7017,6017,2017,'2026-12-21 00:00:00','terjadwal',NULL),(7018,6018,2018,'2026-12-22 00:00:00','selesai','2026-12-22 00:00:00'),(7019,6019,2019,'2026-12-23 00:00:00','terjadwal',NULL),(7020,6020,2020,'2026-12-24 00:00:00','selesai','2026-12-24 00:00:00'),(7021,6021,2021,'2026-12-25 00:00:00','selesai','2026-12-25 00:00:00'),(7022,6022,2022,'2026-12-26 00:00:00','terjadwal',NULL),(7023,6023,2023,'2026-12-27 00:00:00','selesai','2026-12-27 00:00:00'),(7024,6024,2024,'2026-12-28 00:00:00','selesai','2026-12-28 00:00:00'),(7025,6025,2025,'2026-12-29 00:00:00','terjadwal',NULL),(7026,6026,2026,'2026-12-30 00:00:00','selesai','2026-12-30 00:00:00'),(7027,6027,2027,'2026-12-31 00:00:00','selesai','2026-12-31 00:00:00'),(7028,6028,2028,'2027-01-02 00:00:00','terjadwal',NULL),(7029,6029,2029,'2027-01-03 00:00:00','selesai','2027-01-03 00:00:00'),(7030,6030,2030,'2027-01-04 00:00:00','selesai','2027-01-04 00:00:00'),(7031,6031,2031,'2027-01-05 00:00:00','terjadwal',NULL),(7032,6032,2032,'2027-01-06 00:00:00','selesai','2027-01-06 00:00:00'),(7033,6033,2033,'2027-01-07 00:00:00','selesai','2027-01-07 00:00:00'),(7034,6034,2034,'2027-01-08 00:00:00','terjadwal',NULL),(7035,6035,2035,'2027-01-09 00:00:00','selesai','2027-01-09 00:00:00'),(7036,6036,2036,'2027-01-10 00:00:00','selesai','2027-01-10 00:00:00'),(7037,6037,2037,'2027-01-11 00:00:00','tidak dilanjutkan',NULL),(7038,6038,2038,'2027-01-12 00:00:00','selesai','2027-01-12 00:00:00'),(7039,6039,2039,'2027-01-13 00:00:00','selesai','2027-01-13 00:00:00'),(7040,6040,2040,'2027-01-14 00:00:00','terjadwal',NULL),(7041,6041,2041,'2027-01-15 00:00:00','selesai','2027-01-15 00:00:00'),(7042,6042,2042,'2027-01-16 00:00:00','selesai','2027-01-16 00:00:00'),(7043,6043,2043,'2027-01-17 00:00:00','terjadwal',NULL),(7044,6044,2044,'2027-01-18 00:00:00','selesai','2027-01-18 00:00:00'),(7045,6045,2045,'2027-01-19 00:00:00','selesai','2027-01-19 00:00:00'),(7046,6046,2046,'2027-01-20 00:00:00','terjadwal',NULL),(7047,6047,2047,'2027-01-21 00:00:00','selesai','2027-01-21 00:00:00'),(7048,6048,2048,'2027-01-22 00:00:00','selesai','2027-01-22 00:00:00'),(7049,6049,2049,'2027-01-23 00:00:00','terjadwal',NULL),(7050,6050,2050,'2027-01-24 00:00:00','selesai','2027-01-24 00:00:00');
/*!40000 ALTER TABLE `donasi` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_donasi_cek` BEFORE INSERT ON `donasi` FOR EACH ROW BEGIN
                DECLARE v_minta INT;
                DECLARE v_status_respon VARCHAR(30);

                SELECT id_permintaan, status_respon
                  INTO v_minta, v_status_respon
                  FROM respon_donor WHERE id = NEW.id_respon;

                IF v_status_respon IS NULL OR v_status_respon <> 'dikonfirmasi' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Respons belum dikonfirmasi';
                END IF;

                IF NEW.tanggal_selesai IS NOT NULL AND NEW.tanggal_selesai > NOW() THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal selesai di masa depan';
                END IF;

                UPDATE permintaan_darah
                   SET kantong_terisi = kantong_terisi + 1
                 WHERE id = v_minta AND kantong_terisi < jumlah_kantong;

                IF ROW_COUNT() = 0 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jumlah kantong sudah terisi';
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_donasi_tanggal` BEFORE UPDATE ON `donasi` FOR EACH ROW BEGIN
                IF NEW.tanggal_selesai IS NOT NULL AND NEW.tanggal_selesai > NOW() THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tanggal selesai di masa depan';
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_donasi_hitung` AFTER UPDATE ON `donasi` FOR EACH ROW BEGIN
                DECLARE v_minta INT;
                SELECT id_permintaan INTO v_minta FROM respon_donor WHERE id = NEW.id_respon;

                IF NEW.status_donasi = 'selesai' AND NOT (OLD.status_donasi <=> 'selesai') THEN
                    UPDATE permintaan_darah
                       SET kantong_selesai = kantong_selesai + 1,
                           status_permintaan = IF(kantong_selesai >= jumlah_kantong,
                                                  'terpenuhi', 'pendonor ditemukan')
                     WHERE id = v_minta;
                ELSEIF NEW.status_donasi = 'tidak dilanjutkan'
                   AND NOT (OLD.status_donasi <=> 'tidak dilanjutkan') THEN
                    UPDATE permintaan_darah
                       SET kantong_terisi = GREATEST(0, kantong_terisi - 1)
                     WHERE id = v_minta;
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `fasilitas_kesehatan`
--

DROP TABLE IF EXISTS `fasilitas_kesehatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `fasilitas_kesehatan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_fasilitas` varchar(100) NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `id_kecamatan` int NOT NULL,
  `no_telepon` varchar(15) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_kecamatan` (`id_kecamatan`),
  CONSTRAINT `fasilitas_kesehatan_ibfk_1` FOREIGN KEY (`id_kecamatan`) REFERENCES `kecamatan` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2051 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `fasilitas_kesehatan`
--

LOCK TABLES `fasilitas_kesehatan` WRITE;
/*!40000 ALTER TABLE `fasilitas_kesehatan` DISABLE KEYS */;
INSERT INTO `fasilitas_kesehatan` VALUES (2001,'RSUD Kota Kendari','Jl. Dr. Sam Ratulangi, Kendari',5,'0401312345'),(2002,'Puskesmas Baruga','Jl. Sorumba, Baruga',2,'0401312346'),(2003,'Puskesmas Kadia','Jl. Sao-Sao, Kadia',3,'0401312347'),(2004,'Klinik Sehat Kambu','Jl. H.E.A Mokodompit, Kambu',4,'0401312348'),(2005,'Puskesmas Kendari','Jl. R.E. Martadinata, Kendari',5,'0401312349'),(2006,'Klinik Medika Barat','Jl. Budi Utomo, Kendari Barat',6,'0401312350'),(2007,'Puskesmas Mandonga','Jl. Lasandara, Mandonga',7,'0401312351'),(2008,'Klinik Nambo Sehat','Jl. Poros Nambo, Nambo',8,'0401312352'),(2009,'Puskesmas Poasia','Jl. Bunggasi, Poasia',9,'0401312353'),(2010,'Klinik Puuwatu','Jl. Prof. M. Yamin, Puuwatu',10,'0401312354'),(2011,'Puskesmas Wua-Wua','Jl. Anawai, Wua-Wua',11,'0401312355'),(2012,'Klinik Bunga Raya','Jl. Bunga Raya, Abeli',1,'0401312356'),(2013,'RS Bhayangkara Kendari','Jl. Ahmad Yani, Kendari',5,'0401312357'),(2014,'Klinik Baruga Medika','Jl. Malik Raya, Baruga',2,'0401312358'),(2015,'Puskesmas Mekar','Jl. Jati Raya, Kadia',3,'0401312359'),(2016,'Klinik Kambu Medika','Jl. K.H. Ahmad Dahlan, Kambu',4,'0401312360'),(2017,'Klinik Saranani','Jl. Saranani, Kendari',5,'0401312361'),(2018,'Puskesmas Kemaraya','Jl. Diponegoro, Kendari Barat',6,'0401312362'),(2019,'Klinik Mandonga Sehat','Jl. Abunawas, Mandonga',7,'0401312363'),(2020,'Puskesmas Nambo','Jl. Nambo Permai, Nambo',8,'0401312364'),(2021,'Klinik Anduonohu','Jl. Pasar Anduonohu, Poasia',9,'0401312365'),(2022,'Puskesmas Puuwatu','Jl. Chairil Anwar, Puuwatu',10,'0401312366'),(2023,'Klinik Anawai','Jl. Anawai Raya, Wua-Wua',11,'0401312367'),(2024,'Puskesmas Abeli','Jl. Bunga Teratai, Abeli',1,'0401312368'),(2025,'Klinik Kendari Medika','Jl. Malik Raya, Kendari',5,'0401312369'),(2026,'RS Hermina Kendari','Jl. MT Haryono, Kendari',5,'0401312370'),(2027,'Klinik Baruga Prima','Jl. Baruga Raya, Baruga',2,'0401312371'),(2028,'Klinik Kadia Sehat','Jl. Brigjen M. Yoenoes, Kadia',3,'0401312372'),(2029,'Puskesmas Kambu','Jl. Kambu Permai, Kambu',4,'0401312373'),(2030,'Klinik Ahmad Yani','Jl. Ahmad Yani, Kendari',5,'0401312374'),(2031,'Puskesmas Watu-Watu','Jl. Sorumba, Kendari Barat',6,'0401312375'),(2032,'Klinik Lasandara','Jl. Lasandara, Mandonga',7,'0401312376'),(2033,'Puskesmas Tondonggeu','Jl. Poros Nambo, Nambo',8,'0401312377'),(2034,'Klinik Poasia Medika','Jl. Bunggasi, Poasia',9,'0401312378'),(2035,'Klinik Puuwatu Sehat','Jl. Puuwatu Raya, Puuwatu',10,'0401312379'),(2036,'Puskesmas Wua-Wua Sehat','Jl. Wua-Wua Permai, Wua-Wua',11,'0401312380'),(2037,'Klinik Abeli Medika','Jl. Bunga Anggrek, Abeli',1,'0401312381'),(2038,'Puskesmas Lepo-Lepo','Jl. Ahmad Yani, Baruga',2,'0401312382'),(2039,'Klinik Jati Medika','Jl. Jati Raya, Kadia',3,'0401312383'),(2040,'Klinik Kambu Sejahtera','Jl. H.E.A Mokodompit, Kambu',4,'0401312384'),(2041,'Puskesmas Kandai','Jl. R.E. Martadinata, Kendari',5,'0401312385'),(2042,'Klinik Kemaraya Sehat','Jl. Budi Utomo, Kendari Barat',6,'0401312386'),(2043,'Puskesmas Labibia','Jl. Abunawas, Mandonga',7,'0401312387'),(2044,'Klinik Nambo Prima','Jl. Nambo Permai, Nambo',8,'0401312388'),(2045,'Puskesmas Anduonohu','Jl. Pasar Anduonohu, Poasia',9,'0401312389'),(2046,'Klinik Puuwatu Prima','Jl. Prof. M. Yamin, Puuwatu',10,'0401312390'),(2047,'Klinik Wua-Wua Medika','Jl. Anawai, Wua-Wua',11,'0401312391'),(2048,'Puskesmas Lapulu','Jl. Bunga Raya, Abeli',1,'0401312392'),(2049,'Klinik Baruga Sejahtera','Jl. Malik Raya, Baruga',2,'0401312393'),(2050,'Klinik Kadia Prima','Jl. Sao-Sao, Kadia',3,'0401312394');
/*!40000 ALTER TABLE `fasilitas_kesehatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `golongan_darah`
--

DROP TABLE IF EXISTS `golongan_darah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `golongan_darah` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_golongan` enum('A','B','AB','O') NOT NULL,
  `rhesus` enum('+','-') NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_golongan` (`nama_golongan`,`rhesus`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `golongan_darah`
--

LOCK TABLES `golongan_darah` WRITE;
/*!40000 ALTER TABLE `golongan_darah` DISABLE KEYS */;
INSERT INTO `golongan_darah` VALUES (1,'A','+'),(2,'A','-'),(3,'B','+'),(4,'B','-'),(5,'AB','+'),(6,'AB','-'),(7,'O','+'),(8,'O','-');
/*!40000 ALTER TABLE `golongan_darah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `kecamatan`
--

DROP TABLE IF EXISTS `kecamatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `kecamatan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama_kecamatan` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nama_kecamatan` (`nama_kecamatan`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `kecamatan`
--

LOCK TABLES `kecamatan` WRITE;
/*!40000 ALTER TABLE `kecamatan` DISABLE KEYS */;
INSERT INTO `kecamatan` VALUES (1,'Abeli'),(2,'Baruga'),(3,'Kadia'),(4,'Kambu'),(5,'Kendari'),(6,'Kendari Barat'),(7,'Mandonga'),(8,'Nambo'),(9,'Poasia'),(10,'Puuwatu'),(11,'Wua-Wua');
/*!40000 ALTER TABLE `kecamatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifikasi`
--

DROP TABLE IF EXISTS `notifikasi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifikasi` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_pengguna` int NOT NULL,
  `id_permintaan` int NOT NULL,
  `judul` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `status_baca` enum('belum dibaca','sudah dibaca') DEFAULT 'belum dibaca',
  `tanggal_dibuat` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_permintaan` (`id_permintaan`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`id_permintaan`) REFERENCES `permintaan_darah` (`id`),
  CONSTRAINT `notifikasi_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifikasi`
--

LOCK TABLES `notifikasi` WRITE;
/*!40000 ALTER TABLE `notifikasi` DISABLE KEYS */;
INSERT INTO `notifikasi` VALUES (8001,1001,5001,'Permintaan darah diterima','Permintaan darah Anda telah berhasil dicatat.','belum dibaca','2026-11-25 08:15:00'),(8002,1002,5002,'Pendonor ditemukan','Seorang pendonor telah merespons permintaan Anda.','sudah dibaca','2026-11-25 09:20:00'),(8003,1003,5003,'Permintaan terpenuhi','Permintaan darah Anda telah terpenuhi.','sudah dibaca','2026-11-26 10:10:00'),(8004,1004,5004,'Permintaan darah diterima','Permintaan darah Anda sedang menunggu pendonor.','belum dibaca','2026-11-26 11:25:00'),(8005,1005,5005,'Pendonor ditemukan','Pendonor telah bersedia membantu permintaan Anda.','sudah dibaca','2026-11-26 13:40:00'),(8006,1006,5006,'Donasi selesai','Proses donasi untuk permintaan Anda telah selesai.','sudah dibaca','2026-11-27 08:30:00'),(8007,1007,5007,'Permintaan darah diterima','Permintaan darah Anda berhasil dibuat.','belum dibaca','2026-11-27 09:15:00'),(8008,1008,5008,'Pendonor ditemukan','Ada pendonor yang merespons permintaan Anda.','sudah dibaca','2026-11-27 10:45:00'),(8009,1009,5009,'Permintaan terpenuhi','Kebutuhan darah Anda telah terpenuhi.','sudah dibaca','2026-11-28 08:00:00'),(8010,1010,5010,'Permintaan darah diterima','Permintaan darah Anda sedang diproses.','belum dibaca','2026-11-28 09:30:00'),(8011,1011,5011,'Pendonor ditemukan','Pendonor telah menyatakan kesediaannya.','sudah dibaca','2026-11-28 10:20:00'),(8012,1012,5012,'Donasi selesai','Donasi untuk kebutuhan darah Anda telah selesai.','sudah dibaca','2026-11-29 08:10:00'),(8013,1013,5013,'Permintaan darah diterima','Permintaan Anda sedang menunggu pendonor.','belum dibaca','2026-11-29 09:00:00'),(8014,1014,5014,'Pendonor ditemukan','Seorang pendonor siap membantu Anda.','sudah dibaca','2026-11-29 10:35:00'),(8015,1015,5015,'Permintaan terpenuhi','Kebutuhan darah Anda telah terpenuhi.','sudah dibaca','2026-11-30 08:45:00'),(8016,1016,5016,'Permintaan darah diterima','Permintaan darah Anda berhasil dicatat.','belum dibaca','2026-11-30 09:15:00'),(8017,1017,5017,'Pendonor ditemukan','Pendonor telah merespons permintaan Anda.','sudah dibaca','2026-11-30 10:00:00'),(8018,1018,5018,'Donasi selesai','Proses donasi telah berhasil diselesaikan.','sudah dibaca','2026-12-01 08:20:00'),(8019,1019,5019,'Permintaan darah diterima','Permintaan Anda sedang menunggu pendonor.','belum dibaca','2026-12-01 08:50:00'),(8020,1020,5020,'Pendonor ditemukan','Pendonor telah bersedia membantu Anda.','sudah dibaca','2026-12-01 09:10:00'),(8021,1021,5021,'Permintaan terpenuhi','Permintaan darah Anda telah terpenuhi.','sudah dibaca','2026-12-01 09:30:00'),(8022,1022,5022,'Permintaan darah diterima','Permintaan Anda sedang diproses.','belum dibaca','2026-12-01 09:45:00'),(8023,1023,5023,'Pendonor ditemukan','Ada pendonor yang siap membantu Anda.','sudah dibaca','2026-12-01 10:00:00'),(8024,1024,5024,'Donasi selesai','Donasi telah selesai dilaksanakan.','sudah dibaca','2026-12-01 10:15:00'),(8025,1025,5025,'Permintaan darah diterima','Permintaan darah berhasil dicatat.','belum dibaca','2026-12-01 10:30:00'),(8026,1026,5026,'Pendonor ditemukan','Pendonor telah merespons permintaan Anda.','sudah dibaca','2026-12-01 10:45:00'),(8027,1027,5027,'Permintaan terpenuhi','Kebutuhan darah Anda telah terpenuhi.','sudah dibaca','2026-12-01 11:00:00'),(8028,1028,5028,'Permintaan darah diterima','Permintaan Anda sedang menunggu pendonor.','belum dibaca','2026-12-01 11:15:00'),(8029,1029,5029,'Pendonor ditemukan','Seorang pendonor bersedia membantu Anda.','sudah dibaca','2026-12-01 11:30:00'),(8030,1030,5030,'Donasi selesai','Proses donasi telah selesai.','sudah dibaca','2026-12-01 11:45:00'),(8031,1031,5031,'Permintaan darah diterima','Permintaan darah Anda berhasil dibuat.','belum dibaca','2026-12-01 12:00:00'),(8032,1032,5032,'Pendonor ditemukan','Pendonor telah menyatakan kesediaannya.','sudah dibaca','2026-12-01 12:15:00'),(8033,1033,5033,'Permintaan terpenuhi','Permintaan darah telah terpenuhi.','sudah dibaca','2026-12-01 12:30:00'),(8034,1034,5034,'Permintaan darah diterima','Permintaan Anda sedang menunggu pendonor.','belum dibaca','2026-12-01 12:45:00'),(8035,1035,5035,'Pendonor ditemukan','Pendonor telah merespons permintaan Anda.','sudah dibaca','2026-12-01 13:00:00'),(8036,1036,5036,'Donasi selesai','Donasi untuk permintaan Anda telah selesai.','sudah dibaca','2026-12-01 13:15:00'),(8037,1037,5037,'Permintaan darah diterima','Permintaan darah Anda berhasil dicatat.','belum dibaca','2026-12-01 13:30:00'),(8038,1038,5038,'Pendonor ditemukan','Pendonor siap membantu kebutuhan darah Anda.','sudah dibaca','2026-12-01 13:45:00'),(8039,1039,5039,'Permintaan terpenuhi','Kebutuhan darah Anda telah terpenuhi.','sudah dibaca','2026-12-01 14:00:00'),(8040,1040,5040,'Permintaan darah diterima','Permintaan Anda sedang menunggu pendonor.','belum dibaca','2026-12-01 14:15:00'),(8041,1041,5041,'Pendonor ditemukan','Seorang pendonor telah bersedia membantu.','sudah dibaca','2026-12-01 14:30:00'),(8042,1042,5042,'Donasi selesai','Proses donasi telah berhasil diselesaikan.','sudah dibaca','2026-12-01 14:45:00'),(8043,1043,5043,'Permintaan darah diterima','Permintaan darah Anda sedang diproses.','belum dibaca','2026-12-01 15:00:00'),(8044,1044,5044,'Pendonor ditemukan','Pendonor telah merespons permintaan Anda.','sudah dibaca','2026-12-01 15:15:00'),(8045,1045,5045,'Permintaan terpenuhi','Kebutuhan darah Anda telah terpenuhi.','sudah dibaca','2026-12-01 15:30:00'),(8046,1046,5046,'Permintaan darah diterima','Permintaan Anda berhasil dicatat.','belum dibaca','2026-12-01 15:45:00'),(8047,1047,5047,'Pendonor ditemukan','Pendonor telah bersedia membantu Anda.','sudah dibaca','2026-12-01 16:00:00'),(8048,1048,5048,'Donasi selesai','Donasi telah selesai dilaksanakan.','sudah dibaca','2026-12-01 16:15:00'),(8049,1049,5049,'Permintaan darah diterima','Permintaan Anda sedang menunggu pendonor.','belum dibaca','2026-12-01 16:30:00'),(8050,1050,5050,'Pendonor ditemukan','Pendonor siap membantu kebutuhan darah Anda.','sudah dibaca','2026-12-01 16:45:00'),(8085,1007,5007,'Pendonor ditemukan','Seorang pendonor telah merespons dan bersedia membantu permintaan Anda.','belum dibaca','2026-12-01 19:52:41');
/*!40000 ALTER TABLE `notifikasi` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pendonor`
--

DROP TABLE IF EXISTS `pendonor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pendonor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_pengguna` int NOT NULL,
  `id_golongan_darah` int NOT NULL,
  `stok` enum('tersedia','tidak tersedia') DEFAULT 'tersedia',
  `tanggal_verifikasi` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_pengguna` (`id_pengguna`),
  KEY `id_golongan_darah` (`id_golongan_darah`),
  CONSTRAINT `pendonor_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`),
  CONSTRAINT `pendonor_ibfk_2` FOREIGN KEY (`id_golongan_darah`) REFERENCES `golongan_darah` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3062 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pendonor`
--

LOCK TABLES `pendonor` WRITE;
/*!40000 ALTER TABLE `pendonor` DISABLE KEYS */;
INSERT INTO `pendonor` VALUES (3001,1001,1,'tersedia','2026-01-06'),(3002,1002,3,'tersedia','2026-01-07'),(3003,1003,7,'tidak tersedia','2026-01-08'),(3004,1004,5,'tersedia','2026-01-09'),(3005,1005,2,'tersedia','2026-01-10'),(3006,1006,8,'tidak tersedia','2026-01-11'),(3007,1007,4,'tersedia','2026-01-12'),(3008,1008,6,'tersedia','2026-01-13'),(3009,1009,7,'tersedia','2026-01-14'),(3010,1010,1,'tidak tersedia','2026-01-15'),(3011,1011,3,'tersedia','2026-01-16'),(3012,1012,5,'tersedia','2026-01-17'),(3013,1013,8,'tersedia','2026-01-18'),(3014,1014,2,'tidak tersedia','2026-01-19'),(3015,1015,4,'tersedia','2026-01-20'),(3016,1016,6,'tersedia','2026-01-21'),(3017,1017,1,'tersedia','2026-01-22'),(3018,1018,7,'tidak tersedia','2026-01-23'),(3019,1019,3,'tersedia','2026-01-24'),(3020,1020,5,'tersedia','2026-01-25'),(3021,1021,2,'tersedia','2026-01-26'),(3022,1022,8,'tidak tersedia','2026-01-27'),(3023,1023,4,'tersedia','2026-01-28'),(3024,1024,6,'tersedia','2026-01-29'),(3025,1025,7,'tersedia','2026-01-30'),(3026,1026,1,'tidak tersedia','2026-02-01'),(3027,1027,3,'tersedia','2026-02-02'),(3028,1028,5,'tersedia','2026-02-03'),(3029,1029,8,'tersedia','2026-02-04'),(3030,1030,2,'tidak tersedia','2026-02-05'),(3031,1031,4,'tersedia','2026-02-06'),(3032,1032,6,'tersedia','2026-02-07'),(3033,1033,1,'tersedia','2026-02-08'),(3034,1034,7,'tidak tersedia','2026-02-09'),(3035,1035,3,'tersedia','2026-02-10'),(3036,1036,5,'tersedia','2026-02-11'),(3037,1037,2,'tersedia','2026-02-12'),(3038,1038,8,'tidak tersedia','2026-02-13'),(3039,1039,4,'tersedia','2026-02-14'),(3040,1040,6,'tersedia','2026-02-15'),(3041,1041,7,'tersedia','2026-02-16'),(3042,1042,1,'tidak tersedia','2026-02-17'),(3043,1043,3,'tersedia','2026-02-18'),(3044,1044,5,'tersedia','2026-02-19'),(3045,1045,8,'tersedia','2026-02-20'),(3046,1046,2,'tidak tersedia','2026-02-21'),(3047,1047,4,'tersedia','2026-02-22'),(3048,1048,6,'tersedia','2026-02-23'),(3049,1049,1,'tersedia','2026-02-24'),(3050,1050,7,'tidak tersedia','2026-02-25'),(3053,1053,7,'tidak tersedia','2026-12-01'),(3057,1057,7,'tersedia','2026-12-28');
/*!40000 ALTER TABLE `pendonor` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `pengguna`
--

DROP TABLE IF EXISTS `pengguna`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengguna` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `id_kecamatan` int NOT NULL,
  `alamat` varchar(150) NOT NULL,
  `tanggal_daftar` datetime DEFAULT CURRENT_TIMESTAMP,
  `status_akun` enum('aktif','nonaktif') DEFAULT 'aktif',
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `id_kecamatan` (`id_kecamatan`),
  CONSTRAINT `pengguna_ibfk_1` FOREIGN KEY (`id_kecamatan`) REFERENCES `kecamatan` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1062 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengguna`
--

LOCK TABLES `pengguna` WRITE;
/*!40000 ALTER TABLE `pengguna` DISABLE KEYS */;
INSERT INTO `pengguna` VALUES (1001,'Andi Saputra','andi.saputra@gmail.com','$2y$10$EAf5M.SR9QAkPkiJtzKPee8KM7gUkNOlE4EvC36oHZSwbUAy/X0hG','081234567801','L','1998-02-14',1,'Jl. Bunga Raya No. 12, Kendari','2026-01-05 00:00:00','aktif'),(1002,'Siti Rahmawati','siti.rahmawati@gmail.com','$2y$10$FRy8iTAyHvR9HnjeZtIcs.1FDcbcm7SpyDw/fOJfvGkUN/IRJeYKK','082134567802','P','2000-06-21',2,'Jl. Jendral Sudirman No. 8, Baruga','2026-01-06 00:00:00','aktif'),(1003,'Muhammad Rizky','muhammad.rizky@gmail.com','$2y$10$XQRHExSOUFz22Mvpg0YLbemYbzsayxk6vxmdQcwcFhDNXYOxHBP9S','085234567803','L','1997-09-10',3,'Jl. Sao-Sao No. 15, Kadia','2026-01-07 00:00:00','aktif'),(1004,'Nur Aisyah','nur.aisyah@gmail.com','$2y$10$LZTMQsXuxCRIFYR/tk5QvuWuCNBLQDqNboMQEZX6ahZFkBwMznjES','081345678804','P','2001-03-18',4,'Jl. H.E.A Mokodompit, Kambu','2026-01-08 00:00:00','aktif'),(1005,'Fajar Hidayat','fajar.hidayat@gmail.com','$2y$10$RoquFdJeN675wvzsJpmhKuYksgluAnBOyTSFtzMrcQcMxSdLAGvoO','082234567805','L','1996-12-05',5,'Jl. Ahmad Yani No. 21, Kendari','2026-01-09 00:00:00','aktif'),(1006,'Dewi Anggraini','dewi.anggraini@gmail.com','$2y$10$OgfV4zHB70Juf4DvPbkRk.aq9cye9gyB96XuLi0vUIWNjcTWW2jTe','085334567806','P','1999-07-23',6,'Jl. Budi Utomo No. 7, Kendari Barat','2026-01-10 00:00:00','aktif'),(1007,'Arif Rahman','arif.rahman@gmail.com','$2y$10$GHJUrtWSve14vJsi9bywWu.dlfLhvZIjJyDRdKY1uehJJSMqPeytW','081234567807','L','1995-04-11',7,'Jl. Abunawas No. 19, Mandonga','2026-01-11 00:00:00','aktif'),(1008,'Putri Maharani','putri.maharani@gmail.com','$2y$10$HrNLdHprzSQxJZrNZkypZ.EuFM90583.Bsm/Y/gIV.3dqh2EL4cTe','082134567808','P','2002-11-30',8,'Jl. Poros Nambo No. 4, Nambo','2026-01-12 00:00:00','aktif'),(1009,'Rian Kurniawan','rian.kurniawan@gmail.com','$2y$10$UPBLtequ6n8sGpfwwj/vsOp4ekhMLQykUH2RF6xofTb.QprS6b2NC','085234567809','L','1998-08-16',9,'Jl. Jambu Mete No. 10, Poasia','2026-01-13 00:00:00','aktif'),(1010,'Maya Salsabila','maya.salsabila@gmail.com','$2y$10$kSNJennJ/Za1E.Qc7NPAye9bM/4mC6YwYMi6eD/OowNYMsqSIFA2i','081345678810','P','2000-01-25',10,'Jl. Prof. M. Yamin No. 5, Puuwatu','2026-01-14 00:00:00','aktif'),(1011,'Ilham Maulana','ilham.maulana@gmail.com','$2y$10$bIfSnG0L4Pk0RODX5r..def6Y6P.ORqJ6LeRqGhYkvePBYtLGaw8.','082234567811','L','1997-05-19',11,'Jl. Anawai No. 16, Wua-Wua','2026-01-15 00:00:00','aktif'),(1012,'Nadia Putri','nadia.putri@gmail.com','$2y$10$iS3DWq1.C9hii7Yd6qAJ2OlsemV4wzJDcXbVy2cBClwYxNHvSbSFy','085334567812','P','2001-10-08',1,'Jl. Bunga Teratai No. 9, Kendari','2026-01-16 00:00:00','aktif'),(1013,'Rizal Firmansyah','rizal.firmansyah@gmail.com','$2y$10$8fwwBsPbTxR6TuYRA2O9WO8HuhpEnaNNCGB5ZoDwmysl/yC5CYJpa','081234567813','L','1994-03-27',2,'Jl. Malik Raya No. 14, Baruga','2026-01-17 00:00:00','aktif'),(1014,'Indah Permata','indah.permata@gmail.com','$2y$10$gH6BGptu9IlY4DnoRboUw.nWZZ3jT6K9QJ8J8XQfiHfll95vhadBK','082134567814','P','1999-12-12',3,'Jl. Jati Raya No. 3, Kadia','2026-01-18 00:00:00','aktif'),(1015,'Dimas Pratama','dimas.pratama@gmail.com','$2y$10$aOB7duTEaD0u.gvoiRzwiuVRNrNay40aDrhAXBOZemToxPJVNsPnO','085234567815','L','1996-06-06',4,'Jl. Made Sabara No. 22, Kambu','2026-01-19 00:00:00','aktif'),(1016,'Fitri Handayani','fitri.handayani@gmail.com','$2y$10$d.CVVYa6qIiaYOfQeLwOOeYN6ZnNFcoOJWfT8wPfpPXhqL60hfTem','081345678816','P','2000-04-15',5,'Jl. Saranani No. 11, Kendari','2026-01-20 00:00:00','aktif'),(1017,'Ahmad Fauzan','ahmad.fauzan@gmail.com','$2y$10$Fi.4.GL2MYxYSaLYuMFUtOcz6X1XI55OwE26I2dHSkMsj5XF4xgUW','082234567817','L','1998-09-02',6,'Jl. Diponegoro No. 6, Kendari Barat','2026-01-21 00:00:00','aktif'),(1018,'Rina Oktaviani','rina.oktaviani@gmail.com','$2y$10$rxuIK7aHn8/ojwE8J/e1WefEVGI9DT6vEGu.I63dMCqorUP4Gw8gO','085334567818','P','2002-02-20',7,'Jl. Lasandara No. 18, Mandonga','2026-01-22 00:00:00','aktif'),(1019,'Bayu Setiawan','bayu.setiawan@gmail.com','$2y$10$bSSrmMaN6Jz5qsvq4FfTDuT7XBqTrVo0/1ViQwBiPN306KT7vSWhe','081234567819','L','1995-07-14',8,'Jl. Poros Nambo No. 17, Nambo','2026-01-23 00:00:00','aktif'),(1020,'Lina Marlina','lina.marlina@gmail.com','$2y$10$VXadP6gkbwT0P.sm24k6H.tO93LOUXP9hTnpUCt9yRz/SBnw0K8wW','082134567820','P','1997-11-09',9,'Jl. Pasar Anduonohu No. 2, Poasia','2026-01-24 00:00:00','aktif'),(1021,'Agus Salim','agus.salim@gmail.com','$2y$10$USfclm3K2T/8k9PGYAt6pOyzxP4BKTgc0jkzBYSrRrWQi.ZZRfK12','085234567821','L','1993-01-17',10,'Jl. Chairil Anwar No. 20, Puuwatu','2026-01-25 00:00:00','aktif'),(1022,'Vina Amelia','vina.amelia@gmail.com','$2y$10$WG5cyi/1sPaWEA0eQX5J5Oi0juHXH88/iLQR6V/hS4Gv3VyLErHv.','081345678822','P','2001-08-13',11,'Jl. Sao-Sao No. 25, Wua-Wua','2026-01-26 00:00:00','aktif'),(1023,'Hendra Wijaya','hendra.wijaya@gmail.com','$2y$10$T76EVsOkkGHIimSYhQDNheIbEraraOF3dqzmEQSpav5neBUlPi8wG','082234567823','L','1996-10-29',1,'Jl. Malik Raya No. 6, Kendari','2026-01-27 00:00:00','aktif'),(1024,'Sri Wahyuni','sri.wahyuni@gmail.com','$2y$10$xz.oKosI0SozqseCxvdHpeqyXzU50fwrhAxFgpiq1Swa4i9.Y7UoS','085334567824','P','1998-05-04',2,'Jl. Ruruhi No. 13, Baruga','2026-01-28 00:00:00','aktif'),(1025,'Rendy Irawan','rendy.irawan@gmail.com','$2y$10$MpoM5GnVozwTyyIIoqekqe2tfTdWzAmfm3Bi967qYgyqfvG9mTFi6','081234567825','L','1999-02-22',3,'Jl. Brigjen M. Yoenoes No. 8, Kadia','2026-01-29 00:00:00','aktif'),(1026,'Desi Lestari','desi.lestari@gmail.com','$2y$10$4LQNZ2VqJTH6x6gx3awvzus7D74j9jrSjNPknJMlqfQ15GsDZPuUG','082134567826','P','2000-09-16',4,'Jl. K.H. Ahmad Dahlan No. 10, Kambu','2026-01-30 00:00:00','aktif'),(1027,'Taufik Akbar','taufik.akbar@gmail.com','$2y$10$IVyIeabW3gED2Scb7erfG.DWVchykJA1JmOjPKRAiH6U7YW5aHNEO','085234567827','L','1994-12-01',5,'Jl. Malik Raya No. 30, Kendari','2026-02-01 00:00:00','aktif'),(1028,'Mega Puspita','mega.puspita@gmail.com','$2y$10$2Uu4aRnFE9DrFxvESY.a2ehikpTxYDBbpq7xcQnmv5UU6jIHORnN2','081345678828','P','2002-06-27',6,'Jl. Sorumba No. 5, Kendari Barat','2026-02-02 00:00:00','aktif'),(1029,'Yusuf Abdullah','yusuf.abdullah@gmail.com','$2y$10$IPUnt2SHqUUEHnBP5v4UHOvREa3FhEs2l4EOTPXI0OF6aDUs2v8sm','082234567829','L','1997-03-08',7,'Jl. Sao-Sao No. 31, Mandonga','2026-02-03 00:00:00','aktif'),(1030,'Anisa Fitriani','anisa.fitriani@gmail.com','$2y$10$/gPs0G6o97xwLlw1RcxGi.OvU7ffoPTqSBGwHW5zXQ4Mo16DS79h2','085334567830','P','1999-10-19',8,'Jl. Nambo No. 12, Nambo','2026-02-04 00:00:00','aktif'),(1031,'Dedi Kurnia','dedi.kurnia@gmail.com','$2y$10$oH1S5twwK8L0sKdEeHzYLONH4gTn5RElzR.pHMsIvdApXN9I3SJdW','081234567831','L','1995-08-25',9,'Jl. Bunggasi No. 7, Poasia','2026-02-05 00:00:00','aktif'),(1032,'Wulan Safitri','wulan.safitri@gmail.com','$2y$10$6uS7IQrNWYeQRZzpS97c/.E7KQCi8Lix97h5fuOrDH1MHHXUEtGWi','082134567832','P','2001-01-11',10,'Jl. Puwatu No. 9, Puuwatu','2026-02-06 00:00:00','aktif'),(1033,'Andika Prakoso','andika.prakoso@gmail.com','$2y$10$NDfBKeyFxfV6MbmhnAn.8uNPNKcdbYYsKEEMx5saTM/LpohUoOre2','085234567833','L','1998-04-03',11,'Jl. Anawai No. 28, Wua-Wua','2026-02-07 00:00:00','aktif'),(1034,'Citra Dewanti','citra.dewanti@gmail.com','$2y$10$1lDqFqcGr/thKLXt7F.pf.qzh/Egl9KMG5SKbI4JFf3yMQ8uDlUCW','081345678834','P','1996-07-20',1,'Jl. Bunga Kamboja No. 15, Kendari','2026-02-08 00:00:00','aktif'),(1035,'Robby Firmansyah','robby.firmansyah@gmail.com','$2y$10$wKkE1DpedC6I1QVQ6zNGh.shNWNQuQgOtnmkKu2XUf7r5MzsBe0Vm','082234567835','L','1993-11-06',2,'Jl. Baruga Raya No. 19, Baruga','2026-02-09 00:00:00','aktif'),(1036,'Elsa Novitasari','elsa.novitasari@gmail.com','$2y$10$/u3gKOFIPc406lJbGCE/de.vfg7w4hXXWHf2.tdYQ8GYaLxdjiM3.','085334567836','P','2000-03-29',3,'Jl. Kadia Indah No. 4, Kadia','2026-02-10 00:00:00','aktif'),(1037,'Fikri Ramadhan','fikri.ramadhan@gmail.com','$2y$10$MspHhy.um8DWEKmjBhrpXeawzpiA9f2loAFlaL2kaMkQC9plgqRwC','081234567837','L','1997-06-12',4,'Jl. Kambu Permai No. 17, Kambu','2026-02-11 00:00:00','aktif'),(1038,'Novi Yuliana','novi.yuliana@gmail.com','$2y$10$ixFFYa8/33687snusK3Qou7OAhk3TPiYV2rJoLnGuZFlcKsj4.Ncq','082134567838','P','1998-12-24',5,'Jl. Saranani No. 3, Kendari','2026-02-12 00:00:00','aktif'),(1039,'Gilang Ramadhan','gilang.ramadhan@gmail.com','$2y$10$bOsKStzSmKCcz33vAdREKeejMwSbajc0NhIZwmyn.Otp8SJY8HU56','085234567839','L','2001-05-07',6,'Jl. Budi Utomo No. 21, Kendari Barat','2026-02-13 00:00:00','aktif'),(1040,'Nurlaila','nurlaila@gmail.com','$2y$10$qoletawzJqjvBZDE.bpCJugSVXAf7C4ZiB8rSvaxjqNexPO1f7Seu','081345678840','P','1995-09-30',7,'Jl. Mandonga Indah No. 10, Mandonga','2026-02-14 00:00:00','aktif'),(1041,'Reza Pahlevi','reza.pahlevi@gmail.com','$2y$10$a.xwgt4rv8WBmBdHu1sABuzkAv.YbmwaK4tOEjeput3wShxgowOoO','082234567841','L','1994-02-09',8,'Jl. Nambo Permai No. 6, Nambo','2026-02-15 00:00:00','aktif'),(1042,'Tiara Amelia','tiara.amelia@gmail.com','$2y$10$lT5Phs3SX8gpAvK0EpaJg.FlN7soblqT/MDkeloAQZcKHYNWAb5qa','085334567842','P','2002-10-14',9,'Jl. Anduonohu No. 18, Poasia','2026-02-16 00:00:00','aktif'),(1043,'Rama Wijaya','rama.wijaya@gmail.com','$2y$10$dwgPbVtw1anjSLWTSWnBl.9d7XnWx3VQkr8QcmaoQjOLoUnHrcWA2','081234567843','L','1996-01-26',10,'Jl. Puuwatu Raya No. 2, Puuwatu','2026-02-17 00:00:00','aktif'),(1044,'Dian Pertiwi','dian.pertiwi@gmail.com','$2y$10$UVIDLytKhk9CoS78a/U2n.QKO5cYhnaFfRTvDDhaGBTroo0Tl4PVK','082134567844','P','1999-04-17',11,'Jl. Wua-Wua Permai No. 13, Wua-Wua','2026-02-18 00:00:00','aktif'),(1045,'Rifki Maulana','rifki.maulana@gmail.com','$2y$10$sPH4wKjGKMfBrIaXzPZYjeEhDgP3GipXlTFqf8HlkS0TYcTDS/Okq','085234567845','L','1998-07-01',1,'Jl. Bunga Anggrek No. 8, Kendari','2026-02-19 00:00:00','aktif'),(1046,'Aulia Rahman','aulia.rahman@gmail.com','$2y$10$8fRbGoS7YZ7WjMSW3NWIMuMQ7IPPC/WngPt6Kh20mbJ20B0QZssi2','081345678846','P','2000-12-03',2,'Jl. Baruga Indah No. 16, Baruga','2026-02-20 00:00:00','aktif'),(1047,'Fauzi Ahmad','fauzi.ahmad@gmail.com','$2y$10$R6oFDBOaXgBysqCuriZoM.qDAlZpj6yOFEVFF.jvIQrbGkqWJG.xO','082234567847','L','1995-05-22',3,'Jl. Kadia Permai No. 11, Kadia','2026-02-21 00:00:00','aktif'),(1048,'Riska Amelia','riska.amelia@gmail.com','$2y$10$fXXbIVR7o9OW3jlwtNBuzuih7h.3N5/jwsRLNQKMAY6KidYI7KO7i','085334567848','P','2001-07-09',4,'Jl. Kambu Indah No. 20, Kambu','2026-02-22 00:00:00','aktif'),(1049,'Bima Aditya','bima.aditya@gmail.com','$2y$10$8tvzBP2/XonJPDR9TGIwfOMPCS1UEiBtJ8N1I0Pcw63nwLLgRGSpu','081234567849','L','1997-10-31',5,'Jl. Ahmad Yani No. 33, Kendari','2026-02-23 00:00:00','aktif'),(1050,'Kartika Sari','kartika.sari@gmail.com','$2y$10$YAiCxLGqZcyetqc8JNTB9.4MLyIgkHrla7hxjec6iRhxoaMjCU6sG','082134567850','P','1999-08-05',6,'Jl. Sorumba No. 12, Kendari Barat','2026-02-24 00:00:00','aktif'),(1053,'ADAM MUZAKIR ENI','adamenii26@gmail.com','$2y$10$URbnyTRO6qA5TmWV.GKiz.koMh8WfyAkfpFRMxqJEPaJ/X02nWK0S','081231231234','L','2006-12-26',4,'BTN manggarai resicidence','2026-12-01 18:29:22','aktif'),(1057,'adam','okesihoke09@gmail.com','$2y$12$YEwxvq2ntHdoEzX2EcQ2V.uoFfxUfrWVDDPifbg5nHTTms2E5mCWK','081234567890','L','2006-12-26',4,'btn manggarai','2026-12-28 14:40:05','aktif');
/*!40000 ALTER TABLE `pengguna` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permintaan_darah`
--

DROP TABLE IF EXISTS `permintaan_darah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permintaan_darah` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_pengguna` int NOT NULL,
  `id_golongan_darah` int NOT NULL,
  `id_kecamatan` int NOT NULL,
  `id_fasilitas` int DEFAULT NULL,
  `nama_pemesan` varchar(100) NOT NULL,
  `jumlah_kantong` int NOT NULL,
  `kantong_terisi` int NOT NULL DEFAULT '0',
  `kantong_selesai` int NOT NULL DEFAULT '0',
  `tanggal_dibutuhkan` datetime NOT NULL,
  `deskripsi` text,
  `status_permintaan` enum('menunggu pendonor','pendonor ditemukan','terpenuhi','dibatalkan','kadaluwarsa') DEFAULT 'menunggu pendonor',
  `tanggal_dibuat` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_pengguna` (`id_pengguna`),
  KEY `id_golongan_darah` (`id_golongan_darah`),
  KEY `id_kecamatan` (`id_kecamatan`),
  KEY `id_fasilitas` (`id_fasilitas`),
  CONSTRAINT `permintaan_darah_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`),
  CONSTRAINT `permintaan_darah_ibfk_2` FOREIGN KEY (`id_golongan_darah`) REFERENCES `golongan_darah` (`id`),
  CONSTRAINT `permintaan_darah_ibfk_3` FOREIGN KEY (`id_kecamatan`) REFERENCES `kecamatan` (`id`),
  CONSTRAINT `permintaan_darah_ibfk_4` FOREIGN KEY (`id_fasilitas`) REFERENCES `fasilitas_kesehatan` (`id`),
  CONSTRAINT `permintaan_darah_chk_1` CHECK ((`jumlah_kantong` > 0))
) ENGINE=InnoDB AUTO_INCREMENT=5057 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permintaan_darah`
--

LOCK TABLES `permintaan_darah` WRITE;
/*!40000 ALTER TABLE `permintaan_darah` DISABLE KEYS */;
INSERT INTO `permintaan_darah` VALUES (5001,1001,1,1,2001,'Andi Saputra',2,1,0,'2026-12-05 00:00:00','Membutuhkan darah untuk pasien operasi','kadaluwarsa','2026-11-25 00:00:00'),(5002,1002,3,2,2002,'Siti Rahmawati',1,1,1,'2026-12-06 00:00:00','Dibutuhkan untuk pasien rawat inap','kadaluwarsa','2026-11-25 00:00:00'),(5003,1003,7,3,2003,'Muhammad Rizky',3,1,1,'2026-12-07 00:00:00','Kebutuhan darah untuk pasien kecelakaan','terpenuhi','2026-11-26 00:00:00'),(5004,1004,5,4,2004,'Nur Aisyah',2,0,0,'2026-12-08 00:00:00','Dibutuhkan untuk tindakan medis','kadaluwarsa','2026-11-26 00:00:00'),(5005,1005,2,5,2005,'Fajar Hidayat',1,1,1,'2026-12-09 00:00:00','Pasien membutuhkan transfusi darah','kadaluwarsa','2026-11-26 00:00:00'),(5006,1006,8,6,2006,'Dewi Anggraini',2,1,1,'2026-12-10 00:00:00','Kebutuhan darah untuk pasien operasi','terpenuhi','2026-11-27 00:00:00'),(5007,1007,4,7,2007,'Arif Rahman',1,1,0,'2026-12-11 00:00:00','Dibutuhkan untuk pasien rawat inap','kadaluwarsa','2026-11-27 00:00:00'),(5008,1008,6,8,2008,'Putri Maharani',2,1,1,'2026-12-12 00:00:00','Kebutuhan darah mendesak','kadaluwarsa','2026-11-27 00:00:00'),(5009,1009,7,9,2009,'Rian Kurniawan',1,1,1,'2026-12-13 00:00:00','Untuk pasien yang menjalani operasi','terpenuhi','2026-11-28 00:00:00'),(5010,1010,1,10,2010,'Maya Salsabila',3,1,0,'2026-12-14 00:00:00','Dibutuhkan untuk pasien kecelakaan','kadaluwarsa','2026-11-28 00:00:00'),(5011,1011,3,11,2011,'Ilham Maulana',2,1,1,'2026-12-15 00:00:00','Untuk kebutuhan transfusi pasien','kadaluwarsa','2026-11-28 00:00:00'),(5012,1012,5,1,2012,'Nadia Putri',1,1,1,'2026-12-16 00:00:00','Dibutuhkan untuk pasien rawat inap','terpenuhi','2026-11-29 00:00:00'),(5013,1013,8,2,2013,'Rizal Firmansyah',2,1,0,'2026-12-17 00:00:00','Kebutuhan darah setelah operasi','kadaluwarsa','2026-11-29 00:00:00'),(5014,1014,2,3,2014,'Indah Permata',1,1,1,'2026-12-18 00:00:00','Untuk pasien yang membutuhkan transfusi','kadaluwarsa','2026-11-29 00:00:00'),(5015,1015,4,4,2015,'Dimas Pratama',3,1,1,'2026-12-19 00:00:00','Kebutuhan darah untuk tindakan medis','terpenuhi','2026-11-30 00:00:00'),(5016,1016,6,5,2016,'Fitri Handayani',2,0,0,'2026-12-20 00:00:00','Dibutuhkan untuk pasien operasi','kadaluwarsa','2026-11-30 00:00:00'),(5017,1017,1,6,2017,'Ahmad Fauzan',1,1,0,'2026-12-21 00:00:00','Untuk pasien rawat inap','kadaluwarsa','2026-11-30 00:00:00'),(5018,1018,7,7,2018,'Rina Oktaviani',2,1,1,'2026-12-22 00:00:00','Kebutuhan darah untuk pasien kecelakaan','terpenuhi','2026-12-01 00:00:00'),(5019,1019,3,8,2019,'Bayu Setiawan',1,1,0,'2026-12-23 00:00:00','Dibutuhkan untuk tindakan operasi','kadaluwarsa','2026-12-01 00:00:00'),(5020,1020,5,9,2020,'Lina Marlina',2,1,1,'2026-12-24 00:00:00','Untuk kebutuhan transfusi darah','kadaluwarsa','2026-12-01 00:00:00'),(5021,1021,2,10,2021,'Agus Salim',1,1,1,'2026-12-25 00:00:00','Dibutuhkan untuk pasien rawat inap','terpenuhi','2026-12-01 00:00:00'),(5022,1022,8,11,2022,'Vina Amelia',3,1,0,'2026-12-26 00:00:00','Kebutuhan darah untuk pasien operasi','kadaluwarsa','2026-12-01 00:00:00'),(5023,1023,4,1,2023,'Hendra Wijaya',2,1,1,'2026-12-27 00:00:00','Untuk pasien yang membutuhkan transfusi','kadaluwarsa','2026-12-01 00:00:00'),(5024,1024,6,2,2024,'Sri Wahyuni',1,1,1,'2026-12-28 00:00:00','Dibutuhkan untuk pasien kecelakaan','terpenuhi','2026-12-01 00:00:00'),(5025,1025,7,3,2025,'Rendy Irawan',2,1,0,'2026-12-29 00:00:00','Kebutuhan darah untuk tindakan medis','menunggu pendonor','2026-12-01 00:00:00'),(5026,1026,1,4,2026,'Desi Lestari',1,1,1,'2026-12-30 00:00:00','Untuk pasien rawat inap','pendonor ditemukan','2026-12-01 00:00:00'),(5027,1027,3,5,2027,'Taufik Akbar',3,1,1,'2026-12-31 00:00:00','Kebutuhan darah setelah operasi','terpenuhi','2026-12-01 00:00:00'),(5028,1028,5,6,2028,'Mega Puspita',2,1,0,'2027-01-02 00:00:00','Dibutuhkan untuk pasien operasi','menunggu pendonor','2026-12-01 00:00:00'),(5029,1029,8,7,2029,'Yusuf Abdullah',1,1,1,'2027-01-03 00:00:00','Untuk kebutuhan transfusi darah','pendonor ditemukan','2026-12-01 00:00:00'),(5030,1030,2,8,2030,'Anisa Fitriani',2,1,1,'2027-01-04 00:00:00','Kebutuhan darah untuk pasien rawat inap','terpenuhi','2026-12-01 00:00:00'),(5031,1031,4,9,2031,'Dedi Kurnia',1,1,0,'2027-01-05 00:00:00','Dibutuhkan untuk tindakan medis','menunggu pendonor','2026-12-01 00:00:00'),(5032,1032,6,10,2032,'Wulan Safitri',2,1,1,'2027-01-06 00:00:00','Untuk pasien yang menjalani operasi','pendonor ditemukan','2026-12-01 00:00:00'),(5033,1033,1,11,2033,'Andika Prakoso',1,1,1,'2027-01-07 00:00:00','Kebutuhan darah untuk pasien kecelakaan','terpenuhi','2026-12-01 00:00:00'),(5034,1034,7,1,2034,'Citra Dewanti',3,1,0,'2027-01-08 00:00:00','Dibutuhkan untuk pasien rawat inap','menunggu pendonor','2026-12-01 00:00:00'),(5035,1035,3,2,2035,'Robby Firmansyah',2,1,1,'2027-01-09 00:00:00','Untuk kebutuhan transfusi darah','pendonor ditemukan','2026-12-01 00:00:00'),(5036,1036,5,3,2036,'Elsa Novitasari',1,1,1,'2027-01-10 00:00:00','Kebutuhan darah untuk operasi','terpenuhi','2026-12-01 00:00:00'),(5037,1037,2,4,2037,'Fikri Ramadhan',2,0,0,'2027-01-11 00:00:00','Dibutuhkan untuk pasien kecelakaan','menunggu pendonor','2026-12-01 00:00:00'),(5038,1038,8,5,2038,'Novi Yuliana',1,1,1,'2027-01-12 00:00:00','Untuk pasien rawat inap','pendonor ditemukan','2026-12-01 00:00:00'),(5039,1039,4,6,2039,'Gilang Ramadhan',3,1,1,'2027-01-13 00:00:00','Kebutuhan darah untuk tindakan medis','terpenuhi','2026-12-01 00:00:00'),(5040,1040,6,7,2040,'Nurlaila',2,1,0,'2027-01-14 00:00:00','Dibutuhkan untuk pasien operasi','menunggu pendonor','2026-12-01 00:00:00'),(5041,1041,7,8,2041,'Reza Pahlevi',1,1,1,'2027-01-15 00:00:00','Untuk kebutuhan transfusi darah','pendonor ditemukan','2026-12-01 00:00:00'),(5042,1042,1,9,2042,'Tiara Amelia',2,1,1,'2027-01-16 00:00:00','Kebutuhan darah untuk pasien rawat inap','terpenuhi','2026-12-01 00:00:00'),(5043,1043,3,10,2043,'Rama Wijaya',1,1,0,'2027-01-17 00:00:00','Dibutuhkan untuk tindakan operasi','menunggu pendonor','2026-12-01 00:00:00'),(5044,1044,5,11,2044,'Dian Pertiwi',3,1,1,'2027-01-18 00:00:00','Untuk pasien yang membutuhkan transfusi','pendonor ditemukan','2026-12-01 00:00:00'),(5045,1045,8,1,2045,'Rifki Maulana',2,1,1,'2027-01-19 00:00:00','Kebutuhan darah untuk pasien kecelakaan','terpenuhi','2026-12-01 00:00:00'),(5046,1046,2,2,2046,'Aulia Rahman',1,1,0,'2027-01-20 00:00:00','Dibutuhkan untuk pasien rawat inap','menunggu pendonor','2026-12-01 00:00:00'),(5047,1047,4,3,2047,'Fauzi Ahmad',2,1,1,'2027-01-21 00:00:00','Untuk kebutuhan transfusi darah','pendonor ditemukan','2026-12-01 00:00:00'),(5048,1048,6,4,2048,'Riska Amelia',1,1,1,'2027-01-22 00:00:00','Kebutuhan darah setelah operasi','terpenuhi','2026-12-01 00:00:00'),(5049,1049,1,5,2049,'Bima Aditya',3,1,0,'2027-01-23 00:00:00','Dibutuhkan untuk pasien operasi','menunggu pendonor','2026-12-01 00:00:00'),(5050,1050,7,6,2050,'Kartika Sari',2,1,1,'2027-01-24 00:00:00','Untuk pasien yang membutuhkan transfusi','pendonor ditemukan','2026-12-01 00:00:00');
/*!40000 ALTER TABLE `permintaan_darah` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `respon_donor`
--

DROP TABLE IF EXISTS `respon_donor`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `respon_donor` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_permintaan` int NOT NULL,
  `id_pendonor` int NOT NULL,
  `tanggal_respon` datetime DEFAULT CURRENT_TIMESTAMP,
  `status_respon` enum('menunggu','dikonfirmasi','tidak dapat dilanjutkan','dibatalkan') DEFAULT 'menunggu',
  `pesan` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_permintaan` (`id_permintaan`,`id_pendonor`),
  KEY `id_pendonor` (`id_pendonor`),
  CONSTRAINT `respon_donor_ibfk_1` FOREIGN KEY (`id_permintaan`) REFERENCES `permintaan_darah` (`id`),
  CONSTRAINT `respon_donor_ibfk_2` FOREIGN KEY (`id_pendonor`) REFERENCES `pendonor` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6058 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `respon_donor`
--

LOCK TABLES `respon_donor` WRITE;
/*!40000 ALTER TABLE `respon_donor` DISABLE KEYS */;
INSERT INTO `respon_donor` VALUES (6001,5001,3001,'2026-11-25 00:00:00','menunggu','Saya bersedia membantu jika memenuhi persyaratan.'),(6002,5002,3002,'2026-11-25 00:00:00','dikonfirmasi','Saya siap mendonorkan darah.'),(6003,5003,3003,'2026-11-26 00:00:00','dikonfirmasi','Saya bersedia membantu pasien.'),(6004,5004,3004,'2026-11-26 00:00:00','menunggu','Mohon informasi jadwal donor.'),(6005,5005,3005,'2026-11-26 00:00:00','dikonfirmasi','Saya siap datang ke fasilitas kesehatan.'),(6006,5006,3006,'2026-11-27 00:00:00','dikonfirmasi','Saya bersedia membantu kebutuhan darah.'),(6007,5007,3007,'2026-11-27 00:00:00','menunggu','Saya ingin ikut membantu.'),(6008,5008,3008,'2026-11-27 00:00:00','dikonfirmasi','Saya siap melakukan donor.'),(6009,5009,3009,'2026-11-28 00:00:00','dikonfirmasi','Saya dapat hadir sesuai jadwal.'),(6010,5010,3010,'2026-11-28 00:00:00','menunggu','Saya bersedia jika kondisi kesehatan memungkinkan.'),(6011,5011,3011,'2026-11-28 00:00:00','dikonfirmasi','Saya siap membantu pasien.'),(6012,5012,3012,'2026-11-29 00:00:00','dikonfirmasi','Saya bersedia mendonorkan darah.'),(6013,5013,3013,'2026-11-29 00:00:00','menunggu','Mohon kabari jadwal pelaksanaan donor.'),(6014,5014,3014,'2026-11-29 00:00:00','dikonfirmasi','Saya siap datang ke lokasi.'),(6015,5015,3015,'2026-11-30 00:00:00','dikonfirmasi','Saya bersedia membantu.'),(6016,5016,3016,'2026-11-30 00:00:00','menunggu','Saya ingin memastikan jadwal terlebih dahulu.'),(6017,5017,3017,'2026-11-30 00:00:00','dikonfirmasi','Saya siap mendonorkan darah.'),(6018,5018,3018,'2026-12-01 00:00:00','dikonfirmasi','Saya dapat membantu kebutuhan pasien.'),(6019,5019,3019,'2026-12-01 00:00:00','menunggu','Saya bersedia mengikuti proses donor.'),(6020,5020,3020,'2026-12-01 00:00:00','dikonfirmasi','Saya siap datang sesuai jadwal.'),(6021,5021,3021,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia membantu pasien.'),(6022,5022,3022,'2026-12-01 00:00:00','menunggu','Mohon informasi lebih lanjut.'),(6023,5023,3023,'2026-12-01 00:00:00','dikonfirmasi','Saya siap mendonorkan darah.'),(6024,5024,3024,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia datang ke fasilitas kesehatan.'),(6025,5025,3025,'2026-12-01 00:00:00','menunggu','Saya ingin membantu jika masih dibutuhkan.'),(6026,5026,3026,'2026-12-01 00:00:00','dikonfirmasi','Saya siap mengikuti jadwal donor.'),(6027,5027,3027,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia membantu pasien.'),(6028,5028,3028,'2026-12-01 00:00:00','menunggu','Mohon kabari apabila jadwal sudah tersedia.'),(6029,5029,3029,'2026-12-01 00:00:00','dikonfirmasi','Saya siap datang untuk donor.'),(6030,5030,3030,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia mendonorkan darah.'),(6031,5031,3031,'2026-12-01 00:00:00','menunggu','Saya bersedia membantu kebutuhan darah.'),(6032,5032,3032,'2026-12-01 00:00:00','dikonfirmasi','Saya siap hadir sesuai jadwal.'),(6033,5033,3033,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia membantu pasien.'),(6034,5034,3034,'2026-12-01 00:00:00','menunggu','Mohon informasi lokasi donor.'),(6035,5035,3035,'2026-12-01 00:00:00','dikonfirmasi','Saya siap melakukan donor.'),(6036,5036,3036,'2026-12-01 00:00:00','dikonfirmasi','Saya dapat membantu pasien.'),(6037,5037,3037,'2026-12-01 00:00:00','menunggu','Saya bersedia mengikuti proses donor.'),(6038,5038,3038,'2026-12-01 00:00:00','dikonfirmasi','Saya siap datang ke lokasi.'),(6039,5039,3039,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia mendonorkan darah.'),(6040,5040,3040,'2026-12-01 00:00:00','menunggu','Saya ingin mengetahui jadwal terlebih dahulu.'),(6041,5041,3041,'2026-12-01 00:00:00','dikonfirmasi','Saya siap membantu kebutuhan pasien.'),(6042,5042,3042,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia datang sesuai jadwal.'),(6043,5043,3043,'2026-12-01 00:00:00','menunggu','Mohon kabari informasi selanjutnya.'),(6044,5044,3044,'2026-12-01 00:00:00','dikonfirmasi','Saya siap mendonorkan darah.'),(6045,5045,3045,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia membantu pasien.'),(6046,5046,3046,'2026-12-01 00:00:00','menunggu','Saya ingin ikut membantu.'),(6047,5047,3047,'2026-12-01 00:00:00','dikonfirmasi','Saya siap hadir untuk donor.'),(6048,5048,3048,'2026-12-01 00:00:00','dikonfirmasi','Saya bersedia mendonorkan darah.'),(6049,5049,3049,'2026-12-01 00:00:00','menunggu','Saya siap membantu jika diperlukan.'),(6050,5050,3050,'2026-12-01 00:00:00','dikonfirmasi','Saya siap datang ke fasilitas kesehatan.'),(6052,5007,3053,'2026-12-01 19:52:41','menunggu','Saya siap mendonorkan darah.');
/*!40000 ALTER TABLE `respon_donor` ENABLE KEYS */;
UNLOCK TABLES;
/*!50003 SET @saved_cs_client      = @@character_set_client */ ;
/*!50003 SET @saved_cs_results     = @@character_set_results */ ;
/*!50003 SET @saved_col_connection = @@collation_connection */ ;
/*!50003 SET character_set_client  = utf8mb4 */ ;
/*!50003 SET character_set_results = utf8mb4 */ ;
/*!50003 SET collation_connection  = utf8mb4_general_ci */ ;
/*!50003 SET @saved_sql_mode       = @@sql_mode */ ;
/*!50003 SET sql_mode              = 'ONLY_FULL_GROUP_BY,STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION' */ ;
DELIMITER ;;
/*!50003 CREATE*/ /*!50017 DEFINER=`root`@`localhost`*/ /*!50003 TRIGGER `trg_respon_cek` BEFORE INSERT ON `respon_donor` FOR EACH ROW BEGIN
                DECLARE v_pemohon, v_gol_minta, v_user, v_gol_donor INT;
                DECLARE v_butuh, v_terakhir, v_selesai DATETIME;
                DECLARE v_status, v_stok VARCHAR(30);

                SELECT id_pengguna, id_golongan_darah, status_permintaan, tanggal_dibutuhkan
                  INTO v_pemohon, v_gol_minta, v_status, v_butuh
                  FROM permintaan_darah WHERE id = NEW.id_permintaan;

                SELECT id_pengguna, id_golongan_darah, stok
                  INTO v_user, v_gol_donor, v_stok
                  FROM pendonor WHERE id = NEW.id_pendonor;

                SELECT MAX(riwayat_donor_terakhir)
                  INTO v_terakhir
                  FROM riwayat_kesehatan WHERE id_pendonor = NEW.id_pendonor;

                SELECT MAX(d.tanggal_selesai)
                  INTO v_selesai
                  FROM donasi d
                  JOIN respon_donor r ON r.id = d.id_respon
                  WHERE r.id_pendonor = NEW.id_pendonor AND d.status_donasi = 'selesai';

                SET v_terakhir = GREATEST(
                    COALESCE(v_terakhir, v_selesai),
                    COALESCE(v_selesai, v_terakhir)
                );

                IF v_status IS NULL OR v_status NOT IN ('menunggu pendonor', 'pendonor ditemukan') THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Permintaan sudah ditutup';
                ELSEIF v_user = v_pemohon THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Tidak bisa merespons permintaan sendiri';
                ELSEIF v_gol_donor <> v_gol_minta THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Golongan darah berbeda';
                ELSEIF v_stok IS NULL OR v_stok <> 'tersedia' THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Pendonor tidak tersedia';
                ELSEIF v_terakhir IS NOT NULL AND DATEDIFF(v_butuh, v_terakhir) < 60 THEN
                    SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT = 'Jeda donor belum 60 hari';
                END IF;
            END */;;
DELIMITER ;
/*!50003 SET sql_mode              = @saved_sql_mode */ ;
/*!50003 SET character_set_client  = @saved_cs_client */ ;
/*!50003 SET character_set_results = @saved_cs_results */ ;
/*!50003 SET collation_connection  = @saved_col_connection */ ;

--
-- Table structure for table `riwayat_kesehatan`
--

DROP TABLE IF EXISTS `riwayat_kesehatan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_kesehatan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_pendonor` int NOT NULL,
  `memiliki_riwayat_penyakit` tinyint(1) DEFAULT NULL,
  `keterangan_kesehatan` text,
  `konsumsi_obat` text,
  `riwayat_donor_terakhir` date DEFAULT NULL,
  `tanggal_pengisian` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_riwayat_pendonor` (`id_pendonor`),
  KEY `id_pendonor` (`id_pendonor`),
  CONSTRAINT `riwayat_kesehatan_ibfk_1` FOREIGN KEY (`id_pendonor`) REFERENCES `pendonor` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4063 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_kesehatan`
--

LOCK TABLES `riwayat_kesehatan` WRITE;
/*!40000 ALTER TABLE `riwayat_kesehatan` DISABLE KEYS */;
INSERT INTO `riwayat_kesehatan` VALUES (4001,3001,0,'enc:v1:MkO6lggGhE1VFwoipH9BD7gFGOL0YlvUVTejTD+cxAdTxgyoSMf9bQ/wWMfo/eCAx23xykF+RUBNwlpphVhNuUFqDmq9USo=','enc:v1:nhKx/m31+9Yf/FeWcemV7bKUnDLo3jRRoIbhH+gKrRr0+CgANyBeC7uJUaiE','2025-10-12','2026-01-06 00:00:00'),(4002,3002,0,'enc:v1:qSiiLQLVyepH1ZPO+xCuREwMl+fsgT8xhZc1cm8p5gp1y7MK3CoVjoRHnWg+aY83FsRucEnUjGY0QzRIkxE=','enc:v1:XQGr3D1qq3pqiGXaB8mq1wN197Oj2fFgf50sUFg0YmisqNVIZMSnzPE5uM8s','2025-11-20','2026-01-07 00:00:00'),(4003,3003,1,'enc:v1:Itc78ccIY9SyotTUsVixSCGTGlF69FuxXGZ3QtAU8AAR0nNi26Wsr+yihcF6U4NE6ON2xPR54VzNF7c=','enc:v1:YJLnMLhS+bCnxWw5sfcX5rh8/FW14pCuW0nC4Qf+E7JnVAyh01sDXl26EVQU','2025-08-15','2026-01-08 00:00:00'),(4004,3004,0,'enc:v1:BBTOpCQuw/5qWJc+D4VRNLK8pzQXPTrFjiD1vnsb8d+lLlpZWcztsynOavpkZG7xh94q2T3ifRcj4XwSqtyztpoE1w==','enc:v1:z4RuEd0nfbuQHZo+GCfdobJBddUFETH6wgXT1K238UtWkXozjU7YOs2ga8Dq','2025-12-01','2026-01-09 00:00:00'),(4005,3005,0,'enc:v1:DK3sNSqdqX2vJpc2AMIWMjTD43D6XNyojGprSyhy6hX7ApvVrydc2k9arX0FrzkpQS5lXlU1sm+01RS3q2tLS1mFKW+pGyf6mQ==','enc:v1:fWGF9VNlt2gu7ppep+cbAggAXe0IcuQoIx7AHjKU9vZcz6M/lOge5RfhI0Qy','2025-09-18','2026-01-10 00:00:00'),(4006,3006,1,'enc:v1:2pZrTxKTXk6VPUTS0ramQ8yMoW3jsrO/urOHyWVbPd71dc632UYsxm2Jwnrw2rjsU5daaW4iV2/p+kk=','enc:v1:CM5Y+FMCr7XthugAZyT4Y4EFEXY/wFN2W/iI4DYAo+gqr2gZ5EXy5jT4nrPe1XVfJz7eAP908Q==','2025-07-10','2026-01-11 00:00:00'),(4007,3007,0,'enc:v1:uVCRmrxRP17zDJiah/PJ6GbI3ggKiGTk8VsPOLLbgPrlJskzSr1XdmYYeI9sXXcUIJbBahCcHFgy552y','enc:v1:ZHlV1Y54+EME69R/cpc+cUk2XFKEnz548eLfinyPvQjhEer/PBYeJXa5AesH','2025-11-05','2026-01-12 00:00:00'),(4008,3008,0,'enc:v1:pHpXTbh88yU4lQyooL9IVhZhTYVvYMvPtpDqvu1WAfqLT0cCA9SJlwwl+QCJzNmtZKmOJKRL5LeImJGNnHyQK4gcsgE24sU=','enc:v1:uFRMyV9+CPa0SWLpYuk4XGlwrOrf4Tf+smHMYJO1ayP+iglUF9DBPFtRezhK','2025-10-22','2026-01-13 00:00:00'),(4009,3009,0,'enc:v1:m3Fk+FhaSf3KRk9ySRFq9qxEvS85ejMAb7i/Lz0Ut+OYrz+ZMX466clCDM39FXTuK65DfsAsTGqicLJOAo+HtzU=','enc:v1:Ahgq8O4H3WNArybDUp2SB4og8iFt5dbeL/Eq+xDfvwMVSnGK+ej0/kYLQzFR','2025-12-15','2026-01-14 00:00:00'),(4010,3010,1,'enc:v1:Knvo+B0I03nV1ZtjLnOfQL1ecf9qZxZdg60unwwURogJHVs9a3EoPFnwDL05ACUdF3DCz7Z9NCdh22iJX+ehu62o0Os=','enc:v1:zJJ5qEeJiQrS9c0qq96YxV0FUCxPB7baSDFZhE2VUFyvgDyZyeQIlgBhTbdt','2025-06-20','2026-01-15 00:00:00'),(4011,3011,0,'enc:v1:26lxywmOE5MgWDsEUsv5HQWQs+DUB2YGVdwuTI5+SS3nE8MIwSoSnSAPHHwTAWJKzOB8I0GQadMUb9+UWljEGG9k','enc:v1:oBvSQTlEVXmTyhIaZj35Po3qGlphW3fqgeyxM7yQdG8PvqSCfnEnFCaCIzZO','2025-11-11','2026-01-16 00:00:00'),(4012,3012,0,'enc:v1:1yVRWQBLcXuOzLZKdcd4sfBI1uQySwpyVgahvb3/KxNntLytNQME5Os0/fzMYH+mCGrPyCAZHxQGsDqRthw=','enc:v1:xwRlTPgfSiiB8fM0eBmIxAga5Afy/ARYhUbgbZUrCe/T6sXMu6aLYibTM5mA','2025-09-09','2026-01-17 00:00:00'),(4013,3013,1,'enc:v1:94Iij9D3UhdvfeZUERjXXryvxip6470AoB57sxxSCtKZyU3S131tIx97Da6iUX/LW/cN0Tutm2UZ9ZYnFA==','enc:v1:jLcc9oetBpXHcQyj04azaxVT1kOJ7G0yaR2CyE0P1WQ+2SIZ7fhCV3BoHH6A','2025-08-25','2026-01-18 00:00:00'),(4014,3014,0,'enc:v1:MfVMIfeWT3jg9/RoLcxBQEtj0zQhGGFM38gWecPkwA3S7sL+wq0OVSEF7+tNw+O8YgM9WoLNxM1z7mLqiYF0+N3eJDZQ2wef','enc:v1:cEFwcZZgzrcNVGoe2rQz/Ozf/f0FqcBxO6J5AgDNYFMjJR9yjO3BJVoC//hM','2025-12-20','2026-01-19 00:00:00'),(4015,3015,0,'enc:v1:04Hl7qtbdsvbEPaUqbl/lDMwsWczvOvPN4L8J3L2Dq4E7zBh3kMKEAo4UFZuHgEfHGydpAuuIA==','enc:v1:HXXtj6E69zIOTahn8HjW2FfwcyqrSfza+sFLvuKPxpp6bGN6Fkz5kFeNbR+x','2025-10-05','2026-01-20 00:00:00'),(4016,3016,1,'enc:v1:bqnh3Rx34R9rwwE6q7DxzisQjPMbsgMmjfXeZfaEFbqgBUKi8Rxbfey60fkCNmzb/RunoXBm7WOZ0A/0S9R3zvwZZJpJ2Vw=','enc:v1:zd++2qsgLmSN+iE7Xy9T2ZZMIBhZ9FJdZ2a3wMnsyptHRfSx8izbNo9jFPHj7aWgnu5KcboQsOs=','2025-07-17','2026-01-21 00:00:00'),(4017,3017,0,'enc:v1:H2+b5YRSczc8QGjRDNtAtFYYqwSJq+pSSMulwQqloMNrbWd8g3ZoHAgkRO2TDl15i2690qy/MY0nFJcliQuX7XsXMmZkkRk=','enc:v1:4Cxj/3LkplDuA8MLhHTeiQ+ZrIWrYrlDr7ZYY/ecX7ta7XV5WgHbjlPdK/5H','2025-11-27','2026-01-22 00:00:00'),(4018,3018,0,'enc:v1:qsnfvLK8WN+8JYjQX1qsW9CsJjjEHidJfwVexTsjCfmGcvJCkKy/GrUZig9Xfzn2QtXoSC4PszyZZFcj/SDG5Q==','enc:v1:zSHlukA1kfGMqYrMM8rx4l7geaKg9q65NzCLKVU+W7wISQVig18hU9g0HCwJ','2025-09-13','2026-01-23 00:00:00'),(4019,3019,0,'enc:v1:Cw9BihswHK0IkEH882mWAEkapJZDEMS/0BZhuHDAg+l0iwqSzOARLOjnci86UiqLUEyKk/H9Mk80+esgIzBPSekD6A==','enc:v1:5OPwlxTMMHYd72JwKt9PVwkPioXgPy9yFAVXDQbQIiVByN1Nt85GqOCLhqCn','2025-12-03','2026-01-24 00:00:00'),(4020,3020,1,'enc:v1:bvd1N/oM24+Dhzrgn0Q5gkL5ixFtmLu5FlM9/xzvi4kzas2DGu2bUjaTF7yD0bwveY0BjgHec8R/wEP18Q==','enc:v1:csQG9dx/LADh95AerLEFPrArKf4CsWRUM1b2rBom3S9lFnEPlVjvtpD92fDg','2025-05-19','2026-01-25 00:00:00'),(4021,3021,0,'enc:v1:J1s+Wh0K6HkISIFp+RhRZnKFulnoCF/6H/HClNyk8PZNoid9r7UkX0uCnsVsiK/bh+ebfHuX2DET+Dbm5IekJjuJQIpRy1LVsWZ6vCh4xg==','enc:v1:zjVjej/kJ8umdt+H7x0kM1xETGNCB83UCWmu/W1INIZIvia3MB/7StNJyvPN','2025-10-30','2026-01-26 00:00:00'),(4022,3022,0,'enc:v1:DPbTWbFP8/eoHPM/SGdHAT/uOOsP3Wd5v/VHhOKYptWWp5TCDyeKkx9Yy1eHrzb4UkbnKo4zyT4g0SpvMHniYIY1zOlR3vs=','enc:v1:f2NjA3/+s3APLkFKAmv9Po9uswwj0D/jgLLTzb3KGet1va+KLYdYFOmZm1rH','2025-11-16','2026-01-27 00:00:00'),(4023,3023,1,'enc:v1:bn8QvSuhzysA70wbzhVSEMgbKn6bCfemtcoX+OtUEBxS2cj9Z8F+Acx9CyNXfUbOdbD8FCxTQ2yyfp3D','enc:v1:BLJ5Xx7z8CQhAQsuRxC1d3XGvIllagbOe1Bu1RhfmoxcieERugIRi/CjYawu','2025-08-08','2026-01-28 00:00:00'),(4024,3024,0,'enc:v1:8FLYZ3hgqNB6Vbn29Dk3GwYCo2VkW6Je7HKco0OEq2t2o1JEDxaebW7R9uU6TVnujPC5JN3Og2s6urqTNlo=','enc:v1:rXIIbJaoFJkM1yfl/Q1d86Kvfy+xAkjJs3JbkzG3BbRDzpr7GGr76YdqH+Wc','2025-12-11','2026-01-29 00:00:00'),(4025,3025,0,'enc:v1:Rh1kmE555jewtiuFdpxDDwOHMLSq7/BYHH6AlN6mEYNSlA7ShhxOx1U4OJKnVABNNvqFrJ6wkzBfgPyJGuWvIR4aAA==','enc:v1:Lzs9dsVqmTZfaqi9CY3M06fLzISydppdiqXOzCgrIgFmxw+EsjOLdBNy2H18','2025-09-25','2026-01-30 00:00:00'),(4026,3026,1,'enc:v1:0GMX6Foj0Ms3laybTxi5X2JU/wUDOhINSobMEy7oFMicDb7ow6ayXansK8RfRg1fF5jA3lvpSryp9KCw0buAwsb9nI4=','enc:v1:aX4nimU/gKuqjLfYNdm/edOgm1RiBifbSIfyMbl9s9tSGY6QSH5r83eTbGIr','2025-06-14','2026-02-01 00:00:00'),(4027,3027,0,'enc:v1:y0P4kf9xN3l6VMVnCXq6iue4x1qgvIfvif8cu8nnJi0JNmEJWvsMUEMwK+2sv+ENz31uKqgZWTi0ZJQIaOlmtRfwOMdXZK4=','enc:v1:jJ87dE6IJFVv7pMZu8xhYtX1mhqGUWcGS3NZcPSfRz2keo0GU1YgQX1BAVmh','2025-11-08','2026-02-02 00:00:00'),(4028,3028,0,'enc:v1:pZnV2QvZBKCuOCRnj2iueMkzdtIFJ9fcmKWBMWenPAGZqXLF00KnUsCAd0y8R37x8zKnKTlEIw==','enc:v1:AI8Cekw+8FPP+/9jJw0yR2CZH+Yb2WSiKpuSAlwTDEFqSXgdrFt7qCT0CIRq','2025-10-17','2026-02-03 00:00:00'),(4029,3029,0,'enc:v1:Qx4XShwv5Zp7m0ZIM9v9Gh5/T9fNpd/sgO859IiZLIbbh6jbLNKXc7t210ggV/42ZEpddSmZDU9a0ElT','enc:v1:ZdFW6OywVvSKRJdome0yEekIBnXRCO3Cqp8XXt/vPiG/eSLutVgHols//cw2','2025-12-22','2026-02-04 00:00:00'),(4030,3030,1,'enc:v1:8xKwI7DQNfqi62WGuOKWvMALTuZASkh0Dpy5tcA22d9BjXopUVSQ2z+t2c16uBN1dnW4bi4hnIW8jkq1P28gHk/QlA==','enc:v1:uP4LkLFWHPBaWVtVgWMUxl8W6M/NQfqx9ax07UJ6kmazyfnh0hsmu0juidqwB69XgL51YZEPvw==','2025-07-29','2026-02-05 00:00:00'),(4031,3031,0,'enc:v1:QIkicFpKVt+U9s17eUJY2CKiX2NnFXNwazM0sDza3XFORsTVdbFdamEORALgzLv4KlY+ZqaoKaxlwbC5Uqwkt2UpaoETytI=','enc:v1:K4ThA06NFICALw83rDhZEaFRpHCxW70doH1M11OiUrmK3+BKi2Hz+4sF89vu','2025-09-30','2026-02-06 00:00:00'),(4032,3032,0,'enc:v1:LeGxRu/wsk92bm43YrWcZLisfgRlb65iptBLjmMhCuZyLy+lH9BGaLBoLcL5ZEf7DrSMvr3rLBQNibhkv2Y=','enc:v1:JcHtE0fyEm9MRFXRSfjlZmw93ps/gWoRIyatt2ZtqfBt+eYukDKGdS0DxENl','2025-11-02','2026-02-07 00:00:00'),(4033,3033,1,'enc:v1:q+NgGA0vopVmrGN2dTkJejmInM+B72UF7RIV+hredkryyMR8VhrnhtN6vxEP11GYxIxq/SJgo01RZYA=','enc:v1:a+vuLqKhWHMnPGhM350C9vNrP3x2WiA96ADuDb5g3C3xU8amN+jl9QOHNyVD','2025-08-19','2026-02-08 00:00:00'),(4034,3034,0,'enc:v1:iE+kelwMbbBRqMGbbFcAFhd7ATCjHd7dZv+7NNHAOrrX6zX7Qb/zBLEPp4wwxhuGVivVkyCSE8F0QziCzDYUBLPtSw==','enc:v1:vx9c9l7O9hc9koUsM5cWh26XGK8kq9tEJlNy1lWj6P11kQgOl6OBsMGd6sBG','2025-12-07','2026-02-09 00:00:00'),(4035,3035,0,'enc:v1:gbDWUVlVgXnquQfq15H/hviYfObRlPYP3XydhBqVQVjND+WEFAK+cUor7lYFSf4i9YgOKtY+yGA0zKYAIKP80YQOBrA=','enc:v1:TUSX+nPVulwVvKHajCRYz8+KrT25GrD+69Dnz8KeJaq8gaiuJZQ/kmqhb55Y','2025-10-09','2026-02-10 00:00:00'),(4036,3036,1,'enc:v1:Dbu3sl6D0M+LwsCLemMDEkzqHCDYaUI2EnDL986cqyJ9jq3p10xeMgxyDnFm8ysPXk5JjnFrsqAOHC0=','enc:v1:SAF7iSsjqIC2loxRuuTp/DbR4dHjdkzCOVGAgWAJJo55XND/oxxlDnGb/VHxAGsvgxpHqR/+Iw==','2025-06-25','2026-02-11 00:00:00'),(4037,3037,0,'enc:v1:G/z7HgkwWKSZsHLft9rydClRoWhdty1/kilhS9W5NHcRJlCAQpPNwfWH4zXP6S4T6u3Wng8HTf7hfCFOdga/kMeKeSeObf4=','enc:v1:VDN8c+BZq3wgJYGRVDCJSE6T+bC7ATsdHZY0f0PBLd3+PWTbgJjS9IN0B1AD','2025-11-19','2026-02-12 00:00:00'),(4038,3038,0,'enc:v1:F62OnL99swt34VyzW0StfgkO7REHdzkBf3uumm8MKbj1aW9NyrwndDAIaUmR0Z7Lxicw3eARG/eTBQD29Eiqjg==','enc:v1:R2W1PGl3LvTZsHj1qucAUlIF2ygs851cY0sd1YPdkpjiTZv3zA/9oxY3poGM','2025-09-07','2026-02-13 00:00:00'),(4039,3039,0,'enc:v1:SaSLiImUeDU9Ft0Ml3G/AkIb++9S87NXfFnMUJSWW/dKlJeMqznLggYFKpittBg7bzLCXdginYI0BYQhTLYYGSXoHQ==','enc:v1:Cgc2ZZcYXlsJU63QcSOgWWWwc95DooWFuLoomA4nGDgn+nEYNIo7BfOY4pK6','2025-12-18','2026-02-14 00:00:00'),(4040,3040,1,'enc:v1:r5O8ldmFMaAzpcKdia4ZM4DSSm2PzcU137sCs+8jXksasrm75z5kYSKhQW5yzGJ6YrDo3V+W3zLE54HOnFfuoFrhseI=','enc:v1:7aXSFNZzaG1dtODSwxCBg2Dga4PTebUXd7H8fCtR7xKYLVELlmeP5xjUVGIM','2025-05-28','2026-02-15 00:00:00'),(4041,3041,0,'enc:v1:T8sp/FQZyqP4CeHMXCYbgGa3oLfCASU480da3oeJlvcBm1V14yt8yw5L4qxGPth8MEguQDECgOTNjPFzqkMMXmIaue4mm7pU8A==','enc:v1:7Tt9NlhqQ1RtO21wPaIZGKY06oBJ6T+mRPsew/uRwpSeDI2ilWQFTjg68isy','2025-10-14','2026-02-16 00:00:00'),(4042,3042,0,'enc:v1:gK4TfVvsLcgeNoT2pXsY6xqUNRJrhWuK/kc9TpFdXfQlTxI/uzoLuS+8BGK7VUpnrQdth07h8W1zkmXiygo=','enc:v1:/sB+57tvSJKB3nYw9NF+LZ21O3WgmCg6DptFyUHgdzKLiBfSuG/CZrVt2wT7','2025-11-23','2026-02-17 00:00:00'),(4043,3043,1,'enc:v1:Grs2k55SKMBcqYNoiN8YUYMMSQI1pCfG1ufJE5j4O0NPGomlHhMgOxPK8XyOQNZGoUOS04ygPB5NUc6bKw==','enc:v1:Us6rvsW4zaHFleyp1En4rn76O9aPw1pyvIY+VTAeNXDRH1SFsOQQV0YA3SGI','2025-08-12','2026-02-18 00:00:00'),(4044,3044,0,'enc:v1:lffI55LN7U3iYOzRmnxfXxoz18x/NiNArfbfar4n+UgAwVvIs8os2M7olytGclSM9YY6V+oUEl5mV6fc/IM2f4Y7qqTXgRE=','enc:v1:MtYymTNKqQo8Ujq55j5apUiq2T0vmKAmYJIIFYpgMdk7Q/2IzA67PntTsm75','2025-12-09','2026-02-19 00:00:00'),(4045,3045,0,'enc:v1:jxufEvLfDyNN2qi7Ej5JpGRIuyObg6oGYoCDscJmOd33gY6pIb/vZSNzelVwWeD3MKIaAPom9g==','enc:v1:nIe/4fW3td6JowmnEZy7vSmIbeGw126A8x8kUwUYxXJxH7qbT6O786MhXSQz','2025-09-21','2026-02-20 00:00:00'),(4046,3046,1,'enc:v1:cxUGs3WZMvssG79nFV1VTjXdGwa1qn3avA6wXJIaKCJioz01XJf96PuSwhd1i5aenjb+/OMwDQ/08MwOtLY=','enc:v1:2sqLs3L7dYy0QqBLeEdipCo5kJ7fvY3GusEhiW/YXpaX5JfiwZ5Q2zGto/yCskzwrzGRqhAsIxs=','2025-07-04','2026-02-21 00:00:00'),(4047,3047,0,'enc:v1:4Qh7Gs7DOTbTTss+jvf9eXYzBAooSzsHDyOBLVLqJTXaVVvT9I+dlsPNcZnagg9dtfoI9iaLeNqKmEPX2hDhYweK8A==','enc:v1:dtmSdYsEHrhqweSuYQIG2CcP2Linv6gUtIdVrit5iNcE3IP+ADADTjyinjfU','2025-11-13','2026-02-22 00:00:00'),(4048,3048,0,'enc:v1:SrcOBRyvFU0pZ/QKzNBfuSRWjedVj6uQCXc6A2hZhHDDL4PVCR5LqUP6Sd82PQZkwZ3V+Mxhc3KIzQ6WKz23/g==','enc:v1:UULC3LiVazYkgUzvIIqMIsrykr7ghZL/9DFisJzYRV2Wrqd5Z3wX14CQilI5','2025-10-26','2026-02-23 00:00:00'),(4049,3049,0,'enc:v1:1DgHmiNRXw3v5Wm56umbOYMdt/BDxOxDViIeOkNyvTxaCoCdvZg6XAtMCCf/JNksG3BjAYRkKoUn7MFYthq3W+K7xOZ6a78=','enc:v1:slViuJM15mgxSlkAAwtupSNkcryHocBhqtY4DFNzQDqu3l7mjPptexjR6hRc','2025-12-24','2026-02-24 00:00:00'),(4050,3050,1,'enc:v1:VhlQtKrGDkYmZAl4JDRf59PvmY7V8/rtvwieMsGPQnGuPNccKZLfhAybrK4SC8/wD4aKq9Yg88KKu8MW','enc:v1:oEuzv37ge0Zt47MdkQOD7oekclEw9H34RHG1I/3/c2N/i34xzA5xy2rtR5aZ','2025-06-30','2026-02-25 00:00:00'),(4053,3053,0,'enc:v1:ChRrKya9wevmtlp0s5WzrmlFc5T3lnAC7r5v6oN25dH7GEKvYQtz2p+2Lkub0z3xKso=','enc:v1:aJ/P5stoK4trDd7unxlx3udtVU8E5oIasM1jpvc6IrNV/XSXcfYLk9H1TsNZ',NULL,'2026-12-01 18:29:22'),(4057,3057,0,'enc:v1:sarhhkQXCSewcPQulHTNSFk3nbM7aZs19k2KmsIzjXaXAMEu4IUmE9k5gzgmR0C8tApLkWe5ARR9EY4QBDh+CArDrFZhLlI=','enc:v1:2BIqwx0so4Vt4ud8CL/iMLf9omZSSua7CXQUSld9SpGNDLSAzVMoQcSPbyWp',NULL,'2026-12-28 14:40:05');
/*!40000 ALTER TABLE `riwayat_kesehatan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `riwayat_status_permintaan`
--

DROP TABLE IF EXISTS `riwayat_status_permintaan`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `riwayat_status_permintaan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_permintaan` int NOT NULL,
  `id_pengguna` int DEFAULT NULL,
  `status_sebelumnya` varchar(100) DEFAULT NULL,
  `status_baru` varchar(100) NOT NULL,
  `waktu_perubahan` datetime DEFAULT CURRENT_TIMESTAMP,
  `keterangan` text,
  PRIMARY KEY (`id`),
  KEY `id_permintaan` (`id_permintaan`),
  KEY `id_pengguna` (`id_pengguna`),
  CONSTRAINT `riwayat_status_permintaan_ibfk_1` FOREIGN KEY (`id_permintaan`) REFERENCES `permintaan_darah` (`id`),
  CONSTRAINT `riwayat_status_permintaan_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9091 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `riwayat_status_permintaan`
--

LOCK TABLES `riwayat_status_permintaan` WRITE;
/*!40000 ALTER TABLE `riwayat_status_permintaan` DISABLE KEYS */;
INSERT INTO `riwayat_status_permintaan` VALUES (9001,5001,1001,NULL,'menunggu pendonor','2026-11-25 08:00:00','Permintaan darah baru dibuat.'),(9002,5002,1002,'menunggu pendonor','pendonor ditemukan','2026-11-25 09:15:00','Pendonor memberikan respons.'),(9003,5003,1003,'pendonor ditemukan','terpenuhi','2026-11-26 10:00:00','Kebutuhan darah telah terpenuhi.'),(9004,5004,1004,NULL,'menunggu pendonor','2026-11-26 11:00:00','Permintaan darah baru dibuat.'),(9005,5005,1005,'menunggu pendonor','pendonor ditemukan','2026-11-26 13:30:00','Pendonor bersedia membantu.'),(9006,5006,1006,'pendonor ditemukan','terpenuhi','2026-11-27 08:15:00','Proses pemenuhan kebutuhan darah selesai.'),(9007,5007,1007,NULL,'menunggu pendonor','2026-11-27 09:00:00','Permintaan darah baru dibuat.'),(9008,5008,1008,'menunggu pendonor','pendonor ditemukan','2026-11-27 10:30:00','Pendonor telah merespons.'),(9009,5009,1009,'pendonor ditemukan','terpenuhi','2026-11-28 07:45:00','Kebutuhan darah berhasil dipenuhi.'),(9010,5010,1010,NULL,'menunggu pendonor','2026-11-28 09:00:00','Permintaan darah baru dibuat.'),(9011,5011,1011,'menunggu pendonor','pendonor ditemukan','2026-11-28 10:00:00','Pendonor bersedia melakukan donor.'),(9012,5012,1012,'pendonor ditemukan','terpenuhi','2026-11-29 08:00:00','Permintaan darah telah terpenuhi.'),(9013,5013,1013,NULL,'menunggu pendonor','2026-11-29 08:45:00','Permintaan darah baru dibuat.'),(9014,5014,1014,'menunggu pendonor','pendonor ditemukan','2026-11-29 10:15:00','Pendonor memberikan respons positif.'),(9015,5015,1015,'pendonor ditemukan','terpenuhi','2026-11-30 08:30:00','Kebutuhan darah telah dipenuhi.'),(9016,5016,1016,NULL,'menunggu pendonor','2026-11-30 09:00:00','Permintaan darah baru dibuat.'),(9017,5017,1017,'menunggu pendonor','pendonor ditemukan','2026-11-30 09:45:00','Pendonor siap membantu.'),(9018,5018,1018,'pendonor ditemukan','terpenuhi','2026-12-01 08:00:00','Permintaan berhasil dipenuhi.'),(9019,5019,1019,NULL,'menunggu pendonor','2026-12-01 08:30:00','Permintaan darah baru dibuat.'),(9020,5020,1020,'menunggu pendonor','pendonor ditemukan','2026-12-01 09:00:00','Pendonor telah merespons permintaan.'),(9021,5021,1021,'pendonor ditemukan','terpenuhi','2026-12-01 09:15:00','Kebutuhan darah berhasil dipenuhi.'),(9022,5022,1022,NULL,'menunggu pendonor','2026-12-01 09:30:00','Permintaan darah baru dibuat.'),(9023,5023,1023,'menunggu pendonor','pendonor ditemukan','2026-12-01 09:45:00','Pendonor bersedia membantu.'),(9024,5024,1024,'pendonor ditemukan','terpenuhi','2026-12-01 10:00:00','Permintaan darah telah terpenuhi.'),(9025,5025,1025,NULL,'menunggu pendonor','2026-12-01 10:15:00','Permintaan darah baru dibuat.'),(9026,5026,1026,'menunggu pendonor','pendonor ditemukan','2026-12-01 10:30:00','Pendonor telah memberikan respons.'),(9027,5027,1027,'pendonor ditemukan','terpenuhi','2026-12-01 10:45:00','Kebutuhan darah telah dipenuhi.'),(9028,5028,1028,NULL,'menunggu pendonor','2026-12-01 11:00:00','Permintaan darah baru dibuat.'),(9029,5029,1029,'menunggu pendonor','pendonor ditemukan','2026-12-01 11:15:00','Pendonor siap membantu permintaan.'),(9030,5030,1030,'pendonor ditemukan','terpenuhi','2026-12-01 11:30:00','Permintaan darah berhasil dipenuhi.'),(9031,5031,1031,NULL,'menunggu pendonor','2026-12-01 11:45:00','Permintaan darah baru dibuat.'),(9032,5032,1032,'menunggu pendonor','pendonor ditemukan','2026-12-01 12:00:00','Pendonor memberikan respons.'),(9033,5033,1033,'pendonor ditemukan','terpenuhi','2026-12-01 12:15:00','Kebutuhan darah telah terpenuhi.'),(9034,5034,1034,NULL,'menunggu pendonor','2026-12-01 12:30:00','Permintaan darah baru dibuat.'),(9035,5035,1035,'menunggu pendonor','pendonor ditemukan','2026-12-01 12:45:00','Pendonor bersedia membantu.'),(9036,5036,1036,'pendonor ditemukan','terpenuhi','2026-12-01 13:00:00','Proses pemenuhan darah selesai.'),(9037,5037,1037,NULL,'menunggu pendonor','2026-12-01 13:15:00','Permintaan darah baru dibuat.'),(9038,5038,1038,'menunggu pendonor','pendonor ditemukan','2026-12-01 13:30:00','Pendonor telah merespons.'),(9039,5039,1039,'pendonor ditemukan','terpenuhi','2026-12-01 13:45:00','Kebutuhan darah berhasil dipenuhi.'),(9040,5040,1040,NULL,'menunggu pendonor','2026-12-01 14:00:00','Permintaan darah baru dibuat.'),(9041,5041,1041,'menunggu pendonor','pendonor ditemukan','2026-12-01 14:15:00','Pendonor bersedia melakukan donor.'),(9042,5042,1042,'pendonor ditemukan','terpenuhi','2026-12-01 14:30:00','Permintaan darah telah terpenuhi.'),(9043,5043,1043,NULL,'menunggu pendonor','2026-12-01 14:45:00','Permintaan darah baru dibuat.'),(9044,5044,1044,'menunggu pendonor','pendonor ditemukan','2026-12-01 15:00:00','Pendonor telah memberikan respons.'),(9045,5045,1045,'pendonor ditemukan','terpenuhi','2026-12-01 15:15:00','Kebutuhan darah telah dipenuhi.'),(9046,5046,1046,NULL,'menunggu pendonor','2026-12-01 15:30:00','Permintaan darah baru dibuat.'),(9047,5047,1047,'menunggu pendonor','pendonor ditemukan','2026-12-01 15:45:00','Pendonor siap membantu.'),(9048,5048,1048,'pendonor ditemukan','terpenuhi','2026-12-01 16:00:00','Permintaan darah berhasil dipenuhi.'),(9049,5049,1049,NULL,'menunggu pendonor','2026-12-01 16:15:00','Permintaan darah baru dibuat.'),(9050,5050,1050,'menunggu pendonor','pendonor ditemukan','2026-12-01 16:30:00','Pendonor telah merespons permintaan.'),(9057,5007,1053,'menunggu pendonor','pendonor ditemukan','2026-12-01 19:52:41','Pendonor memberikan respons kesediaan.'),(9064,5001,1001,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9065,5002,1002,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9066,5004,1004,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9067,5005,1005,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9068,5007,1007,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9069,5008,1008,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9070,5010,1010,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9071,5011,1011,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9072,5013,1013,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9073,5014,1014,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9074,5016,1016,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9075,5017,1017,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9076,5019,1019,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9077,5020,1020,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9078,5022,1022,'menunggu pendonor','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.'),(9079,5023,1023,'pendonor ditemukan','kadaluwarsa','2026-12-28 14:37:09','Permintaan melewati tanggal dibutuhkan sehingga berstatus kedaluwarsa.');
/*!40000 ALTER TABLE `riwayat_status_permintaan` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping events for database 'donor_darah_kdi'
--

--
-- Dumping routines for database 'donor_darah_kdi'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-28 17:51:20
