-- ============================================================
-- Database  : db_siacad_smk_2  (SIPN - Sistem Informasi Pengelolaan Nilai)
-- Skema sesuai soal (6 tabel, kolom tidak ditambah/dikurangi).
-- Cara pakai: phpMyAdmin > tab Import > pilih file ini  (atau tab SQL > tempel > Kirim)
-- Akun login: lihat AKUN.md  (semua password: password123)
-- ============================================================
CREATE DATABASE IF NOT EXISTS `db_siacad_smk_2` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `db_siacad_smk_2`;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `nilai_rapor`;
DROP TABLE IF EXISTS `mengajar`;
DROP TABLE IF EXISTS `mapel`;
DROP TABLE IF EXISTS `siswa`;
DROP TABLE IF EXISTS `guru`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','guru','siswa') NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `guru` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nip` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nip` (`nip`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `guru_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `siswa` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nis` varchar(10) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `kelas` varchar(10) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `user_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nis` (`nis`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `siswa_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `mapel` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `kode_mapel` varchar(10) NOT NULL,
  `nama_mapel` varchar(100) NOT NULL,
  `guru_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `kode_mapel` (`kode_mapel`),
  KEY `guru_id` (`guru_id`),
  CONSTRAINT `mapel_ibfk_1` FOREIGN KEY (`guru_id`) REFERENCES `guru` (`id`) ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `mengajar` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mapel_id` int(11) NOT NULL,
  `siswa_id` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `mapel_id` (`mapel_id`),
  KEY `siswa_id` (`siswa_id`),
  CONSTRAINT `mengajar_ibfk_1` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `mengajar_ibfk_2` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `nilai_rapor` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `siswa_id` int(11) NOT NULL,
  `mapel_id` int(11) NOT NULL,
  `nilai_kkm` int(11) NOT NULL,
  `nilai_pengetahuan` int(11) NOT NULL,
  `nilai_keterampilan` int(11) NOT NULL,
  `Keterangan` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `siswa_id` (`siswa_id`),
  KEY `mapel_id` (`mapel_id`),
  CONSTRAINT `nilai_rapor_ibfk_1` FOREIGN KEY (`siswa_id`) REFERENCES `siswa` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `nilai_rapor_ibfk_2` FOREIGN KEY (`mapel_id`) REFERENCES `mapel` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ------------------------- DATA (tiap tabel minimal 10 baris) -------------------------
-- Password semua akun = password123 (disimpan sebagai hash bcrypt)

INSERT INTO `users` (`id`,`username`,`password`,`role`,`created_at`) VALUES
(1,'mutia19','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-29 08:01:00'),
(2,'suci12','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-30 08:02:00'),
(3,'gugun21','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-29 08:03:00'),
(4,'Violla49','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-30 08:04:00'),
(5,'akmal81','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-29 08:05:00'),
(6,'Yardhan89','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-30 08:06:00'),
(7,'Aditia65','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-29 08:07:00'),
(8,'siti32','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-30 08:08:00'),
(9,'Bintang43','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-29 08:09:00'),
(10,'Zahra36','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-30 08:10:00'),
(11,'Abdurohman19','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-29 08:11:00'),
(12,'rasya12','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-30 08:12:00'),
(13,'acep123','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','siswa','2026-09-29 08:13:00'),
(14,'guru_ahmad','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-30 08:14:00'),
(15,'guru_dewi','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-29 08:15:00'),
(16,'guru_siti','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-30 08:16:00'),
(17,'guru_budi','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-29 08:17:00'),
(18,'guru_eko','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-30 08:18:00'),
(19,'guru_rina','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-29 08:19:00'),
(20,'guru_dedi','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','guru','2026-09-30 08:20:00'),
(21,'admin','$2y$12$27sQ3.ZY.KhGwL.2aMqAzuXt/vkigjkwz3j2oSF7MDvIto4ih5hCe','admin','2026-09-29 08:21:00');

INSERT INTO `guru` (`id`,`nip`,`nama`,`jenis_kelamin`,`user_id`) VALUES
(1,'198801012015012001','Mutiara Zahra,S.Pd.,Gr.','P',1),
(2,'198902022016012002','Suci Sulastri. S.Kom,Gr.','P',2),
(3,'198503032012011003','Sukanda Wiguna, S.T.Gr.','L',3),
(4,'199001012019011004','Ahmad Rizki, S.T','L',14),
(5,'199105052018012005','Dewi Lestari, M.Pd','P',15),
(6,'199206062019012006','Siti Rahma, S.Pd','P',16),
(7,'198807072014011007','Budi Santoso, M.Kom','L',17),
(8,'198708082013011008','Eko Prasetyo, S.Kom','L',18),
(9,'199309092020012009','Rina Marlina, S.Pd','P',19),
(10,'199010102017011010','Dedi Kurniawan, S.Pd','L',20);

INSERT INTO `siswa` (`id`,`nis`,`nama`,`kelas`,`jenis_kelamin`,`user_id`) VALUES
(1,'102503301','Violla Fawziya','XI RPL 4','P',4),
(2,'102503302','Akmal Putra','XI RPL 4','L',5),
(3,'102503303','Yardhan Satryanto','XI RPL 4','L',6),
(4,'102503304','Aditia Saputra','XI RPL 2','L',7),
(5,'102503305','Siti Nuraeni','XI RPL 2','P',8),
(6,'102503306','Bintang Putra Budiman','XI RPL 2','L',9),
(7,'102503307','Zahra Sabila Sholeha','XI RPL 1','P',10),
(8,'102503328','Abdurohman','XI RPL 1','L',11),
(9,'102503309','Rasya','XI RPL 1','P',12),
(10,'102503310','Acep','XI RPL 1','L',13);

INSERT INTO `mapel` (`id`,`kode_mapel`,`nama_mapel`,`guru_id`) VALUES
(1,'MP001','Desain Grafis',1),
(2,'MP002','Basis Data',2),
(3,'MP003','Pemrograman Web dan Perangkat Bergerak',3),
(4,'MP004','Pemrograman Web dan Perangkat Bergerak',7),
(5,'MP005','Bahasa Inggris',5),
(6,'MP006','Pemodelan Perangkat Lunak',6),
(7,'MP007','Pemrograman Berorientasi Objek',5),
(8,'MP008','PKKWU',8),
(9,'MP009','Bahasa Indonesia',9),
(10,'MP010','Matematika',10);

INSERT INTO `mengajar` (`id`,`mapel_id`,`siswa_id`) VALUES
(1,1,7),
(2,1,8),
(3,1,9),
(4,1,10),
(5,1,1),
(6,1,2),
(7,1,3),
(8,2,8),
(9,2,7),
(10,2,9),
(11,3,8),
(12,3,10),
(13,7,4),
(14,7,5),
(15,7,6),
(16,5,1),
(17,5,2);

INSERT INTO `nilai_rapor` (`id`,`siswa_id`,`mapel_id`,`nilai_kkm`,`nilai_pengetahuan`,`nilai_keterampilan`,`Keterangan`) VALUES
(1,8,2,75,87,78,'Lulus'),
(2,8,3,75,88,85,'Lulus'),
(3,7,2,75,80,82,'Lulus'),
(4,9,2,75,70,72,'Tidak Lulus'),
(5,10,3,75,90,88,'Lulus'),
(6,1,1,75,85,83,'Lulus'),
(7,2,1,75,74,70,'Tidak Lulus'),
(8,3,1,75,78,80,'Lulus'),
(9,4,7,75,82,84,'Lulus'),
(10,5,7,75,88,90,'Lulus'),
(11,6,7,75,65,70,'Tidak Lulus'),
(12,1,5,75,80,78,'Lulus');
