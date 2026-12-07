-- =====================================================
-- BookNest - Database Dump (Latihan LKS Kabupaten)
-- MySQL / MariaDB (XAMPP) - utf8mb4
-- Password semua user: password
-- =====================================================

DROP DATABASE IF EXISTS `booknest`;
CREATE DATABASE `booknest` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `booknest`;

SET FOREIGN_KEY_CHECKS = 0;

-- ---------- users ----------
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin','member') NOT NULL DEFAULT 'member',
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB;

-- ---------- categories ----------
CREATE TABLE `categories` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(100) NOT NULL,
  `slug` VARCHAR(120) NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_slug_unique` (`slug`)
) ENGINE=InnoDB;

-- ---------- books ----------
CREATE TABLE `books` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(150) NOT NULL,
  `slug` VARCHAR(170) NOT NULL,
  `author` VARCHAR(120) NOT NULL,
  `year` SMALLINT UNSIGNED NOT NULL,
  `stock` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `books_slug_unique` (`slug`)
) ENGINE=InnoDB;

-- ---------- book_category (pivot many-to-many) ----------
CREATE TABLE `book_category` (
  `book_id` BIGINT UNSIGNED NOT NULL,
  `category_id` BIGINT UNSIGNED NOT NULL,
  PRIMARY KEY (`book_id`,`category_id`),
  KEY `book_category_category_id_foreign` (`category_id`),
  CONSTRAINT `book_category_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`) ON DELETE CASCADE,
  CONSTRAINT `book_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- ---------- loans ----------
CREATE TABLE `loans` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `code` VARCHAR(20) NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `status` ENUM('borrowed','returned') NOT NULL DEFAULT 'borrowed',
  `loan_days` TINYINT UNSIGNED NOT NULL,
  `borrowed_at` DATETIME NOT NULL,
  `due_at` DATETIME NOT NULL,
  `returned_at` DATETIME NULL DEFAULT NULL,
  `fine` INT UNSIGNED NOT NULL DEFAULT 0,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `loans_code_unique` (`code`),
  KEY `loans_user_id_foreign` (`user_id`),
  CONSTRAINT `loans_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB;

-- ---------- loan_items ----------
CREATE TABLE `loan_items` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `loan_id` BIGINT UNSIGNED NOT NULL,
  `book_id` BIGINT UNSIGNED NOT NULL,
  `qty` TINYINT UNSIGNED NOT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `loan_items_loan_id_foreign` (`loan_id`),
  KEY `loan_items_book_id_foreign` (`book_id`),
  CONSTRAINT `loan_items_loan_id_foreign` FOREIGN KEY (`loan_id`) REFERENCES `loans` (`id`) ON DELETE CASCADE,
  CONSTRAINT `loan_items_book_id_foreign` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`)
) ENGINE=InnoDB;

-- ---------- personal_access_tokens (Laravel Sanctum) ----------
CREATE TABLE `personal_access_tokens` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` VARCHAR(255) NOT NULL,
  `tokenable_id` BIGINT UNSIGNED NOT NULL,
  `name` VARCHAR(255) NOT NULL,
  `token` VARCHAR(64) NOT NULL,
  `abilities` TEXT NULL,
  `last_used_at` TIMESTAMP NULL DEFAULT NULL,
  `expires_at` TIMESTAMP NULL DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT NULL,
  `updated_at` TIMESTAMP NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  KEY `personal_access_tokens_expires_at_index` (`expires_at`)
) ENGINE=InnoDB;

SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- DATA
-- =====================================================

INSERT INTO `users` (`id`,`name`,`email`,`password`,`role`,`created_at`,`updated_at`) VALUES
(1,'Pustakawan Admin','admin@booknest.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','2026-11-01 08:00:00','2026-11-01 08:00:00'),
(2,'Rina Safitri','rina@booknest.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','member','2026-11-01 08:00:00','2026-11-01 08:00:00'),
(3,'Budi Santoso','budi@booknest.test','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','member','2026-11-01 08:00:00','2026-11-01 08:00:00');

INSERT INTO `categories` (`id`,`name`,`slug`,`created_at`,`updated_at`) VALUES
(1,'Fiksi','fiksi','2026-11-01 08:00:00','2026-11-01 08:00:00'),
(2,'Sains','sains','2026-11-01 08:00:00','2026-11-01 08:00:00'),
(3,'Teknologi','teknologi','2026-11-01 08:00:00','2026-11-01 08:00:00'),
(4,'Sejarah','sejarah','2026-11-01 08:00:00','2026-11-01 08:00:00');

-- stok di bawah adalah stok SAAT INI (sudah dikurangi pinjaman aktif)
INSERT INTO `books` (`id`,`title`,`slug`,`author`,`year`,`stock`,`created_at`,`updated_at`) VALUES
(1,'Laskar Pelangi','laskar-pelangi','Andrea Hirata',2005,5,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(2,'Bumi Manusia','bumi-manusia','Pramoedya Ananta Toer',1980,4,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(3,'Sapiens','sapiens','Yuval Noah Harari',2011,3,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(4,'Clean Code','clean-code','Robert C. Martin',2008,2,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(5,'A Brief History of Time','a-brief-history-of-time','Stephen Hawking',1988,3,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(6,'The Pragmatic Programmer','the-pragmatic-programmer','Andrew Hunt & David Thomas',1999,0,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(7,'Cosmos','cosmos','Carl Sagan',1980,4,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(8,'Negeri 5 Menara','negeri-5-menara','A. Fuadi',2009,5,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(9,'Sejarah Indonesia Modern','sejarah-indonesia-modern','M.C. Ricklefs',1981,2,'2026-11-01 08:00:00','2026-11-01 08:00:00'),
(10,'Eloquent JavaScript','eloquent-javascript','Marijn Haverbeke',2011,1,'2026-11-01 08:00:00','2026-11-01 08:00:00');

INSERT INTO `book_category` (`book_id`,`category_id`) VALUES
(1,1),(2,1),(2,4),(3,4),(3,2),(4,3),(5,2),(6,3),(7,2),(8,1),(9,4),(10,3);

INSERT INTO `loans` (`id`,`code`,`user_id`,`status`,`loan_days`,`borrowed_at`,`due_at`,`returned_at`,`fine`,`created_at`,`updated_at`) VALUES
-- sudah kembali, tepat waktu
(1,'LN-20261125-0001',2,'returned',7,'2026-11-25 08:00:00','2026-12-02 08:00:00','2026-12-01 09:00:00',0,'2026-11-25 08:00:00','2026-12-01 09:00:00'),
-- sudah kembali, terlambat 3 hari x 2 buku x 1000
(2,'LN-20261120-0001',3,'returned',7,'2026-11-20 08:30:00','2026-11-27 08:30:00','2026-11-30 10:00:00',6000,'2026-11-20 08:30:00','2026-11-30 10:00:00'),
-- aktif, belum jatuh tempo
(3,'LN-20261201-0001',2,'borrowed',3,'2026-12-01 13:00:00','2026-12-04 13:00:00',NULL,0,'2026-12-01 13:00:00','2026-12-01 13:00:00'),
(4,'LN-20261201-0002',3,'borrowed',7,'2026-12-01 15:00:00','2026-12-08 15:00:00',NULL,0,'2026-12-01 15:00:00','2026-12-01 15:00:00'),
-- aktif, SUDAH TERLAMBAT (untuk tes denda saat return)
(5,'LN-20261125-0002',3,'borrowed',3,'2026-11-25 14:00:00','2026-11-28 14:00:00',NULL,0,'2026-11-25 14:00:00','2026-11-25 14:00:00');

INSERT INTO `loan_items` (`id`,`loan_id`,`book_id`,`qty`,`created_at`,`updated_at`) VALUES
(1,1,1,1,'2026-11-25 08:00:00','2026-11-25 08:00:00'),
(2,1,4,1,'2026-11-25 08:00:00','2026-11-25 08:00:00'),
(3,2,2,1,'2026-11-20 08:30:00','2026-11-20 08:30:00'),
(4,2,3,1,'2026-11-20 08:30:00','2026-11-20 08:30:00'),
(5,3,5,1,'2026-12-01 13:00:00','2026-12-01 13:00:00'),
(6,3,7,2,'2026-12-01 13:00:00','2026-12-01 13:00:00'),
(7,4,6,1,'2026-12-01 15:00:00','2026-12-01 15:00:00'),
(8,4,8,1,'2026-12-01 15:00:00','2026-12-01 15:00:00'),
(9,5,10,2,'2026-11-25 14:00:00','2026-11-25 14:00:00');
