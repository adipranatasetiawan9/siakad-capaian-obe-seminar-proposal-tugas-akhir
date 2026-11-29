/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.0.2-MariaDB, for Android (aarch64)
--
-- Host: localhost    Database: sistem_perkuliahan_ta
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `aturan_absensi`
--

DROP TABLE IF EXISTS `aturan_absensi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aturan_absensi` (
  `status` enum('Izin','Sakit','Alpa') NOT NULL,
  `poin` decimal(5,2) NOT NULL,
  PRIMARY KEY (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `aturan_absensi`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `aturan_absensi` WRITE;
/*!40000 ALTER TABLE `aturan_absensi` DISABLE KEYS */;
INSERT INTO `aturan_absensi` VALUES
('Izin',3.00),
('Sakit',2.00),
('Alpa',4.00);
/*!40000 ALTER TABLE `aturan_absensi` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `capaian_obe`
--

DROP TABLE IF EXISTS `capaian_obe`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `capaian_obe` (
  `id_capaian` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` int(11) NOT NULL,
  `id_matkul` int(11) NOT NULL,
  `cpmk` varchar(50) DEFAULT NULL,
  `nilai_capaian` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_capaian`),
  KEY `id_mahasiswa` (`id_mahasiswa`),
  KEY `id_matkul` (`id_matkul`),
  CONSTRAINT `1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `2` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `capaian_obe`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `capaian_obe` WRITE;
/*!40000 ALTER TABLE `capaian_obe` DISABLE KEYS */;
INSERT INTO `capaian_obe` VALUES
(1,1,1,'CPMK1',85.00),
(2,1,2,'CPMK1',80.00),
(3,1,3,'CPMK1',82.00),
(4,1,4,'CPMK1',76.00),
(5,1,5,'CPMK1',72.00),
(6,2,1,'CPMK1',89.00),
(7,2,2,'CPMK1',60.00),
(8,2,3,'CPMK1',87.00),
(9,2,4,'CPMK1',69.00),
(10,2,5,'CPMK1',67.00),
(11,3,1,'CPMK1',87.00),
(12,3,2,'CPMK1',95.00),
(13,3,3,'CPMK1',67.00),
(14,3,4,'CPMK1',62.00),
(15,3,5,'CPMK1',79.00),
(16,4,1,'CPMK1',61.00),
(17,4,2,'CPMK1',72.00),
(18,4,3,'CPMK1',67.00),
(19,4,4,'CPMK1',80.00),
(20,4,5,'CPMK1',81.00),
(21,5,1,'CPMK1',85.00),
(22,5,2,'CPMK1',65.00),
(23,5,3,'CPMK1',91.00),
(24,5,4,'CPMK1',69.00),
(25,5,5,'CPMK1',74.00),
(26,6,1,'CPMK1',78.00),
(27,6,2,'CPMK1',77.00),
(28,6,3,'CPMK1',95.00),
(29,6,4,'CPMK1',71.00),
(30,6,5,'CPMK1',78.00),
(31,7,1,'CPMK1',92.00),
(32,7,2,'CPMK1',70.00),
(33,7,3,'CPMK1',93.00),
(34,7,4,'CPMK1',60.00),
(35,7,5,'CPMK1',82.00),
(36,8,1,'CPMK1',62.00),
(37,8,2,'CPMK1',69.00),
(38,8,3,'CPMK1',68.00),
(39,8,4,'CPMK1',91.00),
(40,8,5,'CPMK1',76.00),
(41,9,1,'CPMK1',78.00),
(42,9,2,'CPMK1',83.00),
(43,9,3,'CPMK1',78.00),
(44,9,4,'CPMK1',67.00),
(45,9,5,'CPMK1',82.00),
(46,10,1,'CPMK1',66.00),
(47,10,2,'CPMK1',62.00),
(48,10,3,'CPMK1',81.00),
(49,10,4,'CPMK1',76.00),
(50,10,5,'CPMK1',95.00),
(51,1,6,NULL,83.00),
(52,2,6,NULL,85.00),
(53,3,6,NULL,87.00),
(54,4,6,NULL,89.00),
(55,5,6,NULL,75.00),
(56,6,6,NULL,77.00),
(57,7,6,NULL,79.00),
(58,8,6,NULL,81.00),
(59,9,6,NULL,83.00),
(60,10,6,NULL,85.00),
(61,1,7,NULL,84.00),
(62,2,7,NULL,86.00),
(63,3,7,NULL,88.00),
(64,4,7,NULL,90.00),
(65,5,7,NULL,76.00),
(66,6,7,NULL,78.00),
(67,7,7,NULL,80.00),
(68,8,7,NULL,82.00),
(69,9,7,NULL,84.00),
(70,10,7,NULL,86.00),
(71,1,8,NULL,85.00),
(72,2,8,NULL,87.00),
(73,3,8,NULL,89.00),
(74,4,8,NULL,75.00),
(75,5,8,NULL,77.00),
(76,6,8,NULL,79.00),
(77,7,8,NULL,81.00),
(78,8,8,NULL,83.00),
(79,9,8,NULL,85.00),
(80,10,8,NULL,87.00),
(81,1,9,NULL,86.00),
(82,2,9,NULL,88.00),
(83,3,9,NULL,90.00),
(84,4,9,NULL,76.00),
(85,5,9,NULL,78.00),
(86,6,9,NULL,80.00),
(87,7,9,NULL,82.00),
(88,8,9,NULL,84.00),
(89,9,9,NULL,86.00),
(90,10,9,NULL,88.00),
(91,1,10,NULL,87.00),
(92,2,10,NULL,89.00),
(93,3,10,NULL,75.00),
(94,4,10,NULL,77.00),
(95,5,10,NULL,79.00),
(96,6,10,NULL,81.00),
(97,7,10,NULL,83.00),
(98,8,10,NULL,85.00),
(99,9,10,NULL,87.00),
(100,10,10,NULL,89.00);
/*!40000 ALTER TABLE `capaian_obe` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `cpmk`
--

DROP TABLE IF EXISTS `cpmk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `cpmk` (
  `id_cpmk` int(11) NOT NULL AUTO_INCREMENT,
  `id_matkul` int(11) NOT NULL,
  `kode` varchar(20) NOT NULL,
  `deskripsi` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_cpmk`),
  UNIQUE KEY `uq_cpmk` (`id_matkul`,`kode`),
  CONSTRAINT `1` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cpmk`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `cpmk` WRITE;
/*!40000 ALTER TABLE `cpmk` DISABLE KEYS */;
/*!40000 ALTER TABLE `cpmk` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `dosen`
--

DROP TABLE IF EXISTS `dosen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `dosen` (
  `id_dosen` int(11) NOT NULL AUTO_INCREMENT,
  `nidn` varchar(30) DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `bidang` varchar(100) DEFAULT NULL,
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_dosen`),
  UNIQUE KEY `nidn` (`nidn`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `dosen`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `dosen` WRITE;
/*!40000 ALTER TABLE `dosen` DISABLE KEYS */;
INSERT INTO `dosen` VALUES
(1,NULL,'Dr. Hozairi, S.T., M.T',NULL,NULL,'Aktif','2026-09-25 03:57:24'),
(2,'0709078907','Moh. Aminollah Hamzah, S.Kom., M.Kom.','hamzah.uim@gmail.com',NULL,'Aktif','2026-11-25 07:59:27'),
(3,NULL,'Miftahul Walid, S.Kom., MT',NULL,NULL,'Aktif','2026-11-22 13:13:20'),
(4,NULL,'Ary Iswahyudi, S.Si., M.T',NULL,NULL,'Aktif','2026-11-22 13:13:20'),
(5,NULL,'Rofiuddin, M.Kom',NULL,NULL,'Aktif','2026-11-22 13:13:20'),
(6,NULL,'Hoiriyah, S.Kom., M.Kom',NULL,NULL,'Aktif','2026-11-22 13:13:20');
/*!40000 ALTER TABLE `dosen` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `format_penilaian`
--

DROP TABLE IF EXISTS `format_penilaian`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `format_penilaian` (
  `id_format` int(11) NOT NULL AUTO_INCREMENT,
  `id_matkul` int(11) NOT NULL,
  `komponen` enum('Absensi','Tugas','UTS','UAS') NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_format`),
  UNIQUE KEY `uq_format` (`id_matkul`,`komponen`),
  CONSTRAINT `1` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `format_penilaian`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `format_penilaian` WRITE;
/*!40000 ALTER TABLE `format_penilaian` DISABLE KEYS */;
INSERT INTO `format_penilaian` VALUES
(1,6,'Absensi',15.00),
(2,6,'Tugas',15.00),
(3,6,'UTS',30.00),
(4,6,'UAS',40.00);
/*!40000 ALTER TABLE `format_penilaian` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `mahasiswa`
--

DROP TABLE IF EXISTS `mahasiswa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `mahasiswa` (
  `id_mahasiswa` int(11) NOT NULL AUTO_INCREMENT,
  `npm` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(50) DEFAULT NULL,
  `semester` int(11) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_mahasiswa`),
  UNIQUE KEY `npm` (`npm`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mahasiswa`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `mahasiswa` WRITE;
/*!40000 ALTER TABLE `mahasiswa` DISABLE KEYS */;
INSERT INTO `mahasiswa` VALUES
(1,'2023020100100','R. Adi Pranata Setiawan','Teknik Informatika A23',7,'adi.pranata@example.com','Aktif','2026-09-11 06:36:09'),
(2,'2023020100101','Ahmad Ramadhan','Teknik Informatika A23',7,'ahmad.ramadhan@example.com','Aktif','2026-09-25 23:06:23'),
(3,'2023020100102','Siti Nur Aisyah','Teknik Informatika A23',7,'siti.nur.aisyah@example.com','Aktif','2026-09-25 23:06:23'),
(4,'2023020100103','Budi Kurniawan','Teknik Informatika A23',7,'budi.kurniawan@example.com','Aktif','2026-09-25 23:06:23'),
(5,'2023020100104','Dewi Anggraini','Teknik Informatika A23',7,'dewi.anggraini@example.com','Aktif','2026-09-25 23:06:23'),
(6,'2023020100105','Fajar Saputra','Teknik Informatika A23',7,'fajar.saputra@example.com','Aktif','2026-09-25 23:06:24'),
(7,'2023020100106','Gita Purnama','Teknik Informatika A23',7,'gita.purnama@example.com','Aktif','2026-09-25 23:06:24'),
(8,'2023020100107','Hendra Wijaya','Teknik Informatika A23',7,'hendra.wijaya@example.com','Aktif','2026-09-25 23:06:24'),
(9,'2023020100108','Indah Permata','Teknik Informatika A23',7,'indah.permata@example.com','Aktif','2026-09-25 23:06:24'),
(10,'2023020100109','Joko Santoso','Teknik Informatika A23',7,'joko.santoso@example.com','Aktif','2026-09-25 23:06:24');
/*!40000 ALTER TABLE `mahasiswa` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `matakuliah`
--

DROP TABLE IF EXISTS `matakuliah`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `matakuliah` (
  `id_matkul` int(11) NOT NULL AUTO_INCREMENT,
  `kode_matkul` varchar(20) DEFAULT NULL,
  `nama_matkul` varchar(100) NOT NULL,
  `id_dosen` int(11) DEFAULT NULL,
  `hari` varchar(20) DEFAULT NULL,
  `jam` varchar(30) DEFAULT NULL,
  `ruang` varchar(50) DEFAULT NULL,
  `sumber` enum('Simulasi','SIMAT') NOT NULL DEFAULT 'Simulasi',
  PRIMARY KEY (`id_matkul`),
  UNIQUE KEY `kode_matkul` (`kode_matkul`),
  KEY `id_dosen` (`id_dosen`),
  CONSTRAINT `1` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `matakuliah`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `matakuliah` WRITE;
/*!40000 ALTER TABLE `matakuliah` DISABLE KEYS */;
INSERT INTO `matakuliah` VALUES
(1,'MK01','Metodologi Penelitian',1,'Senin','08:00 - 09:40','R. 201','Simulasi'),
(2,'MK02','Jaringan Komputer',2,'Selasa','10:00 - 11:40','R. 202','Simulasi'),
(3,'MK03','Data Mining',3,'Rabu','08:00 - 09:40','Lab TI','Simulasi'),
(4,'MK04','Sistem Pendukung Keputusan',4,'Kamis','10:00 - 11:40','R. 203','Simulasi'),
(5,'MK05','Optimasi',1,'Jumat','08:00 - 09:40','Lab TI','Simulasi'),
(6,'MKK020127','Sistem Cerdas',2,'Senin','07:30 - 09:10','RUANG-2 TI','SIMAT'),
(7,'MKB020117','Aplikasi Sistem Informasi Geografis',3,'Senin','12:30 - 14:10','LAB GIS','SIMAT'),
(8,'MKB020122','Mobile Programing Lanjut',4,'Selasa','07:30 - 09:10','LAB. IoT','SIMAT'),
(9,'MPB020102','Seminar Tugas Akhir',1,'Rabu','10:50 - 12:30','RUANG-1 TI','SIMAT'),
(10,'MKK-020124','Pengamanan Sistem Cyber',2,'Sabtu','07:30 - 09:10','LAB. IoT','SIMAT');
/*!40000 ALTER TABLE `matakuliah` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `nilai_akhir`
--

DROP TABLE IF EXISTS `nilai_akhir`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai_akhir` (
  `id_nilai` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` int(11) NOT NULL,
  `id_matkul` int(11) NOT NULL,
  `id_dosen` int(11) DEFAULT NULL,
  `tahun_akademik` varchar(30) NOT NULL DEFAULT '2026/2027 Ganjil',
  `skor_presensi` decimal(5,2) NOT NULL DEFAULT 0.00,
  `skor_tugas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_uts` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_uas` decimal(5,2) NOT NULL DEFAULT 0.00,
  `nilai_akhir` decimal(5,2) NOT NULL DEFAULT 0.00,
  `grade` varchar(5) NOT NULL DEFAULT 'E',
  `updated_by` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_nilai`),
  UNIQUE KEY `unik_mhs_mk_ta` (`id_mahasiswa`,`id_matkul`,`tahun_akademik`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nilai_akhir`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `nilai_akhir` WRITE;
/*!40000 ALTER TABLE `nilai_akhir` DISABLE KEYS */;
/*!40000 ALTER TABLE `nilai_akhir` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `nilai_komponen`
--

DROP TABLE IF EXISTS `nilai_komponen`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `nilai_komponen` (
  `id_nilai` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` int(11) NOT NULL,
  `id_matkul` int(11) NOT NULL,
  `komponen` enum('UTS','UAS') NOT NULL,
  `nilai` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_nilai`),
  UNIQUE KEY `uq_nilai` (`id_mahasiswa`,`id_matkul`,`komponen`),
  KEY `id_matkul` (`id_matkul`),
  CONSTRAINT `1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `2` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `nilai_komponen`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `nilai_komponen` WRITE;
/*!40000 ALTER TABLE `nilai_komponen` DISABLE KEYS */;
/*!40000 ALTER TABLE `nilai_komponen` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pemetaan_cpmk`
--

DROP TABLE IF EXISTS `pemetaan_cpmk`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pemetaan_cpmk` (
  `id_pemetaan` int(11) NOT NULL AUTO_INCREMENT,
  `id_cpmk` int(11) NOT NULL,
  `komponen` enum('Absensi','Tugas','UTS','UAS') NOT NULL,
  `bobot` decimal(5,2) NOT NULL,
  PRIMARY KEY (`id_pemetaan`),
  UNIQUE KEY `uq_pemetaan` (`id_cpmk`,`komponen`),
  CONSTRAINT `1` FOREIGN KEY (`id_cpmk`) REFERENCES `cpmk` (`id_cpmk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pemetaan_cpmk`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pemetaan_cpmk` WRITE;
/*!40000 ALTER TABLE `pemetaan_cpmk` DISABLE KEYS */;
/*!40000 ALTER TABLE `pemetaan_cpmk` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `pengaturan_baak`
--

DROP TABLE IF EXISTS `pengaturan_baak`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `pengaturan_baak` (
  `id_pengaturan` int(11) NOT NULL AUTO_INCREMENT,
  `tahun_akademik` varchar(30) NOT NULL DEFAULT '2026/2027 Ganjil',
  `status_input_nilai` enum('Dibuka','Dikunci') NOT NULL DEFAULT 'Dibuka',
  `tgl_mulai_nilai` date DEFAULT NULL,
  `tgl_selesai_nilai` date DEFAULT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id_pengaturan`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `pengaturan_baak`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `pengaturan_baak` WRITE;
/*!40000 ALTER TABLE `pengaturan_baak` DISABLE KEYS */;
INSERT INTO `pengaturan_baak` VALUES
(1,'2026/2027 Ganjil','Dikunci','2026-11-20','2027-01-25','Periode Input Nilai Akhir Semester Ganjil 2026/2027 sesuai Pedoman SIMAT BAAK UIM');
/*!40000 ALTER TABLE `pengaturan_baak` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `presensi`
--

DROP TABLE IF EXISTS `presensi`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `presensi` (
  `id_presensi` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` int(11) NOT NULL,
  `id_matkul` int(11) NOT NULL,
  `tanggal` date NOT NULL,
  `status` enum('Hadir','Izin','Sakit','Alpa') DEFAULT 'Hadir',
  PRIMARY KEY (`id_presensi`),
  KEY `id_mahasiswa` (`id_mahasiswa`),
  KEY `id_matkul` (`id_matkul`),
  CONSTRAINT `1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `2` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB AUTO_INCREMENT=602 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `presensi`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `presensi` WRITE;
/*!40000 ALTER TABLE `presensi` DISABLE KEYS */;
INSERT INTO `presensi` VALUES
(1,1,1,'2026-08-01','Hadir'),
(2,1,1,'2026-08-02','Hadir'),
(3,1,1,'2026-08-03','Hadir'),
(4,1,1,'2026-08-04','Hadir'),
(5,1,1,'2026-08-05','Hadir'),
(6,1,1,'2026-08-06','Hadir'),
(7,1,1,'2026-08-07','Hadir'),
(8,1,1,'2026-08-08','Hadir'),
(9,1,1,'2026-08-09','Hadir'),
(10,1,1,'2026-08-10','Alpa'),
(11,1,2,'2026-08-01','Hadir'),
(12,1,2,'2026-08-02','Hadir'),
(13,1,2,'2026-08-03','Hadir'),
(14,1,2,'2026-08-04','Hadir'),
(15,1,2,'2026-08-05','Hadir'),
(16,1,2,'2026-08-06','Hadir'),
(17,1,2,'2026-08-07','Hadir'),
(18,1,2,'2026-08-08','Hadir'),
(19,1,2,'2026-08-09','Alpa'),
(20,1,2,'2026-08-10','Alpa'),
(21,1,3,'2026-08-01','Hadir'),
(22,1,3,'2026-08-02','Hadir'),
(23,1,3,'2026-08-03','Hadir'),
(24,1,3,'2026-08-04','Hadir'),
(25,1,3,'2026-08-05','Hadir'),
(26,1,3,'2026-08-06','Hadir'),
(27,1,3,'2026-08-07','Hadir'),
(28,1,3,'2026-08-08','Hadir'),
(29,1,3,'2026-08-09','Hadir'),
(30,1,3,'2026-08-10','Izin'),
(31,1,4,'2026-08-01','Hadir'),
(32,1,4,'2026-08-02','Hadir'),
(33,1,4,'2026-08-03','Hadir'),
(34,1,4,'2026-08-04','Hadir'),
(35,1,4,'2026-08-05','Hadir'),
(36,1,4,'2026-08-06','Hadir'),
(37,1,4,'2026-08-07','Hadir'),
(38,1,4,'2026-08-08','Hadir'),
(39,1,4,'2026-08-09','Izin'),
(40,1,4,'2026-08-10','Alpa'),
(41,1,5,'2026-08-01','Hadir'),
(42,1,5,'2026-08-02','Hadir'),
(43,1,5,'2026-08-03','Hadir'),
(44,1,5,'2026-08-04','Hadir'),
(45,1,5,'2026-08-05','Hadir'),
(46,1,5,'2026-08-06','Hadir'),
(47,1,5,'2026-08-07','Hadir'),
(48,1,5,'2026-08-08','Hadir'),
(49,1,5,'2026-08-09','Hadir'),
(50,1,5,'2026-08-10','Sakit'),
(51,2,1,'2026-08-01','Hadir'),
(52,2,1,'2026-08-02','Izin'),
(53,2,1,'2026-08-03','Hadir'),
(54,2,1,'2026-08-04','Izin'),
(55,2,1,'2026-08-05','Hadir'),
(56,2,1,'2026-08-06','Alpa'),
(57,2,1,'2026-08-07','Hadir'),
(58,2,1,'2026-08-08','Hadir'),
(59,2,1,'2026-08-09','Izin'),
(60,2,1,'2026-08-10','Hadir'),
(61,2,2,'2026-08-01','Sakit'),
(62,2,2,'2026-08-02','Hadir'),
(63,2,2,'2026-08-03','Izin'),
(64,2,2,'2026-08-04','Hadir'),
(65,2,2,'2026-08-05','Hadir'),
(66,2,2,'2026-08-06','Hadir'),
(67,2,2,'2026-08-07','Hadir'),
(68,2,2,'2026-08-08','Hadir'),
(69,2,2,'2026-08-09','Hadir'),
(70,2,2,'2026-08-10','Izin'),
(71,2,3,'2026-08-01','Hadir'),
(72,2,3,'2026-08-02','Hadir'),
(73,2,3,'2026-08-03','Hadir'),
(74,2,3,'2026-08-04','Hadir'),
(75,2,3,'2026-08-05','Hadir'),
(76,2,3,'2026-08-06','Alpa'),
(77,2,3,'2026-08-07','Hadir'),
(78,2,3,'2026-08-08','Alpa'),
(79,2,3,'2026-08-09','Izin'),
(80,2,3,'2026-08-10','Sakit'),
(81,2,4,'2026-08-01','Hadir'),
(82,2,4,'2026-08-02','Hadir'),
(83,2,4,'2026-08-03','Hadir'),
(84,2,4,'2026-08-04','Sakit'),
(85,2,4,'2026-08-05','Hadir'),
(86,2,4,'2026-08-06','Hadir'),
(87,2,4,'2026-08-07','Hadir'),
(88,2,4,'2026-08-08','Hadir'),
(89,2,4,'2026-08-09','Hadir'),
(90,2,4,'2026-08-10','Hadir'),
(91,2,5,'2026-08-01','Hadir'),
(92,2,5,'2026-08-02','Hadir'),
(93,2,5,'2026-08-03','Hadir'),
(94,2,5,'2026-08-04','Hadir'),
(95,2,5,'2026-08-05','Hadir'),
(96,2,5,'2026-08-06','Hadir'),
(97,2,5,'2026-08-07','Hadir'),
(98,2,5,'2026-08-08','Hadir'),
(99,2,5,'2026-08-09','Hadir'),
(100,2,5,'2026-08-10','Alpa'),
(101,3,1,'2026-08-01','Hadir'),
(102,3,1,'2026-08-02','Sakit'),
(103,3,1,'2026-08-03','Hadir'),
(104,3,1,'2026-08-04','Hadir'),
(105,3,1,'2026-08-05','Hadir'),
(106,3,1,'2026-08-06','Hadir'),
(107,3,1,'2026-08-07','Hadir'),
(108,3,1,'2026-08-08','Hadir'),
(109,3,1,'2026-08-09','Hadir'),
(110,3,1,'2026-08-10','Hadir'),
(111,3,2,'2026-08-01','Hadir'),
(112,3,2,'2026-08-02','Hadir'),
(113,3,2,'2026-08-03','Izin'),
(114,3,2,'2026-08-04','Hadir'),
(115,3,2,'2026-08-05','Hadir'),
(116,3,2,'2026-08-06','Hadir'),
(117,3,2,'2026-08-07','Hadir'),
(118,3,2,'2026-08-08','Hadir'),
(119,3,2,'2026-08-09','Izin'),
(120,3,2,'2026-08-10','Hadir'),
(121,3,3,'2026-08-01','Hadir'),
(122,3,3,'2026-08-02','Hadir'),
(123,3,3,'2026-08-03','Hadir'),
(124,3,3,'2026-08-04','Hadir'),
(125,3,3,'2026-08-05','Hadir'),
(126,3,3,'2026-08-06','Hadir'),
(127,3,3,'2026-08-07','Hadir'),
(128,3,3,'2026-08-08','Hadir'),
(129,3,3,'2026-08-09','Hadir'),
(130,3,3,'2026-08-10','Hadir'),
(131,3,4,'2026-08-01','Hadir'),
(132,3,4,'2026-08-02','Izin'),
(133,3,4,'2026-08-03','Izin'),
(134,3,4,'2026-08-04','Hadir'),
(135,3,4,'2026-08-05','Hadir'),
(136,3,4,'2026-08-06','Hadir'),
(137,3,4,'2026-08-07','Hadir'),
(138,3,4,'2026-08-08','Hadir'),
(139,3,4,'2026-08-09','Alpa'),
(140,3,4,'2026-08-10','Hadir'),
(141,3,5,'2026-08-01','Hadir'),
(142,3,5,'2026-08-02','Hadir'),
(143,3,5,'2026-08-03','Sakit'),
(144,3,5,'2026-08-04','Hadir'),
(145,3,5,'2026-08-05','Hadir'),
(146,3,5,'2026-08-06','Hadir'),
(147,3,5,'2026-08-07','Hadir'),
(148,3,5,'2026-08-08','Hadir'),
(149,3,5,'2026-08-09','Hadir'),
(150,3,5,'2026-08-10','Hadir'),
(151,4,1,'2026-08-01','Hadir'),
(152,4,1,'2026-08-02','Hadir'),
(153,4,1,'2026-08-03','Hadir'),
(154,4,1,'2026-08-04','Hadir'),
(155,4,1,'2026-08-05','Hadir'),
(156,4,1,'2026-08-06','Hadir'),
(157,4,1,'2026-08-07','Izin'),
(158,4,1,'2026-08-08','Hadir'),
(159,4,1,'2026-08-09','Hadir'),
(160,4,1,'2026-08-10','Hadir'),
(161,4,2,'2026-08-01','Hadir'),
(162,4,2,'2026-08-02','Sakit'),
(163,4,2,'2026-08-03','Alpa'),
(164,4,2,'2026-08-04','Hadir'),
(165,4,2,'2026-08-05','Hadir'),
(166,4,2,'2026-08-06','Hadir'),
(167,4,2,'2026-08-07','Hadir'),
(168,4,2,'2026-08-08','Alpa'),
(169,4,2,'2026-08-09','Hadir'),
(170,4,2,'2026-08-10','Hadir'),
(171,4,3,'2026-08-01','Hadir'),
(172,4,3,'2026-08-02','Hadir'),
(173,4,3,'2026-08-03','Hadir'),
(174,4,3,'2026-08-04','Hadir'),
(175,4,3,'2026-08-05','Hadir'),
(176,4,3,'2026-08-06','Hadir'),
(177,4,3,'2026-08-07','Hadir'),
(178,4,3,'2026-08-08','Sakit'),
(179,4,3,'2026-08-09','Hadir'),
(180,4,3,'2026-08-10','Hadir'),
(181,4,4,'2026-08-01','Hadir'),
(182,4,4,'2026-08-02','Izin'),
(183,4,4,'2026-08-03','Hadir'),
(184,4,4,'2026-08-04','Hadir'),
(185,4,4,'2026-08-05','Hadir'),
(186,4,4,'2026-08-06','Hadir'),
(187,4,4,'2026-08-07','Hadir'),
(188,4,4,'2026-08-08','Hadir'),
(189,4,4,'2026-08-09','Hadir'),
(190,4,4,'2026-08-10','Hadir'),
(191,4,5,'2026-08-01','Hadir'),
(192,4,5,'2026-08-02','Hadir'),
(193,4,5,'2026-08-03','Izin'),
(194,4,5,'2026-08-04','Hadir'),
(195,4,5,'2026-08-05','Hadir'),
(196,4,5,'2026-08-06','Hadir'),
(197,4,5,'2026-08-07','Hadir'),
(198,4,5,'2026-08-08','Hadir'),
(199,4,5,'2026-08-09','Hadir'),
(200,4,5,'2026-08-10','Hadir'),
(201,5,1,'2026-08-01','Hadir'),
(202,5,1,'2026-08-02','Hadir'),
(203,5,1,'2026-08-03','Hadir'),
(204,5,1,'2026-08-04','Hadir'),
(205,5,1,'2026-08-05','Hadir'),
(206,5,1,'2026-08-06','Hadir'),
(207,5,1,'2026-08-07','Hadir'),
(208,5,1,'2026-08-08','Hadir'),
(209,5,1,'2026-08-09','Hadir'),
(210,5,1,'2026-08-10','Hadir'),
(211,5,2,'2026-08-01','Hadir'),
(212,5,2,'2026-08-02','Hadir'),
(213,5,2,'2026-08-03','Hadir'),
(214,5,2,'2026-08-04','Hadir'),
(215,5,2,'2026-08-05','Izin'),
(216,5,2,'2026-08-06','Hadir'),
(217,5,2,'2026-08-07','Hadir'),
(218,5,2,'2026-08-08','Hadir'),
(219,5,2,'2026-08-09','Hadir'),
(220,5,2,'2026-08-10','Hadir'),
(221,5,3,'2026-08-01','Hadir'),
(222,5,3,'2026-08-02','Izin'),
(223,5,3,'2026-08-03','Hadir'),
(224,5,3,'2026-08-04','Hadir'),
(225,5,3,'2026-08-05','Hadir'),
(226,5,3,'2026-08-06','Hadir'),
(227,5,3,'2026-08-07','Hadir'),
(228,5,3,'2026-08-08','Hadir'),
(229,5,3,'2026-08-09','Hadir'),
(230,5,3,'2026-08-10','Hadir'),
(231,5,4,'2026-08-01','Hadir'),
(232,5,4,'2026-08-02','Hadir'),
(233,5,4,'2026-08-03','Hadir'),
(234,5,4,'2026-08-04','Hadir'),
(235,5,4,'2026-08-05','Hadir'),
(236,5,4,'2026-08-06','Hadir'),
(237,5,4,'2026-08-07','Hadir'),
(238,5,4,'2026-08-08','Hadir'),
(239,5,4,'2026-08-09','Hadir'),
(240,5,4,'2026-08-10','Hadir'),
(241,5,5,'2026-08-01','Hadir'),
(242,5,5,'2026-08-02','Hadir'),
(243,5,5,'2026-08-03','Hadir'),
(244,5,5,'2026-08-04','Hadir'),
(245,5,5,'2026-08-05','Sakit'),
(246,5,5,'2026-08-06','Hadir'),
(247,5,5,'2026-08-07','Hadir'),
(248,5,5,'2026-08-08','Hadir'),
(249,5,5,'2026-08-09','Hadir'),
(250,5,5,'2026-08-10','Hadir'),
(251,6,1,'2026-08-01','Hadir'),
(252,6,1,'2026-08-02','Izin'),
(253,6,1,'2026-08-03','Hadir'),
(254,6,1,'2026-08-04','Izin'),
(255,6,1,'2026-08-05','Hadir'),
(256,6,1,'2026-08-06','Hadir'),
(257,6,1,'2026-08-07','Hadir'),
(258,6,1,'2026-08-08','Izin'),
(259,6,1,'2026-08-09','Hadir'),
(260,6,1,'2026-08-10','Hadir'),
(261,6,2,'2026-08-01','Hadir'),
(262,6,2,'2026-08-02','Hadir'),
(263,6,2,'2026-08-03','Hadir'),
(264,6,2,'2026-08-04','Hadir'),
(265,6,2,'2026-08-05','Hadir'),
(266,6,2,'2026-08-06','Hadir'),
(267,6,2,'2026-08-07','Hadir'),
(268,6,2,'2026-08-08','Izin'),
(269,6,2,'2026-08-09','Hadir'),
(270,6,2,'2026-08-10','Hadir'),
(271,6,3,'2026-08-01','Hadir'),
(272,6,3,'2026-08-02','Hadir'),
(273,6,3,'2026-08-03','Hadir'),
(274,6,3,'2026-08-04','Hadir'),
(275,6,3,'2026-08-05','Hadir'),
(276,6,3,'2026-08-06','Hadir'),
(277,6,3,'2026-08-07','Hadir'),
(278,6,3,'2026-08-08','Hadir'),
(279,6,3,'2026-08-09','Hadir'),
(280,6,3,'2026-08-10','Izin'),
(281,6,4,'2026-08-01','Hadir'),
(282,6,4,'2026-08-02','Hadir'),
(283,6,4,'2026-08-03','Hadir'),
(284,6,4,'2026-08-04','Izin'),
(285,6,4,'2026-08-05','Hadir'),
(286,6,4,'2026-08-06','Hadir'),
(287,6,4,'2026-08-07','Hadir'),
(288,6,4,'2026-08-08','Hadir'),
(289,6,4,'2026-08-09','Hadir'),
(290,6,4,'2026-08-10','Hadir'),
(291,6,5,'2026-08-01','Hadir'),
(292,6,5,'2026-08-02','Izin'),
(293,6,5,'2026-08-03','Hadir'),
(294,6,5,'2026-08-04','Hadir'),
(295,6,5,'2026-08-05','Hadir'),
(296,6,5,'2026-08-06','Sakit'),
(297,6,5,'2026-08-07','Hadir'),
(298,6,5,'2026-08-08','Hadir'),
(299,6,5,'2026-08-09','Izin'),
(300,6,5,'2026-08-10','Alpa'),
(301,7,1,'2026-08-01','Hadir'),
(302,7,1,'2026-08-02','Hadir'),
(303,7,1,'2026-08-03','Alpa'),
(304,7,1,'2026-08-04','Hadir'),
(305,7,1,'2026-08-05','Hadir'),
(306,7,1,'2026-08-06','Hadir'),
(307,7,1,'2026-08-07','Hadir'),
(308,7,1,'2026-08-08','Hadir'),
(309,7,1,'2026-08-09','Hadir'),
(310,7,1,'2026-08-10','Izin'),
(311,7,2,'2026-08-01','Hadir'),
(312,7,2,'2026-08-02','Izin'),
(313,7,2,'2026-08-03','Hadir'),
(314,7,2,'2026-08-04','Hadir'),
(315,7,2,'2026-08-05','Hadir'),
(316,7,2,'2026-08-06','Hadir'),
(317,7,2,'2026-08-07','Hadir'),
(318,7,2,'2026-08-08','Hadir'),
(319,7,2,'2026-08-09','Hadir'),
(320,7,2,'2026-08-10','Hadir'),
(321,7,3,'2026-08-01','Hadir'),
(322,7,3,'2026-08-02','Hadir'),
(323,7,3,'2026-08-03','Hadir'),
(324,7,3,'2026-08-04','Hadir'),
(325,7,3,'2026-08-05','Hadir'),
(326,7,3,'2026-08-06','Hadir'),
(327,7,3,'2026-08-07','Hadir'),
(328,7,3,'2026-08-08','Hadir'),
(329,7,3,'2026-08-09','Hadir'),
(330,7,3,'2026-08-10','Hadir'),
(331,7,4,'2026-08-01','Hadir'),
(332,7,4,'2026-08-02','Hadir'),
(333,7,4,'2026-08-03','Hadir'),
(334,7,4,'2026-08-04','Hadir'),
(335,7,4,'2026-08-05','Hadir'),
(336,7,4,'2026-08-06','Hadir'),
(337,7,4,'2026-08-07','Hadir'),
(338,7,4,'2026-08-08','Izin'),
(339,7,4,'2026-08-09','Hadir'),
(340,7,4,'2026-08-10','Hadir'),
(341,7,5,'2026-08-01','Hadir'),
(342,7,5,'2026-08-02','Hadir'),
(343,7,5,'2026-08-03','Sakit'),
(344,7,5,'2026-08-04','Hadir'),
(345,7,5,'2026-08-05','Hadir'),
(346,7,5,'2026-08-06','Hadir'),
(347,7,5,'2026-08-07','Hadir'),
(348,7,5,'2026-08-08','Hadir'),
(349,7,5,'2026-08-09','Hadir'),
(350,7,5,'2026-08-10','Hadir'),
(351,8,1,'2026-08-01','Hadir'),
(352,8,1,'2026-08-02','Hadir'),
(353,8,1,'2026-08-03','Hadir'),
(354,8,1,'2026-08-04','Hadir'),
(355,8,1,'2026-08-05','Hadir'),
(356,8,1,'2026-08-06','Hadir'),
(357,8,1,'2026-08-07','Hadir'),
(358,8,1,'2026-08-08','Hadir'),
(359,8,1,'2026-08-09','Hadir'),
(360,8,1,'2026-08-10','Izin'),
(361,8,2,'2026-08-01','Hadir'),
(362,8,2,'2026-08-02','Hadir'),
(363,8,2,'2026-08-03','Izin'),
(364,8,2,'2026-08-04','Hadir'),
(365,8,2,'2026-08-05','Hadir'),
(366,8,2,'2026-08-06','Izin'),
(367,8,2,'2026-08-07','Hadir'),
(368,8,2,'2026-08-08','Hadir'),
(369,8,2,'2026-08-09','Hadir'),
(370,8,2,'2026-08-10','Izin'),
(371,8,3,'2026-08-01','Hadir'),
(372,8,3,'2026-08-02','Hadir'),
(373,8,3,'2026-08-03','Hadir'),
(374,8,3,'2026-08-04','Hadir'),
(375,8,3,'2026-08-05','Hadir'),
(376,8,3,'2026-08-06','Hadir'),
(377,8,3,'2026-08-07','Sakit'),
(378,8,3,'2026-08-08','Alpa'),
(379,8,3,'2026-08-09','Hadir'),
(380,8,3,'2026-08-10','Hadir'),
(381,8,4,'2026-08-01','Hadir'),
(382,8,4,'2026-08-02','Hadir'),
(383,8,4,'2026-08-03','Hadir'),
(384,8,4,'2026-08-04','Hadir'),
(385,8,4,'2026-08-05','Izin'),
(386,8,4,'2026-08-06','Izin'),
(387,8,4,'2026-08-07','Hadir'),
(388,8,4,'2026-08-08','Sakit'),
(389,8,4,'2026-08-09','Hadir'),
(390,8,4,'2026-08-10','Hadir'),
(391,8,5,'2026-08-01','Hadir'),
(392,8,5,'2026-08-02','Hadir'),
(393,8,5,'2026-08-03','Izin'),
(394,8,5,'2026-08-04','Hadir'),
(395,8,5,'2026-08-05','Hadir'),
(396,8,5,'2026-08-06','Alpa'),
(397,8,5,'2026-08-07','Sakit'),
(398,8,5,'2026-08-08','Hadir'),
(399,8,5,'2026-08-09','Hadir'),
(400,8,5,'2026-08-10','Izin'),
(401,9,1,'2026-08-01','Hadir'),
(402,9,1,'2026-08-02','Hadir'),
(403,9,1,'2026-08-03','Hadir'),
(404,9,1,'2026-08-04','Hadir'),
(405,9,1,'2026-08-05','Hadir'),
(406,9,1,'2026-08-06','Sakit'),
(407,9,1,'2026-08-07','Hadir'),
(408,9,1,'2026-08-08','Hadir'),
(409,9,1,'2026-08-09','Hadir'),
(410,9,1,'2026-08-10','Hadir'),
(411,9,2,'2026-08-01','Hadir'),
(412,9,2,'2026-08-02','Hadir'),
(413,9,2,'2026-08-03','Hadir'),
(414,9,2,'2026-08-04','Izin'),
(415,9,2,'2026-08-05','Hadir'),
(416,9,2,'2026-08-06','Hadir'),
(417,9,2,'2026-08-07','Hadir'),
(418,9,2,'2026-08-08','Hadir'),
(419,9,2,'2026-08-09','Hadir'),
(420,9,2,'2026-08-10','Sakit'),
(421,9,3,'2026-08-01','Hadir'),
(422,9,3,'2026-08-02','Hadir'),
(423,9,3,'2026-08-03','Hadir'),
(424,9,3,'2026-08-04','Hadir'),
(425,9,3,'2026-08-05','Hadir'),
(426,9,3,'2026-08-06','Hadir'),
(427,9,3,'2026-08-07','Hadir'),
(428,9,3,'2026-08-08','Hadir'),
(429,9,3,'2026-08-09','Hadir'),
(430,9,3,'2026-08-10','Izin'),
(431,9,4,'2026-08-01','Hadir'),
(432,9,4,'2026-08-02','Hadir'),
(433,9,4,'2026-08-03','Hadir'),
(434,9,4,'2026-08-04','Hadir'),
(435,9,4,'2026-08-05','Hadir'),
(436,9,4,'2026-08-06','Hadir'),
(437,9,4,'2026-08-07','Hadir'),
(438,9,4,'2026-08-08','Hadir'),
(439,9,4,'2026-08-09','Hadir'),
(440,9,4,'2026-08-10','Hadir'),
(441,9,5,'2026-08-01','Hadir'),
(442,9,5,'2026-08-02','Hadir'),
(443,9,5,'2026-08-03','Hadir'),
(444,9,5,'2026-08-04','Hadir'),
(445,9,5,'2026-08-05','Sakit'),
(446,9,5,'2026-08-06','Hadir'),
(447,9,5,'2026-08-07','Izin'),
(448,9,5,'2026-08-08','Hadir'),
(449,9,5,'2026-08-09','Sakit'),
(450,9,5,'2026-08-10','Hadir'),
(451,10,1,'2026-08-01','Hadir'),
(452,10,1,'2026-08-02','Sakit'),
(453,10,1,'2026-08-03','Hadir'),
(454,10,1,'2026-08-04','Hadir'),
(455,10,1,'2026-08-05','Alpa'),
(456,10,1,'2026-08-06','Izin'),
(457,10,1,'2026-08-07','Hadir'),
(458,10,1,'2026-08-08','Hadir'),
(459,10,1,'2026-08-09','Sakit'),
(460,10,1,'2026-08-10','Hadir'),
(461,10,2,'2026-08-01','Hadir'),
(462,10,2,'2026-08-02','Hadir'),
(463,10,2,'2026-08-03','Hadir'),
(464,10,2,'2026-08-04','Hadir'),
(465,10,2,'2026-08-05','Hadir'),
(466,10,2,'2026-08-06','Hadir'),
(467,10,2,'2026-08-07','Hadir'),
(468,10,2,'2026-08-08','Hadir'),
(469,10,2,'2026-08-09','Alpa'),
(470,10,2,'2026-08-10','Hadir'),
(471,10,3,'2026-08-01','Hadir'),
(472,10,3,'2026-08-02','Hadir'),
(473,10,3,'2026-08-03','Hadir'),
(474,10,3,'2026-08-04','Hadir'),
(475,10,3,'2026-08-05','Hadir'),
(476,10,3,'2026-08-06','Hadir'),
(477,10,3,'2026-08-07','Hadir'),
(478,10,3,'2026-08-08','Izin'),
(479,10,3,'2026-08-09','Izin'),
(480,10,3,'2026-08-10','Hadir'),
(481,10,4,'2026-08-01','Hadir'),
(482,10,4,'2026-08-02','Hadir'),
(483,10,4,'2026-08-03','Hadir'),
(484,10,4,'2026-08-04','Hadir'),
(485,10,4,'2026-08-05','Hadir'),
(486,10,4,'2026-08-06','Hadir'),
(487,10,4,'2026-08-07','Hadir'),
(488,10,4,'2026-08-08','Hadir'),
(489,10,4,'2026-08-09','Hadir'),
(490,10,4,'2026-08-10','Hadir'),
(491,10,5,'2026-08-01','Hadir'),
(492,10,5,'2026-08-02','Izin'),
(493,10,5,'2026-08-03','Sakit'),
(494,10,5,'2026-08-04','Hadir'),
(495,10,5,'2026-08-05','Hadir'),
(496,10,5,'2026-08-06','Hadir'),
(497,10,5,'2026-08-07','Hadir'),
(498,10,5,'2026-08-08','Alpa'),
(499,10,5,'2026-08-09','Hadir'),
(500,10,5,'2026-08-10','Hadir'),
(501,1,6,'2026-09-14','Hadir'),
(502,1,6,'2026-09-21','Sakit'),
(503,1,6,'2026-09-28','Hadir'),
(504,1,6,'2026-10-05','Sakit'),
(505,1,6,'2026-10-12','Hadir'),
(506,1,6,'2026-10-19','Sakit'),
(507,1,6,'2026-10-23','Hadir'),
(508,1,6,'2026-10-28','Hadir'),
(509,1,6,'2026-11-02','Hadir'),
(510,1,6,'2026-11-09','Hadir'),
(511,1,6,'2026-11-23','Hadir'),
(512,1,7,'2026-09-07','Hadir'),
(513,1,7,'2026-09-14','Hadir'),
(514,1,7,'2026-09-21','Hadir'),
(515,1,7,'2026-09-28','Hadir'),
(516,1,7,'2026-10-05','Hadir'),
(517,1,7,'2026-10-12','Alpa'),
(518,1,7,'2026-10-19','Alpa'),
(519,1,7,'2026-10-26','Hadir'),
(520,1,7,'2026-11-09','Hadir'),
(521,1,7,'2026-11-16','Alpa'),
(522,1,7,'2026-11-23','Alpa'),
(527,1,9,'2026-09-09','Hadir'),
(528,1,9,'2026-09-16','Hadir'),
(529,1,9,'2026-09-23','Hadir'),
(530,1,9,'2026-09-30','Hadir'),
(531,1,9,'2026-10-07','Hadir'),
(532,1,9,'2026-10-14','Hadir'),
(533,1,9,'2026-10-21','Hadir'),
(534,1,9,'2026-10-28','Hadir'),
(535,1,10,'2026-09-12','Hadir'),
(536,1,10,'2026-09-19','Hadir'),
(537,1,10,'2026-09-26','Hadir'),
(538,1,10,'2026-10-03','Hadir'),
(539,1,10,'2026-10-10','Hadir'),
(540,1,10,'2026-10-17','Hadir'),
(541,1,10,'2026-10-24','Hadir'),
(542,1,8,'2026-10-05','Hadir'),
(543,2,8,'2026-10-05','Hadir'),
(544,3,8,'2026-10-05','Hadir'),
(545,4,8,'2026-10-05','Hadir'),
(546,5,8,'2026-10-05','Hadir'),
(547,6,8,'2026-10-05','Hadir'),
(548,7,8,'2026-10-05','Hadir'),
(549,8,8,'2026-10-05','Hadir'),
(550,9,8,'2026-10-05','Hadir'),
(551,10,8,'2026-10-05','Hadir'),
(552,1,8,'2026-10-12','Hadir'),
(553,2,8,'2026-10-12','Hadir'),
(554,3,8,'2026-10-12','Hadir'),
(555,4,8,'2026-10-12','Hadir'),
(556,5,8,'2026-10-12','Hadir'),
(557,6,8,'2026-10-12','Hadir'),
(558,7,8,'2026-10-12','Hadir'),
(559,8,8,'2026-10-12','Hadir'),
(560,9,8,'2026-10-12','Hadir'),
(561,10,8,'2026-10-12','Hadir'),
(562,1,8,'2026-10-19','Hadir'),
(563,2,8,'2026-10-19','Alpa'),
(564,3,8,'2026-10-19','Hadir'),
(565,4,8,'2026-10-19','Hadir'),
(566,5,8,'2026-10-19','Hadir'),
(567,6,8,'2026-10-19','Hadir'),
(568,7,8,'2026-10-19','Hadir'),
(569,8,8,'2026-10-19','Hadir'),
(570,9,8,'2026-10-19','Hadir'),
(571,10,8,'2026-10-19','Hadir'),
(572,1,8,'2026-10-26','Hadir'),
(573,2,8,'2026-10-26','Hadir'),
(574,3,8,'2026-10-26','Hadir'),
(575,4,8,'2026-10-26','Hadir'),
(576,5,8,'2026-10-26','Hadir'),
(577,6,8,'2026-10-26','Hadir'),
(578,7,8,'2026-10-26','Hadir'),
(579,8,8,'2026-10-26','Izin'),
(580,9,8,'2026-10-26','Hadir'),
(581,10,8,'2026-10-26','Hadir'),
(582,1,8,'2026-11-02','Hadir'),
(583,2,8,'2026-11-02','Hadir'),
(584,3,8,'2026-11-02','Hadir'),
(585,4,8,'2026-11-02','Sakit'),
(586,5,8,'2026-11-02','Hadir'),
(587,6,8,'2026-11-02','Hadir'),
(588,7,8,'2026-11-02','Hadir'),
(589,8,8,'2026-11-02','Hadir'),
(590,9,8,'2026-11-02','Hadir'),
(591,10,8,'2026-11-02','Hadir'),
(592,1,8,'2026-11-09','Hadir'),
(593,2,8,'2026-11-09','Hadir'),
(594,3,8,'2026-11-09','Hadir'),
(595,4,8,'2026-11-09','Hadir'),
(596,5,8,'2026-11-09','Hadir'),
(597,6,8,'2026-11-09','Hadir'),
(598,7,8,'2026-11-09','Hadir'),
(599,8,8,'2026-11-09','Hadir'),
(600,9,8,'2026-11-09','Hadir'),
(601,10,8,'2026-11-09','Hadir');
/*!40000 ALTER TABLE `presensi` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `rtm`
--

DROP TABLE IF EXISTS `rtm`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `rtm` (
  `id_rtm` int(11) NOT NULL AUTO_INCREMENT,
  `id_matkul` int(11) NOT NULL,
  `pertemuan_ke` int(11) NOT NULL,
  `jenis` enum('Tatap Muka','UTS','UAS') NOT NULL DEFAULT 'Tatap Muka',
  `tgl_rencana` date DEFAULT NULL,
  `tgl_realisasi` date DEFAULT NULL,
  PRIMARY KEY (`id_rtm`),
  UNIQUE KEY `uq_rtm` (`id_matkul`,`pertemuan_ke`),
  CONSTRAINT `1` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB AUTO_INCREMENT=95 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rtm`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `rtm` WRITE;
/*!40000 ALTER TABLE `rtm` DISABLE KEYS */;
INSERT INTO `rtm` VALUES
(1,6,1,'Tatap Muka','2026-09-07','2026-09-14'),
(2,6,2,'Tatap Muka','2026-09-14','2026-09-21'),
(3,6,3,'Tatap Muka','2026-09-21','2026-09-28'),
(4,6,4,'Tatap Muka','2026-09-28','2026-10-05'),
(5,6,5,'Tatap Muka','2026-10-05','2026-10-12'),
(6,6,6,'Tatap Muka','2026-10-12','2026-10-19'),
(7,6,7,'Tatap Muka','2026-10-19','2026-10-23'),
(8,6,8,'UTS','2026-10-26','2026-10-28'),
(9,6,9,'Tatap Muka','2026-11-02','2026-11-02'),
(10,6,10,'Tatap Muka','2026-11-09','2026-11-09'),
(11,6,11,'Tatap Muka','2026-11-16','2026-11-23'),
(12,6,12,'Tatap Muka','2026-11-23',NULL),
(13,6,13,'Tatap Muka','2026-11-30',NULL),
(14,6,14,'Tatap Muka','2026-12-07',NULL),
(15,6,15,'Tatap Muka','2026-12-14',NULL),
(16,6,16,'UAS','2026-12-21',NULL),
(17,7,1,'Tatap Muka','2026-09-07','2026-09-07'),
(18,7,2,'Tatap Muka','2026-09-14','2026-09-14'),
(19,7,3,'Tatap Muka','2026-09-21','2026-09-21'),
(20,7,4,'Tatap Muka','2026-09-28','2026-09-28'),
(21,7,5,'Tatap Muka','2026-10-05','2026-10-05'),
(22,7,6,'Tatap Muka','2026-10-12','2026-10-12'),
(23,7,7,'Tatap Muka','2026-10-19','2026-10-19'),
(24,7,8,'UTS','2026-10-26','2026-10-26'),
(25,7,9,'Tatap Muka','2026-11-02',NULL),
(26,7,10,'Tatap Muka','2026-11-09','2026-11-09'),
(27,7,11,'Tatap Muka','2026-11-16','2026-11-16'),
(28,7,12,'Tatap Muka','2026-11-23','2026-11-23'),
(29,7,13,'Tatap Muka','2026-11-30',NULL),
(30,7,14,'Tatap Muka','2026-12-07',NULL),
(31,7,15,'Tatap Muka','2026-12-14',NULL),
(32,7,16,'UAS','2026-12-21',NULL),
(48,9,1,'Tatap Muka','2026-09-07','2026-09-09'),
(49,9,2,'Tatap Muka','2026-09-14','2026-09-16'),
(50,9,3,'Tatap Muka','2026-09-21','2026-09-23'),
(51,9,4,'Tatap Muka','2026-09-28','2026-09-30'),
(52,9,5,'Tatap Muka','2026-10-05','2026-10-07'),
(53,9,6,'Tatap Muka','2026-10-12','2026-10-14'),
(54,9,7,'Tatap Muka','2026-10-19','2026-10-21'),
(55,9,8,'UTS','2026-10-26','2026-10-28'),
(56,9,9,'Tatap Muka','2026-11-02',NULL),
(57,9,10,'Tatap Muka','2026-11-09',NULL),
(58,9,11,'Tatap Muka','2026-11-16',NULL),
(59,9,12,'Tatap Muka','2026-11-23',NULL),
(60,9,13,'Tatap Muka','2026-11-30',NULL),
(61,9,14,'Tatap Muka','2026-12-07',NULL),
(62,9,15,'Tatap Muka','2026-12-14',NULL),
(63,9,16,'UAS','2026-12-21',NULL),
(79,10,1,'Tatap Muka','2026-09-07','2026-09-12'),
(80,10,2,'Tatap Muka','2026-09-14','2026-09-19'),
(81,10,3,'Tatap Muka','2026-09-21','2026-09-26'),
(82,10,4,'Tatap Muka','2026-09-28','2026-10-03'),
(83,10,5,'Tatap Muka','2026-10-05','2026-10-10'),
(84,10,6,'Tatap Muka','2026-10-12','2026-10-17'),
(85,10,7,'Tatap Muka','2026-10-19','2026-10-24'),
(86,10,8,'UTS','2026-10-26',NULL),
(87,10,9,'Tatap Muka','2026-11-02',NULL),
(88,10,10,'Tatap Muka','2026-11-09',NULL),
(89,10,11,'Tatap Muka','2026-11-16',NULL),
(90,10,12,'Tatap Muka','2026-11-23',NULL),
(91,10,13,'Tatap Muka','2026-11-30',NULL),
(92,10,14,'Tatap Muka','2026-12-07',NULL),
(93,10,15,'Tatap Muka','2026-12-14',NULL),
(94,10,16,'UAS','2026-12-21',NULL);
/*!40000 ALTER TABLE `rtm` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `tugas`
--

DROP TABLE IF EXISTS `tugas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `tugas` (
  `id_tugas` int(11) NOT NULL AUTO_INCREMENT,
  `id_mahasiswa` int(11) NOT NULL,
  `id_matkul` int(11) NOT NULL,
  `nama_tugas` varchar(100) DEFAULT NULL,
  `nilai` decimal(5,2) NOT NULL,
  `status_pengumpulan` enum('Tepat Waktu','Terlambat','Tidak Lengkap') DEFAULT 'Tepat Waktu',
  PRIMARY KEY (`id_tugas`),
  KEY `id_mahasiswa` (`id_mahasiswa`),
  KEY `id_matkul` (`id_matkul`),
  CONSTRAINT `1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`),
  CONSTRAINT `2` FOREIGN KEY (`id_matkul`) REFERENCES `matakuliah` (`id_matkul`)
) ENGINE=InnoDB AUTO_INCREMENT=201 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tugas`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `tugas` WRITE;
/*!40000 ALTER TABLE `tugas` DISABLE KEYS */;
INSERT INTO `tugas` VALUES
(1,1,1,'Tugas 1',92.00,'Tepat Waktu'),
(2,1,1,'Tugas 2',86.00,'Tepat Waktu'),
(3,1,2,'Tugas 1',87.00,'Tepat Waktu'),
(4,1,2,'Tugas 2',89.00,'Tepat Waktu'),
(5,1,3,'Tugas 1',89.00,'Tepat Waktu'),
(6,1,3,'Tugas 2',91.00,'Tepat Waktu'),
(7,1,4,'Tugas 1',83.00,'Tepat Waktu'),
(8,1,4,'Tugas 2',85.00,'Tepat Waktu'),
(9,1,5,'Tugas 1',80.00,'Tepat Waktu'),
(10,1,5,'Tugas 2',84.00,'Tepat Waktu'),
(11,2,1,'Tugas 1',64.00,'Terlambat'),
(12,2,1,'Tugas 2',84.00,'Tepat Waktu'),
(13,2,2,'Tugas 1',80.00,'Tepat Waktu'),
(14,2,2,'Tugas 2',67.00,'Tepat Waktu'),
(15,2,3,'Tugas 1',88.00,'Tepat Waktu'),
(16,2,3,'Tugas 2',93.00,'Tepat Waktu'),
(17,2,4,'Tugas 1',84.00,'Tepat Waktu'),
(18,2,4,'Tugas 2',80.00,'Tepat Waktu'),
(19,2,5,'Tugas 1',66.00,'Tepat Waktu'),
(20,2,5,'Tugas 2',82.00,'Tepat Waktu'),
(21,3,1,'Tugas 1',91.00,'Tepat Waktu'),
(22,3,1,'Tugas 2',83.00,'Tepat Waktu'),
(23,3,2,'Tugas 1',70.00,'Tepat Waktu'),
(24,3,2,'Tugas 2',68.00,'Tepat Waktu'),
(25,3,3,'Tugas 1',71.00,'Tepat Waktu'),
(26,3,3,'Tugas 2',73.00,'Tepat Waktu'),
(27,3,4,'Tugas 1',89.00,'Tepat Waktu'),
(28,3,4,'Tugas 2',95.00,'Tepat Waktu'),
(29,3,5,'Tugas 1',91.00,'Tepat Waktu'),
(30,3,5,'Tugas 2',86.00,'Tepat Waktu'),
(31,4,1,'Tugas 1',48.00,'Tidak Lengkap'),
(32,4,1,'Tugas 2',86.00,'Tepat Waktu'),
(33,4,2,'Tugas 1',92.00,'Tepat Waktu'),
(34,4,2,'Tugas 2',73.00,'Tepat Waktu'),
(35,4,3,'Tugas 1',67.00,'Tepat Waktu'),
(36,4,3,'Tugas 2',71.00,'Tepat Waktu'),
(37,4,4,'Tugas 1',69.00,'Tepat Waktu'),
(38,4,4,'Tugas 2',78.00,'Tepat Waktu'),
(39,4,5,'Tugas 1',88.00,'Tepat Waktu'),
(40,4,5,'Tugas 2',83.00,'Tepat Waktu'),
(41,5,1,'Tugas 1',91.00,'Tepat Waktu'),
(42,5,1,'Tugas 2',78.00,'Tepat Waktu'),
(43,5,2,'Tugas 1',85.00,'Tepat Waktu'),
(44,5,2,'Tugas 2',80.00,'Tepat Waktu'),
(45,5,3,'Tugas 1',71.00,'Tepat Waktu'),
(46,5,3,'Tugas 2',76.00,'Tepat Waktu'),
(47,5,4,'Tugas 1',89.00,'Tepat Waktu'),
(48,5,4,'Tugas 2',68.00,'Tepat Waktu'),
(49,5,5,'Tugas 1',80.00,'Tepat Waktu'),
(50,5,5,'Tugas 2',71.00,'Tepat Waktu'),
(51,6,1,'Tugas 1',86.00,'Tepat Waktu'),
(52,6,1,'Tugas 2',71.00,'Tepat Waktu'),
(53,6,2,'Tugas 1',86.00,'Tepat Waktu'),
(54,6,2,'Tugas 2',71.00,'Tepat Waktu'),
(55,6,3,'Tugas 1',92.00,'Tepat Waktu'),
(56,6,3,'Tugas 2',72.00,'Tepat Waktu'),
(57,6,4,'Tugas 1',76.00,'Tepat Waktu'),
(58,6,4,'Tugas 2',74.00,'Tepat Waktu'),
(59,6,5,'Tugas 1',93.00,'Tepat Waktu'),
(60,6,5,'Tugas 2',70.00,'Tepat Waktu'),
(61,7,1,'Tugas 1',95.00,'Tepat Waktu'),
(62,7,1,'Tugas 2',66.00,'Tepat Waktu'),
(63,7,2,'Tugas 1',65.00,'Tepat Waktu'),
(64,7,2,'Tugas 2',93.00,'Tepat Waktu'),
(65,7,3,'Tugas 1',81.00,'Tepat Waktu'),
(66,7,3,'Tugas 2',68.00,'Tepat Waktu'),
(67,7,4,'Tugas 1',80.00,'Tepat Waktu'),
(68,7,4,'Tugas 2',90.00,'Tepat Waktu'),
(69,7,5,'Tugas 1',76.00,'Tepat Waktu'),
(70,7,5,'Tugas 2',86.00,'Tepat Waktu'),
(71,8,1,'Tugas 1',47.00,'Tidak Lengkap'),
(72,8,1,'Tugas 2',84.00,'Tepat Waktu'),
(73,8,2,'Tugas 1',81.00,'Tepat Waktu'),
(74,8,2,'Tugas 2',78.00,'Tepat Waktu'),
(75,8,3,'Tugas 1',91.00,'Tepat Waktu'),
(76,8,3,'Tugas 2',86.00,'Tepat Waktu'),
(77,8,4,'Tugas 1',73.00,'Tepat Waktu'),
(78,8,4,'Tugas 2',68.00,'Tepat Waktu'),
(79,8,5,'Tugas 1',81.00,'Tepat Waktu'),
(80,8,5,'Tugas 2',94.00,'Tepat Waktu'),
(81,9,1,'Tugas 1',91.00,'Tepat Waktu'),
(82,9,1,'Tugas 2',92.00,'Tepat Waktu'),
(83,9,2,'Tugas 1',70.00,'Tepat Waktu'),
(84,9,2,'Tugas 2',94.00,'Tepat Waktu'),
(85,9,3,'Tugas 1',78.00,'Tepat Waktu'),
(86,9,3,'Tugas 2',92.00,'Tepat Waktu'),
(87,9,4,'Tugas 1',75.00,'Tepat Waktu'),
(88,9,4,'Tugas 2',94.00,'Tepat Waktu'),
(89,9,5,'Tugas 1',86.00,'Tepat Waktu'),
(90,9,5,'Tugas 2',88.00,'Tepat Waktu'),
(91,10,1,'Tugas 1',86.00,'Tepat Waktu'),
(92,10,1,'Tugas 2',80.00,'Tepat Waktu'),
(93,10,2,'Tugas 1',73.00,'Tepat Waktu'),
(94,10,2,'Tugas 2',73.00,'Tepat Waktu'),
(95,10,3,'Tugas 1',82.00,'Tepat Waktu'),
(96,10,3,'Tugas 2',67.00,'Tepat Waktu'),
(97,10,4,'Tugas 1',94.00,'Tepat Waktu'),
(98,10,4,'Tugas 2',92.00,'Tepat Waktu'),
(99,10,5,'Tugas 1',90.00,'Tepat Waktu'),
(100,10,5,'Tugas 2',89.00,'Tepat Waktu'),
(101,1,6,'Tugas 1',85.00,'Tepat Waktu'),
(102,2,6,'Tugas 1',86.00,'Tepat Waktu'),
(103,3,6,'Tugas 1',87.00,'Tepat Waktu'),
(104,4,6,'Tugas 1',88.00,'Tepat Waktu'),
(105,5,6,'Tugas 1',89.00,'Tepat Waktu'),
(106,6,6,'Tugas 1',90.00,'Tepat Waktu'),
(107,7,6,'Tugas 1',91.00,'Tepat Waktu'),
(108,8,6,'Tugas 1',92.00,'Tepat Waktu'),
(109,9,6,'Tugas 1',78.00,'Tepat Waktu'),
(110,10,6,'Tugas 1',79.00,'Tepat Waktu'),
(111,1,6,'Tugas 2',86.00,'Tepat Waktu'),
(112,2,6,'Tugas 2',77.00,'Terlambat'),
(113,3,6,'Tugas 2',88.00,'Tepat Waktu'),
(114,4,6,'Tugas 2',89.00,'Tepat Waktu'),
(115,5,6,'Tugas 2',90.00,'Tepat Waktu'),
(116,6,6,'Tugas 2',91.00,'Tepat Waktu'),
(117,7,6,'Tugas 2',92.00,'Tepat Waktu'),
(118,8,6,'Tugas 2',78.00,'Tepat Waktu'),
(119,9,6,'Tugas 2',79.00,'Tepat Waktu'),
(120,10,6,'Tugas 2',80.00,'Tepat Waktu'),
(121,1,7,'Tugas 1',86.00,'Tepat Waktu'),
(122,2,7,'Tugas 1',87.00,'Tepat Waktu'),
(123,3,7,'Tugas 1',88.00,'Tepat Waktu'),
(124,4,7,'Tugas 1',89.00,'Tepat Waktu'),
(125,5,7,'Tugas 1',90.00,'Tepat Waktu'),
(126,6,7,'Tugas 1',91.00,'Tepat Waktu'),
(127,7,7,'Tugas 1',92.00,'Tepat Waktu'),
(128,8,7,'Tugas 1',78.00,'Tepat Waktu'),
(129,9,7,'Tugas 1',79.00,'Tepat Waktu'),
(130,10,7,'Tugas 1',80.00,'Tepat Waktu'),
(131,1,7,'Tugas 2',87.00,'Tepat Waktu'),
(132,2,7,'Tugas 2',78.00,'Terlambat'),
(133,3,7,'Tugas 2',89.00,'Tepat Waktu'),
(134,4,7,'Tugas 2',90.00,'Tepat Waktu'),
(135,5,7,'Tugas 2',91.00,'Tepat Waktu'),
(136,6,7,'Tugas 2',92.00,'Tepat Waktu'),
(137,7,7,'Tugas 2',78.00,'Tepat Waktu'),
(138,8,7,'Tugas 2',79.00,'Tepat Waktu'),
(139,9,7,'Tugas 2',80.00,'Tepat Waktu'),
(140,10,7,'Tugas 2',81.00,'Tepat Waktu'),
(141,1,8,'Tugas 1',87.00,'Tepat Waktu'),
(142,2,8,'Tugas 1',88.00,'Tepat Waktu'),
(143,3,8,'Tugas 1',89.00,'Tepat Waktu'),
(144,4,8,'Tugas 1',90.00,'Tepat Waktu'),
(145,5,8,'Tugas 1',91.00,'Tepat Waktu'),
(146,6,8,'Tugas 1',92.00,'Tepat Waktu'),
(147,7,8,'Tugas 1',78.00,'Tepat Waktu'),
(148,8,8,'Tugas 1',79.00,'Tepat Waktu'),
(149,9,8,'Tugas 1',80.00,'Tepat Waktu'),
(150,10,8,'Tugas 1',81.00,'Tepat Waktu'),
(151,1,8,'Tugas 2',88.00,'Tepat Waktu'),
(152,2,8,'Tugas 2',79.00,'Terlambat'),
(153,3,8,'Tugas 2',90.00,'Tepat Waktu'),
(154,4,8,'Tugas 2',91.00,'Tepat Waktu'),
(155,5,8,'Tugas 2',92.00,'Tepat Waktu'),
(156,6,8,'Tugas 2',78.00,'Tepat Waktu'),
(157,7,8,'Tugas 2',79.00,'Tepat Waktu'),
(158,8,8,'Tugas 2',80.00,'Tepat Waktu'),
(159,9,8,'Tugas 2',81.00,'Tepat Waktu'),
(160,10,8,'Tugas 2',82.00,'Tepat Waktu'),
(161,1,9,'Tugas 1',88.00,'Tepat Waktu'),
(162,2,9,'Tugas 1',89.00,'Tepat Waktu'),
(163,3,9,'Tugas 1',90.00,'Tepat Waktu'),
(164,4,9,'Tugas 1',91.00,'Tepat Waktu'),
(165,5,9,'Tugas 1',92.00,'Tepat Waktu'),
(166,6,9,'Tugas 1',78.00,'Tepat Waktu'),
(167,7,9,'Tugas 1',79.00,'Tepat Waktu'),
(168,8,9,'Tugas 1',80.00,'Tepat Waktu'),
(169,9,9,'Tugas 1',81.00,'Tepat Waktu'),
(170,10,9,'Tugas 1',82.00,'Tepat Waktu'),
(171,1,9,'Tugas 2',89.00,'Tepat Waktu'),
(172,2,9,'Tugas 2',80.00,'Terlambat'),
(173,3,9,'Tugas 2',91.00,'Tepat Waktu'),
(174,4,9,'Tugas 2',92.00,'Tepat Waktu'),
(175,5,9,'Tugas 2',78.00,'Tepat Waktu'),
(176,6,9,'Tugas 2',79.00,'Tepat Waktu'),
(177,7,9,'Tugas 2',80.00,'Tepat Waktu'),
(178,8,9,'Tugas 2',81.00,'Tepat Waktu'),
(179,9,9,'Tugas 2',82.00,'Tepat Waktu'),
(180,10,9,'Tugas 2',83.00,'Tepat Waktu'),
(181,1,10,'Tugas 1',89.00,'Tepat Waktu'),
(182,2,10,'Tugas 1',90.00,'Tepat Waktu'),
(183,3,10,'Tugas 1',91.00,'Tepat Waktu'),
(184,4,10,'Tugas 1',92.00,'Tepat Waktu'),
(185,5,10,'Tugas 1',78.00,'Tepat Waktu'),
(186,6,10,'Tugas 1',79.00,'Tepat Waktu'),
(187,7,10,'Tugas 1',80.00,'Tepat Waktu'),
(188,8,10,'Tugas 1',81.00,'Tepat Waktu'),
(189,9,10,'Tugas 1',82.00,'Tepat Waktu'),
(190,10,10,'Tugas 1',83.00,'Tepat Waktu'),
(191,1,10,'Tugas 2',90.00,'Tepat Waktu'),
(192,2,10,'Tugas 2',81.00,'Terlambat'),
(193,3,10,'Tugas 2',92.00,'Tepat Waktu'),
(194,4,10,'Tugas 2',78.00,'Tepat Waktu'),
(195,5,10,'Tugas 2',79.00,'Tepat Waktu'),
(196,6,10,'Tugas 2',80.00,'Tepat Waktu'),
(197,7,10,'Tugas 2',81.00,'Tepat Waktu'),
(198,8,10,'Tugas 2',82.00,'Tepat Waktu'),
(199,9,10,'Tugas 2',83.00,'Tepat Waktu'),
(200,10,10,'Tugas 2',84.00,'Tepat Waktu');
/*!40000 ALTER TABLE `tugas` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id_user` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `role` enum('admin','dosen','mahasiswa') NOT NULL,
  `id_mahasiswa` int(11) DEFAULT NULL,
  `id_dosen` int(11) DEFAULT NULL,
  `status` enum('Aktif','Tidak Aktif') DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id_user`),
  UNIQUE KEY `username` (`username`),
  KEY `id_mahasiswa` (`id_mahasiswa`),
  KEY `id_dosen` (`id_dosen`),
  CONSTRAINT `1` FOREIGN KEY (`id_mahasiswa`) REFERENCES `mahasiswa` (`id_mahasiswa`) ON DELETE SET NULL,
  CONSTRAINT `2` FOREIGN KEY (`id_dosen`) REFERENCES `dosen` (`id_dosen`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'dosen','$2y$12$HH5RTvRzhfR4DhrtNivIa.nIKW5TSKZ1xmUgdEGPTayJpCeGw7Zwe','Dr. Hozairi, S.T., M.T.','dosen',NULL,1,'Aktif','2026-11-25 06:43:22'),
(2,'2023020100100','$2y$12$NuYVyTSMt2CimkwK//dXVOFu7h7OHEuRwq8NA7/.ASIa1YK7A4BvK','R. Adi Pranata Setiawan','mahasiswa',1,NULL,'Aktif','2026-11-25 06:43:24'),
(3,'baak','$2y$12$zrUx8gUdeHJXcxjPPm6.8eX7rkqTRkTZvdOEpEZiukhEojsX6naW.','Admin BAAK UIM','admin',NULL,NULL,'Aktif','2026-11-25 07:17:02'),
(6,'aminollah','$2y$12$cjbdME21N.55PscWZhcp3OG8hvMiJJ1LuT7ZgS/8TaXwQMTsmMeXi','Moh. Aminollah Hamzah, S.Kom., M.Kom.','dosen',NULL,2,'Aktif','2026-11-25 07:59:28'),
(7,'fathorrozi','$2y$12$698Ipx6J7JbTxygKs4/NmOHnIj4vko1ZDVWHJiLvnstaWpSKOHJRi','Fathorrozi Ariyanto, S.Pd., M.Si.','dosen',NULL,3,'Aktif','2026-11-25 07:59:29'),
(8,'subhan','$2y$12$esYGZDiiOA.IZ1FLcVGwaOQ1.fMXFmEyCou1SEYcJr7yDfFlKwGEy','Dr. H. Moh. Subhan, MA., C.NEG.','dosen',NULL,4,'Aktif','2026-11-25 07:59:30');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-11-25 15:05:25
