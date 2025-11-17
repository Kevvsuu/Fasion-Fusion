-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 03, 2025 at 04:22 PM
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
(7, 'Longsleeve', 'male', 'top'),
(8, 'Muscle Tees', 'male', 'top'),
(9, 'Pants', 'male', 'bottom'),
(10, 'Shorts', 'male', 'bottom'),
(11, 'Croptop', 'female', 'top'),
(22, 'Longsleeve', 'female', 'top');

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

--
-- Dumping data for table `favorite_items`
--

INSERT INTO `favorite_items` (`id`, `user_id`, `item_id`, `created_at`) VALUES
(44, 7, 12, '2025-09-03 14:19:44');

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
(5, 'CROPTOP(PINK)', 1, 123333.00, 'uploads/1756724734_CROPTOP(PINK).png', 2, '2025-09-01 11:05:34'),
(6, 'SHORT(BLUE)', 5, 231321.00, 'uploads/1756724775_SHORT(BLUE).png', 0, '2025-09-01 11:06:15'),
(9, 'LONGSLEEVE(CREAM)', 22, 1231323.00, 'uploads/1756903048_LONGSLEEVE(CREAM).png', 0, '2025-09-03 12:37:28'),
(11, 'BLACK', 8, 123123.00, 'uploads/1756908181_BLACK.png', 0, '2025-09-03 14:03:01'),
(12, 'PANTS(LIGHTDENIM)', 10, 23434324.00, 'uploads/1756908208_PANTS(LIGHTDENIM).png', 2, '2025-09-03 14:03:28');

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

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `item_id`, `user_id`, `outfit_combination`, `sold_at`) VALUES
(7, 5, NULL, NULL, '2025-09-01 11:19:40'),
(9, 6, NULL, NULL, '2025-09-03 12:19:40'),
(12, 9, NULL, NULL, '2025-09-03 13:09:01'),
(13, 5, NULL, NULL, '2025-09-03 13:22:21'),
(16, 5, NULL, NULL, '2025-09-03 13:38:19'),
(17, 9, NULL, NULL, '2025-09-03 13:38:20'),
(18, 6, NULL, NULL, '2025-09-03 13:38:22'),
(19, 11, NULL, NULL, '2025-09-03 14:06:07'),
(20, 12, NULL, NULL, '2025-09-03 14:06:08'),
(21, 5, NULL, NULL, '2025-09-03 14:06:11'),
(22, 9, NULL, NULL, '2025-09-03 14:06:13'),
(23, 6, NULL, NULL, '2025-09-03 14:06:14'),
(24, 11, NULL, NULL, '2025-09-03 14:17:45'),
(25, 12, NULL, NULL, '2025-09-03 14:17:47'),
(26, 5, NULL, NULL, '2025-09-03 14:17:48'),
(27, 9, NULL, NULL, '2025-09-03 14:17:50'),
(28, 6, NULL, NULL, '2025-09-03 14:17:52'),
(29, 5, NULL, NULL, '2025-09-03 14:20:08'),
(30, 12, NULL, NULL, '2025-09-03 14:20:10');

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
(28, 7, 5, NULL, '1', '2025-09-03 14:19:40');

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
(7, 'altheabitch', 'althea@gmail.com', 'althea', '$2y$10$69kqQGt0KS.mCz1w9/VVg..zssv5jcFEzkz3bAahfokZiZHT12RlO', 'user');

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `saved_outfits`
--
ALTER TABLE `saved_outfits`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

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
