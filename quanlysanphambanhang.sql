-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Nov 15, 2025 at 09:52 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quanlysanphambanhang`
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
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Hồ Thanh Phương', 'thanhphuong@123sports.com', '$2y$12$Acg5jqoY8K165K9De/Lfbeh2S6TXpRB3pf2qSxuL2CatQuFrXlT8a', 'ZN1M6Ri4MOpWfxsKpM9qlAXZlwg6ANGtwzfbQcAJq8QdCKcEzHsFkY8qOrlP', '2025-09-28 04:25:46', '2025-09-28 04:25:46'),
(2, 'Hồ Thanh Phương', 'phuong123@gmail.com', '$2y$12$QE2.TEN/kIKXr9ZRkeYQSuczG0jBFbtfFiFR66Pqi6AmTBuPmUPR2', NULL, '2025-10-14 00:29:59', '2025-10-14 00:29:59');

-- --------------------------------------------------------

--
-- Table structure for table `admin_password_resets`
--

CREATE TABLE `admin_password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Apple', 'apple.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(2, 'Samsung', 'samsung.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(3, 'Oppo', 'oppo.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(4, 'Vivo', 'vivo.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(5, 'Vsmart', 'vsmart.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(6, 'Logitech', 'logitech.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(7, 'Razer', 'razer.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(8, 'Anker', 'anker.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(9, 'Sony', 'sony.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(10, 'LG', 'lg.png', '2025-09-28 04:25:23', '2025-09-28 04:25:23');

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
('laravel-cache-brands_all', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:10:{i:0;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:8;s:4:\"name\";s:5:\"Anker\";s:5:\"image\";s:9:\"anker.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:8;s:4:\"name\";s:5:\"Anker\";s:5:\"image\";s:9:\"anker.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"Apple\";s:5:\"image\";s:9:\"apple.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:1;s:4:\"name\";s:5:\"Apple\";s:5:\"image\";s:9:\"apple.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:10;s:4:\"name\";s:2:\"LG\";s:5:\"image\";s:6:\"lg.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:10;s:4:\"name\";s:2:\"LG\";s:5:\"image\";s:6:\"lg.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:6;s:4:\"name\";s:8:\"Logitech\";s:5:\"image\";s:12:\"logitech.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:6;s:4:\"name\";s:8:\"Logitech\";s:5:\"image\";s:12:\"logitech.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Oppo\";s:5:\"image\";s:8:\"oppo.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:3;s:4:\"name\";s:4:\"Oppo\";s:5:\"image\";s:8:\"oppo.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:7;s:4:\"name\";s:5:\"Razer\";s:5:\"image\";s:9:\"razer.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:7;s:4:\"name\";s:5:\"Razer\";s:5:\"image\";s:9:\"razer.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:2;s:4:\"name\";s:7:\"Samsung\";s:5:\"image\";s:11:\"samsung.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:2;s:4:\"name\";s:7:\"Samsung\";s:5:\"image\";s:11:\"samsung.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:9;s:4:\"name\";s:4:\"Sony\";s:5:\"image\";s:8:\"sony.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:9;s:4:\"name\";s:4:\"Sony\";s:5:\"image\";s:8:\"sony.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:8;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:4;s:4:\"name\";s:4:\"Vivo\";s:5:\"image\";s:8:\"vivo.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:4;s:4:\"name\";s:4:\"Vivo\";s:5:\"image\";s:8:\"vivo.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:9;O:16:\"App\\Models\\Brand\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:6:\"brands\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:5:{s:2:\"id\";i:5;s:4:\"name\";s:6:\"Vsmart\";s:5:\"image\";s:10:\"vsmart.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:5:{s:2:\"id\";i:5;s:4:\"name\";s:6:\"Vsmart\";s:5:\"image\";s:10:\"vsmart.png\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:1:{i:0;s:4:\"name\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1760447636),
('laravel-cache-categories_all', 'O:39:\"Illuminate\\Database\\Eloquent\\Collection\":2:{s:8:\"\0*\0items\";a:8:{i:0;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:1;s:4:\"name\";s:15:\"Điện thoại\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:1;s:4:\"name\";s:15:\"Điện thoại\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:1;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:8;s:4:\"name\";s:12:\"Điều hòa\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:8;s:4:\"name\";s:12:\"Điều hòa\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:2;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:6;s:4:\"name\";s:11:\"Máy giặt\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:6;s:4:\"name\";s:11:\"Máy giặt\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:3;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:2;s:4:\"name\";s:17:\"Máy tính bảng\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:2;s:4:\"name\";s:17:\"Máy tính bảng\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:4;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:3;s:4:\"name\";s:12:\"Phụ kiện\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:3;s:4:\"name\";s:12:\"Phụ kiện\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:5;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:4;s:4:\"name\";s:4:\"Tivi\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:4;s:4:\"name\";s:4:\"Tivi\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:6;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:7;s:4:\"name\";s:11:\"Tủ lạnh\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:7;s:4:\"name\";s:11:\"Tủ lạnh\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}i:7;O:19:\"App\\Models\\Category\":33:{s:13:\"\0*\0connection\";s:5:\"mysql\";s:8:\"\0*\0table\";s:10:\"categories\";s:13:\"\0*\0primaryKey\";s:2:\"id\";s:10:\"\0*\0keyType\";s:3:\"int\";s:12:\"incrementing\";b:1;s:7:\"\0*\0with\";a:0:{}s:12:\"\0*\0withCount\";a:0:{}s:19:\"preventsLazyLoading\";b:0;s:10:\"\0*\0perPage\";i:15;s:6:\"exists\";b:1;s:18:\"wasRecentlyCreated\";b:0;s:28:\"\0*\0escapeWhenCastingToString\";b:0;s:13:\"\0*\0attributes\";a:4:{s:2:\"id\";i:5;s:4:\"name\";s:9:\"Xe đạp\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:11:\"\0*\0original\";a:4:{s:2:\"id\";i:5;s:4:\"name\";s:9:\"Xe đạp\";s:10:\"created_at\";s:19:\"2025-09-28 11:25:23\";s:10:\"updated_at\";s:19:\"2025-09-28 11:25:23\";}s:10:\"\0*\0changes\";a:0:{}s:11:\"\0*\0previous\";a:0:{}s:8:\"\0*\0casts\";a:0:{}s:17:\"\0*\0classCastCache\";a:0:{}s:21:\"\0*\0attributeCastCache\";a:0:{}s:13:\"\0*\0dateFormat\";N;s:10:\"\0*\0appends\";a:0:{}s:19:\"\0*\0dispatchesEvents\";a:0:{}s:14:\"\0*\0observables\";a:0:{}s:12:\"\0*\0relations\";a:0:{}s:10:\"\0*\0touches\";a:0:{}s:27:\"\0*\0relationAutoloadCallback\";N;s:26:\"\0*\0relationAutoloadContext\";N;s:10:\"timestamps\";b:1;s:13:\"usesUniqueIds\";b:0;s:9:\"\0*\0hidden\";a:0:{}s:10:\"\0*\0visible\";a:0:{}s:11:\"\0*\0fillable\";a:2:{i:0;s:4:\"name\";i:1;s:4:\"slug\";}s:10:\"\0*\0guarded\";a:1:{i:0;s:1:\"*\";}}}s:28:\"\0*\0escapeWhenCastingToString\";b:0;}', 1760447636);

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
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Điện thoại', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(2, 'Máy tính bảng', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(3, 'Phụ kiện', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(4, 'Tivi', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(5, 'Xe đạp', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(6, 'Máy giặt', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(7, 'Tủ lạnh', '2025-09-28 04:25:23', '2025-09-28 04:25:23'),
(8, 'Điều hòa', '2025-09-28 04:25:23', '2025-09-28 04:25:23');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `rating` tinyint(4) DEFAULT NULL,
  `approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `order_id`, `product_id`, `content`, `rating`, `approved`, `created_at`, `updated_at`) VALUES
(4, 3, 2, 5, 'Sản phẩm', 5, 1, '2025-09-28 06:24:43', '2025-10-13 12:36:14'),
(7, 3, 3, 7, 'Sản phẩm bền', 5, 0, '2025-09-28 11:12:04', '2025-09-28 11:12:04'),
(10, 3, 10, 6, 'dfdsgdsg', 5, 0, '2025-09-28 14:35:41', '2025-09-28 14:35:41'),
(12, 3, 11, 5, 'tệ', 1, 0, '2025-09-28 14:39:36', '2025-09-28 14:39:36'),
(16, 5, 15, 11, 'đẹp', 5, 0, '2025-10-14 00:29:14', '2025-10-14 00:29:14');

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
  `name` varchar(255) NOT NULL DEFAULT 'Unknown',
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
(4, '2025_08_11_082100_create_categories_table', 1),
(5, '2025_08_11_082128_create_products_table', 1),
(6, '2025_08_11_082137_create_brands_table', 1),
(7, '2025_08_18_064245_add_role_to_users_table', 1),
(8, '2025_08_20_081107_create_orders_table', 1),
(9, '2025_08_20_081108_create_order_items_table', 1),
(10, '2025_08_20_163714_add_details_to_products_table', 1),
(11, '2025_09_06_180808_create_admins_table', 1),
(12, '2025_09_06_182719_add_is_admin_to_users_table', 1),
(13, '2025_09_09_183031_add_status_and_payment_method_to_orders_table', 1),
(14, '2025_09_09_183507_update_orders_table_fix_columns', 1),
(15, '2025_09_11_174012_create_comments_table', 1),
(16, '2025_09_11_180619_create_wishlists_table', 1),
(17, '2025_09_11_181341_create_wishlist_table', 1),
(18, '2025_09_11_192432_create_comments_table', 1),
(19, '2025_09_17_071451_add_image_to_products_table', 1),
(20, '2025_09_19_194913_add_foreign_key_to_products_table', 1),
(21, '2025_09_22_164649_add_image_to_brands_table', 1),
(22, '2025_09_22_190159_create_reviews_table', 1),
(23, '2025_09_24_052453_create_admin_password_resets_table', 1),
(24, '2025_09_24_061435_create_order_feedbacks_table', 1),
(25, '2025_09_25_173112_add_order_id_to_reviews_table', 1),
(26, '2025_09_28_092504_add_sold_count_and_featured_to_products_table', 1),
(27, '2025_09_28_103726_add_flashsale_to_products_table', 1),
(28, '2014_10_12_000000_create_users_table', 1),
(29, '2014_10_12_100000_create_password_resets_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_address` varchar(255) NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(255) NOT NULL DEFAULT 'cod',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `customer_name`, `customer_phone`, `customer_address`, `total`, `status`, `payment_method`, `created_at`, `updated_at`) VALUES
(2, 3, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 17508500.00, 'pending', 'bank', '2025-09-28 06:24:32', '2025-09-28 06:24:32'),
(3, 3, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 11027700.00, 'cancelled', 'cod', '2025-09-28 06:28:51', '2025-10-13 12:35:31'),
(4, 3, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 32328200.00, 'cancelled', 'momo', '2025-09-28 08:42:58', '2025-09-28 08:47:47'),
(8, 3, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 30718400.00, 'pending', 'cod', '2025-09-28 14:13:49', '2025-09-28 14:13:49'),
(10, 3, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 13188300.00, 'pending', 'cod', '2025-09-28 14:20:34', '2025-09-28 14:20:34'),
(11, 3, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 17508500.00, 'pending', 'cod', '2025-09-28 14:38:23', '2025-09-28 14:38:23'),
(14, 3, 'Hồ Thanh Phương', '0123456789', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 32328200.00, 'processing', 'COD', '2025-09-28 23:39:55', '2025-10-08 10:01:39'),
(15, 5, 'Hồ Thanh Phương', '0366066525', 'KTX Sinh Viên, Trường Cao Đẳng Kinh Tế - Kế Hoạch.', 3748400.00, 'cancelled', 'MoMo', '2025-10-14 00:28:45', '2025-10-14 00:43:15'),
(16, 6, 'võ thị  tuyết mai', '0999999999', '06 lạc Long quân, Hòa khánh bắc, Liên Chiểu, Đà Nẵng', 18000000.00, 'processing', 'cod', '2025-11-15 01:17:34', '2025-11-15 01:17:34');

-- --------------------------------------------------------

--
-- Table structure for table `order_feedbacks`
--

CREATE TABLE `order_feedbacks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `comment` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `quantity`, `price`, `created_at`, `updated_at`) VALUES
(4, 2, 5, 1, 17470800.00, '2025-09-28 06:24:32', '2025-09-28 06:24:32'),
(5, 3, 7, 1, 10990000.00, '2025-09-28 06:28:51', '2025-09-28 06:28:51'),
(6, 4, 1, 1, 32290500.00, '2025-09-28 08:42:58', '2025-09-28 08:42:58'),
(10, 8, 2, 1, 30680700.00, '2025-09-28 14:13:49', '2025-09-28 14:13:49'),
(12, 10, 6, 1, 13150600.00, '2025-09-28 14:20:34', '2025-09-28 14:20:34'),
(13, 11, 5, 1, 17470800.00, '2025-09-28 14:38:23', '2025-09-28 14:38:23'),
(16, 14, 1, 1, 32290500.00, '2025-09-28 23:39:55', '2025-09-28 23:39:55'),
(17, 15, 11, 1, 3710700.00, '2025-10-14 00:28:45', '2025-10-14 00:28:45'),
(18, 16, 27, 1, 18000000.00, '2025-11-15 01:17:34', '2025-11-15 01:17:34');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `name` varchar(255) NOT NULL,
  `slug` varchar(191) NOT NULL,
  `price` decimal(15,2) NOT NULL,
  `old_price` decimal(15,0) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `sku` varchar(255) DEFAULT NULL,
  `discount` decimal(8,2) NOT NULL DEFAULT 0.00,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `sold_count` int(11) NOT NULL DEFAULT 0,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_flashsale` tinyint(1) NOT NULL DEFAULT 0,
  `flashsale_ends_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `slug`, `price`, `old_price`, `image`, `description`, `stock`, `sku`, `discount`, `brand_id`, `category_id`, `created_at`, `updated_at`, `sold_count`, `is_featured`, `is_flashsale`, `flashsale_ends_at`) VALUES
(1, 'iPhone 11 Pro Max 64GB', 'iphone-11-pro-max-64gb', 33990000.00, NULL, 'ip11.jpg', 'iPhone 11 Pro Max với màn hình OLED 6.5 inch, chip A13 Bionic, hệ thống 3 camera chụp ảnh chuyên nghiệp.', 50, 'IP11PM64', 5.00, 1, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(2, 'iPhone 12 Pro Max 128GB', 'iphone-12-pro-max-128gb', 32990000.00, NULL, 'ip12.jpg', 'iPhone 12 Pro Max trang bị chip A14 Bionic, 5G, màn hình Super Retina XDR và camera LiDAR.', 40, 'IP12PM128', 7.00, 1, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(3, 'iPhone 15 Pro Max 512GB', 'iphone-15-pro-max-512gb', 43990000.00, NULL, 'ip15.jpg', 'Siêu phẩm iPhone 15 Pro Max với chip A17 Pro, titan siêu bền, camera 48MP zoom quang học 5x.', 30, 'IP15PM512', 3.00, 1, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(4, 'Samsung Galaxy S23 Ultra 256GB', 'samsung-galaxy-s23-ultra-256gb', 30990000.00, NULL, 's23ultra.jpg', 'Galaxy S23 Ultra với S Pen, camera 200MP, màn hình Dynamic AMOLED 2X 120Hz.', 60, 'SSG23U256', 10.00, 2, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(5, 'Samsung Galaxy Tab S8', 'samsung-galaxy-tab-s8', 18990000.00, NULL, 'tabs8.jpg', 'Máy tính bảng cao cấp với màn hình 11 inch, Snapdragon 8 Gen 1, hỗ trợ S Pen.', 25, 'SSTABS8', 8.00, 2, 2, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(6, 'Oppo Reno8 Pro', 'oppo-reno8-pro', 13990000.00, NULL, 'reno8pro.jpg', 'Oppo Reno8 Pro với camera chân dung AI, sạc nhanh 80W, thiết kế viền siêu mỏng.', 45, 'OPRENO8P', 6.00, 3, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(7, 'Vivo V25 5G', 'vivo-v25-5g', 10990000.00, NULL, 'v25.jpg', 'Vivo V25 5G với thiết kế đổi màu mặt lưng, camera chống rung OIS, chip Dimensity 900.', 70, 'VV25G', 5.00, 4, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(8, 'Vsmart Joy 4', 'vsmart-joy-4', 4490000.00, NULL, 'joy4.jpg', 'Điện thoại giá rẻ Vsmart Joy 4 với pin 5000mAh, màn hình Full HD+, Snapdragon 665.', 100, 'VSJOY4', 0.00, 5, 1, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(9, 'AirPods Pro 2', 'airpods-pro-2', 6490000.00, NULL, 'airpodspro2.jpg', 'Tai nghe không dây chống ồn chủ động, chip H2, sạc MagSafe.', 80, 'APPRO2', 5.00, 1, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(10, 'Samsung Galaxy Buds2 Pro', 'samsung-galaxy-buds2-pro', 4990000.00, NULL, 'buds2pro.jpg', 'Tai nghe TWS với 24-bit Hi-Fi Audio, chống ồn ANC, thời lượng pin dài.', 90, 'SSBUDS2P', 10.00, 2, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(11, 'Oppo Enco X2', 'oppo-enco-x2', 3990000.00, NULL, 'encox2.jpg', 'Tai nghe không dây cao cấp, âm thanh Dynaudio, chống ồn chủ động.', 65, 'OPENCOX2', 7.00, 3, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(12, 'Chuột Logitech MX Master 3S', 'chuột-logitech-mx-master-3s', 2490000.00, NULL, 'mxmaster3s.jpg', 'Chuột không dây cao cấp cho dân văn phòng, pin 70 ngày, cuộn siêu nhanh MagSpeed.', 40, 'LGMX3S', 5.00, 6, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(13, 'Bàn phím cơ Razer BlackWidow V3', 'bàn-phím-cơ-razer-blackwidow-v3', 3290000.00, NULL, 'razer_blackwidowv3.jpg', 'Bàn phím cơ gaming switch Green, đèn RGB Chroma, độ bền 80 triệu lần nhấn.', 35, 'RZBWV3', 8.00, 7, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(14, 'Tai nghe Gaming Logitech G Pro X', 'tai-nghe-gaming-logitech-g-pro-x', 2990000.00, NULL, 'logitech_gprox.jpg', 'Tai nghe gaming chuyên nghiệp, âm thanh DTS:X 2.0, micro Blue VO!CE.', 55, 'LGGPROX', 6.00, 6, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(15, 'Ốp lưng iPhone 15 Pro Max', 'ốp-lưng-iphone-15-pro-max', 490000.00, NULL, 'oplung_ip15.jpg', 'Ốp lưng chính hãng Apple, bảo vệ chống trầy xước, hỗ trợ MagSafe.', 200, 'OPIP15PM', 0.00, 1, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(16, 'Sạc nhanh Samsung 45W', 'sạc-nhanh-samsung-45w', 890000.00, NULL, 'samsung_charger45w.jpg', 'Bộ sạc nhanh công suất 45W, hỗ trợ chuẩn USB-C PD cho Galaxy và nhiều thiết bị khác.', 150, 'SSCH45W', 5.00, 2, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(17, 'Pin dự phòng Anker 20000mAh', 'pin-dự-phòng-anker-20000mah', 1190000.00, NULL, 'anker20000.jpg', 'Pin sạc dự phòng dung lượng 20000mAh, sạc nhanh PowerIQ 3.0, 2 cổng USB-C.', 120, 'ANK20000', 12.00, 8, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(18, 'Bút cảm ứng Apple Pencil 2', 'bút-cảm-ứng-apple-pencil-2', 3290000.00, NULL, 'applepencil2.jpg', 'Bút cảm ứng Apple Pencil thế hệ 2, sạc từ tính, hỗ trợ iPad Pro.', 75, 'APPENCIL2', 4.00, 1, 3, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(19, 'Sony Bravia 65 inch 4K', 'sony-bravia-65-inch-4k', 25990000.00, NULL, 'sony_bravia.jpg', 'Tivi Sony 65 inch, màn hình 4K HDR, Android TV.', 15, 'SONYBRAVIA65', 10.00, 9, 4, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(20, 'Xe đạp thể thao MTB', 'xe-đạp-thể-thao-mtb', 4900000.00, NULL, 'bike_mtb.jpg', 'Xe đạp địa hình, khung hợp kim nhôm, 21 tốc độ.', 25, 'BIKEMTB', 7.00, 10, 5, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(21, 'Máy giặt LG Inverter 9kg', 'máy-giặt-lg-inverter-9kg', 8990000.00, NULL, 'lg_washer.jpg', 'Máy giặt cửa trước, tiết kiệm điện, giặt hơi nước.', 18, 'LGWASH9', 6.00, 10, 6, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(22, 'Tủ lạnh Samsung Side by Side 617L', 'tủ-lạnh-samsung-side-by-side-617l', 22990000.00, NULL, 'samsung_fridge.jpg', 'Tủ lạnh Samsung dung tích lớn, ngăn đá dưới, tiết kiệm điện.', 12, 'SSFRIDGE617', 9.00, 2, 7, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(23, 'Điều hòa Daikin Inverter 1.5HP', 'điều-hòa-daikin-inverter-1.5hp', 11990000.00, NULL, 'daikin_ac.jpg', 'Điều hòa Daikin 1.5HP, tiết kiệm điện, làm lạnh nhanh.', 20, 'DAIKIN15HP', 8.00, 10, 8, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 0, 0, 0, NULL),
(24, 'Iphone 17 Pro Max', 'iphone-17-pro-max', 48000000.00, NULL, 'iphone-17-pro-max_1759095931.jpg', 'Sản phẩm mới cập nhật.', 0, NULL, 10.00, 1, 1, '2025-09-28 14:45:31', '2025-09-28 14:45:31', 0, 0, 0, NULL),
(25, 'Xe đạp địa hình', 'xe-đạp-địa-hình', 18000000.00, NULL, 'xe-dap-dia-hinh_1760384072.jpg', 'Xe đạp địa hình', 0, NULL, 10.00, 1, 1, '2025-09-28 21:42:21', '2025-10-13 12:34:32', 0, 0, 0, NULL),
(27, 'Xe đạp địa hình', 'xe-đạp-địa-hình', 18000000.00, NULL, 'xe-dap-dia-hinh_1760384111.jpg', NULL, 0, NULL, 1.00, 8, 5, '2025-10-13 12:35:11', '2025-10-13 12:35:11', 0, 0, 0, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5,
  `comment` text DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `product_id`, `user_id`, `order_id`, `rating`, `comment`, `status`, `created_at`, `updated_at`) VALUES
(4, 5, 3, 2, 5, NULL, 'pending', '2025-09-28 06:24:36', '2025-09-28 06:24:36'),
(6, 7, 3, 3, 5, NULL, 'pending', '2025-09-28 11:09:00', '2025-09-28 11:09:00'),
(7, 6, 3, 10, 5, NULL, 'pending', '2025-09-28 14:23:54', '2025-09-28 14:23:54'),
(10, 1, 3, 14, 5, NULL, 'pending', '2025-09-28 23:40:12', '2025-09-28 23:40:12'),
(11, 11, 5, 15, 5, NULL, 'pending', '2025-10-14 00:29:06', '2025-10-14 00:29:06');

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
  `is_admin` tinyint(1) NOT NULL DEFAULT 0,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(1, 'Admin', 'admin@example.com', NULL, '$2y$12$SoXDVswmx1I4VeCblUPEW.lV3kchKwsnwAZDF5QdThecwd7wBbdea', 0, NULL, '2025-09-28 04:25:23', '2025-09-28 04:25:23', 'admin'),
(2, 'Test User', 'test@example.com', '2025-09-28 04:25:23', '$2y$12$dI.Wc21jR4.JH8GUBFlsguade/7YA4YRLGa8jr/JwrhWzOXagBXwC', 0, 'CQgRWXaWyG', '2025-09-28 04:25:24', '2025-09-28 04:25:24', 'user'),
(3, 'Hồ Thanh Phương', 'thanhphuong@123sports.com', NULL, '$2y$12$0xN19VmwpNjLqySEo4fOluE2p2VdKUfuRggmX9vYy3V.pky3GwTdq', 0, NULL, '2025-09-28 04:27:07', '2025-09-28 04:27:07', 'user'),
(5, 'Hồ Thanh Phương', 'phuong123@gmail.com', NULL, '$2y$12$vYMALjIlSQj6i/rD4x.cHOVz9lwjmOQPkmY2aHNbDxHxkZbI1vHbK', 0, NULL, '2025-10-14 00:27:42', '2025-10-14 00:27:42', 'user'),
(6, 't', 'tuyetmai9004@gmail.com', NULL, '$2y$10$Tnb5oJkoySgueoNztzGIPOe0CCvedmLWB0gbwRz.mmMvC3mdjqhfu', 0, NULL, '2025-11-14 12:21:08', '2025-11-14 12:21:08', 'user'),
(7, 'tuyết mai', 'vyvy9304@gmail.com', NULL, '$2y$10$qwGrRklSqWNhPdzGcJzpP.UQxIZSW7sOP.1poUy7QAK69QE8up1UO', 0, NULL, '2025-11-15 00:43:56', '2025-11-15 00:43:56', 'user');

-- --------------------------------------------------------

--
-- Table structure for table `wishlist`
--

CREATE TABLE `wishlist` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(2, 3, 4, '2025-09-28 23:40:59', '2025-09-28 23:40:59'),
(4, 3, 24, '2025-10-08 10:02:45', '2025-10-08 10:02:45'),
(5, 5, 14, '2025-10-14 00:52:17', '2025-10-14 00:52:17');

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
-- Indexes for table `admin_password_resets`
--
ALTER TABLE `admin_password_resets`
  ADD KEY `admin_password_resets_email_index` (`email`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `comments_user_id_foreign` (`user_id`),
  ADD KEY `comments_product_id_foreign` (`product_id`),
  ADD KEY `comments_order_id_foreign` (`order_id`);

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
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_feedbacks`
--
ALTER TABLE `order_feedbacks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_feedbacks_order_id_foreign` (`order_id`),
  ADD KEY `order_feedbacks_user_id_foreign` (`user_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_items_order_id_foreign` (`order_id`),
  ADD KEY `order_items_product_id_foreign` (`product_id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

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
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `reviews_user_id_product_id_order_id_unique` (`user_id`,`product_id`,`order_id`),
  ADD KEY `reviews_product_id_foreign` (`product_id`),
  ADD KEY `reviews_order_id_foreign` (`order_id`);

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
-- Indexes for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlist_user_id_foreign` (`user_id`),
  ADD KEY `wishlist_product_id_foreign` (`product_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD KEY `wishlists_user_id_foreign` (`user_id`),
  ADD KEY `wishlists_product_id_foreign` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `order_feedbacks`
--
ALTER TABLE `order_feedbacks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `wishlist`
--
ALTER TABLE `wishlist`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_feedbacks`
--
ALTER TABLE `order_feedbacks`
  ADD CONSTRAINT `order_feedbacks_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_feedbacks_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlist`
--
ALTER TABLE `wishlist`
  ADD CONSTRAINT `wishlist_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlist_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD CONSTRAINT `wishlists_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `wishlists_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
