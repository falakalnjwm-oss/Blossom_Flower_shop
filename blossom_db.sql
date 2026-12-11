-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- مضيف: 127.0.0.1
-- وقت الجيل: 11 ديسمبر 2026 الساعة 16:16
-- إصدار الخادم: 10.11.19-MariaDB
-- نسخة PHP: 8.5.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- قاعدة بيانات: `blossom_db`
--

-- --------------------------------------------------------

--
-- بنية الجدول `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('Pending','Processing','Completed','Cancelled') DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_email`, `address`, `total_amount`, `status`, `created_at`) VALUES
(1, 2, 'zahra mubarak', 'zahra@gmail.com', 'hdhjdjkvsf', 210.00, 'Pending', '2026-12-11 13:16:18'),
(2, 3, 'Sara Ahmed', 'sara@example.com', 'Riyadh, Saudi Arabia', 30.00, 'Pending', '2026-12-11 15:16:30'),
(3, 4, 'Nora Ali', 'nora@example.com', 'Jeddah, Saudi Arabia', 20.00, 'Processing', '2026-12-11 15:16:30'),
(4, 5, 'Lama Khalid', 'lama@example.com', 'Dammam, Saudi Arabia', 24.00, 'Completed', '2026-12-11 15:16:30'),
(5, 6, 'Reem Hassan', 'reem@example.com', 'Khobar, Saudi Arabia', 18.00, 'Pending', '2026-12-11 15:16:30'),
(6, 7, 'Maha Omar', 'maha@example.com', 'Riyadh, Saudi Arabia', 25.00, 'Completed', '2026-12-11 15:16:30'),
(7, 8, 'Huda Salem', 'huda@example.com', 'Makkah, Saudi Arabia', 120.00, 'Processing', '2026-12-11 15:16:30'),
(8, 9, 'Dana Faisal', 'dana@example.com', 'Taif, Saudi Arabia', 150.00, 'Pending', '2026-12-11 15:16:30'),
(9, 10, 'Rana Adel', 'rana@example.com', 'Abha, Saudi Arabia', 28.00, 'Completed', '2026-12-11 15:16:30'),
(10, 3, 'Sara Ahmed', 'sara@example.com', 'Riyadh, Saudi Arabia', 110.00, 'Processing', '2026-12-11 15:16:30'),
(11, 4, 'Nora Ali', 'nora@example.com', 'Jeddah, Saudi Arabia', 180.00, 'Pending', '2026-12-11 15:16:30');

-- --------------------------------------------------------

--
-- بنية الجدول `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(150) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `item_total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `quantity`, `unit_price`, `item_total`) VALUES
(1, 1, 9, 'Elegant White Bouquet', 1, 180.00, 180.00),
(2, 1, 1, 'Rose', 2, 15.00, 30.00),
(3, 10, 11, 'Red Rose', 2, 15.00, 30.00),
(4, 11, 12, 'White Lily', 1, 20.00, 20.00),
(5, 4, 13, 'Sunflower', 2, 12.00, 24.00),
(6, 5, 14, 'Pink Tulip', 1, 18.00, 18.00),
(7, 6, 15, 'Purple Orchid', 1, 25.00, 25.00),
(8, 7, 16, 'Red Rose Bouquet', 1, 120.00, 120.00),
(9, 8, 17, 'Mixed Flower Bouquet', 1, 150.00, 150.00),
(10, 9, 18, 'Pink Carnation', 2, 14.00, 28.00),
(11, 10, 19, 'Tulip Bouquet', 1, 110.00, 110.00),
(12, 11, 20, 'Classic Flower Bouquet', 1, 180.00, 180.00);

-- --------------------------------------------------------

--
-- بنية الجدول `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `category` enum('Single Flower','Bouquet') NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `stock` int(10) UNSIGNED DEFAULT 100,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `category`, `price`, `image_path`, `stock`, `created_at`) VALUES
(1, 'Rose', 'Beautiful romantic flower', 'Single Flower', 15.00, 'img/rose.png', 98, '2026-12-11 11:35:22'),
(2, 'Tulip', 'Colorful elegant flower', 'Single Flower', 20.00, 'img/tulip.png', 100, '2026-12-11 11:35:22'),
(3, 'Lily', 'Fresh white flower', 'Single Flower', 25.00, 'img/lily.png', 100, '2026-12-11 11:35:22'),
(4, 'Orchid', 'Luxury flower', 'Single Flower', 30.00, 'img/orchid.png', 100, '2026-12-11 11:35:22'),
(5, 'Carnation', 'Soft beautiful flower', 'Single Flower', 20.00, 'img/carnation.png', 100, '2026-12-11 11:35:22'),
(6, 'Sunflower', 'Bright summer flower', 'Single Flower', 20.00, 'img/sunflower.png', 100, '2026-12-11 11:35:22'),
(7, 'Romantic Rose Bouquet', 'Beautiful romantic rose bouquet', 'Bouquet', 120.00, 'img/roses.png', 50, '2026-12-11 11:35:22'),
(8, 'Spring Tulip Bouquet', 'Colorful tulips with white flowers', 'Bouquet', 150.00, 'img/Tulips.png', 50, '2026-12-11 11:35:22'),
(9, 'Elegant White Bouquet', 'White roses and lilies', 'Bouquet', 180.00, 'img/2F.PNG', 49, '2026-12-11 11:35:22'),
(10, 'Blossom Signature Bouquet', 'Premium mixed flowers', 'Bouquet', 200.00, 'img/Mix.PNG', 50, '2026-12-11 11:35:22'),
(11, 'Red Rose', 'Beautiful red rose.', 'Single Flower', 15.00, 'img/rose.png', 100, '2026-12-11 15:16:30'),
(12, 'White Lily', 'Elegant white lily.', 'Single Flower', 20.00, 'img/lily.png', 100, '2026-12-11 15:16:30'),
(13, 'Sunflower', 'Bright yellow sunflower.', 'Single Flower', 12.00, 'img/sunflower.png', 100, '2026-12-11 15:16:30'),
(14, 'Pink Tulip', 'Lovely pink tulip.', 'Single Flower', 18.00, 'img/tulip.png', 100, '2026-12-11 15:16:30'),
(15, 'Purple Orchid', 'Beautiful purple orchid.', 'Single Flower', 25.00, 'img/orchid.png', 100, '2026-12-11 15:16:30'),
(16, 'Red Rose Bouquet', 'A bouquet of red roses.', 'Bouquet', 120.00, 'img/roses.png', 50, '2026-12-11 15:16:30'),
(17, 'Mixed Flower Bouquet', 'A colorful mixed bouquet.', 'Bouquet', 150.00, 'img/Mix.PNG', 50, '2026-12-11 15:16:30'),
(18, 'Pink Carnation', 'Soft pink carnation.', 'Single Flower', 14.00, 'img/carnation.png', 100, '2026-12-11 15:16:30'),
(19, 'Tulip Bouquet', 'A beautiful tulip bouquet.', 'Bouquet', 110.00, 'img/Tulips.png', 50, '2026-12-11 15:16:30'),
(20, 'Classic Flower Bouquet', 'A classic flower arrangement.', 'Bouquet', 180.00, 'img/2F.PNG', 50, '2026-12-11 15:16:30');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `role` enum('customer','admin') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `phone`, `password_hash`, `created_at`, `role`) VALUES
(1, 'Abrar Al-hariri .', 'falakalnjwm@gmail.com', '0543974358', '$2y$12$ouQ8Ozu77XL/VsH.Uk.e9u3gm.jtSUe444PB2czfbUANBQR3L6ZqO', '2026-12-11 12:03:46', 'admin'),
(2, 'zahra mubarak', 'zahra@gmail.com', '0533333333', '$2y$12$tVnUSp3wBHrOEtIeoajpGOTtXvQx2uheE7q89cQhm6EiFsKGPIdlC', '2026-12-11 13:15:20', 'customer'),
(3, 'Sara Ahmed', 'sara@example.com', '0500000001', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(4, 'Nora Ali', 'nora@example.com', '0500000002', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(5, 'Lama Khalid', 'lama@example.com', '0500000003', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(6, 'Reem Hassan', 'reem@example.com', '0500000004', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(7, 'Maha Omar', 'maha@example.com', '0500000005', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(8, 'Huda Salem', 'huda@example.com', '0500000006', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(9, 'Dana Faisal', 'dana@example.com', '0500000007', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer'),
(10, 'Rana Adel', 'rana@example.com', '0500000008', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igis', '2026-12-11 15:16:30', 'customer');

--
-- Indexes for dumped tables
--

--
-- فهارس للجدول `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- فهارس للجدول `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- فهارس للجدول `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- فهارس للجدول `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- القيود المفروضة على الجداول الملقاة
--

--
-- قيود الجداول `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- قيود الجداول `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
