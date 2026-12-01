-- NusantaFest 2026 - Initial Database Structure & Seed Data
-- Timezone: Asia/Jakarta (UTC+07:00)

SET NAMES utf8mb4;
SET time_zone = '+07:00';

DROP TABLE IF EXISTS `orders`;
DROP TABLE IF EXISTS `concert_tickets`;
DROP TABLE IF EXISTS `concerts`;
DROP TABLE IF EXISTS `venue_sections`;
DROP TABLE IF EXISTS `venues`;
DROP TABLE IF EXISTS `artists`;
DROP TABLE IF EXISTS `users`;

CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL UNIQUE,
  `password` varchar(255) NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `artists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(15) NOT NULL UNIQUE,
  `genre` varchar(100) NOT NULL,
  `photo_url` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `venues` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `capacity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `venue_sections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `venue_id` bigint(20) unsigned NOT NULL,
  `name` varchar(100) NOT NULL,
  `capacity` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`venue_id`) REFERENCES `venues`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `concerts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `stage_label` varchar(100) NOT NULL,
  `main_artist_id` bigint(20) unsigned NOT NULL,
  `opening_artist_id` bigint(20) unsigned NOT NULL,
  `venue_id` bigint(20) unsigned NOT NULL,
  `concert_datetime` datetime NOT NULL,
  `status` enum('Upcoming','Ongoing','Finished') NOT NULL DEFAULT 'Upcoming',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`main_artist_id`) REFERENCES `artists`(`id`),
  FOREIGN KEY (`opening_artist_id`) REFERENCES `artists`(`id`),
  FOREIGN KEY (`venue_id`) REFERENCES `venues`(`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `concert_tickets` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `concert_id` bigint(20) unsigned NOT NULL,
  `venue_section_id` bigint(20) unsigned NOT NULL,
  `currency` varchar(10) NOT NULL DEFAULT 'IDR',
  `price` decimal(14,2) NOT NULL,
  `quota` int(11) NOT NULL,
  `remaining_quota` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`concert_id`) REFERENCES `concerts`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`venue_section_id`) REFERENCES `venue_sections`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `concert_ticket_id` bigint(20) unsigned NOT NULL,
  `order_reference` varchar(50) NOT NULL UNIQUE,
  `quantity` int(11) NOT NULL,
  `subtotal_amount` decimal(14,2) NOT NULL,
  `service_fee` decimal(14,2) NOT NULL,
  `total_amount` decimal(14,2) NOT NULL,
  `payment_status` enum('PENDING','PAID','EXPIRED') NOT NULL DEFAULT 'PENDING',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`concert_ticket_id`) REFERENCES `concert_tickets`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Seed Users (Password: "password")
INSERT INTO `users` (`id`, `name`, `email`, `password`, `is_admin`) VALUES
(1, 'Festival Director', 'admin@nusantafest.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 1),
(2, 'Rina Kartika', 'rina@nusantafest.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0),
(3, 'Dimas Pratama', 'dimas@nusantafest.id', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 0);

-- Seed Artists
INSERT INTO `artists` (`id`, `name`, `code`, `genre`, `photo_url`) VALUES
(1, 'Sheila On 7', 'SO7', 'Pop Rock', 'https://api.dicebear.com/7.x/initials/svg?seed=SO7&backgroundColor=1e3a8a'),
(2, 'Tulus', 'TLS', 'Pop Jazz', 'https://api.dicebear.com/7.x/initials/svg?seed=TLS&backgroundColor=047857'),
(3, 'Hindia', 'HND', 'Alternative Indie', 'https://api.dicebear.com/7.x/initials/svg?seed=HND&backgroundColor=b45309'),
(4, 'Nadin Amizah', 'NDN', 'Folk Pop', 'https://api.dicebear.com/7.x/initials/svg?seed=NDN&backgroundColor=7e22ce'),
(5, 'Dewa 19', 'D19', 'Classic Rock', 'https://api.dicebear.com/7.x/initials/svg?seed=D19&backgroundColor=be123c'),
(6, 'Barasuara', 'BRS', 'Indie Rock', 'https://api.dicebear.com/7.x/initials/svg?seed=BRS&backgroundColor=0f766e');

-- Seed Venues ( sengaja tidak urut abjad di SQL untuk menguji ORDER BY name ASC )
INSERT INTO `venues` (`id`, `name`, `city`, `capacity`) VALUES
(1, 'Stadion Madya GBK', 'Jakarta', 9000),
(2, 'Garuda Wisnu Kencana Cultural Park', 'Badung, Bali', 12000),
(3, 'Eldorado Dome', 'Bandung', 5000);

-- Seed Venue Sections
INSERT INTO `venue_sections` (`id`, `venue_id`, `name`, `capacity`) VALUES
(1, 1, 'Festival Standing', 6000),
(2, 1, 'VIP Tribune', 2500),
(3, 1, 'VVIP Lounge', 500),
(4, 2, 'General Admission', 9000),
(5, 2, 'VIP Cliffside', 2500),
(6, 2, 'VVIP Royal', 500),
(7, 3, 'Festival A', 3000),
(8, 3, 'VIP Seated', 1500),
(9, 3, 'VVIP Balcony', 500);

-- Seed Concerts ( sengaja tidak urut tanggal di SQL untuk menguji ORDER BY concert_datetime ASC )
INSERT INTO `concerts` (`id`, `stage_label`, `main_artist_id`, `opening_artist_id`, `venue_id`, `concert_datetime`, `status`) VALUES
(1, 'Day 2 - Nusantara Stage', 5, 6, 1, '2026-08-16 19:30:00', 'Upcoming'),
(2, 'Day 1 - Opening Night', 1, 4, 3, '2026-08-15 18:30:00', 'Upcoming'),
(3, 'Day 3 - Sunset Finale', 2, 3, 2, '2026-08-17 17:00:00', 'Upcoming');

-- Seed Concert Tickets
INSERT INTO `concert_tickets` (`id`, `concert_id`, `venue_section_id`, `currency`, `price`, `quota`, `remaining_quota`) VALUES
(1, 2, 7, 'IDR', 350000, 3000, 2850),
(2, 2, 8, 'IDR', 750000, 1500, 1420),
(3, 2, 9, 'IDR', 1500000, 500, 480),
(4, 1, 1, 'IDR', 450000, 6000, 5600),
(5, 1, 2, 'IDR', 950000, 2500, 2300),
(6, 1, 3, 'IDR', 2000000, 500, 450),
(7, 3, 4, 'IDR', 400000, 9000, 8700),
(8, 3, 5, 'IDR', 850000, 2500, 2400),
(9, 3, 6, 'IDR', 1800000, 500, 490);

-- Seed Sample Orders (Untuk verifikasi metrik Total Paid Tickets & Total Revenue)
-- Paid tickets = 150 + 80 + 20 + 400 = 650 tiket
-- Paid revenue = 55,125,000 + 63,000,000 + 31,500,000 + 189,000,000 = 338,625,000
INSERT INTO `orders` (`id`, `user_id`, `concert_ticket_id`, `order_reference`, `quantity`, `subtotal_amount`, `service_fee`, `total_amount`, `payment_status`) VALUES
(1, 2, 1, 'NF-260801-0001', 150, 52500000, 2625000, 55125000, 'PAID'),
(2, 3, 2, 'NF-260801-0002', 80, 60000000, 3000000, 63000000, 'PAID'),
(3, 2, 3, 'NF-260801-0003', 20, 30000000, 1500000, 31500000, 'PAID'),
(4, 3, 4, 'NF-260801-0004', 400, 180000000, 9000000, 189000000, 'PAID'),
(5, 2, 5, 'NF-260802-0005', 50, 47500000, 2375000, 49875000, 'PENDING'),
(6, 3, 6, 'NF-260802-0006', 10, 20000000, 1000000, 21000000, 'EXPIRED');
