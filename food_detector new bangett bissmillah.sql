-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 17, 2026 at 12:03 PM
-- Server version: 8.4.7
-- PHP Version: 8.4.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `food_detector`
--

-- --------------------------------------------------------

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
CREATE TABLE IF NOT EXISTS `chat_messages` (
  `message_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `session_id` int UNSIGNED NOT NULL,
  `peran` enum('user','dokter') COLLATE utf8mb4_unicode_ci NOT NULL,
  `isi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`message_id`),
  KEY `fk_cm_session` (`session_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_messages`
--

INSERT INTO `chat_messages` (`message_id`, `session_id`, `peran`, `isi`, `created_at`) VALUES
(1, 1, 'user', 'Dok, nasi semalam di suhu ruang masih aman?', '2026-12-17 18:44:10');

-- --------------------------------------------------------

--
-- Table structure for table `chat_sessions`
--

DROP TABLE IF EXISTS `chat_sessions`;
CREATE TABLE IF NOT EXISTS `chat_sessions` (
  `session_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `judul` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Percakapan baru',
  `status` enum('menunggu','dijawab','selesai') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`session_id`),
  KEY `fk_cs_user` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `chat_sessions`
--

INSERT INTO `chat_sessions` (`session_id`, `user_id`, `judul`, `status`, `created_at`) VALUES
(1, 3, 'Nasi semalam', 'menunggu', '2026-12-17 18:44:10');

-- --------------------------------------------------------

--
-- Table structure for table `check_history`
--

DROP TABLE IF EXISTS `check_history`;
CREATE TABLE IF NOT EXISTS `check_history` (
  `check_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED DEFAULT NULL,
  `nama_makanan` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `food_type_id` int UNSIGNED NOT NULL,
  `storage_id` int UNSIGNED NOT NULL,
  `condition_id` int UNSIGNED NOT NULL,
  `tanggal_pembelian` date NOT NULL,
  `hasil` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_cek` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`check_id`),
  KEY `fk_chk_user` (`user_id`),
  KEY `fk_chk_type` (`food_type_id`),
  KEY `fk_chk_storage` (`storage_id`),
  KEY `fk_chk_cond` (`condition_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `check_history`
--

INSERT INTO `check_history` (`check_id`, `user_id`, `nama_makanan`, `food_type_id`, `storage_id`, `condition_id`, `tanggal_pembelian`, `hasil`, `tanggal_cek`) VALUES
(1, 3, 'ayam goreng', 3, 2, 2, '2026-12-09', 'layak', '2026-12-10 12:40:08'),
(2, 3, 'ayam goreng', 3, 2, 2, '2026-12-09', 'layak', '2026-12-10 12:40:11'),
(3, 3, 'sayur soup', 10, 1, 3, '2026-12-10', 'hati', '2026-12-10 12:47:01');

-- --------------------------------------------------------

--
-- Table structure for table `faq`
--

DROP TABLE IF EXISTS `faq`;
CREATE TABLE IF NOT EXISTS `faq` (
  `faq_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `pertanyaan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jawaban` text COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`faq_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `faq`
--

INSERT INTO `faq` (`faq_id`, `pertanyaan`, `jawaban`) VALUES
(1, 'Bagaimana cara mengetahui makanan sudah basi?', 'Perhatikan bau, warna, tekstur, dan rasa. Tanda umumnya bau asam atau busuk, berlendir, berjamur, atau warna berubah. Namun, makanan yang terlihat dan berbau normal tetap bisa mengandung bakteri berbahaya, jadi perhatikan juga lama dan suhu penyimpanannya.'),
(2, 'Berapa lama makanan boleh di suhu ruang?', 'Umumnya maksimal 2 jam. Jika suhu udara sangat panas (di atas 32°C), batasnya hanya sekitar 1 jam. Nasi dan makanan bersantan biasanya diberi toleransi sedikit lebih lama, tetapi sebaiknya tidak lebih dari 4-6 jam.'),
(3, 'Apakah makanan berbau sedikit asam boleh dimakan jika dipanaskan?', 'Tidak disarankan. Pemanasan bisa membunuh bakteri, tetapi racun yang dihasilkan bakteri sebagian tidak rusak oleh panas. Jika sudah berbau asam atau berlendir, sebaiknya dibuang.'),
(4, 'Bagaimana menyimpan makanan sisa dengan baik?', 'Biarkan uap panas hilang (maksimal 2 jam), simpan dalam wadah tertutup rapat, beri label tanggal, lalu masukkan ke kulkas. Bagi dalam porsi kecil agar cepat dingin. Suhu kulkas sebaiknya di bawah 5°C.'),
(5, 'Apakah hasil Food Detector 100% akurat?', 'Tidak. Hasil hanya estimasi berdasarkan data yang kamu masukkan dan pedoman umum keamanan pangan. Jika ragu, jangan dikonsumsi.');

-- --------------------------------------------------------

--
-- Table structure for table `food_conditions`
--

DROP TABLE IF EXISTS `food_conditions`;
CREATE TABLE IF NOT EXISTS `food_conditions` (
  `condition_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_kondisi` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`condition_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_conditions`
--

INSERT INTO `food_conditions` (`condition_id`, `nama_kondisi`) VALUES
(1, 'Mentah'),
(2, 'Matang'),
(3, 'Tidak berlaku');

-- --------------------------------------------------------

--
-- Table structure for table `food_types`
--

DROP TABLE IF EXISTS `food_types`;
CREATE TABLE IF NOT EXISTS `food_types` (
  `food_type_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_jenis` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`food_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `food_types`
--

INSERT INTO `food_types` (`food_type_id`, `nama_jenis`) VALUES
(1, 'Karbohidrat'),
(2, 'Daging merah'),
(3, 'Unggas'),
(4, 'Ikan & seafood'),
(5, 'Telur'),
(6, 'Susu & olahannya'),
(7, 'Sayuran'),
(8, 'Buah'),
(9, 'Tahu, tempe & olahan kedelai'),
(10, 'Makanan berkuah'),
(11, 'Makanan kaleng & kemasan'),
(12, 'Roti & kue'),
(13, 'Camilan'),
(14, 'Saus & bumbu'),
(15, 'Frozen food'),
(16, 'Minuman');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `payment_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `subscription_id` int UNSIGNED NOT NULL,
  `order_id` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `metode` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `tanggal_bayar` datetime DEFAULT NULL,
  `snap_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transaction_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fraud_status` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`payment_id`),
  UNIQUE KEY `order_id` (`order_id`),
  KEY `fk_pay_sub` (`subscription_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `subscription_id`, `order_id`, `jumlah`, `metode`, `status`, `tanggal_bayar`, `snap_token`, `transaction_id`, `fraud_status`, `created_at`) VALUES
(1, 1, 'LAMA-1', 15000.00, 'qris', 'berhasil', '2026-12-10 12:46:11', NULL, NULL, NULL, '2026-12-17 18:23:28');

-- --------------------------------------------------------

--
-- Table structure for table `shelf_lives`
--

DROP TABLE IF EXISTS `shelf_lives`;
CREATE TABLE IF NOT EXISTS `shelf_lives` (
  `shelf_life_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `food_type_id` int UNSIGNED NOT NULL,
  `storage_id` int UNSIGNED NOT NULL,
  `condition_id` int UNSIGNED NOT NULL,
  `batas_jam` int UNSIGNED NOT NULL,
  PRIMARY KEY (`shelf_life_id`),
  UNIQUE KEY `uq_shelf` (`food_type_id`,`storage_id`,`condition_id`),
  KEY `fk_shelf_storage` (`storage_id`),
  KEY `fk_shelf_cond` (`condition_id`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shelf_lives`
--

INSERT INTO `shelf_lives` (`shelf_life_id`, `food_type_id`, `storage_id`, `condition_id`, `batas_jam`) VALUES
(1, 1, 1, 3, 6),
(2, 1, 2, 3, 96),
(3, 1, 3, 3, 720),
(4, 2, 1, 1, 2),
(5, 2, 2, 1, 96),
(6, 2, 3, 1, 4320),
(7, 2, 1, 2, 2),
(8, 2, 2, 2, 96),
(9, 2, 3, 2, 2160),
(10, 3, 1, 1, 2),
(11, 3, 2, 1, 48),
(12, 3, 3, 1, 4320),
(13, 3, 1, 2, 2),
(14, 3, 2, 2, 96),
(15, 3, 3, 2, 2160),
(16, 4, 1, 1, 2),
(17, 4, 2, 1, 48),
(18, 4, 3, 1, 2160),
(19, 4, 1, 2, 2),
(20, 4, 2, 2, 96),
(21, 4, 3, 2, 1440),
(22, 5, 1, 1, 24),
(23, 5, 2, 1, 504),
(24, 5, 3, 1, 1440),
(25, 5, 1, 2, 2),
(26, 5, 2, 2, 168),
(27, 6, 1, 3, 2),
(28, 6, 2, 3, 120),
(29, 6, 3, 3, 2160),
(30, 7, 1, 1, 24),
(31, 7, 2, 1, 168),
(32, 7, 3, 1, 4320),
(33, 7, 1, 2, 4),
(34, 7, 2, 2, 96),
(35, 7, 3, 2, 2160),
(36, 8, 1, 3, 48),
(37, 8, 2, 3, 168),
(38, 8, 3, 3, 2160),
(39, 9, 1, 1, 24),
(40, 9, 2, 1, 96),
(41, 9, 3, 1, 720),
(42, 9, 1, 2, 12),
(43, 9, 2, 2, 96),
(44, 9, 3, 2, 720),
(45, 10, 1, 3, 6),
(46, 10, 2, 3, 96),
(47, 10, 3, 3, 2160),
(48, 11, 1, 3, 4320),
(49, 11, 2, 3, 96),
(50, 11, 3, 3, 720),
(51, 12, 1, 3, 72),
(52, 12, 2, 3, 168),
(53, 12, 3, 3, 2160),
(54, 13, 1, 3, 24),
(55, 13, 2, 3, 96),
(56, 13, 3, 3, 720),
(57, 14, 1, 3, 168),
(58, 14, 2, 3, 1440),
(59, 14, 3, 3, 4320),
(60, 15, 1, 3, 2),
(61, 15, 2, 3, 24),
(62, 15, 3, 3, 4320),
(63, 16, 1, 3, 2),
(64, 16, 2, 3, 72),
(65, 16, 3, 3, 720);

-- --------------------------------------------------------

--
-- Table structure for table `storage_places`
--

DROP TABLE IF EXISTS `storage_places`;
CREATE TABLE IF NOT EXISTS `storage_places` (
  `storage_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_tempat` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`storage_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `storage_places`
--

INSERT INTO `storage_places` (`storage_id`, `nama_tempat`) VALUES
(1, 'Suhu ruang'),
(2, 'Kulkas'),
(3, 'Freezer');

-- --------------------------------------------------------

--
-- Table structure for table `subscriptions`
--

DROP TABLE IF EXISTS `subscriptions`;
CREATE TABLE IF NOT EXISTS `subscriptions` (
  `subscription_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` int UNSIGNED NOT NULL,
  `plan_id` int UNSIGNED NOT NULL,
  `tanggal_mulai` date DEFAULT NULL,
  `tanggal_berakhir` date DEFAULT NULL,
  `status` enum('pending','aktif','berakhir','batal') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  PRIMARY KEY (`subscription_id`),
  KEY `fk_sub_user` (`user_id`),
  KEY `fk_sub_plan` (`plan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscriptions`
--

INSERT INTO `subscriptions` (`subscription_id`, `user_id`, `plan_id`, `tanggal_mulai`, `tanggal_berakhir`, `status`) VALUES
(1, 3, 1, '2026-12-10', '2027-01-09', 'aktif');

-- --------------------------------------------------------

--
-- Table structure for table `subscription_plans`
--

DROP TABLE IF EXISTS `subscription_plans`;
CREATE TABLE IF NOT EXISTS `subscription_plans` (
  `plan_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama_paket` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `durasi_hari` int UNSIGNED NOT NULL,
  `harga` decimal(12,2) NOT NULL,
  PRIMARY KEY (`plan_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subscription_plans`
--

INSERT INTO `subscription_plans` (`plan_id`, `nama_paket`, `durasi_hari`, `harga`) VALUES
(1, 'Bulanan', 30, 15000.00),
(2, 'Tahunan', 365, 150000.00);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `user_id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password_hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','dokter','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`user_id`),
  UNIQUE KEY `uq_users_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `nama`, `email`, `password_hash`, `role`, `created_at`) VALUES
(1, 'Ali', '123ali@gmail.com', '$2y$12$61bk8HYbLGEf6bOFG218wuTaSvwPLO8P11gesfaxenvTDbcVSGO.G', 'user', '2026-12-05 17:27:20'),
(2, 'zoya', 'zoyaa@gmail.com', '$2y$12$dB0SPfMrrP8xer0hDxemJut6UhjVkDyeLJP1E5rZisJxydiPky84O', 'user', '2026-12-05 17:30:27'),
(3, 'devina', 'devina123@gmail.com', '$2y$12$68pCse3dP6PYjBgvjVp/NexY8tzRqGkhUZavEYDde9N9RIMP8D4sO', 'user', '2026-12-10 12:38:00'),
(4, 'Dokter Food Detector', 'dokter@fooddetector.test', '$2y$12$egqQuOe4i1YO3MBWhcRExePc3WqwXyNHW89HlzZbXS2lvfnIp8CEq', 'dokter', '2026-12-17 18:26:50');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `chat_messages`
--
ALTER TABLE `chat_messages`
  ADD CONSTRAINT `fk_cm_session` FOREIGN KEY (`session_id`) REFERENCES `chat_sessions` (`session_id`) ON DELETE CASCADE;

--
-- Constraints for table `chat_sessions`
--
ALTER TABLE `chat_sessions`
  ADD CONSTRAINT `fk_cs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `check_history`
--
ALTER TABLE `check_history`
  ADD CONSTRAINT `fk_chk_cond` FOREIGN KEY (`condition_id`) REFERENCES `food_conditions` (`condition_id`),
  ADD CONSTRAINT `fk_chk_storage` FOREIGN KEY (`storage_id`) REFERENCES `storage_places` (`storage_id`),
  ADD CONSTRAINT `fk_chk_type` FOREIGN KEY (`food_type_id`) REFERENCES `food_types` (`food_type_id`),
  ADD CONSTRAINT `fk_chk_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `fk_pay_sub` FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`subscription_id`) ON DELETE CASCADE;

--
-- Constraints for table `shelf_lives`
--
ALTER TABLE `shelf_lives`
  ADD CONSTRAINT `fk_shelf_cond` FOREIGN KEY (`condition_id`) REFERENCES `food_conditions` (`condition_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_shelf_storage` FOREIGN KEY (`storage_id`) REFERENCES `storage_places` (`storage_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_shelf_type` FOREIGN KEY (`food_type_id`) REFERENCES `food_types` (`food_type_id`) ON DELETE CASCADE;

--
-- Constraints for table `subscriptions`
--
ALTER TABLE `subscriptions`
  ADD CONSTRAINT `fk_sub_plan` FOREIGN KEY (`plan_id`) REFERENCES `subscription_plans` (`plan_id`),
  ADD CONSTRAINT `fk_sub_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
