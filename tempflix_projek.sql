-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 08:27 PM
-- Server version: 10.11.20-MariaDB-cll-lve-log
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tempflix_projek`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `comment_text` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `content_id`, `user_id`, `comment_text`, `created_at`) VALUES
(1, 19, 1, 'keren jir', '2026-12-12 08:19:06');

-- --------------------------------------------------------

--
-- Table structure for table `contents`
--

CREATE TABLE `contents` (
  `id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `slug` varchar(160) NOT NULL,
  `synopsis` text NOT NULL,
  `content_type` enum('movie','series') NOT NULL DEFAULT 'movie',
  `release_year` year(4) NOT NULL,
  `duration_minutes` int(11) DEFAULT NULL,
  `age_rating` varchar(10) NOT NULL DEFAULT '13+',
  `poster_url` varchar(255) NOT NULL,
  `backdrop_url` varchar(255) NOT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `video_url_360p` varchar(255) DEFAULT NULL,
  `video_url_720p` varchar(255) DEFAULT NULL,
  `video_url_1080p` varchar(255) DEFAULT NULL,
  `is_featured` tinyint(1) DEFAULT 0,
  `is_trending` tinyint(1) DEFAULT 0,
  `is_kids` tinyint(1) NOT NULL DEFAULT 0,
  `view_count` int(10) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contents`
--

INSERT INTO `contents` (`id`, `title`, `slug`, `synopsis`, `content_type`, `release_year`, `duration_minutes`, `age_rating`, `poster_url`, `backdrop_url`, `video_url`, `video_url_360p`, `video_url_720p`, `video_url_1080p`, `is_featured`, `is_trending`, `is_kids`, `view_count`, `created_at`) VALUES
(1, 'Jumbo', 'jumbo', 'Don, seorang anak yang gemar berimajinasi, berpetualang bersama teman-temannya untuk menemukan kembali buku dongeng peninggalan orang tuanya. Perjalanan itu mengajarkannya tentang persahabatan, keberanian, dan percaya pada diri sendiri.', 'movie', '2025', 102, '13+', 'assets/posters/jumbo.png', 'assets/posters/jumbo.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 1, 5, '2026-12-11 13:18:48'),
(2, 'Elemental', 'elemental', 'Di Element City, Ember yang berasal dari unsur api bertemu Wade dari unsur air. Pertemuan mereka membawa keduanya memahami perbedaan, keluarga, dan arti saling menerima.', 'movie', '2023', 102, '13+', 'assets/posters/elemental.png', 'assets/posters/elemental.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 1, 0, '2026-12-11 13:18:48'),
(3, 'Home Alone', 'home-alone', 'Saat keluarganya pergi berlibur, Kevin tanpa sengaja tertinggal sendirian di rumah. Ia harus menggunakan akal dan kreativitasnya untuk melindungi rumah dari dua pencuri.', 'movie', '1990', 103, '13+', 'assets/posters/home-alone.png', 'assets/posters/home-alone.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:18:48'),
(4, 'Cars', 'cars', 'Pembalap Lightning McQueen tersesat di Radiator Springs dalam perjalanan menuju perlombaan besar. Ia belajar menghargai persahabatan dan kehidupan di luar lintasan.', 'movie', '2006', 117, '13+', 'assets/posters/cars.png', 'assets/posters/cars.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 1, 0, '2026-12-11 13:18:48'),
(5, 'Dora and the Lost City of Gold', 'dora-and-the-lost-city-of-gold', 'Dora dan teman-temannya memulai petualangan ke hutan Amazon untuk mencari orang tuanya. Mereka memecahkan petunjuk dan menghadapi tantangan dengan keberanian serta kerja sama.', 'movie', '2019', 102, '13+', 'assets/posters/dora.png', 'assets/posters/dora.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 1, 0, '2026-12-11 13:18:48'),
(6, 'Pororo the Little Penguin', 'pororo-the-little-penguin', 'Pororo dan teman-temannya menjalani berbagai petualangan di desa bersalju. Mereka belajar berbagi, bekerja sama, dan menyelesaikan masalah bersama.', 'series', '2003', NULL, '13+', 'assets/posters/pororo.png', 'assets/posters/pororo.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 1, 0, '2026-12-11 13:18:48'),
(7, 'Masha and the Bear', 'masha-and-the-bear', 'Masha yang penuh rasa ingin tahu dan Beruang yang sabar menjalani keseharian yang dipenuhi kejadian lucu. Serial ini menampilkan persahabatan dan pelajaran sederhana dari pengalaman sehari-hari.', 'series', '2009', NULL, '13+', 'assets/posters/masha.png', 'assets/posters/masha.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 1, 0, '2026-12-11 13:18:48'),
(8, 'Forrest Gump', 'forrest-gump', 'Kisah Forrest Gump, seorang pria dari Alabama, diceritakan melalui perjalanan hidupnya yang penuh peristiwa dan hubungan yang membentuk dirinya.', 'movie', '1994', 142, '13+', 'assets/posters/forrest-gump.png', 'assets/posters/forrest-gump.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 1, '2026-12-11 13:51:13'),
(9, 'Fast & Furious', 'fast-and-furious-2009', 'Dominic Toretto dan Brian O\'Conner menghadapi konflik dan balap jalanan berbahaya yang menguji loyalitas di antara keluarga dan teman.', 'movie', '2009', 107, '13+', 'assets/posters/fast-and-furious.png', 'assets/posters/fast-and-furious.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(10, 'Harry Potter and the Deathly Hallows: Part 2', 'harry-potter-and-the-deathly-hallows-part-2', 'Harry, Ron, dan Hermione melanjutkan pencarian Horcrux sambil bersiap menghadapi pertarungan terakhir dengan Voldemort.', 'movie', '2011', 130, '13+', 'assets/posters/harry-potter-deathly-hallows-2.png', 'assets/posters/harry-potter-deathly-hallows-2.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(11, 'The Lord of the Rings: The Fellowship of the Ring', 'the-lord-of-the-rings-fellowship-of-the-ring', 'Frodo membawa cincin yang sangat berbahaya menuju tempat untuk menghancurkannya, sementara kelompoknya menghadapi ancaman dalam perjalanan.', 'movie', '2001', 178, '13+', 'assets/posters/lord-of-the-rings-fellowship.png', 'assets/posters/lord-of-the-rings-fellowship.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(12, 'Titanic', 'titanic', 'Di kapal Titanic, Jack dan Rose menjalin hubungan lintas perbedaan kelas, sementara pelayaran megah itu berujung pada bencana.', 'movie', '1997', 195, '13+', 'assets/posters/titanic.png', 'assets/posters/titanic.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(13, 'Fall', 'fall', 'Becky dan Hunter terjebak di atas menara komunikasi yang sangat tinggi. Dengan persediaan terbatas, mereka mencari cara untuk bertahan dan turun.', 'movie', '2022', 107, '13+', 'assets/posters/fall.png', 'assets/posters/fall.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(14, 'Cruella', 'cruella', 'Estella bermimpi menjadi perancang busana di London. Persaingannya dengan Baroness mendorongnya membentuk persona baru bernama Cruella.', 'movie', '2021', 134, '13+', 'assets/posters/cruella.png', 'assets/posters/cruella.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(15, 'How to Lose a Guy in 10 Days', 'how-to-lose-a-guy-in-10-days', 'Andie menulis panduan tentang cara mengakhiri hubungan, sementara Benjamin membuat taruhan bahwa ia dapat membuat seorang wanita jatuh cinta.', 'movie', '2003', 116, '13+', 'assets/posters/how-to-lose-a-guy-in-10-days.png', 'assets/posters/how-to-lose-a-guy-in-10-days.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(16, 'The Amazing Spider-Man 2', 'the-amazing-spider-man-2', 'Peter Parker menghadapi musuh baru di New York sambil menyeimbangkan hubungan pribadi dan tanggung jawabnya sebagai Spider-Man.', 'movie', '2014', 142, '13+', 'assets/posters/amazing-spider-man-2.png', 'assets/posters/amazing-spider-man-2.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(17, 'Enola Holmes', 'enola-holmes', 'Enola Holmes mencari ibunya yang hilang dan memecahkan misteri di London dengan kecerdasan dan keberanian.', 'movie', '2020', 123, '13+', 'assets/posters/enola-holmes.png', 'assets/posters/enola-holmes.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(18, 'War for the Planet of the Apes', 'war-for-the-planet-of-the-apes', 'Caesar berusaha melindungi kaumnya saat konflik antara kera dan manusia meningkat, menghadapi pilihan sulit tentang perang dan belas kasih.', 'movie', '2017', 140, '13+', 'assets/posters/war-for-planet-of-the-apes.png', 'assets/posters/war-for-planet-of-the-apes.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(19, 'All of Us Are Dead', 'all-of-us-are-dead', 'Sekelompok siswa terjebak di sekolah saat wabah zombi menyebar. Mereka harus bekerja sama untuk mencari jalan keluar dan bertahan.', 'series', '2022', NULL, '18+', 'assets/posters/all-of-us-are-dead.png', 'assets/posters/all-of-us-are-dead.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 5, '2026-12-11 13:51:13'),
(20, 'Avatar', 'avatar-2009', 'Jake Sully datang ke Pandora dan terlibat dalam konflik antara manusia dan bangsa Na’vi, yang mengubah pandangannya tentang planet itu.', 'movie', '2009', 162, '13+', 'assets/posters/avatar.png', 'assets/posters/avatar.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13'),
(21, 'Percy Jackson & the Olympians: The Lightning Thief', 'percy-jackson-and-the-olympians-the-lightning-thief', 'Percy Jackson mengetahui keterkaitannya dengan para dewa Yunani dan memulai pencarian untuk mencegah konflik besar di dunia mereka.', 'movie', '2010', 118, '13+', 'assets/posters/percy-jackson-lightning-thief.png', 'assets/posters/percy-jackson-lightning-thief.png', 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4', 0, 0, 0, 0, '2026-12-11 13:51:13');

-- --------------------------------------------------------

--
-- Table structure for table `content_genres`
--

CREATE TABLE `content_genres` (
  `content_id` int(11) NOT NULL,
  `genre_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `content_genres`
--

INSERT INTO `content_genres` (`content_id`, `genre_id`) VALUES
(1, 5),
(1, 7),
(2, 2),
(2, 7),
(3, 5),
(4, 1),
(4, 7),
(5, 1),
(5, 5),
(6, 5),
(6, 7),
(7, 5),
(7, 7),
(8, 3),
(8, 11),
(9, 1),
(9, 4),
(9, 8),
(10, 6),
(10, 9),
(11, 6),
(11, 9),
(12, 3),
(12, 11),
(13, 4),
(14, 3),
(14, 5),
(14, 8),
(15, 5),
(15, 11),
(16, 1),
(16, 2),
(16, 6),
(17, 3),
(17, 6),
(17, 8),
(18, 1),
(18, 2),
(18, 3),
(18, 6),
(19, 1),
(19, 3),
(19, 4),
(19, 10),
(20, 1),
(20, 2),
(20, 6),
(20, 9),
(21, 1),
(21, 6),
(21, 9);

-- --------------------------------------------------------

--
-- Table structure for table `episodes`
--

CREATE TABLE `episodes` (
  `id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `season_number` int(11) NOT NULL DEFAULT 1,
  `episode_number` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `duration_minutes` int(11) NOT NULL,
  `video_url` varchar(255) NOT NULL,
  `video_url_360p` varchar(255) DEFAULT NULL,
  `video_url_720p` varchar(255) DEFAULT NULL,
  `video_url_1080p` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `episodes`
--

INSERT INTO `episodes` (`id`, `content_id`, `season_number`, `episode_number`, `title`, `duration_minutes`, `video_url`, `video_url_360p`, `video_url_720p`, `video_url_1080p`) VALUES
(1, 19, 1, 1, 'Episode 1', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(2, 7, 1, 1, 'Episode 1', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(3, 6, 1, 1, 'Episode 1', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(4, 19, 1, 2, 'Episode 2', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(5, 7, 1, 2, 'Episode 2', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(6, 6, 1, 2, 'Episode 2', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(7, 19, 1, 3, 'Episode 3', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(8, 7, 1, 3, 'Episode 3', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(9, 6, 1, 3, 'Episode 3', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(10, 19, 1, 4, 'Episode 4', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(11, 7, 1, 4, 'Episode 4', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(12, 6, 1, 4, 'Episode 4', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(13, 19, 1, 5, 'Episode 5', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(14, 7, 1, 5, 'Episode 5', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4'),
(15, 6, 1, 5, 'Episode 5', 1, 'Videos/dummy1080.mp4', 'Videos/dummy360.mp4', 'Videos/dummy720.mp4', 'Videos/dummy1080.mp4');

-- --------------------------------------------------------

--
-- Table structure for table `genres`
--

CREATE TABLE `genres` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `genres`
--

INSERT INTO `genres` (`id`, `name`) VALUES
(1, 'Action'),
(6, 'Adventure'),
(7, 'Animation'),
(5, 'Comedy'),
(8, 'Crime'),
(3, 'Drama'),
(9, 'Fantasy'),
(10, 'Horror'),
(11, 'Romance'),
(2, 'Sci-Fi'),
(4, 'Thriller');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `identifier_hash` char(64) NOT NULL,
  `ip_hash` char(64) NOT NULL,
  `attempted_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `identifier_hash`, `ip_hash`, `attempted_at`) VALUES
(9, '2b008db3780c9b813882880ff6ea4dda46457d38ef90e415d5c3e0507d0760dd', '0ae9b6ee9108a732d51236c1bf713b2115f62f24c7d9c8565d1b3d6e63a61acd', '2026-12-12 20:03:20'),
(7, '62bbeb6afd5ba6703e4dc1325c46283e958ff31c5b76331e2a39e6dc50aee6f7', '0ae9b6ee9108a732d51236c1bf713b2115f62f24c7d9c8565d1b3d6e63a61acd', '2026-12-12 19:59:21'),
(8, '62bbeb6afd5ba6703e4dc1325c46283e958ff31c5b76331e2a39e6dc50aee6f7', '0ae9b6ee9108a732d51236c1bf713b2115f62f24c7d9c8565d1b3d6e63a61acd', '2026-12-12 19:59:44');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_id` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `amount` int(10) UNSIGNED NOT NULL,
  `plan_name` varchar(50) NOT NULL DEFAULT 'Bulanan',
  `status` varchar(30) NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `user_id`, `order_id`, `transaction_id`, `snap_token`, `amount`, `plan_name`, `status`, `paid_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 4, 'TF-20261212125732-4-23c5c2ca9e5d', NULL, '320fa2a3-e498-40f6-a49f-d897872062d1', 10000, 'Paket Bulanan (30 Hari)', 'pending', NULL, NULL, '2026-12-12 12:57:32', '2026-12-12 12:57:38'),
(2, 4, 'TF-20261212125756-4-df1872957c13', NULL, '04d0f7ab-1d8c-40e4-9406-1c1c1e0e4bca', 10000, 'Paket Bulanan (30 Hari)', 'pending', NULL, NULL, '2026-12-12 12:57:56', '2026-12-12 12:57:56'),
(3, 4, 'TF-20261212125810-4-fffdf9e03014', NULL, '0b9e78a5-b5c6-44bc-aabf-1d4e00a624f3', 10000, 'Paket Bulanan (30 Hari)', 'pending', NULL, NULL, '2026-12-12 12:58:10', '2026-12-12 12:58:10'),
(4, 5, 'TF-20261212125835-5-e66e144e8481', NULL, '321446ec-e557-4b32-960c-64dee9076df7', 10000, 'Paket Bulanan (30 Hari)', 'pending', NULL, NULL, '2026-12-12 12:58:35', '2026-12-12 12:58:36'),
(5, 4, 'TF-20261212130339-4-9ed0bf6e54ee', NULL, '51d95a3b-57b5-4a7b-87f2-01024ccc288e', 10000, 'Paket Bulanan (30 Hari)', 'expired', NULL, NULL, '2026-12-12 13:03:39', '2026-12-12 13:19:52'),
(6, 5, 'TF-20261212130804-5-1f590dee3bcb', NULL, 'bd2ef841-bf6e-4a67-8001-7d5de7b4695d', 10000, 'Paket Bulanan (30 Hari)', 'pending', NULL, NULL, '2026-12-12 13:08:04', '2026-12-12 13:08:05'),
(7, 5, 'TF-20261212131623-5-1643bf87d81f', NULL, 'cf259d48-8b63-4623-8a4d-67929d033ac6', 10000, 'Paket Bulanan (30 Hari)', 'paid', '2026-12-12 20:16:56', '2027-01-11 20:16:56', '2026-12-12 13:16:23', '2026-12-12 13:16:56');

-- --------------------------------------------------------

--
-- Table structure for table `profiles`
--

CREATE TABLE `profiles` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `profile_name` varchar(100) NOT NULL,
  `name` varchar(60) NOT NULL,
  `avatar_url` varchar(255) DEFAULT NULL,
  `is_kids` tinyint(1) DEFAULT 0,
  `age` tinyint(3) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profiles`
--

INSERT INTO `profiles` (`id`, `user_id`, `profile_name`, `name`, `avatar_url`, `is_kids`, `age`) VALUES
(1, 1, 'Jermy', 'Jermy', NULL, 0, 19),
(2, 2, 'neils', 'neils', NULL, 0, 19),
(4, 4, 'Jere', 'Jere', NULL, 0, 21),
(5, 5, 'uji_bayar_tf', 'uji_bayar_tf', NULL, 0, 26);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(60) DEFAULT NULL,
  `full_name` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `reset_token_hash` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `birth_year` smallint(5) UNSIGNED NOT NULL,
  `birth_date` date DEFAULT NULL,
  `security_question` varchar(255) NOT NULL DEFAULT 'Apa nama hewan peliharaan pertama Anda?',
  `security_answer_hash` varchar(255) NOT NULL DEFAULT '',
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `security_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `security_locked_until` datetime DEFAULT NULL,
  `reset_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `reset_sent_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `full_name`, `password`, `role`, `reset_token_hash`, `reset_expires`, `email`, `birth_year`, `birth_date`, `security_question`, `security_answer_hash`, `password_hash`, `created_at`, `security_attempts`, `security_locked_until`, `reset_attempts`, `reset_sent_at`) VALUES
(1, 'Jermy', 'Jermy', NULL, 'admin', NULL, NULL, 'jermyobrieludju@gmail.com', 2007, NULL, 'Di kota mana Anda dilahirkan?', '$2y$10$/oeKpX0MlP9jP8nLj.r.rO9LpXLo01P1rt2T0wwL1PB5sSb65rPcO', '$2y$10$bnfyHxFjFHutaLt84qJQ8.qf6fQRpp2GM53JlN6a9OXy4CrmomJc.', '2026-12-11 17:12:10', 0, NULL, 0, NULL),
(2, 'neils', 'neils', NULL, 'admin', '$2y$10$fXG/iLtSFu8/JeGtmPCI/uPwii7YNd.2OtSvVI2evfSthICJZxK4i', '2026-12-12 19:26:42', '25051204021@mhs.unesa.ac.id', 2007, NULL, 'Di kota mana Anda dilahirkan?', '$2y$10$gXvpIO.Xrq8W9JXljP/TIeVALXcLLDLH.TG8ICekKDWtTQQbIvhr6', '$2y$10$L1GBXpdfn3NwE/FaWGXP5.u87fNR/eo4tDcCELCFPPcRhWQUqkyW6', '2026-12-11 18:06:25', 0, NULL, 0, '2026-12-12 19:16:42'),
(4, 'Jere', 'Jere', NULL, 'user', NULL, NULL, 'LamineYamal27@gmail.com', 2005, NULL, 'Di kota mana Anda dilahirkan?', '$2y$10$ssRinbUqSxvvLYEP3BpX7uWFxibpjn5wNK7LxIC0lqJACcY1SNO.K', '$2y$10$UQuiBivwrEUPDX3gTGkPFeOiIDUGgZJRPSgla36CPSEFwxTl5BePq', '2026-12-12 12:57:13', 0, NULL, 0, NULL),
(5, 'uji_bayar_tf', 'uji_bayar_tf', NULL, 'user', NULL, NULL, 'ujibayartf@gmail.com', 2000, NULL, 'Apa makanan favorit Anda saat kecil?', '$2y$10$OCVTGciJ8rrgdqocjI4GPuCk33nshXF7eUroodebkYNmILpqzwF3.', '$2y$10$0GAcLK3mrxkFXDtvvHEKkuY.ajyhffmpbB2zSKRDiUO8JHMrAWLIi', '2026-12-12 12:57:32', 0, NULL, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `watchlists`
--

CREATE TABLE `watchlists` (
  `profile_id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `added_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watchlists`
--

INSERT INTO `watchlists` (`profile_id`, `content_id`, `added_at`) VALUES
(1, 8, '2026-12-12 08:20:13');

-- --------------------------------------------------------

--
-- Table structure for table `watch_history`
--

CREATE TABLE `watch_history` (
  `id` int(11) NOT NULL,
  `profile_id` int(11) NOT NULL,
  `content_id` int(11) NOT NULL,
  `episode_id` int(11) DEFAULT NULL,
  `episode_key` int(11) NOT NULL DEFAULT 0,
  `progress_seconds` int(11) NOT NULL DEFAULT 0,
  `total_seconds` int(11) NOT NULL DEFAULT 1,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `watch_history`
--

INSERT INTO `watch_history` (`id`, `profile_id`, `content_id`, `episode_id`, `episode_key`, `progress_seconds`, `total_seconds`, `updated_at`) VALUES
(1, 1, 1, NULL, 0, 10, 10, '2026-12-12 08:39:52'),
(7, 1, 8, NULL, 0, 12, 12, '2026-12-12 08:18:43'),
(12, 1, 19, 1, 1, 0, 10, '2026-12-12 08:18:50'),
(13, 1, 19, 4, 4, 6, 10, '2026-12-12 08:19:11'),
(21, 2, 19, 1, 1, 10, 10, '2026-12-12 12:15:24'),
(27, 2, 19, 4, 4, 5, 10, '2026-12-12 12:15:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_content` (`content_id`),
  ADD KEY `fk_comments_user` (`user_id`);

--
-- Indexes for table `contents`
--
ALTER TABLE `contents`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `content_genres`
--
ALTER TABLE `content_genres`
  ADD PRIMARY KEY (`content_id`,`genre_id`),
  ADD KEY `genre_id` (`genre_id`);

--
-- Indexes for table `episodes`
--
ALTER TABLE `episodes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `content_id` (`content_id`);

--
-- Indexes for table `genres`
--
ALTER TABLE `genres`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `login_attempts_lookup` (`identifier_hash`,`ip_hash`,`attempted_at`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payments_order_id_unique` (`order_id`),
  ADD KEY `payments_user_created` (`user_id`,`created_at`),
  ADD KEY `payments_user_status_exp` (`user_id`,`status`,`expires_at`);

--
-- Indexes for table `profiles`
--
ALTER TABLE `profiles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_username_unique` (`username`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `watchlists`
--
ALTER TABLE `watchlists`
  ADD PRIMARY KEY (`profile_id`,`content_id`),
  ADD KEY `watchlists_content_id` (`content_id`);

--
-- Indexes for table `watch_history`
--
ALTER TABLE `watch_history`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `watch_history_profile_content_episode` (`profile_id`,`content_id`,`episode_key`),
  ADD KEY `watch_history_profile_updated` (`profile_id`,`updated_at`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contents`
--
ALTER TABLE `contents`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `episodes`
--
ALTER TABLE `episodes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `genres`
--
ALTER TABLE `genres`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `profiles`
--
ALTER TABLE `profiles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `watch_history`
--
ALTER TABLE `watch_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
