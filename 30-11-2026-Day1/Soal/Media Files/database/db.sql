-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Apr 22, 2026 at 01:02 AM
-- Server version: 9.3.0
-- PHP Version: 8.4.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lkskotang`
--

-- --------------------------------------------------------

--
-- Table structure for table `activities`
--

CREATE TABLE `activities` (
  `id` bigint UNSIGNED NOT NULL,
  `provider_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `activity_date` date NOT NULL,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `portions_served` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activities`
--

INSERT INTO `activities` (`id`, `provider_id`, `title`, `description`, `activity_date`, `location`, `portions_served`, `created_at`, `updated_at`) VALUES
(1, 1, 'Distribusi Makan Siang - SDN 01 Tangerang', 'Distribusi makan siang bergizi untuk siswa SDN 01.', '2026-03-10', 'SDN 01 Tangerang', 250, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(2, 1, 'Distribusi Makan Siang - SDN 02 Tangerang', 'Distribusi makan siang bergizi untuk siswa SDN 02.', '2026-03-11', 'SDN 02 Tangerang', 200, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(3, 1, 'Distribusi Makan Siang - SMPN 05 Tangerang', 'Distribusi makan siang bergizi untuk siswa SMPN 05.', '2026-03-12', 'SMPN 05 Tangerang', 300, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(4, 2, 'Distribusi Makan Siang - SDN 03 Tangerang Selatan', 'Distribusi makan siang bergizi untuk siswa SDN 03.', '2026-03-10', 'SDN 03 Tangerang Selatan', 180, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(5, 2, 'Distribusi Makan Siang - SDN 04 Tangerang Selatan', 'Distribusi makan siang bergizi untuk siswa SDN 04.', '2026-03-13', 'SDN 04 Tangerang Selatan', 220, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(6, 3, 'Distribusi Makan Siang - SMAN 01 Tangerang', 'Distribusi makan siang bergizi untuk siswa SMAN 01.', '2026-03-10', 'SMAN 01 Tangerang', 400, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(7, 3, 'Distribusi Makan Siang - SMKN 02 Tangerang', 'Distribusi makan siang bergizi untuk siswa SMKN 02.', '2026-03-11', 'SMKN 02 Tangerang', 380, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(8, 3, 'Distribusi Makan Siang - SMPN 07 Tangerang', 'Distribusi makan siang bergizi untuk siswa SMPN 07.', '2026-03-14', 'SMPN 07 Tangerang', 290, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(9, 4, 'Distribusi Makan Siang - SDN 05 Tangerang', 'Distribusi makan siang bergizi untuk siswa SDN 05.', '2026-03-10', 'SDN 05 Tangerang', 150, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(10, 4, 'Distribusi Makan Siang - SDN 06 Tangerang', 'Distribusi makan siang bergizi untuk siswa SDN 06.', '2026-03-12', 'SDN 06 Tangerang', 170, '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(11, 5, 'Distribusi Makan Siang - SDN 07 Tangerang Selatan', 'Distribusi makan siang bergizi untuk siswa SDN 07.', '2026-03-10', 'SDN 07 Tangerang Selatan', 120, '2026-04-21 05:40:23', '2026-04-21 05:40:23');

-- --------------------------------------------------------

--
-- Table structure for table `issues`
--

CREATE TABLE `issues` (
  `id` bigint UNSIGNED NOT NULL,
  `activity_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `severity` enum('low','medium','high') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'low',
  `status` enum('open','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `issues`
--

INSERT INTO `issues` (`id`, `activity_id`, `title`, `description`, `severity`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 'Keterlambatan Pengiriman', 'Pengiriman terlambat 15 menit dari jadwal.', 'low', 'resolved', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(2, 4, 'Kekurangan Porsi', 'Jumlah porsi yang dikirim kurang 20 dari yang dipesan.', 'medium', 'resolved', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(3, 5, 'Kemasan Rusak', 'Beberapa kemasan makanan ditemukan rusak saat tiba.', 'low', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(4, 9, 'Makanan Tidak Segar', 'Makanan yang dikirim sudah tidak segar dan berbau tidak sedap.', 'high', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(5, 9, 'Kandungan Tidak Sesuai Menu', 'Menu yang dikirim tidak sesuai dengan yang dijanjikan.', 'medium', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(6, 10, 'Kuantitas Sangat Kurang', 'Hanya 60% dari jumlah porsi yang dijanjikan yang dikirim.', 'high', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(7, 11, 'Tidak Hadir Tanpa Pemberitahuan', 'Provider tidak datang untuk pengiriman tanpa konfirmasi sebelumnya.', 'high', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(8, 11, 'Kualitas Makanan Sangat Buruk', 'Makanan yang dikirim tidak layak dikonsumsi, terdapat benda asing.', 'high', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(9, 11, 'Provider Tidak Responsif', 'Provider tidak dapat dihubungi ketika ada permasalahan.', 'medium', 'open', '2026-04-21 05:40:23', '2026-04-21 05:40:23');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2024_01_01_000001_create_users_table', 1),
(2, '2024_01_01_000002_create_personal_access_tokens_table', 1),
(3, '2024_01_01_000003_create_providers_table', 1),
(4, '2024_01_01_000004_create_activities_table', 1),
(5, '2024_01_01_000005_create_ratings_table', 1),
(6, '2024_01_01_000006_create_issues_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `providers`
--

CREATE TABLE `providers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contact_person` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('active','inactive') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `providers`
--

INSERT INTO `providers` (`id`, `name`, `contact_person`, `phone`, `email`, `address`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'CV Berkah Makan Sehat', 'Budi Santoso', '081234567890', 'berkah@example.com', 'Jl. Merdeka No. 10, Tangerang', 'active', '2026-04-21 05:40:23', '2026-04-21 05:40:23', NULL),
(2, 'UD Nusantara Catering', 'Siti Rahayu', '081298765432', 'nusantara@example.com', 'Jl. Pahlawan No. 25, Tangerang Selatan', 'active', '2026-04-21 05:40:23', '2026-04-21 05:40:23', NULL),
(3, 'PT Gizi Prima Indonesia', 'Ahmad Fauzi', '081311112222', 'giziprima@example.com', 'Jl. Sudirman No. 5, Tangerang', 'active', '2026-04-21 05:40:23', '2026-04-21 05:40:23', NULL),
(4, 'CV Dapur Rakyat', 'Dewi Kusuma', '081344445555', 'dapurrakyat@example.com', 'Jl. Gatot Subroto No. 88, Tangerang', 'active', '2026-04-21 05:40:23', '2026-04-21 05:40:23', NULL),
(5, 'UD Sehat Selalu', 'Rudi Hartono', '081366667777', 'sehatselalu@example.com', 'Jl. Imam Bonjol No. 3, Tangerang Selatan', 'inactive', '2026-04-21 05:40:23', '2026-04-21 05:40:23', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `id` bigint UNSIGNED NOT NULL,
  `activity_id` bigint UNSIGNED NOT NULL,
  `score` tinyint UNSIGNED NOT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`id`, `activity_id`, `score`, `comment`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(2, 1, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(3, 1, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(4, 2, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(5, 2, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(6, 2, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(7, 3, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(8, 3, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(9, 3, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(10, 4, 3, 'Biasa saja, masih perlu peningkatan.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(11, 4, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(12, 4, 3, 'Biasa saja, masih perlu peningkatan.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(13, 5, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(14, 5, 3, 'Biasa saja, masih perlu peningkatan.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(15, 5, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(16, 6, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(17, 6, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(18, 6, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(19, 7, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(20, 7, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(21, 7, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(22, 8, 4, 'Cukup baik, menu bervariasi dan porsi sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(23, 8, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(24, 8, 5, 'Makanan sangat lezat dan bergizi, tepat waktu!', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(25, 9, 2, 'Makanan kurang segar, porsi tidak sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(26, 9, 2, 'Makanan kurang segar, porsi tidak sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(27, 9, 1, 'Sangat buruk, makanan tidak layak konsumsi.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(28, 10, 2, 'Makanan kurang segar, porsi tidak sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(29, 10, 3, 'Biasa saja, masih perlu peningkatan.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(30, 10, 2, 'Makanan kurang segar, porsi tidak sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(31, 11, 1, 'Sangat buruk, makanan tidak layak konsumsi.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(32, 11, 1, 'Sangat buruk, makanan tidak layak konsumsi.', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(33, 11, 2, 'Makanan kurang segar, porsi tidak sesuai.', '2026-04-21 05:40:23', '2026-04-21 05:40:23');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Administrator', 'admin@example.com', '$2y$12$GvG5x27Rl.cPNgBmpyiql.EZGbY83zTidVkV0hbDhnb4ESA.EQlXm', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(2, 'Evaluator Satu', 'evaluator1@example.com', '$2y$12$BFldDtYSHUHv.9RMRPdLYuOAF01OUaoB2tfsPxFT3TK/RNcwB5Sxq', '2026-04-21 05:40:23', '2026-04-21 05:40:23'),
(3, 'Evaluator Dua', 'evaluator2@example.com', '$2y$12$1qfjr64wqNTKRTuc1UTXAuuOph9HnuehjBJFl/Y0OAjjto3v9XFKi', '2026-04-21 05:40:23', '2026-04-21 05:40:23');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activities`
--
ALTER TABLE `activities`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activities_provider_id_foreign` (`provider_id`);

--
-- Indexes for table `issues`
--
ALTER TABLE `issues`
  ADD PRIMARY KEY (`id`),
  ADD KEY `issues_activity_id_foreign` (`activity_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `providers`
--
ALTER TABLE `providers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `providers_email_unique` (`email`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `ratings_activity_id_foreign` (`activity_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activities`
--
ALTER TABLE `activities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `issues`
--
ALTER TABLE `issues`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `providers`
--
ALTER TABLE `providers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activities`
--
ALTER TABLE `activities`
  ADD CONSTRAINT `activities_provider_id_foreign` FOREIGN KEY (`provider_id`) REFERENCES `providers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `issues`
--
ALTER TABLE `issues`
  ADD CONSTRAINT `issues_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_activity_id_foreign` FOREIGN KEY (`activity_id`) REFERENCES `activities` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
