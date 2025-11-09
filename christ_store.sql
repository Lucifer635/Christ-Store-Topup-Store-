-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 09, 2025 at 02:32 PM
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
-- Database: `christ_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
-- Table structure for table `carts`
--

CREATE TABLE `carts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `carts`
--

INSERT INTO `carts` (`id`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(2, 2, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(3, 3, '2025-11-08 07:33:30', '2025-11-08 07:33:30'),
(4, 4, '2025-11-09 04:34:14', '2025-11-09 04:34:14');

-- --------------------------------------------------------

--
-- Table structure for table `cart_items`
--

CREATE TABLE `cart_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart_items`
--

INSERT INTO `cart_items` (`id`, `cart_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(2, 1, 22, 1, '2025-11-08 08:40:52', '2025-11-08 08:40:52');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`, `updated_at`) VALUES
(1, 'Diamonds', 'diamonds', NULL, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(2, 'UC', 'uc', NULL, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(3, 'Genesis Crystals', 'genesis-crystals', NULL, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(4, 'VP', 'vp', NULL, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(5, 'CP', 'cp', NULL, '2025-11-08 07:30:27', '2025-11-08 07:30:27');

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
-- Table structure for table `games`
--

CREATE TABLE `games` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `developer` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `games`
--

INSERT INTO `games` (`id`, `name`, `slug`, `developer`, `description`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Mobile Legends', 'mobile-legends', 'Moonton', 'Mobile Legends: Bang Bang adalah game MOBA 5v5 yang dirancang untuk pemain mobile.', 'games/djXKFLtGjfk941EFtHesmuOvqNvIzL2TYM8Mazy9.png', 1, '2025-11-08 07:30:27', '2025-11-08 07:31:38'),
(2, 'Free Fire', 'free-fire', 'Garena', 'Free Fire adalah game battle royale yang seru dan mendebarkan.', 'games/vMeknuoNsOyH1sv0R8UeF2RnZpNb4uU8ytqnd2Pk.jpg', 1, '2025-11-08 07:30:27', '2025-11-09 04:42:00'),
(3, 'PUBG Mobile', 'pubg-mobile', 'Tencent', 'PlayerUnknown\'s Battlegrounds Mobile - pengalaman battle royale terbaik di mobile.', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(4, 'Genshin Impact', 'genshin-impact', 'miHoYo', 'Game action RPG open-world yang menakjubkan dengan grafis memukau.', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(5, 'Valorant', 'valorant', 'Riot Games', 'Tactical shooter 5v5 karakter-based dari Riot Games.', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(6, 'Call of Duty Mobile', 'call-of-duty-mobile', 'Activision', 'Pengalaman Call of Duty klasik dalam genggaman Anda.', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27');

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
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_11_07_181804_add_role_to_users_table', 1),
(5, '2025_11_07_183543_create_categories_table', 1),
(6, '2025_11_07_183551_create_games_table', 1),
(7, '2025_11_07_183558_create_promo_codes_table', 1),
(8, '2025_11_07_183606_create_products_table', 1),
(9, '2025_11_07_183612_create_carts_table', 1),
(10, '2025_11_07_183617_create_cart_items_table', 1),
(11, '2025_11_07_183622_create_orders_table', 1),
(12, '2025_11_07_183628_create_order_items_table', 1),
(13, '2025_11_07_183634_create_transactions_table', 1),
(14, '2025_11_07_184417_update_games_table_add_default_description', 1),
(15, '2025_11_07_200931_add_payment_proof_to_transactions_table', 1),
(16, '2025_11_07_202440_fix_transactions_status_enum', 1),
(17, '2025_11_08_140602_add_game_account_id_to_orders_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_code` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `game_account_id` varchar(255) DEFAULT NULL,
  `game_account_name` varchar(255) DEFAULT NULL,
  `game_server` varchar(255) DEFAULT NULL,
  `promo_code_id` bigint(20) UNSIGNED DEFAULT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `order_code`, `user_id`, `game_account_id`, `game_account_name`, `game_server`, `promo_code_id`, `subtotal`, `discount`, `total`, `status`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'ORD17626160683', 3, '12313131', 'alek', '2312', 1, 200000.00, 20000.00, 180000.00, 'completed', 'yg cepet mas', '2025-11-08 07:34:28', '2025-11-08 07:34:59'),
(2, 'ORD17626917824', 4, '51243612', 'alek ganteng', NULL, 1, 150000.00, 15000.00, 135000.00, 'completed', 'tolong cepat ya mas', '2025-11-09 04:36:22', '2025-11-09 04:38:58');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 10, 20000.00, '2025-11-08 07:34:28', '2025-11-08 07:34:28'),
(2, 2, 22, 1, 150000.00, '2025-11-09 04:36:22', '2025-11-09 04:36:22');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `game_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `item_code` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `game_id`, `category_id`, `name`, `description`, `price`, `stock`, `item_code`, `image`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '86 Diamonds', 'Top up 86 Diamonds for Mobile Legends', 20000.00, 100, 'ML86', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(2, 1, 1, '172 Diamonds', 'Top up 172 Diamonds for Mobile Legends', 40000.00, 100, 'ML172', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(3, 1, 1, '257 Diamonds', 'Top up 257 Diamonds for Mobile Legends', 60000.00, 100, 'ML257', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(4, 1, 1, '344 Diamonds', 'Top up 344 Diamonds for Mobile Legends', 80000.00, 100, 'ML344', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(5, 1, 1, '429 Diamonds', 'Top up 429 Diamonds for Mobile Legends', 100000.00, 100, 'ML429', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(6, 2, 2, '50 UC', 'Top up 50 UC for Free Fire', 15000.00, 100, 'FF50', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(7, 2, 2, '100 UC', 'Top up 100 UC for Free Fire', 30000.00, 100, 'FF100', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(8, 2, 2, '310 UC', 'Top up 310 UC for Free Fire', 75000.00, 100, 'FF310', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(9, 2, 2, '520 UC', 'Top up 520 UC for Free Fire', 120000.00, 100, 'FF520', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(10, 3, 2, '60 UC', 'Top up 60 UC for PUBG Mobile', 18000.00, 100, 'PUBG60', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(11, 3, 2, '325 UC', 'Top up 325 UC for PUBG Mobile', 90000.00, 100, 'PUBG325', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(12, 3, 2, '660 UC', 'Top up 660 UC for PUBG Mobile', 180000.00, 100, 'PUBG660', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(13, 4, 3, '60 Genesis Crystals', 'Top up 60 Genesis Crystals for Genshin Impact', 25000.00, 100, 'GI60', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(14, 4, 3, '330 Genesis Crystals', 'Top up 330 Genesis Crystals for Genshin Impact', 125000.00, 100, 'GI330', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(15, 4, 3, '1090 Genesis Crystals', 'Top up 1090 Genesis Crystals for Genshin Impact', 375000.00, 100, 'GI1090', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(16, 5, 4, '125 VP', 'Top up 125 VP for Valorant', 20000.00, 100, 'VAL125', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(17, 5, 4, '420 VP', 'Top up 420 VP for Valorant', 60000.00, 100, 'VAL420', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(18, 5, 4, '700 VP', 'Top up 700 VP for Valorant', 100000.00, 100, 'VAL700', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(19, 6, 5, '80 CP', 'Top up 80 CP for Call of Duty Mobile', 15000.00, 100, 'COD80', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(20, 6, 5, '400 CP', 'Top up 400 CP for Call of Duty Mobile', 75000.00, 100, 'COD400', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(21, 6, 5, '1000 CP', 'Top up 1000 CP for Call of Duty Mobile', 180000.00, 100, 'COD1000', NULL, 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(22, 2, 1, '1080 Diamond', 'dm ff', 150000.00, 50, 'FF1080', NULL, 1, '2025-11-08 08:07:07', '2025-11-08 08:07:07'),
(23, 1, 1, '1 Diamond', 'diamond ml', 1000.00, 51, 'ML1', 'products/sQAl0ekf2D0ICD0OeSKMRvh0ZCdCl2SBoKyp0RxI.jpg', 1, '2025-11-09 04:43:26', '2025-11-09 04:43:26');

-- --------------------------------------------------------

--
-- Table structure for table `promo_codes`
--

CREATE TABLE `promo_codes` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `code` varchar(255) NOT NULL,
  `type` enum('percentage','fixed') NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `min_order` decimal(10,2) DEFAULT NULL,
  `max_uses` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `valid_from` datetime NOT NULL,
  `valid_until` datetime NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `promo_codes`
--

INSERT INTO `promo_codes` (`id`, `code`, `type`, `value`, `min_order`, `max_uses`, `used_count`, `valid_from`, `valid_until`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'WELCOME10', 'percentage', 10.00, 50000.00, 100, 2, '2025-11-07 15:30:27', '2025-12-08 15:30:27', 1, '2025-11-08 07:30:27', '2025-11-09 04:36:22'),
(2, 'DISKON15', 'percentage', 15.00, 100000.00, 50, 0, '2025-11-07 15:30:27', '2025-11-23 15:30:27', 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(3, 'HEMAT20', 'percentage', 20.00, 150000.00, 25, 0, '2025-11-07 15:30:27', '2025-11-15 15:30:27', 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(4, 'CASHBACK5000', 'fixed', 5000.00, 30000.00, 200, 0, '2025-11-07 15:30:27', '2026-01-07 15:30:27', 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27'),
(5, 'GRANDOPENING', 'fixed', 10000.00, 75000.00, 1000, 0, '2025-11-07 15:30:27', '2026-02-06 15:30:27', 1, '2025-11-08 07:30:27', '2025-11-08 07:30:27');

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
('i7zm9sSMnpvYBSI64qkDNLiXLtupnFNjLBAobQzU', 4, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiUUhjQktNMWF6NldOY3dxdHliRE9OVWl6ck1DRWd2QndpYjIwTndhVyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDtzOjQ6ImF1dGgiO2E6MTp7czoyMToicGFzc3dvcmRfY29uZmlybWVkX2F0IjtpOjE3NjI2OTIwMTc7fXM6MjI6IlBIUERFQlVHQkFSX1NUQUNLX0RBVEEiO2E6MDp7fX0=', 1762692228),
('jI8RXlObB6eWXfUlfPoDhI4aLteS4finIcMdByBX', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'YTo2OntzOjY6Il90b2tlbiI7czo0MDoiZndxRUJGVUdIR2FvYk5DU3FTbXl2OG0wZXFIUjR4WDY2emtBdnNDayI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9kYXNoYm9hcmQiO3M6NToicm91dGUiO3M6MTU6ImFkbWluLmRhc2hib2FyZCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE7czo0OiJhdXRoIjthOjE6e3M6MjE6InBhc3N3b3JkX2NvbmZpcm1lZF9hdCI7aToxNzYyNjkxODUwO31zOjIyOiJQSFBERUJVR0JBUl9TVEFDS19EQVRBIjthOjA6e319', 1762692243);

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `transaction_code` varchar(255) NOT NULL,
  `payment_method` enum('qris') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','failed','expired','processing') DEFAULT 'pending',
  `qris_url` text DEFAULT NULL,
  `qris_image` varchar(255) DEFAULT NULL,
  `payment_proof` varchar(255) DEFAULT NULL,
  `admin_notes` text DEFAULT NULL,
  `expired_at` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `order_id`, `transaction_code`, `payment_method`, `amount`, `status`, `qris_url`, `qris_image`, `payment_proof`, `admin_notes`, `expired_at`, `created_at`, `updated_at`) VALUES
(1, 1, 'TRX17626160683', 'qris', 180000.00, 'processing', NULL, 'qrcodes/Qris Christ Store.jpeg', 'payment-proofs/HyPRMSzIg3FubENbcYJSzZICfGf9eFbGyuZ5QNHM.jpg', NULL, '2025-11-09 15:34:28', '2025-11-08 07:34:28', '2025-11-08 07:34:40'),
(2, 2, 'TRX17626917824', 'qris', 135000.00, 'processing', NULL, 'qrcodes/Qris Christ Store.jpeg', 'payment-proofs/R7fsrf9wAKVVbeu4p4TARLs9FJco8BdqHLb1fM48.webp', NULL, '2025-11-10 12:36:22', '2025-11-09 04:36:22', '2025-11-09 04:37:03');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin Christ Store', 'admin@christstore.com', NULL, '$2y$12$I3H9h/lS/ZhXL6PlcYUVFeFpdJxY6KRdGXWnxhXIkgkMnerskBxgC', 'Ki10XOtZ8tlwRkullXhSxlFV9jSHalofjamo3wnNkRXTIwrzCETzmXpawQdZ', '2025-11-08 07:30:27', '2025-11-08 07:30:27', 'admin'),
(2, 'Test User', 'user@christstore.com', NULL, '$2y$12$xK0sv4np8ocurab1jFEbkORoVMPSN0NGcGLjXYAaFPKpU4DC4Qnie', NULL, '2025-11-08 07:30:27', '2025-11-08 07:30:27', 'user'),
(3, 'alek ganteng', 'alek123@gmail.com', NULL, '$2y$12$BWVt3vJH/dgQwbCoQ9tXmOgrTExJtA5vrpgw8WfK6NPOsPEYE45xO', NULL, '2025-11-08 07:33:30', '2025-11-08 07:33:30', 'user'),
(4, 'Alek ganteng', 'christianbernandesbenu@gmail.com', NULL, '$2y$12$BdzTWdwaymxW8c/X.MlYOeZIotJv1WBM6k1Pr7uLHWnh5uTGQ6VCC', NULL, '2025-11-09 04:34:14', '2025-11-09 04:34:14', 'user');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `carts`
--
ALTER TABLE `carts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `carts_user_id_foreign` (`user_id`);

--
-- Indexes for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `cart_items_cart_id_foreign` (`cart_id`),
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
-- Indexes for table `games`
--
ALTER TABLE `games`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `games_slug_unique` (`slug`);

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
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_code_unique` (`order_code`),
  ADD KEY `orders_user_id_foreign` (`user_id`),
  ADD KEY `orders_promo_code_id_foreign` (`promo_code_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_item_code_unique` (`item_code`),
  ADD KEY `products_game_id_foreign` (`game_id`),
  ADD KEY `products_category_id_foreign` (`category_id`);

--
-- Indexes for table `promo_codes`
--
ALTER TABLE `promo_codes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `promo_codes_code_unique` (`code`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transactions_transaction_code_unique` (`transaction_code`),
  ADD KEY `transactions_order_id_foreign` (`order_id`);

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
-- AUTO_INCREMENT for table `carts`
--
ALTER TABLE `carts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `cart_items`
--
ALTER TABLE `cart_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `games`
--
ALTER TABLE `games`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `promo_codes`
--
ALTER TABLE `promo_codes`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `carts`
--
ALTER TABLE `carts`
  ADD CONSTRAINT `carts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart_items`
--
ALTER TABLE `cart_items`
  ADD CONSTRAINT `cart_items_cart_id_foreign` FOREIGN KEY (`cart_id`) REFERENCES `carts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_promo_code_id_foreign` FOREIGN KEY (`promo_code_id`) REFERENCES `promo_codes` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `products_game_id_foreign` FOREIGN KEY (`game_id`) REFERENCES `games` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `transactions`
--
ALTER TABLE `transactions`
  ADD CONSTRAINT `transactions_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
