SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+03:00";

CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `movies` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `genre` varchar(50) NOT NULL,
  `duration` int(11) NOT NULL,
  `poster_path` varchar(255) NOT NULL DEFAULT 'uploads/default_poster.jpg',
  `showtime` datetime NOT NULL,
  `hall_name` varchar(50) NOT NULL,
  `price` decimal(8,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) NOT NULL,
  `movie_id` int(11) NOT NULL,
  `seat_code` varchar(5) NOT NULL,
  `customer_note` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_movie_seat` (`movie_id`, `seat_code`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `fk_res_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_res_movie` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `role`) VALUES
(1, 'Sistem Yoneticisi', 'admin@novascreen.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
(2, 'Ahmet Yilmaz', 'ahmet@novascreen.test', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'user');

INSERT INTO `movies` (`id`, `title`, `genre`, `duration`, `poster_path`, `showtime`, `hall_name`, `price`) VALUES
(1, 'Yildizlararasi Yolculuk', 'Bilim Kurgu', 148, 'uploads/default_poster.jpg', '2026-12-25 19:30:00', 'Salon 1 (IMAX)', 180.00),
(2, 'Karanlik Golgeler', 'Gerilim', 115, 'uploads/default_poster.jpg', '2026-12-25 21:00:00', 'Salon 2', 150.00),
(3, 'Son Kahkaha', 'Komedi', 102, 'uploads/default_poster.jpg', '2026-12-26 17:00:00', 'Salon 3', 140.00);

INSERT INTO `reservations` (`user_id`, `movie_id`, `seat_code`, `customer_note`) VALUES
(2, 1, 'B3', 'Gozluklu giris yapacagim'),
(2, 1, 'B4', NULL),
(2, 2, 'A1', 'Ogrenci bileti');