-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 12:05 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `digimart_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '$2y$12$6KHqOrhVggGEDxXm9g3HmOVVQTV3hakDZMtJKUGUHlXS4ZV3Fb3ve', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-libao@gmail.com|127.0.0.1', 'i:2;', 1764491527),
('laravel-cache-libao@gmail.com|127.0.0.1:timer', 'i:1764491527;', 1764491527);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `user_id`, `product_id`, `qty`, `created_at`, `updated_at`) VALUES
(35, 4, 7, 1, '2025-11-29 22:53:21', '2025-11-29 22:53:21'),
(39, 5, 4, 2, '2025-11-30 00:29:50', '2025-11-30 00:29:57'),
(41, 6, 6, 1, '2025-11-30 01:39:26', '2025-11-30 01:39:26'),
(42, 6, 10, 1, '2025-11-30 01:39:40', '2025-11-30 01:39:40');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `created_at`, `updated_at`) VALUES
(1, 'Cameras', 'cameras', '2025-11-29 10:58:41', '2025-11-29 10:58:41'),
(2, 'Cellphones', 'cellphones', '2025-11-29 10:59:39', '2025-11-29 10:59:39'),
(3, 'Laptops', 'laptops', '2025-11-29 11:00:11', '2025-11-29 11:00:11'),
(4, 'Watch', 'watch', '2025-11-29 11:00:30', '2025-11-29 11:00:30'),
(5, 'Tablets', 'tablets', '2025-11-29 11:01:10', '2025-11-29 11:01:10'),
(6, 'Monitors', 'monitors', '2025-11-29 11:01:19', '2025-11-29 11:01:19'),
(7, 'Headphones', 'headphones', '2025-11-29 11:03:30', '2025-11-29 11:03:30'),
(8, 'Cables', 'cables', '2025-11-29 19:24:38', '2025-11-29 19:24:38');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(11, '0001_01_01_000000_create_users_table', 1),
(12, '0001_01_01_000001_create_cache_table', 1),
(13, '0001_01_01_000002_create_jobs_table', 1),
(14, '2025_11_27_171125_create_products_table', 2),
(15, '2025_11_28_140931_create_cart_items_table', 2),
(16, '2025_11_28_155317_create_orders_table', 2),
(17, '2025_11_29_041904_add_profile_fields_to_users_table', 2),
(18, '2025_11_29_060500_add_address_fields_to_users_table', 3),
(19, '2025_11_29_071021_add_google_fields_to_users_table', 4),
(20, '2025_11_29_145527_add_delivery_fee_to_orders_table', 5),
(21, '2025_11_29_145844_add_fee_columns_to_orders_table', 5),
(22, '2025_11_29_162716_add_is_admin_to_users_table', 6),
(23, '2025_11_29_170333_create_categories_table', 7),
(24, '2025_11_29_182734_add_category_id_to_products_table', 8),
(25, '2025_11_30_073440_create_admins_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Processing',
  `items` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`items`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `delivery_fee` decimal(8,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `total`, `status`, `items`, `created_at`, `updated_at`, `delivery_fee`) VALUES
(1, 1, 1499.00, 'Processing', '\"[{\\\"product_id\\\":2,\\\"name\\\":\\\"Wireless Earbuds\\\",\\\"price\\\":\\\"1499.00\\\",\\\"qty\\\":1}]\"', '2025-11-28 21:06:38', '2025-11-28 21:06:38', 0.00),
(2, 1, 13296.00, 'Cancelled', '\"[{\\\"product_id\\\":10,\\\"name\\\":\\\"KD UltraBook\\\",\\\"price\\\":\\\"2199.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":11,\\\"name\\\":\\\"HD Monitor\\\",\\\"price\\\":\\\"7499.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":5,\\\"name\\\":\\\"Sigma F\\\\\\/2 Lens\\\",\\\"price\\\":\\\"1999.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":12,\\\"name\\\":\\\"Smart Fitness Watch\\\",\\\"price\\\":\\\"1599.00\\\",\\\"qty\\\":1}]\"', '2025-11-28 21:54:03', '2025-11-29 06:50:10', 0.00),
(3, 1, 10998.00, 'Processing', '\"[{\\\"product_id\\\":5,\\\"name\\\":\\\"Sigma F\\\\\\/2 Lens\\\",\\\"price\\\":\\\"1999.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 6\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1}]\"', '2025-11-28 22:14:23', '2025-11-28 22:14:23', 0.00),
(4, 1, 39312.00, 'Processing', '\"[{\\\"product_id\\\":4,\\\"name\\\":\\\"Canon EOS 5D Mark II\\\",\\\"price\\\":\\\"2499.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":6,\\\"name\\\":\\\"DSLR Camera\\\",\\\"price\\\":\\\"35499.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":7,\\\"name\\\":\\\"Polaroid OneStep\\\",\\\"price\\\":\\\"1299.00\\\",\\\"qty\\\":1}]\"', '2025-11-28 22:36:41', '2025-11-28 22:36:41', 0.00),
(5, 1, 2014.00, 'Processing', '\"[{\\\"product_id\\\":5,\\\"name\\\":\\\"Sigma F\\\\\\/2 Lens\\\",\\\"price\\\":\\\"1999.00\\\",\\\"qty\\\":1}]\"', '2025-11-28 22:39:54', '2025-11-28 22:39:54', 0.00),
(6, 1, 13012.00, 'Cancelled', '\"[{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 6\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":5,\\\"name\\\":\\\"Sigma F\\\\\\/2 Lens\\\",\\\"price\\\":\\\"1999.00\\\",\\\"qty\\\":2}]\"', '2025-11-28 22:51:54', '2025-11-29 06:49:31', 0.00),
(7, 3, 2514.00, 'Processing', '\"[{\\\"product_id\\\":4,\\\"name\\\":\\\"Canon EOS 5D Mark II\\\",\\\"price\\\":\\\"2499.00\\\",\\\"qty\\\":1}]\"', '2025-11-28 23:14:09', '2025-11-28 23:14:09', 0.00),
(8, 1, 35514.00, 'Processing', '\"[{\\\"product_id\\\":6,\\\"name\\\":\\\"DSLR Camera\\\",\\\"price\\\":\\\"35499.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 06:51:14', '2025-11-29 06:51:14', 0.00),
(9, 1, 1314.00, 'Processing', '\"[{\\\"product_id\\\":7,\\\"name\\\":\\\"Polaroid OneStep\\\",\\\"price\\\":\\\"1299.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 06:52:02', '2025-11-29 06:52:02', 0.00),
(10, 1, 9014.00, 'Processing', '\"[{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 6\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 07:00:39', '2025-11-29 07:00:39', 0.00),
(11, 1, 2514.00, 'Cancelled', '\"[{\\\"product_id\\\":4,\\\"name\\\":\\\"Canon EOS 5D Mark II\\\",\\\"price\\\":\\\"2499.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 07:03:22', '2025-11-29 07:03:44', 0.00),
(12, 1, 11013.00, 'Cancelled', '\"[{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 6\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":5,\\\"name\\\":\\\"Sigma F\\\\\\/2 Lens\\\",\\\"price\\\":\\\"1999.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 08:17:21', '2025-11-29 08:17:48', 0.00),
(13, 1, 82211.00, 'Processing', '\"[{\\\"product_id\\\":6,\\\"name\\\":\\\"DSLR Camera\\\",\\\"price\\\":\\\"35499.00\\\",\\\"qty\\\":2},{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 6\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":10,\\\"name\\\":\\\"KD UltraBook\\\",\\\"price\\\":\\\"2199.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 11:29:35', '2025-11-29 11:29:35', 0.00),
(14, 1, 9014.00, 'Cancelled', '\"[{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 7\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 20:03:03', '2025-11-29 20:22:43', 0.00),
(15, 1, 2514.00, 'Cancelled', '\"[{\\\"product_id\\\":4,\\\"name\\\":\\\"Canon EOS 5D Mark II\\\",\\\"price\\\":\\\"2499.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 20:32:58', '2025-11-29 20:33:32', 0.00),
(16, 4, 44513.00, 'Processing', '\"[{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 7\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":6,\\\"name\\\":\\\"DSLR Camera\\\",\\\"price\\\":\\\"35499.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 22:39:52', '2025-11-29 22:39:52', 0.00),
(17, 4, 3813.00, 'Cancelled', '\"[{\\\"product_id\\\":7,\\\"name\\\":\\\"Polaroid OneStep\\\",\\\"price\\\":\\\"1299.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":4,\\\"name\\\":\\\"Canon EOS 5D Mark II\\\",\\\"price\\\":\\\"2499.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 22:52:03', '2025-11-29 22:52:21', 0.00),
(18, 4, 2014.00, 'Processing', '\"[{\\\"product_id\\\":5,\\\"name\\\":\\\"Sigma F\\\\\\/2 Lens\\\",\\\"price\\\":\\\"1999.00\\\",\\\"qty\\\":1}]\"', '2025-11-29 22:56:33', '2025-11-29 22:56:33', 0.00),
(19, 4, 284007.00, 'Processing', '\"[{\\\"product_id\\\":6,\\\"name\\\":\\\"DSLR Camera\\\",\\\"price\\\":\\\"35499.00\\\",\\\"qty\\\":8}]\"', '2025-11-29 23:22:54', '2025-11-29 23:22:54', 0.00),
(20, 5, 39312.00, 'Cancelled', '\"[{\\\"product_id\\\":4,\\\"name\\\":\\\"Canon EOS 5D Mark II\\\",\\\"price\\\":\\\"2499.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":6,\\\"name\\\":\\\"DSLR Camera\\\",\\\"price\\\":\\\"35499.00\\\",\\\"qty\\\":1},{\\\"product_id\\\":7,\\\"name\\\":\\\"Polaroid OneStep\\\",\\\"price\\\":\\\"1299.00\\\",\\\"qty\\\":1}]\"', '2025-11-30 00:28:34', '2025-11-30 00:29:10', 0.00),
(21, 6, 27012.00, 'Cancelled', '\"[{\\\"product_id\\\":3,\\\"name\\\":\\\"iPhone 7\\\",\\\"price\\\":\\\"8999.00\\\",\\\"qty\\\":3}]\"', '2025-11-30 01:43:02', '2025-11-30 01:43:47', 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('krystallibao44@gmail.com', '$2y$12$/EhAkpRU3sF6.lsPhClDTO.7k04hLYn/3L4GrNkiDGHI3lU1944W2', '2025-11-29 07:48:24'),
('libao@gmail.com', '$2y$12$GheABgtfFZq2QKdmj8o5PuHvJ9duETeu4ibHYevGE.a4Ir.QKnkP2', '2025-11-29 08:03:21');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category_id`, `price`, `stock`, `image`, `description`, `created_at`, `updated_at`) VALUES
(3, 'iPhone 7', 2, 8999.00, 499, 'images/product-3.png', 'A sleek smartphone featuring a 4.7-inch Retina display, smooth performance, and premium design. Perfect for everyday communication and multimedia use.', NULL, '2025-11-29 19:32:37'),
(4, 'Canon EOS 5D Mark II', 1, 2499.00, 500, 'images/product-4.png', 'A professional full-frame DSLR camera known for excellent low-light performance, sharp image quality, and durability. Popular among photographers and videographers..', NULL, '2025-11-29 11:02:23'),
(5, 'Sigma F/2 Lens', 1, 1999.00, 500, 'images/product-5.png', 'A premium wide-angle zoom lens known for exceptional sharpness and low-light performance. Ideal for portraits, landscapes, and professional video shooting.', NULL, '2025-11-29 11:02:36'),
(6, 'DSLR Camera', 1, 35499.00, 500, 'images/product-6.png', 'Professional DSLR camera for photography lovers.', NULL, '2025-11-29 11:02:55'),
(7, 'Polaroid OneStep', 1, 1299.00, 500, 'images/product-7.png', 'A modern instant film camera inspired by the classic Polaroid design.\r\nEasy to use, perfect for capturing vintage-style instant photos.', NULL, '2025-11-29 11:03:08'),
(8, 'Sony Headphone', 7, 25999.00, 500, 'images/product-8.png', 'High-quality over-ear headphones designed for comfort and immersive audio.\r\nPerfect for music lovers, gamers, and studio monitoring.', NULL, '2025-11-29 11:03:48'),
(9, 'Tablet Pro 11', 5, 18999.00, 500, 'images/product-9.png', 'Premium 11-inch tablet for work and entertainment.', NULL, '2025-11-29 11:04:01'),
(10, 'KD UltraBook', 3, 2199.00, 500, 'images/product-11.png', 'A sleek and lightweight laptop designed for everyday productivity.\r\nFeatures a modern slim design, full keyboard, and wide display suitable for work, school, and online tasks.', NULL, '2025-11-29 11:04:13'),
(11, 'HD Monitor', 6, 7499.00, 500, 'images/product-12.png', 'A sleek Full HD LED desktop monitor designed for productivity, school, work, and entertainment.\r\nFeatures a slim bezel and clear high-definition display.', NULL, '2025-11-29 11:04:26'),
(12, 'Smart Fitness Watch', 4, 1599.00, 500, 'images/product-13.png', 'A stylish fitness smartwatch with heart-rate tracking, step monitoring, sleep analysis, and mobile notifications.', NULL, '2025-11-29 11:04:36');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('0Is5Fky4fLXgVlpAYFe3ExX3mPIWv2IrK8dr1Kuv', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiRjV0dFVpUEh0c1dvNkxkVllPTXl3a2RBV1p2R0prdjJNQm85YlRwdSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hdXRoL2dvb2dsZSI7czo1OiJyb3V0ZSI7Tjt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbiI7fXM6NToic3RhdGUiO3M6NDA6IlN4S0R5TzVWMnJjNXN6dGJwQjR2TUtuNTdzNTdydEFpUzVFQW51NloiO30=', 1764491143),
('O4BpjtFxbph2Vqfa4d28LAHMll5pLqJeJFXArQq9', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRlljeGc5Zjd3ZXdBTTZYV0pLTXllUUJrUmJGZzVKaTM2OEhCbEVjaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9sb2dpbiI7czo1OiJyb3V0ZSI7czoxMToiYWRtaW4ubG9naW4iO319', 1764496796);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `birthdate` date DEFAULT NULL,
  `address_line` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `province` varchar(255) DEFAULT NULL,
  `zip` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `google_id` varchar(255) DEFAULT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `birthdate`, `address_line`, `city`, `province`, `zip`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `google_id`, `avatar`, `is_admin`) VALUES
(3, 'Lycha Mae Alambra Rivera', 'riveralychamaealambra@gmail.com', '09307917939', '2005-04-23', 'Purok 3, Concepcion', 'Rosario', 'La Union', '2506', NULL, '$2y$12$2RQnGpEG2D4taJ16/bcw8e4tAfkn.42U19Efn4kbtOBpaxBRYEcF2', NULL, '2025-11-28 23:12:54', '2025-11-29 22:02:31', NULL, NULL, 0),
(4, 'Lycha Mae Rivera', 'riveralychamae@gmail.com', '09307917939', '2005-04-23', 'Purok 3, Concepcion', 'Rosario', 'La Union', '2506', NULL, '$2y$12$4Th9Tl0WdhXAjLzdTr7QPujzwPXwPXhz835Gf4bqIdeUF5ocarPei', NULL, '2025-11-29 22:32:26', '2025-11-29 22:50:07', NULL, NULL, 0),
(5, 'LIBAO KRYSTAL GLO G.', 'krystallibao44@gmail.com', '09307917939', '2005-04-23', 'Purok 3, wala lang', 'Rosario', 'La Union', '2506', NULL, '$2y$12$4mzoPXU9FoPZXvJunKff8OTAvbQecR/sTtu7/cB0TLtzuJS5RAwBS', NULL, '2025-11-30 00:26:03', '2025-11-30 01:59:43', NULL, NULL, 0),
(6, 'KRYSTAL GRACIA', 'krystallibao@gmail.com', '09307917939', '2005-04-23', 'Purok 3, Concepcion', 'uep', 'La Union', '2506', NULL, '$2y$12$3oVXNES6VrBpyg7nT1pHXOHMeZD6YW9KUvpsjjKKRwfGZJcPLm/VG', NULL, '2025-11-30 01:38:09', '2025-11-30 01:44:28', NULL, NULL, 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_user_id_foreign` (`user_id`),
  ADD KEY `cart_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
