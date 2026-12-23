-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 23, 2026 lúc 07:48 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `myshop`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `brands`
--

CREATE TABLE `brands` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(2, 'Samsung', 'samsung', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(3, 'Xiaomi', 'xiaomi', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(4, 'Asus', 'asus', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(5, 'Logitech', 'logitech', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `slug` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Điện thoại', 'dien-thoai', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(2, 'Laptop', 'laptop', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(3, 'Máy tính bảng', 'may-tinh-bang', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(4, 'Tai nghe', 'tai-nghe', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(5, 'Phụ kiện', 'phu-kien', NULL, NULL, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `brand_id` int(11) DEFAULT NULL,
  `sku` varchar(50) DEFAULT NULL,
  `name` varchar(200) NOT NULL,
  `slug` varchar(250) DEFAULT NULL,
  `price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_featured` tinyint(4) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `products`
--

INSERT INTO `products` (`id`, `category_id`, `brand_id`, `sku`, `name`, `slug`, `price`, `sale_price`, `quantity`, `image`, `description`, `is_featured`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'SP001', 'iPhone 15', 'iphone-15', 19990000.00, NULL, 10, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(2, 1, 1, 'SP002', 'iPhone 15 Pro', 'iphone-15-pro', 25990000.00, NULL, 8, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(3, 1, 2, 'SP003', 'Samsung Galaxy S24', 'samsung-galaxy-s24', 18990000.00, NULL, 12, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(4, 1, 2, 'SP004', 'Samsung Galaxy A55', 'samsung-galaxy-a55', 9490000.00, NULL, 20, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(5, 1, 3, 'SP005', 'Xiaomi 14', 'xiaomi-14', 17990000.00, NULL, 9, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(6, 1, 3, 'SP006', 'Redmi Note 13', 'redmi-note-13', 4890000.00, NULL, 30, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(7, 2, 1, 'SP007', 'MacBook Air M3', 'macbook-air-m3', 27990000.00, NULL, 7, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(8, 2, 4, 'SP008', 'Asus Vivobook 15', 'asus-vivobook-15', 13990000.00, NULL, 15, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(9, 2, 4, 'SP009', 'Asus ROG Strix G16', 'asus-rog-strix-g16', 32990000.00, NULL, 5, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(10, 2, 4, 'SP010', 'Asus Zenbook 14', 'asus-zenbook-14', 24990000.00, NULL, 6, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(11, 3, 1, 'SP011', 'iPad Air', 'ipad-air', 16990000.00, NULL, 11, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(12, 3, 2, 'SP012', 'Galaxy Tab S9', 'galaxy-tab-s9', 17490000.00, NULL, 8, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(13, 3, 3, 'SP013', 'Xiaomi Pad 6', 'xiaomi-pad-6', 8490000.00, NULL, 14, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(14, 4, 1, 'SP014', 'AirPods Pro 2', 'airpods-pro-2', 5990000.00, NULL, 25, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(15, 4, 2, 'SP015', 'Galaxy Buds2 Pro', 'galaxy-buds2-pro', 3490000.00, NULL, 18, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(16, 4, 5, 'SP016', 'Logitech G435', 'logitech-g435', 1590000.00, NULL, 22, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(17, 5, 5, 'SP017', 'Chuột Logitech G102', 'chuot-logitech-g102', 399000.00, NULL, 50, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(18, 5, 5, 'SP018', 'Bàn phím Logitech K380', 'ban-phim-logitech-k380', 790000.00, NULL, 35, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(19, 5, 2, 'SP019', 'Sạc Samsung 25W', 'sac-samsung-25w', 390000.00, NULL, 40, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31'),
(20, 5, 3, 'SP020', 'Pin dự phòng Xiaomi 20000mAh', 'pin-du-phong-xiaomi-20000mah', 690000.00, NULL, 45, NULL, NULL, 0, 1, '2026-12-23 13:44:31', '2026-12-23 13:44:31');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'customer',
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `password_hash`, `phone`, `address`, `avatar`, `role`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Quản trị viên', 'admin', 'admin@example.com', '$2y$10$6itaE7QcXoFOOcXnev2Bie.tsWeg0z.BCPOviB0Emw3cgUP35HfWi', NULL, NULL, NULL, 'admin', 1, '2026-12-23 13:44:31', '2026-12-23 13:45:55'),
(2, 'Nhân viên', 'staff', 'staff@example.com', '$2y$10$6itaE7QcXoFOOcXnev2Bie.tsWeg0z.BCPOviB0Emw3cgUP35HfWi', NULL, NULL, NULL, 'staff', 1, '2026-12-23 13:44:31', '2026-12-23 13:45:55'),
(3, 'Khách hàng', 'customer', 'customer@example.com', '$2y$10$6itaE7QcXoFOOcXnev2Bie.tsWeg0z.BCPOviB0Emw3cgUP35HfWi', NULL, NULL, NULL, 'customer', 1, '2026-12-23 13:44:31', '2026-12-23 13:45:55');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Chỉ mục cho bảng `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `brand_id` (`brand_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `brands`
--
ALTER TABLE `brands`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `products_ibfk_2` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
