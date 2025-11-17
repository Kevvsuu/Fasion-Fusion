-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Oct 24, 2025 at 02:13 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fashionfusion`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `type` enum('top','bottom') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `gender`, `type`) VALUES
(1, 'Croptop', 'female', 'top'),
(2, 'Sleeveless', 'female', 'top'),
(3, 'Shirt', 'female', 'top'),
(4, 'Pants', 'female', 'bottom'),
(5, 'Short', 'female', 'bottom'),
(6, 'Skirt', 'female', 'bottom'),
(7, 'Shirt', 'male', 'top'),
(8, 'Muscle Tees', 'male', 'top'),
(9, 'Pants', 'male', 'bottom'),
(10, 'Shorts', 'male', 'bottom');

-- --------------------------------------------------------

--
-- Table structure for table `favorite_items`
--

CREATE TABLE `favorite_items` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `item_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `stock` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`id`, `name`, `category_id`, `price`, `image_path`, `stock`, `created_at`) VALUES
(135, 'GRAY SQUARE NECK SHIRT', 3, 190.00, 'uploads/1761196460_9.png', 1, '2025-10-22 21:14:20'),
(136, 'BROWN V NECK SHIRT', 3, 200.00, 'uploads/1761196537_8.png', 1, '2025-10-22 21:15:37'),
(137, 'STRIPES HALTER NECK', 2, 170.00, 'uploads/1761196595_18.png', 1, '2025-10-22 21:16:35'),
(138, 'BLUE RETRO CROPTOP', 1, 180.00, 'uploads/1761196623_1.png', 1, '2025-10-22 21:17:03'),
(139, 'WHITE SELF TIE STRING SLEEVELESS', 2, 280.00, 'uploads/1761196665_40.png', 1, '2025-10-22 21:17:45'),
(140, 'STRIPES BLACK POLO SHIRT', 3, 230.00, 'uploads/1761196695_43.png', 0, '2025-10-22 21:18:15'),
(141, 'RED SIDE SHOULDER ', 2, 260.00, 'uploads/1761196740_34.png', 1, '2025-10-22 21:19:00'),
(142, 'WHITE WIDE LEG CARGO PANTS', 4, 350.00, 'uploads/1761196783_1.png', 1, '2025-10-22 21:19:43'),
(143, 'HIGH WAIST DENIM FLARE PANTS', 4, 380.00, 'uploads/1761196819_2.png', 1, '2025-10-22 21:20:19'),
(144, 'WHITE CARGO SKIRT', 6, 400.00, 'uploads/1761196846_22.png', 1, '2025-10-22 21:20:46'),
(145, 'HIGH WAIST DENIM SKIRT WITH SLIT ', 6, 350.00, 'uploads/1761196882_35.png', 1, '2025-10-22 21:21:22'),
(146, 'CHERRY HIGH WAIST DENIM SHORT', 5, 280.00, 'uploads/1761196916_32.png', 1, '2025-10-22 21:21:56'),
(147, 'HIGH WAIST DARK DENIM SHORT', 5, 290.00, 'uploads/1761196954_38.png', 1, '2025-10-22 21:22:34'),
(148, 'HIGH WAIST CREAM SHORT', 5, 300.00, 'uploads/1761196985_13.png', 1, '2025-10-22 21:23:05'),
(149, 'GREEN V NECK SLEEVELESS', 8, 280.00, 'uploads/1761197037_1.png', 1, '2025-10-22 21:23:57'),
(150, 'BLUE STRIPES POLO LONGSLEEVES', 7, 350.00, 'uploads/1761197085_18.png', 1, '2025-10-22 21:24:45'),
(151, 'CREAM POLO ', 7, 300.00, 'uploads/1761197111_20.png', 1, '2025-10-22 21:25:11'),
(152, 'DARK DENIM PANTS', 9, 350.00, 'uploads/1761197165_1.png', 1, '2025-10-22 21:26:05'),
(153, 'BLACK TROUSER PANTS', 9, 380.00, 'uploads/1761197193_5.png', 1, '2025-10-22 21:26:33'),
(154, 'GREEN TIE STRING SHORT', 10, 280.00, 'uploads/1761197228_14.png', 1, '2025-10-22 21:27:08'),
(155, 'BROWN CARGO SHORT', 10, 280.00, 'uploads/1761197253_18.png', 1, '2025-10-22 21:27:33');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expiry` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_resets`
--

INSERT INTO `password_resets` (`id`, `user_id`, `token`, `expiry`, `used`, `created_at`) VALUES
(1, 9, 'e70784e07bfcb3c054c77273c079d590694ad87184b1cb2e1b65e3bbc55c84a9', '2025-10-24 15:09:38', 0, '2025-10-24 12:08:45');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `item_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `outfit_combination` text DEFAULT NULL,
  `sold_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `saved_outfits`
--

CREATE TABLE `saved_outfits` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `top_item_id` int(11) DEFAULT NULL,
  `bottom_item_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `saved_outfits`
--

INSERT INTO `saved_outfits` (`id`, `user_id`, `top_item_id`, `bottom_item_id`, `name`, `created_at`) VALUES
(56, 7, 140, 148, 'test', '2025-10-23 14:50:42');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `full_name`, `password`, `role`) VALUES
(3, 'admin', 'admin@fashionfusion.com', 'Administrator', 'admin123', 'admin'),
(4, 'user1', 'user1@example.com', 'Sample User', 'user123', 'user'),
(6, 'kevin', 'kevin@gmail.com', 'kevin tolentino', '$2y$10$qV.yCIcURjRYMx5x8fXxMOVXYiKT/p/2Yto58k3.BSuEXMyBmZxNu', 'user'),
(7, 'altheabitch', 'althea@gmail.com', 'althea', '$2y$10$69kqQGt0KS.mCz1w9/VVg..zssv5jcFEzkz3bAahfokZiZHT12RlO', 'user'),
(8, 'dandan', 'dandan@gmail.com', 'daniel filipe', '$2y$10$nyv5f4V/dO8mfFc0e80tJOnv6huec8olJd/nrpY61wdiAHvFI9N1C', 'user'),
(9, 'kevsu', 'kevintolentino1821@gmail.com', 'kevin tolentino', '$2y$10$SXegXBF6CEbqxMIp2nsMve5Yu46A1NybOpWJ2XCZejDspAGGSnbwy', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `favorite_items`
--
ALTER TABLE `favorite_items`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_favorite` (`user_id`,`item_id`),
  ADD KEY `item_id` (`item_id`);

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user` (`user_id`),
  ADD KEY `idx_token` (`token`),
  ADD KEY `idx_expiry` (`expiry`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD KEY `item_id` (`item_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `saved_outfits`
--
ALTER TABLE `saved_outfits`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `top_item_id` (`top_item_id`),
  ADD KEY `bottom_item_id` (`bottom_item_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `favorite_items`
--
ALTER TABLE `favorite_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=156;

--
-- AUTO_INCREMENT for table `password_resets`
--
ALTER TABLE `password_resets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `saved_outfits`
--
ALTER TABLE `saved_outfits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `favorite_items`
--
ALTER TABLE `favorite_items`
  ADD CONSTRAINT `favorite_items_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `favorite_items_ibfk_2` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`);

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`);

--
-- Constraints for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD CONSTRAINT `password_resets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_ibfk_1` FOREIGN KEY (`item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `sales_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `saved_outfits`
--
ALTER TABLE `saved_outfits`
  ADD CONSTRAINT `saved_outfits_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `saved_outfits_ibfk_2` FOREIGN KEY (`top_item_id`) REFERENCES `items` (`id`),
  ADD CONSTRAINT `saved_outfits_ibfk_3` FOREIGN KEY (`bottom_item_id`) REFERENCES `items` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
