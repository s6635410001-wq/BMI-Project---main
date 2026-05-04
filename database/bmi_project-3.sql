-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 27, 2026 at 01:31 PM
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
-- Database: `bmi_project`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `actor_user_id` int(11) DEFAULT NULL,
  `actor_role` varchar(20) DEFAULT NULL,
  `target_user_id` int(11) DEFAULT NULL,
  `action` varchar(64) NOT NULL,
  `entity` varchar(64) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `actor_user_id`, `actor_role`, `target_user_id`, `action`, `entity`, `entity_id`, `details`, `ip`, `user_agent`, `created_at`) VALUES
(0, 10, 'user', 10, 'bmi.create', 'bmi_records', 36, '{\"bmi\":24.2,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":160,\"weight_kg\":62,\"daily_goal_kcal\":1381}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', '2026-04-27 15:22:41'),
(1, 17, 'admin', 10, 'bmi.delete', 'bmi_records', 41, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:31:57'),
(2, 17, 'admin', 10, 'bmi.delete', 'bmi_records', 40, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:32:45'),
(3, 17, 'admin', NULL, 'contact.create', 'contact_messages', 4, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"dasfsd\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:34:51'),
(4, 17, 'admin', 16, 'bmi.delete', 'bmi_records', 38, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:37:59'),
(5, 17, 'admin', 17, 'food.create', 'foods', 47, '{\"name\":\"หมูกะทะ\",\"category\":\"lunch\",\"calories\":100,\"serving_size\":1400}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:11:08'),
(6, 17, 'admin', NULL, 'contact.create', 'contact_messages', 5, '{\"name\":\"สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"หเหด\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:14:39'),
(7, 17, 'admin', NULL, 'contact.create', 'contact_messages', 6, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"ำดมหมด\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:42:09'),
(8, 17, 'admin', NULL, 'contact.create', 'contact_messages', 7, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"dasfsd\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:43:20'),
(9, 10, 'user', 10, 'bmi.create', 'bmi_records', 42, '{\"bmi\":21.9,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":169,\"weight_kg\":62.5,\"daily_goal_kcal\":2443}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:52:16'),
(10, 10, 'user', 10, 'food.create', 'foods', 48, '{\"name\":\"อั่งเปาอึ่งไข่\",\"category\":\"snack\",\"calories\":224,\"serving_size\":500}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:53:21'),
(11, 10, 'user', 10, 'food.update', 'foods', 48, '{\"name\":\"อั่งเปาอึ่งไข่\",\"category\":\"snack\",\"calories\":224,\"serving_size\":250}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:53:48'),
(12, 10, 'user', 10, 'food.delete', 'foods', 47, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:54:02'),
(13, 10, 'user', NULL, 'contact.create', 'contact_messages', 8, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"ดเกดก\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:54:19'),
(14, 17, 'admin', 10, 'bmi.delete', 'bmi_records', 42, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:56:17'),
(15, 16, 'user', 16, 'food.create', 'foods', 49, '{\"name\":\"ไข่ต้มน้ำตา\",\"category\":\"breakfast\",\"calories\":576,\"serving_size\":578}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 18:11:48'),
(16, 17, 'user', 17, 'bmi.create', 'bmi_records', 43, '{\"bmi\":41.6,\"bmi_status\":\"อ้วน\",\"height_cm\":155,\"weight_kg\":100,\"daily_goal_kcal\":2580}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 18:16:45'),
(17, 19, 'user', 19, 'bmi.create', 'bmi_records', 44, '{\"bmi\":21.9,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":169,\"weight_kg\":62.5,\"daily_goal_kcal\":2443}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:29:50'),
(18, 10, 'user', 10, 'bmi.create', 'bmi_records', 45, '{\"bmi\":21.9,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":169,\"weight_kg\":62.5,\"daily_goal_kcal\":2443}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:35:30'),
(19, 10, 'user', 10, 'food.create', 'foods', 50, '{\"name\":\"ผัดพริกแกง\",\"category\":\"lunch\",\"calories\":456,\"serving_size\":123}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:39:10'),
(20, 10, 'user', NULL, 'contact.create', 'contact_messages', 9, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"alsdkas\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:43:19'),
(21, 20, 'user', 20, 'bmi.create', 'bmi_records', 46, '{\"bmi\":31.2,\"bmi_status\":\"อ้วน\",\"height_cm\":155,\"weight_kg\":75,\"daily_goal_kcal\":2129}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-26 23:34:22');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs_corrupt_backup_2`
--

CREATE TABLE `audit_logs_corrupt_backup_2` (
  `id` int(11) NOT NULL,
  `actor_user_id` int(11) DEFAULT NULL,
  `actor_role` varchar(20) DEFAULT NULL,
  `target_user_id` int(11) DEFAULT NULL,
  `action` varchar(64) NOT NULL,
  `entity` varchar(64) DEFAULT NULL,
  `entity_id` int(11) DEFAULT NULL,
  `details` text DEFAULT NULL,
  `ip` varchar(64) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs_corrupt_backup_2`
--

INSERT INTO `audit_logs_corrupt_backup_2` (`id`, `actor_user_id`, `actor_role`, `target_user_id`, `action`, `entity`, `entity_id`, `details`, `ip`, `user_agent`, `created_at`) VALUES
(1, 17, 'admin', 10, 'bmi.delete', 'bmi_records', 41, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:31:57'),
(2, 17, 'admin', 10, 'bmi.delete', 'bmi_records', 40, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:32:45'),
(3, 17, 'admin', NULL, 'contact.create', 'contact_messages', 4, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"dasfsd\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:34:51'),
(4, 17, 'admin', 16, 'bmi.delete', 'bmi_records', 38, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 16:37:59'),
(5, 17, 'admin', 17, 'food.create', 'foods', 47, '{\"name\":\"หมูกะทะ\",\"category\":\"lunch\",\"calories\":100,\"serving_size\":1400}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:11:08'),
(6, 17, 'admin', NULL, 'contact.create', 'contact_messages', 5, '{\"name\":\"สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"หเหด\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:14:39'),
(7, 17, 'admin', NULL, 'contact.create', 'contact_messages', 6, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"ำดมหมด\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:42:09'),
(8, 17, 'admin', NULL, 'contact.create', 'contact_messages', 7, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"dasfsd\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:43:20'),
(9, 10, 'user', 10, 'bmi.create', 'bmi_records', 42, '{\"bmi\":21.9,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":169,\"weight_kg\":62.5,\"daily_goal_kcal\":2443}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:52:16'),
(10, 10, 'user', 10, 'food.create', 'foods', 48, '{\"name\":\"อั่งเปาอึ่งไข่\",\"category\":\"snack\",\"calories\":224,\"serving_size\":500}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:53:21'),
(11, 10, 'user', 10, 'food.update', 'foods', 48, '{\"name\":\"อั่งเปาอึ่งไข่\",\"category\":\"snack\",\"calories\":224,\"serving_size\":250}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:53:48'),
(12, 10, 'user', 10, 'food.delete', 'foods', 47, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:54:02'),
(13, 10, 'user', NULL, 'contact.create', 'contact_messages', 8, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"ดเกดก\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:54:19'),
(14, 17, 'admin', 10, 'bmi.delete', 'bmi_records', 42, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 17:56:17'),
(15, 16, 'user', 16, 'food.create', 'foods', 49, '{\"name\":\"ไข่ต้มน้ำตา\",\"category\":\"breakfast\",\"calories\":576,\"serving_size\":578}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 18:11:48'),
(16, 17, 'user', 17, 'bmi.create', 'bmi_records', 43, '{\"bmi\":41.6,\"bmi_status\":\"อ้วน\",\"height_cm\":155,\"weight_kg\":100,\"daily_goal_kcal\":2580}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 18:16:45'),
(17, 19, 'user', 19, 'bmi.create', 'bmi_records', 44, '{\"bmi\":21.9,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":169,\"weight_kg\":62.5,\"daily_goal_kcal\":2443}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:29:50'),
(18, 10, 'user', 10, 'bmi.create', 'bmi_records', 45, '{\"bmi\":21.9,\"bmi_status\":\"น้ำหนักปกติ\",\"height_cm\":169,\"weight_kg\":62.5,\"daily_goal_kcal\":2443}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:35:30'),
(19, 10, 'user', 10, 'food.create', 'foods', 50, '{\"name\":\"ผัดพริกแกง\",\"category\":\"lunch\",\"calories\":456,\"serving_size\":123}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:39:10'),
(20, 10, 'user', NULL, 'contact.create', 'contact_messages', 9, '{\"name\":\"11 สุภชา\",\"email\":\"supacha928@gmail.com\",\"subject\":\"alsdkas\"}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', '2026-04-25 19:43:19'),
(21, 20, 'user', 20, 'bmi.create', 'bmi_records', 46, '{\"bmi\":31.2,\"bmi_status\":\"อ้วน\",\"height_cm\":155,\"weight_kg\":75,\"daily_goal_kcal\":2129}', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36 Edg/147.0.0.0', '2026-04-26 23:34:22');

-- --------------------------------------------------------

--
-- Table structure for table `bmi_history`
--

CREATE TABLE `bmi_history` (
  `id` int(11) NOT NULL COMMENT 'รหัสประวัติ (Primary Key)',
  `user_id` int(11) NOT NULL COMMENT 'รหัสผู้ใช้ (FK -> users.id)',
  `birth_year` year(4) DEFAULT NULL COMMENT 'ปีเกิด (คำนวณอายุ)',
  `birth_month` tinyint(4) DEFAULT NULL COMMENT 'เดือนเกิด (1-12)',
  `birth_day` tinyint(4) DEFAULT NULL COMMENT 'วันเกิด (1-31)',
  `age` tinyint(4) DEFAULT NULL COMMENT 'อายุ ณ วันคำนวณ (ปี)',
  `gender` enum('male','female') DEFAULT NULL COMMENT 'เพศ',
  `height` decimal(5,1) DEFAULT NULL COMMENT 'ส่วนสูง (ซม.)',
  `weight` decimal(5,1) NOT NULL COMMENT 'น้ำหนัก (กก.)',
  `activity_level` varchar(20) DEFAULT NULL COMMENT 'ระดับกิจกรรม: sedentary/light/moderate/active/veryactive',
  `bmi` decimal(5,2) NOT NULL COMMENT 'ค่า BMI (น้ำหนัก/ส่วนสูง²)',
  `bmi_status` varchar(30) DEFAULT NULL COMMENT 'สถานะ BMI: น้ำหนักน้อย/ปกติ/เกิน/อ้วน',
  `bmr` decimal(8,2) NOT NULL COMMENT 'อัตราการเผาผลาญพื้นฐาน (kcal/วัน)',
  `tdee` decimal(8,2) NOT NULL COMMENT 'พลังงานที่ใช้ทั้งวัน (kcal/วัน)',
  `daily_goal_cal` decimal(8,2) DEFAULT NULL COMMENT 'เป้าหมายแคลอรี่ประจำวัน (kcal)',
  `goal` enum('lose','maintain','gain') DEFAULT NULL COMMENT 'เป้าหมาย: ลด/รักษา/เพิ่มน้ำหนัก',
  `recommended_protein` decimal(6,1) DEFAULT NULL COMMENT 'โปรตีนที่แนะนำ (กรัม/วัน)',
  `recommended_carbs` decimal(6,1) DEFAULT NULL COMMENT 'คาร์บที่แนะนำ (กรัม/วัน)',
  `recommended_fat` decimal(6,1) DEFAULT NULL COMMENT 'ไขมันที่แนะนำ (กรัม/วัน)',
  `health_score` tinyint(4) DEFAULT NULL COMMENT 'คะแนนสุขภาพโดยรวม (0-100)',
  `recorded_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันที่และเวลาที่คำนวณ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางประวัติการคำนวณ BMI/BMR/TDEE ของผู้ใช้';

--
-- Dumping data for table `bmi_history`
--

INSERT INTO `bmi_history` (`id`, `user_id`, `birth_year`, `birth_month`, `birth_day`, `age`, `gender`, `height`, `weight`, `activity_level`, `bmi`, `bmi_status`, `bmr`, `tdee`, `daily_goal_cal`, `goal`, `recommended_protein`, `recommended_carbs`, `recommended_fat`, `health_score`, `recorded_at`) VALUES
(1, 2, '1995', 6, 15, 29, 'male', 175.0, 78.0, 'moderate', 25.50, 'น้ำหนักเกิน', 1784.00, 2765.00, 2350.00, 'maintain', 176.0, 294.0, 52.0, 65, '2025-01-10 08:30:00'),
(2, 2, '1995', 6, 15, 29, 'male', 175.0, 76.5, 'moderate', 24.98, 'น้ำหนักปกติ', 1776.00, 2752.00, 2339.00, 'maintain', 175.0, 293.0, 52.0, 72, '2025-02-10 09:15:00'),
(3, 2, '1995', 6, 15, 29, 'male', 175.0, 75.0, 'moderate', 24.49, 'น้ำหนักปกติ', 1768.00, 2739.00, 2328.00, 'maintain', 175.0, 291.0, 52.0, 75, '2025-03-10 08:00:00'),
(4, 2, '1995', 6, 15, 29, 'male', 175.0, 73.5, 'moderate', 23.99, 'น้ำหนักปกติ', 1760.00, 2727.00, 2318.00, 'lose', 174.0, 290.0, 51.0, 78, '2025-04-05 07:45:00'),
(5, 3, '1998', 3, 20, 27, 'female', 162.0, 58.0, 'light', 22.10, 'น้ำหนักปกติ', 1368.00, 1882.00, 1600.00, 'lose', 120.0, 200.0, 36.0, 70, '2025-01-15 07:00:00'),
(6, 3, '1998', 3, 20, 27, 'female', 162.0, 57.0, 'light', 21.72, 'น้ำหนักปกติ', 1362.00, 1873.00, 1592.00, 'lose', 119.0, 199.0, 35.0, 73, '2025-02-15 07:20:00');

-- --------------------------------------------------------

--
-- Table structure for table `bmi_history_corrupt_backup`
--

CREATE TABLE `bmi_history_corrupt_backup` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `birth_year` int(11) DEFAULT NULL,
  `birth_month` int(11) DEFAULT NULL,
  `birth_day` int(11) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `height` decimal(6,2) DEFAULT NULL,
  `weight` decimal(6,2) DEFAULT NULL,
  `activity_level` varchar(50) DEFAULT NULL,
  `bmi` decimal(8,2) DEFAULT NULL,
  `bmi_status` varchar(50) DEFAULT NULL,
  `bmr` decimal(10,2) DEFAULT NULL,
  `tdee` decimal(10,2) DEFAULT NULL,
  `daily_goal_cal` decimal(10,2) DEFAULT NULL,
  `goal` varchar(20) DEFAULT NULL,
  `recommended_protein` decimal(10,2) DEFAULT NULL,
  `recommended_carbs` decimal(10,2) DEFAULT NULL,
  `recommended_fat` decimal(10,2) DEFAULT NULL,
  `health_score` int(11) DEFAULT NULL,
  `recorded_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bmi_history_corrupt_backup`
--

INSERT INTO `bmi_history_corrupt_backup` (`id`, `user_id`, `birth_year`, `birth_month`, `birth_day`, `age`, `gender`, `height`, `weight`, `activity_level`, `bmi`, `bmi_status`, `bmr`, `tdee`, `daily_goal_cal`, `goal`, `recommended_protein`, `recommended_carbs`, `recommended_fat`, `health_score`, `recorded_at`) VALUES
(1, 2, -544829539, -2122273024, 5111917, -278633102, 'ate?2น้ำหนักเก', 0.00, 0.00, '??\0?\n?\0?	.\0?\0?\0?&\0?\04\0??????!\0\0\0\0\0t?\0\0\0\0\0\0\0\0', 0.00, 'ิ??\0?\n?\0?	#\0?\0?\0?%\0?\04\0ș?ԓ?!\0\0\0\0 \0t?\0\0\0\0\0\0\0\0?', 0.00, 0.00, 595968.02, '?\0?\0?#\0?\04\0˙??\0!\0', 54344201.14, 0.00, 0.00, 13056, '6191-03-27 04:41:59'),
(2, 2, -544829539, -2122273024, 4982125, -278633102, 'ate?bน้ำหนักปก', 0.00, 0.00, '??\0?\n?\0?	#\0?\0?\0?%\0?\04\0ș?ԓ?!\0\0\0\0 \0t?\0\0\0\0\0\0\0\0?\0', -224767.80, '\0?#\0?\04\0˙??\0!\0\0\0\0(\0t?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0_????', 0.00, 5.00, 0.00, '?\0\0\0\0\0\0?\0\0b?????\0?', 0.00, 0.00, 0.00, 31504539, '0000-00-00 00:00:00'),
(3, 2, -544829539, -2122273024, 4915309, -278633102, 'ate?1น้ำหนักปก', 0.00, 0.00, '??\0?\n?\0?	\0?\0?\0?#\0?\04\0˙??\0!\0\0\0\0(\0t?\0\0\0\0\0\0\0\0?', 0.00, 'น้ำหนักปกติ?X\0?Z\0?@\0?\0x\0?\0?\0?\0$\0ƙ??p\0!\0\0\0\08??', 0.00, 0.00, 0.00, '\0?\0?\0?\0#\0ə??u\0\0\0\0\0\0\0', 0.00, 0.00, 0.00, -2147483648, '0000-00-00 00:00:00'),
(4, 2, -544829539, -2122273024, 4785517, -278633102, 'ate?cน้ำหนักปก', 0.00, 0.00, '', 1760.00, '?\n?\0?	\0?\0?\0?\"\0?\03\0Ι?J{@!\0\0\0\00\0q?\0\0\0\0\0\0\0\0?\0\0\0\0', 0.00, 0.00, 0.00, '\0\0\08???\0\0\0\0\0\0\0\0?\0\0\0', 0.00, 0.00, 53148834.00, 3735660, '0000-00-00 00:00:00'),
(5, 3, -494693221, -2105499136, 3801196, -379099020, '?\nน้ำหนักปกต', 0.00, 5.88, '\0?Z\0?@\0?\0x\0?\0?\0?\0$\0ƙ??p\0!\0\0\0\08???\0\0\0\0\0\0\0\0?\0\0\0', 228352.57, '\0light?Hน้ำหนักปกติ?R\0?Q\0?8\0?\0w\0?\0?\0?\0#\0ə??u\0', 0.00, 0.00, 0.00, '\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0', 0.00, 0.00, NULL, -2147483648, NULL),
(6, 3, -494693221, -2105499136, 3735660, -379099020, '?Hน้ำหนักปกต', 0.00, 5.82, '', 0.00, '\0?8\0?\0w\0?\0?\0?\0#\0ə??u\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0', 0.00, 0.00, 0.00, '\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0', 0.00, 0.00, NULL, -2147483648, NULL);

-- --------------------------------------------------------

--
-- Stand-in structure for view `bmi_latest`
-- (See below for the actual view)
--
CREATE TABLE `bmi_latest` (
`id` int(11)
,`user_id` int(11)
,`birth_year` year(4)
,`birth_month` tinyint(4)
,`birth_day` tinyint(4)
,`age` tinyint(4)
,`gender` enum('male','female')
,`height_cm` decimal(5,1)
,`weight_kg` decimal(5,1)
,`activity_level` varchar(20)
,`activity_factor` decimal(4,3)
,`goal` enum('lose','maintain','gain')
,`bmi` decimal(5,2)
,`bmi_status` varchar(30)
,`bmr` decimal(8,2)
,`tdee` decimal(8,2)
,`daily_goal_kcal` decimal(8,2)
,`protein_g` decimal(6,1)
,`carbs_g` decimal(6,1)
,`fat_g` decimal(6,1)
,`health_score` tinyint(4)
,`calculated_at` datetime
);

-- --------------------------------------------------------

--
-- Stand-in structure for view `bmi_progress`
-- (See below for the actual view)
--
CREATE TABLE `bmi_progress` (
`id` int(11)
,`user_id` int(11)
,`calculated_at` datetime
,`weight_kg` decimal(5,1)
,`bmi` decimal(5,2)
,`bmr` decimal(8,2)
,`tdee` decimal(8,2)
,`daily_goal_kcal` decimal(8,2)
,`health_score` tinyint(4)
,`goal` enum('lose','maintain','gain')
,`weight_change` decimal(6,1)
,`bmi_change` decimal(6,2)
,`score_change` int(5)
);

-- --------------------------------------------------------

--
-- Table structure for table `bmi_records`
--

CREATE TABLE `bmi_records` (
  `id` int(11) NOT NULL COMMENT 'รหัสการคำนวณ (PK)',
  `user_id` int(11) NOT NULL COMMENT 'รหัสผู้ใช้ (FK → users.id)',
  `birth_year` year(4) NOT NULL COMMENT 'ปีเกิด ค.ศ. (dropdown: เช่น 2004)',
  `birth_month` tinyint(4) NOT NULL COMMENT 'เดือนเกิด 1-12 (dropdown: สิงหาคม = 8)',
  `birth_day` tinyint(4) NOT NULL COMMENT 'วันเกิด 1-31 (dropdown: เช่น 2)',
  `age` tinyint(4) NOT NULL COMMENT 'อายุที่คำนวณอัตโนมัติจากวันเกิด (ปี) — เช่น 21',
  `gender` enum('male','female') NOT NULL COMMENT 'เพศ (male=ชาย, female=หญิง)',
  `height_cm` decimal(5,1) NOT NULL COMMENT 'ส่วนสูง (ซม.) — เช่น 160.0',
  `weight_kg` decimal(5,1) NOT NULL COMMENT 'น้ำหนัก (กก.) — เช่น 64.0',
  `activity_level` varchar(20) NOT NULL COMMENT 'ระดับกิจกรรม: sedentary/light/moderate/active/veryactive',
  `activity_factor` decimal(4,3) NOT NULL COMMENT 'ตัวคูณกิจกรรม — เช่น 1.200 (นั่งทำงานส่วนใหญ่)',
  `goal` enum('lose','maintain','gain') NOT NULL COMMENT 'เป้าหมาย: ลดน้ำหนัก/รักษา/เพิ่ม',
  `bmi` decimal(5,2) NOT NULL COMMENT 'ค่า BMI = น้ำหนัก ÷ (ส่วนสูงเป็นเมตร)² — เช่น 25.0',
  `bmi_status` varchar(30) NOT NULL COMMENT 'สถานะ BMI: น้ำหนักน้อย/ปกติ/น้ำหนักเกิน/อ้วน',
  `bmr` decimal(8,2) NOT NULL COMMENT 'อัตราการเผาผลาญพื้นฐาน (kcal/วัน) — เช่น 1374',
  `tdee` decimal(8,2) NOT NULL COMMENT 'พลังงานที่ใช้ทั้งวัน (kcal/วัน) — เช่น 1649',
  `daily_goal_kcal` decimal(8,2) NOT NULL COMMENT 'เป้าหมายแคลอรี่/วัน — เช่น 1402 (ลดน้ำหนัก = TDEE×0.85)',
  `protein_g` decimal(6,1) DEFAULT NULL COMMENT 'โปรตีนที่แนะนำ (กรัม/วัน) = daily_goal×30%÷4',
  `carbs_g` decimal(6,1) DEFAULT NULL COMMENT 'คาร์โบไฮเดรตที่แนะนำ (กรัม/วัน) = daily_goal×50%÷4',
  `fat_g` decimal(6,1) DEFAULT NULL COMMENT 'ไขมันที่แนะนำ (กรัม/วัน) = daily_goal×20%÷9',
  `health_score` tinyint(4) DEFAULT NULL COMMENT 'คะแนนสุขภาพ 0-100 (calculateOverallHealth ใน JS)',
  `calculated_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันเวลาที่กดปุ่มคำนวณ'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='เก็บผลการคำนวณ BMI/BMR/TDEE ทุกครั้งที่กดปุ่มคำนวณ';

--
-- Dumping data for table `bmi_records`
--

INSERT INTO `bmi_records` (`id`, `user_id`, `birth_year`, `birth_month`, `birth_day`, `age`, `gender`, `height_cm`, `weight_kg`, `activity_level`, `activity_factor`, `goal`, `bmi`, `bmi_status`, `bmr`, `tdee`, `daily_goal_kcal`, `protein_g`, `carbs_g`, `fat_g`, `health_score`, `calculated_at`) VALUES
(1, 2, '2004', 8, 2, 21, 'female', 160.0, 67.0, 'sedentary', 1.200, 'lose', 26.20, 'น้ำหนักเกิน', 1390.00, 1668.00, 1418.00, 106.4, 177.3, 31.5, 62, '2025-01-10 08:30:00'),
(2, 2, '2004', 8, 2, 21, 'female', 160.0, 65.0, 'sedentary', 1.200, 'lose', 25.40, 'น้ำหนักเกิน', 1378.00, 1654.00, 1406.00, 105.5, 175.8, 31.2, 65, '2025-02-10 09:00:00'),
(3, 2, '2004', 8, 2, 21, 'female', 160.0, 64.0, 'sedentary', 1.200, 'lose', 25.00, 'น้ำหนักเกิน', 1374.00, 1649.00, 1402.00, 105.2, 175.1, 31.2, 68, '2025-03-08 08:45:00'),
(4, 2, '2004', 8, 2, 21, 'female', 160.0, 63.0, 'sedentary', 1.200, 'lose', 24.60, 'น้ำหนักปกติ', 1368.00, 1642.00, 1395.00, 104.6, 174.4, 31.0, 73, '2025-04-05 07:50:00'),
(5, 10, '2002', 6, 10, 23, 'male', 180.0, 45.0, '0', 1.200, 'gain', 13.90, 'น้ำหนักน้อย', 1465.00, 1758.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 00:12:19'),
(6, 10, '2002', 6, 10, 23, 'male', 180.0, 50.0, '0', 1.200, 'gain', 15.40, 'น้ำหนักน้อย', 1515.00, 1818.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 00:12:23'),
(7, 10, '1997', 12, 1, 28, 'female', 170.0, 55.0, '0', 1.200, 'lose', 19.00, 'น้ำหนักปกติ', 1312.00, 1574.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 00:27:28'),
(8, 11, '1997', 1, 1, 29, 'male', 180.0, 50.0, '0', 1.200, 'gain', 15.40, 'น้ำหนักน้อย', 1485.00, 1782.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 00:36:08'),
(9, 11, '1997', 1, 1, 29, 'male', 180.0, 53.0, '0', 1.200, 'gain', 16.40, 'น้ำหนักน้อย', 1515.00, 1818.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 00:37:30'),
(10, 10, '2002', 2, 2, 24, 'male', 170.0, 45.0, '0', 1.200, 'gain', 15.60, 'น้ำหนักน้อย', 1398.00, 1922.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 00:39:57'),
(14, 10, '2004', 8, 2, 21, 'female', 160.0, 64.0, '0', 1.200, 'lose', 25.00, 'น้ำหนักเกิน', 1374.00, 1649.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 01:15:06'),
(15, 10, '2004', 8, 2, 21, 'female', 160.0, 64.0, '0', 1.200, 'lose', 25.00, 'น้ำหนักเกิน', 1374.00, 1649.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 01:26:48'),
(16, 10, '2004', 8, 2, 21, 'female', 160.0, 64.0, '0', 1.200, 'lose', 25.00, 'น้ำหนักเกิน', 1374.00, 1649.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 01:31:25'),
(19, 12, '2007', 5, 8, 18, 'male', 185.0, 67.0, '0', 1.200, 'maintain', 19.60, 'น้ำหนักปกติ', 1741.00, 2089.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 01:33:29'),
(20, 12, '2007', 5, 8, 18, 'male', 185.0, 67.0, '0', 1.200, 'gain', 19.60, 'น้ำหนักปกติ', 1741.00, 2394.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 01:33:45'),
(21, 10, '2004', 8, 2, 21, 'female', 160.0, 60.0, '0', 1.200, 'maintain', 23.40, 'น้ำหนักปกติ', 1334.00, 1601.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-09 01:35:34'),
(22, 10, '2004', 8, 2, 21, 'female', 160.0, 63.0, '0', 1.200, 'maintain', 24.60, 'น้ำหนักปกติ', 1364.00, 1637.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-10 15:26:10'),
(23, 10, '2004', 8, 2, 21, 'female', 160.0, 63.0, '0', 1.200, 'lose', 24.60, 'น้ำหนักปกติ', 1364.00, 1637.00, 0.00, 0.0, 0.0, 0.0, 0, '2026-04-11 00:53:38'),
(24, 10, '2004', 8, 2, 21, 'female', 160.0, 63.0, 'sedentary', 1.200, 'lose', 24.60, 'น้ำหนักปกติ', 1364.00, 1637.00, 1391.00, 104.0, 174.0, 31.0, 80, '2026-04-11 01:04:26'),
(25, 10, '2004', 8, 2, 21, 'female', 160.0, 70.0, 'sedentary', 1.200, 'lose', 27.30, 'น้ำหนักเกิน', 1434.00, 1721.00, 1463.00, 110.0, 183.0, 33.0, 70, '2026-04-11 08:30:28'),
(26, 13, '1992', 7, 1, 33, 'female', 170.0, 50.0, 'light', 1.375, 'gain', 17.30, 'น้ำหนักน้อย', 1237.00, 1701.00, 1871.00, 140.0, 234.0, 42.0, 65, '2026-04-11 22:22:54'),
(27, 10, '2004', 8, 2, 21, 'female', 160.0, 63.0, 'sedentary', 1.200, 'lose', 24.60, 'น้ำหนักปกติ', 1364.00, 1637.00, 1391.00, 104.0, 174.0, 31.0, 80, '2026-04-11 22:24:40'),
(28, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-16 17:51:29'),
(29, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-17 14:40:43'),
(30, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-17 15:36:40'),
(31, 10, '2004', 8, 2, 21, 'female', 160.0, 61.0, 'sedentary', 1.200, 'lose', 23.80, 'น้ำหนักปกติ', 1344.00, 1613.00, 1371.00, 103.0, 171.0, 30.0, 80, '2026-04-17 15:44:51'),
(32, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-17 15:49:03'),
(33, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-17 15:49:43'),
(34, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-17 15:52:26'),
(35, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'maintain', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1625.00, 122.0, 203.0, 36.0, 80, '2026-04-18 00:54:39'),
(36, 10, '2004', 8, 2, 21, 'female', 160.0, 62.0, 'sedentary', 1.200, 'lose', 24.20, 'น้ำหนักปกติ', 1354.00, 1625.00, 1381.00, 104.0, 173.0, 31.0, 80, '2026-04-27 15:22:41'),
(37, 10, '2004', 8, 2, 21, 'female', 160.0, 60.0, 'sedentary', 1.200, 'maintain', 23.40, 'น้ำหนักปกติ', 1334.00, 1601.00, 1601.00, 120.0, 200.0, 36.0, 80, '2026-04-27 15:45:09'),
(38, 16, '1999', 1, 2, 27, 'male', 180.0, 50.0, 'light', 1.375, 'gain', 15.40, 'น้ำหนักน้อย', 1495.00, 2056.00, 2262.00, 170.0, 283.0, 50.0, 65, '2026-04-27 15:48:59'),
(39, 16, '1999', 1, 2, 27, 'male', 180.0, 50.0, 'light', 1.375, 'gain', 15.40, 'น้ำหนักน้อย', 1495.00, 2056.00, 2262.00, 170.0, 283.0, 50.0, 65, '2026-04-27 15:56:32'),
(40, 16, '1999', 1, 2, 27, 'male', 180.0, 55.0, 'light', 1.375, 'gain', 17.00, 'น้ำหนักน้อย', 1545.00, 2124.00, 2336.00, 175.0, 292.0, 52.0, 70, '2026-04-27 16:35:45'),
(41, 16, '1999', 1, 2, 27, 'male', 180.0, 57.0, 'light', 1.375, 'gain', 17.60, 'น้ำหนักน้อย', 1565.00, 2152.00, 2367.00, 178.0, 296.0, 53.0, 70, '2026-04-27 16:43:24');

-- --------------------------------------------------------

--
-- Table structure for table `bmi_records_corrupt_backup_2`
--

CREATE TABLE `bmi_records_corrupt_backup_2` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `birth_year` int(11) NOT NULL,
  `birth_month` int(11) NOT NULL,
  `birth_day` int(11) NOT NULL,
  `age` int(11) NOT NULL,
  `gender` varchar(20) NOT NULL,
  `height_cm` decimal(6,2) NOT NULL,
  `weight_kg` decimal(6,2) NOT NULL,
  `activity_level` varchar(50) NOT NULL,
  `activity_factor` decimal(4,2) NOT NULL DEFAULT 1.20,
  `goal` varchar(50) NOT NULL,
  `bmi` decimal(6,2) NOT NULL,
  `bmi_status` varchar(50) NOT NULL,
  `bmr` decimal(8,2) NOT NULL,
  `tdee` decimal(8,2) NOT NULL,
  `daily_goal_kcal` decimal(8,2) NOT NULL,
  `protein_g` decimal(8,2) NOT NULL,
  `carbs_g` decimal(8,2) NOT NULL,
  `fat_g` decimal(8,2) NOT NULL,
  `health_score` int(11) NOT NULL DEFAULT 0,
  `calculated_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bmi_records_corrupt_backup_2`
--

INSERT INTO `bmi_records_corrupt_backup_2` (`id`, `user_id`, `birth_year`, `birth_month`, `birth_day`, `age`, `gender`, `height_cm`, `weight_kg`, `activity_level`, `activity_factor`, `goal`, `bmi`, `bmi_status`, `bmr`, `tdee`, `daily_goal_kcal`, `protein_g`, `carbs_g`, `fat_g`, `health_score`, `calculated_at`) VALUES
(1, 2, -393706859, -2105499648, 4391027, -446405266, '', 0.00, 0.00, '??\Zน?', 0.00, 'ำหนักเกิน?n\0?', 0.00, '?\0?\0j?\0??\0??????!	\0\0\0\0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0', 671173.98, 0.00, 0.00, 0.00, -28159.80, 0.00, -2101241419, '6660-12-00 02:04:09'),
(2, 2, -393706859, -2105499648, 4259955, -446405266, '', 0.00, 0.00, '??(น?', 0.00, 'ำหนักเกิน?b\0?', 0.00, '~\0?\0i?\0??\0???Ԑ\0!	\0\0\0 \0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0h', 80576.00, 0.00, 543179.64, 0.00, 0.00, 0.04, -2147483648, '0082-04-00 00:00:00'),
(3, 2, -393706859, -2105499648, 4194419, -446405266, '', 0.00, 0.00, '??\0น?', 0.00, 'ำหนักเกิน?^\0?', 0.00, '', 0.00, 0.00, 0.00, -380669.59, 0.00, 0.00, -2080364544, '0000-00-00 00:00:00'),
(4, 2, -393706859, -2105499648, 4128883, -446405266, '', 0.00, 0.00, '??<น?', 0.00, 'ำหนักปกติ?X\0?', 0.00, 's\0?\0h?\0??\0\0ə?J|?!\0\0\00\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nf', 719488.13, 0.00, 0.00, 0.00, 0.00, 0.00, 948035768, '0000-00-00 00:00:00'),
(5, 10, -427390313, -2122271744, 2949168, 16828419, '', 13.90, 0.00, '?', 0.00, 'ำหนักน้อย??\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????!\0\0\08\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 772931.23, 0.00, 0.00, 0.07, 0.00, 0.00, -2147483648, '0000-00-00 00:00:00'),
(6, 10, -427390313, -2122271744, 3276848, 16828419, '', 15.40, 0.00, '?', 0.00, 'ำหนักน้อย??\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -2147483520, '0000-00-00 00:00:00'),
(7, 10, -510885476, -2105497088, 3604528, 16828417, '', 19.00, 0.00, '?', 0.00, 'ำหนักปกติ? \0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0?????!', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -2147480735, '0118-08-14 16:06:00'),
(8, 11, -511606371, -2122271744, 3276848, 16828419, '', 15.40, 0.00, '?', 0.00, 'ำหนักน้อย??\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????	!\0\0\0P\0o?\0\0	\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0', 0.00, 0.00, 0.00, 0.00, -355686.70, 182201.33, -2130706432, '2520-06-08 08:00:00'),
(9, 11, -511606371, -2122271744, 3473456, 16828419, '', 16.40, 0.00, '?', 0.00, 'ำหนักน้อย??\0?', 0.00, '\0\0\0?\0\0\0?', 0.00, 0.00, 685906.09, 0.00, 0.00, 0.00, -1979711488, '0000-00-00 00:00:00'),
(10, 10, -427654504, -2122274304, 2949168, 16828419, '', 15.60, 0.00, '?', 0.00, 'ำหนักน้อย?v\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????	?!\0\0\0`\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 1374.00, 1649.00, 0.00, 0.00, 0, '0000-00-00 00:02:00'),
(14, 10, -393706859, -2105499648, 4194352, 16828417, '', 25.00, 0.00, '?', 0.00, 'ำหนักเกิน?^\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0?????!\0\0h\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 92836353, '0056-12-00 08:01:03'),
(15, 10, -393706859, -2105499648, 4194352, 16828417, '', 25.00, 0.00, '?', 0.00, 'ำหนักเกิน?^\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0?????!\0\0\0p\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -2147483520, '0000-00-00 00:00:00'),
(16, 10, -393706859, -2105499648, 4194352, 16828417, '', 25.00, 0.00, '?', 0.00, 'ำหนักเกิน?^\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0?????!\0\0\0x\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 31504539, '0000-00-00 00:00:00'),
(19, 12, -343570286, -2122270464, 4390960, 16828418, '', 19.60, 0.00, '?', 0.00, 'ำหนักปกติ??\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????]!\0\0\0?\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0', 1601.00, 0.00, 0.00, 0.00, 0.00, 0.00, -1730010879, '0082-05-31 23:00:00'),
(20, 12, -343570286, -2122270464, 4390960, 16828419, '', 19.60, 0.00, '?', 0.00, 'ำหนักปกติ??\0?	', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????m!\0\0?\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 440645.54, 0.00, 0.00, 0.00, -2139095040, '0043-01-00 00:00:00'),
(21, 10, -393706859, -2105499648, 3932208, 16828418, '', 23.40, 0.00, '?', 0.00, 'ำหนักปกติ?6\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0?????!\0\0\0?\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 0.00, 0.00, -355686.70, 373834.33, -2130706432, '0000-00-00 00:00:00'),
(22, 10, -393706859, -2105499648, 4128816, 16828418, '', 24.60, 0.00, '?', 0.00, 'ำหนักปกติ?T\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0??????!\0\0\0?\0o?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 0.00, 0.00, -380671.47, 685910.17, -1709111040, '0000-00-00 00:00:00'),
(23, 10, -393706859, -2105499648, 4128816, 16828417, '', 24.60, 0.00, '?', 0.00, 'ำหนักปกติ?T\0?', 0.00, '\0\0\0?\0\0\0?\0\0\0?\0\0\0????\rf!	\0\0\0?\0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, -387583.87, 0.00, 0.00, 0.00, 0.00, -2147483520, '0000-00-00 00:00:00'),
(24, 10, -393706859, -2105499648, 4128883, -446405266, '', 0.00, 0.00, '??<น?', 0.00, 'ำหนักปกติ?T\0?', 0.00, 'o\0?\0h\0?\0?\0?\0\0Й??\Z!	\0\0?\0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nh', 0.00, 0.00, 1434.00, 1721.00, 1463.00, 110.00, 46848, '0000-00-16 16:03:06'),
(25, 10, -393706859, -2105499648, 4587635, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักเกิน??\0?', 0.00, '?\0?\0n\0?\0?\0?\0!\0ƙ????!\0\0\0', 0.00, 0.00, 0.00, 0.00, 0.00, 0.13, -595099231, '0000-00-00 00:00:00'),
(26, 13, -595099231, -2105497088, 3276908, -379099020, '', 0.00, 0.00, 'น?', 0.00, 'ำหนักน้อย??\0?', 0.00, 'O\0?\0?\0?\0?\0?\0*\0????e?!	\0\0\0?\0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\n', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -211458971, '1382-00-15 08:54:07'),
(27, 10, -393706859, -2105499648, 4128883, -446405266, '', 0.00, 0.00, '??<น?', 0.00, 'ำหนักปกติ?T\0?', 0.00, 'o\0?\0h\0?\0?\0?\0\0Й??f(!	\0\0\0?\0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nh', 0.00, 0.00, 0.00, -810399.71, 0.00, 0.00, 950788280, '2038-04-28 11:07:32'),
(28, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'e\0?\0h\0?\0?\0?\0\0Й???!	\0\0?\0w?\0\0\0\0\0\0\0\0?', 0.00, 0.00, 0.00, 0.00, 97280.62, 0.00, -445746079, '0000-00-00 00:00:00'),
(29, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'e\0?\0h\0?\0?\0?\0\0Й???+!	\0\0\0?\0w?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nh', 0.00, 0.00, 1344.00, 1613.00, 1371.00, 103.00, 43776, '0000-00-15 00:03:16'),
(30, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'e\0?\0h\0?\0?\0?\0\0Й???(!	\0\0\0?\0w?\0\0\0\0\0\0\0\0?\0\0\0', 0.00, 0.00, 557717.02, 0.00, 0.00, 0.00, -512591487, '0000-00-00 00:00:00'),
(31, 10, -393706859, -2105499648, 3997811, -446405266, '', 0.00, 0.00, '??Pน?', 0.00, 'ำหนักปกติ?@\0?', 0.00, '[\0?\0g\0?\0?\0?\0\0Й???3!	\0\0\0?\0w?\0\0 \0\0\0\0\0\0?', 0.00, 0.00, 0.00, 0.00, 97280.62, 0.00, -445746079, '0000-00-00 00:00:00'),
(32, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'e\0?\0h\0?\0?\0?\0\0Й???C!	\0\0?\0w?\0\0!\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nh', 557717.02, 0.00, 0.00, 0.00, 0.00, 0.00, -1743462216, '0000-00-00 00:00:00'),
(33, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'e\0?\0h\0?\0?\0?\0\0Й???k!	\0\0\0?\0w?\0\0\"\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nh', 0.00, 0.00, -810399.71, 0.00, 0.00, 0.00, 434157745, '0000-00-00 00:00:00'),
(34, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'e\0?\0h\0?\0?\0?\0\0Й???\Z!	\0\0\0?\0w?\0\0#\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\nh', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -2145124144, '2026-04-18 00:54:39'),
(35, 10, -393706859, -2105499648, 4063347, -446405266, '', 0.00, 0.00, '??น?', 0.00, 'ำหนักปกติ?J\0?', 0.00, 'Y\0?\0z\0?\0?\0?\0$\0Й??\r?!\0\0', 0.00, 0.00, 0.00, 0.00, 0.00, 0.16, -410676586, '0000-00-00 00:00:00'),
(36, 16, -410676586, -2122274560, 4064621, -278633102, '', 0.00, 258.38, '?Zน?', 0.00, 'ำหนักปกติ?(\0?	', 0.00, '	?\0?\0?\0?1\0?\06\0ՙ??-!\0\0??\0\0%\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0g', 0.00, 0.00, 0.00, 0.00, 0.00, -425727.55, -2088752836, '0000-00-00 00:00:00'),
(37, 16, -410676586, -2122274560, 4259949, -278633102, '', 0.00, 258.38, '?Pน?', 0.00, 'ำหนักปกติ?A\0?	', 0.00, '	?\0?\0?\0?6\0?\07\0ՙ??s	\0\0\0??\0\0+\0\0\0\0\0\0?\0\0\0\0\0', 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, -108986168, '9806-09-11 12:12:32'),
(39, 10, -410676586, -2122274560, 4064621, -278633102, '', 0.00, 258.38, '?Zน?', 0.00, 'ำหนักปกติ?(\0?	', 0.00, '	?\0?\0?\0?1\0?\06\0?', 685933.93, 401672.00, 0.00, 0.00, 0.00, 0.00, -2147483648, '0082-04-00 00:00:00'),
(43, 17, -108490620, -2122278144, 6553715, -446405266, '', 0.00, 0.00, '??)<อ?', 0.00, 'วน??\0?	', 0.00, '\n\0?\0?\0?C\0?\09\0????$-?\0?\0?\0?1\0?\06\0ՙ??!\0\0???\0', 0.00, 0.00, 0.00, 716224.06, 0.00, 721024.09, 184582144, '4332-06-00 00:04:49'),
(44, 19, -410676586, -2122274560, 4064621, -278633102, '', 0.00, 258.38, '?Zน?', 0.00, 'ำหนักปกติ?(\0?	', 0.00, '	?\0?\0?\0?1\0?\06\0ՙ??7r!\0\0(\0x?\0\0-\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0\ng', 685939.56, 167308.08, 0.00, 0.00, 0.00, 0.00, -2139095040, '0000-00-00 00:00:00'),
(45, 10, -410676586, -2122274560, 4064621, -278633102, '', 0.00, 258.38, '?Zน?', 0.00, 'ำหนักปกติ?(\0?	', 0.00, '	?\0?\0?\0?1\0?\06\0ՙ??8?\00ﬀ\0\0.\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?', 2129.00, 2129.00, 160.00, 266.00, 47.00, 0.65, 431601016, '1732-12-00 00:00:00'),
(46, 20, 2024, 3, 4, 2, 'female', 155.00, 75.00, 'light', 1.38, 'maintain', 31.20, 'อ้วน', 1548.00, 2129.00, 2129.00, 160.00, 266.00, 47.00, 65, '2026-04-26 23:34:22');

-- --------------------------------------------------------

--
-- Table structure for table `calculator_history`
--

CREATE TABLE `calculator_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `weight` decimal(5,1) NOT NULL,
  `height` decimal(5,1) NOT NULL,
  `age` tinyint(3) UNSIGNED NOT NULL,
  `gender` enum('male','female') NOT NULL,
  `activity` varchar(20) NOT NULL,
  `goal` enum('lose','maintain','gain') NOT NULL,
  `bmi` decimal(5,2) NOT NULL,
  `bmr` decimal(8,2) NOT NULL,
  `tdee` decimal(8,2) NOT NULL,
  `daily_goal` decimal(8,2) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL COMMENT 'รหัสข้อความ (Primary Key)',
  `name` varchar(100) NOT NULL COMMENT 'ชื่อผู้ส่ง',
  `email` varchar(150) NOT NULL COMMENT 'อีเมลผู้ส่ง',
  `subject` varchar(200) NOT NULL COMMENT 'หัวข้อข้อความ',
  `message` text NOT NULL COMMENT 'เนื้อหาข้อความ',
  `is_read` tinyint(1) NOT NULL DEFAULT 0 COMMENT '0=ยังไม่อ่าน, 1=อ่านแล้ว',
  `sent_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันเวลาที่ส่ง'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางข้อความติดต่อจากผู้ใช้งาน';

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages_corrupt_backup_2`
--

CREATE TABLE `contact_messages_corrupt_backup_2` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages_corrupt_backup_2`
--

INSERT INTO `contact_messages_corrupt_backup_2` (`id`, `user_id`, `name`, `email`, `phone`, `subject`, `message`, `created_at`) VALUES
(1, 17, '11 สุภชา', 'supacha928@gmail.com', NULL, 'dasfsd', '[Recovered from audit_logs: original message unavailable]', '2026-04-25 16:34:51'),
(2, 17, 'สุภชา', 'supacha928@gmail.com', NULL, 'หเหด', '[Recovered from audit_logs: original message unavailable]', '2026-04-25 17:14:39'),
(3, 17, '11 สุภชา', 'supacha928@gmail.com', NULL, 'ำดมหมด', '[Recovered from audit_logs: original message unavailable]', '2026-04-25 17:42:09'),
(4, 17, '11 สุภชา', 'supacha928@gmail.com', NULL, 'dasfsd', '[Recovered from audit_logs: original message unavailable]', '2026-04-25 17:43:20'),
(5, 10, '11 สุภชา', 'supacha928@gmail.com', NULL, 'ดเกดก', '[Recovered from audit_logs: original message unavailable]', '2026-04-25 17:54:19'),
(6, 10, '11 สุภชา', 'supacha928@gmail.com', NULL, 'alsdkas', '[Recovered from audit_logs: original message unavailable]', '2026-04-25 19:43:19');

-- --------------------------------------------------------

--
-- Table structure for table `foods`
--

CREATE TABLE `foods` (
  `id` int(11) NOT NULL COMMENT 'รหัสอาหาร (Primary Key)',
  `name` varchar(150) NOT NULL COMMENT 'ชื่ออาหาร',
  `calories` decimal(8,2) NOT NULL DEFAULT 0.00 COMMENT 'แคลอรี่ (kcal)',
  `protein` decimal(8,2) NOT NULL DEFAULT 0.00 COMMENT 'โปรตีน (กรัม)',
  `carbs` decimal(8,2) NOT NULL DEFAULT 0.00 COMMENT 'คาร์โบไฮเดรต (กรัม)',
  `fat` decimal(8,2) NOT NULL DEFAULT 0.00 COMMENT 'ไขมัน (กรัม)',
  `category` varchar(100) DEFAULT NULL COMMENT 'หมวดหมู่อาหาร เช่น โปรตีน, คาร์โบไฮเดรต, ผลไม้',
  `created_by` int(11) DEFAULT NULL COMMENT 'รหัส user ที่เพิ่มอาหารนี้ (FK -> users.id)',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันที่บันทึกข้อมูล',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'วันที่แก้ไขล่าสุด'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางข้อมูลอาหารและโภชนาการ';

--
-- Dumping data for table `foods`
--

INSERT INTO `foods` (`id`, `name`, `calories`, `protein`, `carbs`, `fat`, `category`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 'ข้าวสวย (1 ทัพพี)', 130.00, 2.70, 28.20, 0.30, 'คาร์โบไฮเดรต', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(2, 'ไข่ต้ม (1 ฟอง)', 77.00, 6.30, 0.60, 5.30, 'โปรตีน', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(3, 'อกไก่ต้ม (100 กรัม)', 165.00, 31.00, 0.00, 3.60, 'โปรตีน', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(4, 'กล้วยหอม (1 ผล)', 89.00, 1.10, 22.80, 0.30, 'ผลไม้', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(5, 'นมจืดพร่องมันเนย (1 แก้ว)', 102.00, 8.20, 12.20, 2.40, 'นมและผลิตภัณฑ์', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(6, 'ผัดคะน้าหมูกรอบ', 320.00, 15.00, 20.00, 20.00, 'อาหารจานหลัก', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(7, 'ส้มตำ (1 จาน)', 130.00, 5.00, 20.00, 4.00, 'อาหารจานหลัก', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(8, 'ขนมปังโฮลวีต (2 แผ่น)', 138.00, 6.00, 24.00, 2.00, 'คาร์โบไฮเดรต', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(9, 'อะโวคาโด (ครึ่งลูก)', 120.00, 1.50, 6.40, 11.00, 'ผลไม้', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(10, 'กาแฟดำ (ไม่ใส่น้ำตาล)', 5.00, 0.30, 0.00, 0.00, 'เครื่องดื่ม', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(11, 'ปลาแซลมอนย่าง (100 กรัม)', 208.00, 20.00, 0.00, 13.00, 'โปรตีน', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(12, 'สลัดผักรวม', 35.00, 1.50, 6.00, 0.50, 'ผัก', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(13, 'โยเกิร์ตกรีก (1 ถ้วย)', 100.00, 17.00, 6.00, 0.70, 'นมและผลิตภัณฑ์', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(14, 'ถั่วอบ (1 กำมือ)', 170.00, 5.00, 6.00, 15.00, 'ของว่าง', 2, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(15, 'ข้าวกล้อง (1 ทัพพี)', 110.00, 2.60, 23.00, 0.90, 'คาร์โบไฮเดรต', 2, '2026-04-07 01:13:44', '2026-04-07 01:13:44'),
(17, 'ข้าวมันไก่', 400.00, 100.00, 50.00, 50.00, '0', NULL, '2026-04-10 14:13:38', '2026-04-10 14:13:38');

-- --------------------------------------------------------

--
-- Table structure for table `foods_corrupt_backup_2`
--

CREATE TABLE `foods_corrupt_backup_2` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `name` varchar(190) NOT NULL,
  `serving_size` decimal(8,2) NOT NULL,
  `calories` decimal(8,2) NOT NULL DEFAULT 0.00,
  `protein` decimal(8,2) NOT NULL DEFAULT 0.00,
  `carbs` decimal(8,2) NOT NULL DEFAULT 0.00,
  `fat` decimal(8,2) NOT NULL DEFAULT 0.00,
  `fiber` decimal(8,2) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `foods_corrupt_backup_2`
--

INSERT INTO `foods_corrupt_backup_2` (`id`, `user_id`, `name`, `serving_size`, `calories`, `protein`, `carbs`, `fat`, `fiber`, `notes`, `category`, `created_at`) VALUES
(1, 1, 'ข้าวสวย (1 ทัพพี)', 130.00, 2.70, 28.20, 0.30, 0.00, 0.00, '', '??ร์โบไฮเดรต?\0\0', '2026-04-07 01:13:44'),
(2, 1, 'ไข่ต้ม (1 ฟอง)', 77.00, 6.30, 0.60, 5.30, 0.00, 0.00, '', '??รตีน?\0\0', '2026-04-07 01:13:44'),
(3, 1, 'อกไก่ต้ม (100 กรัม)', 165.00, 31.00, 0.00, 3.60, 0.00, 0.00, '', '??รตีน?\0\0', '2026-04-07 01:13:44'),
(4, 1, 'กล้วยหอม (1 ผล)', 89.00, 1.10, 22.80, 0.30, 0.00, 0.00, '', '??ไม้?\0\0', '2026-04-07 01:13:44'),
(5, 1, 'นมจืดพร่องมันเนย (1 แก้ว)', 102.00, 8.20, 12.20, 2.40, 0.00, 0.00, '', '??และผลิตภัณฑ์?\0\0', '2026-04-07 01:13:44'),
(6, 1, 'ผัดคะน้าหมูกรอบ', 320.00, 15.00, 20.00, 20.00, 0.00, 0.00, '', '??หารจานหลัก?\0\0', '2026-04-07 01:13:44'),
(7, 1, 'ส้มตำ (1 จาน)', 130.00, 5.00, 20.00, 4.00, 0.00, 0.00, '', '??หารจานหลัก?\0\0', '2026-04-07 01:13:44'),
(8, 1, 'ขนมปังโฮลวีต (2 แผ่น)', 138.00, 6.00, 24.00, 2.00, 0.00, 0.00, '', '??ร์โบไฮเดรต?\0\0', '2026-04-07 01:13:44'),
(9, 1, 'อะโวคาโด (ครึ่งลูก)', 120.00, 1.50, 6.40, 11.00, 0.00, 0.00, '', '??ไม้?\0\0', '2026-04-07 01:13:44'),
(10, 1, 'กาแฟดำ (ไม่ใส่น้ำตาล)', 5.00, 0.30, 0.00, 0.00, 0.00, 0.00, '', '??รื่องดื่ม?\0\0', '2026-04-07 01:13:44'),
(11, 1, 'ปลาแซลมอนย่าง (100 กรัม)', 208.00, 20.00, 0.00, 13.00, 0.00, 0.00, '', '??รตีน?\0\0', '2026-04-07 01:13:44'),
(12, 1, 'สลัดผักรวม', 35.00, 1.50, 6.00, 0.50, 0.00, 0.00, '', '??ก?\0\0', '2026-04-07 01:13:44'),
(13, 1, 'โยเกิร์ตกรีก (1 ถ้วย)', 100.00, 17.00, 6.00, 0.70, 0.00, 0.00, '', '??และผลิตภัณฑ์?\0\0', '2026-04-07 01:13:44'),
(14, 1, 'ถั่วอบ (1 กำมือ)', 170.00, 5.00, 6.00, 15.00, 0.00, 0.00, '', '??งว่าง?\0\0', '2026-04-07 01:13:44'),
(15, 1, 'ข้าวกล้อง (1 ทัพพี)', 110.00, 2.60, 23.00, 0.90, 0.00, 0.00, '', '??ร์โบไฮเดรต?\0\0', '2026-04-07 01:13:44'),
(19, 1, 'กุ้งย่าง', 140.00, 25.00, 20.00, 8.00, 0.00, NULL, '', 'breakfast', '2026-04-22 12:24:03'),
(44, 1, 'สุกี้ไก่', 100.00, 10.00, 10.00, 5.00, 0.00, NULL, '', 'lunch', '2026-04-22 13:24:30'),
(48, 10, 'อั่งเปาอึ่งไข่', 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '\0dB', 'snack', '0000-00-00 00:00:00'),
(49, 16, 'ไข่ต้มน้ำตา', 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '\0?B', 'breakfast', '7618-12-00 14:02:56'),
(50, 10, 'ผัดพริกแกง', 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '\04B', 'lunch', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `food_logs`
--

CREATE TABLE `food_logs` (
  `id` int(11) NOT NULL COMMENT 'รหัสการบันทึก (Primary Key)',
  `user_id` int(11) NOT NULL COMMENT 'รหัสผู้ใช้ (FK -> users.id)',
  `food_id` int(11) DEFAULT NULL COMMENT 'รหัสอาหาร (FK -> foods.id) — NULL ถ้าเป็นอาหารที่พิมพ์ชื่อเอง',
  `food_name` varchar(150) NOT NULL COMMENT 'ชื่ออาหาร (คัดลอกจาก foods หรือกรอกเอง)',
  `meal_type` enum('breakfast','lunch','dinner','snack') NOT NULL COMMENT 'มื้ออาหาร: เช้า/กลางวัน/เย็น/ว่าง',
  `serving_qty` decimal(6,2) NOT NULL DEFAULT 1.00 COMMENT 'จำนวนที่ทาน (1 = 1 serving)',
  `calories` decimal(8,2) NOT NULL DEFAULT 0.00 COMMENT 'แคลอรี่รวม (kcal)',
  `protein` decimal(7,2) DEFAULT 0.00 COMMENT 'โปรตีนรวม (กรัม)',
  `carbs` decimal(7,2) DEFAULT 0.00 COMMENT 'คาร์บรวม (กรัม)',
  `fat` decimal(7,2) DEFAULT 0.00 COMMENT 'ไขมันรวม (กรัม)',
  `log_date` date NOT NULL COMMENT 'วันที่บันทึก (YYYY-MM-DD)',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันเวลาที่บันทึก'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางบันทึกการรับประทานอาหารประจำวันของผู้ใช้';

--
-- Dumping data for table `food_logs`
--

INSERT INTO `food_logs` (`id`, `user_id`, `food_id`, `food_name`, `meal_type`, `serving_qty`, `calories`, `protein`, `carbs`, `fat`, `log_date`, `created_at`) VALUES
(1, 2, 2, 'ไข่ต้ม (1 ฟอง)', 'breakfast', 2.00, 154.00, 12.60, 1.20, 10.60, '2025-04-05', '2026-04-07 01:13:44'),
(2, 2, 1, 'ข้าวสวย (1 ทัพพี)', 'breakfast', 1.00, 130.00, 2.70, 28.20, 0.30, '2025-04-05', '2026-04-07 01:13:44'),
(3, 2, 3, 'อกไก่ต้ม (100 กรัม)', 'lunch', 1.00, 165.00, 31.00, 0.00, 3.60, '2025-04-05', '2026-04-07 01:13:44'),
(4, 2, 1, 'ข้าวสวย (1 ทัพพี)', 'lunch', 2.00, 260.00, 5.40, 56.40, 0.60, '2025-04-05', '2026-04-07 01:13:44'),
(5, 2, 12, 'สลัดผักรวม', 'lunch', 1.00, 35.00, 1.50, 6.00, 0.50, '2025-04-05', '2026-04-07 01:13:44'),
(6, 2, 3, 'อกไก่ต้ม (100 กรัม)', 'dinner', 1.00, 165.00, 31.00, 0.00, 3.60, '2025-04-05', '2026-04-07 01:13:44'),
(7, 2, 8, 'ขนมปังโฮลวีต (2 แผ่น)', 'dinner', 1.00, 138.00, 6.00, 24.00, 2.00, '2025-04-05', '2026-04-07 01:13:44'),
(8, 2, 4, 'กล้วยหอม (1 ผล)', 'snack', 1.00, 89.00, 1.10, 22.80, 0.30, '2025-04-05', '2026-04-07 01:13:44');

-- --------------------------------------------------------

--
-- Table structure for table `food_logs_corrupt_backup`
--

CREATE TABLE `food_logs_corrupt_backup` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `food_id` int(11) DEFAULT NULL,
  `food_name` varchar(255) DEFAULT NULL,
  `meal_type` varchar(20) DEFAULT NULL,
  `serving_qty` decimal(10,2) DEFAULT NULL,
  `calories` decimal(10,2) DEFAULT NULL,
  `protein` decimal(10,2) DEFAULT NULL,
  `carbs` decimal(10,2) DEFAULT NULL,
  `fat` decimal(10,2) DEFAULT NULL,
  `log_date` date DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_logs_corrupt_backup`
--

INSERT INTO `food_logs_corrupt_backup` (`id`, `user_id`, `food_id`, `food_name`, `meal_type`, `serving_qty`, `calories`, `protein`, `carbs`, `fat`, `log_date`, `created_at`) VALUES
(1, 2, 2, 'ไข่ต้ม (1 ฟอง)?\0?\0?\0?\0<?\0?\0\n<?҅???l)\0\0\0\0e?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?\0\0ข้าวส??', '?ย (1 ทัพพี)?\0?\0?\0', 0.00, 36810913.41, 0.00, 0.00, 0.00, '0000-00-00', '9827-06-24 02:53:59'),
(2, 2, 1, 'ข้าวสวย (1 ทัพพี)?\0?\0?\0?\0F?\0?\0\0?҅???l+\0\0\0 \0g?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?\0\0อก?', '??ก่ต้ม (', 0.00, 0.00, 0.00, 56335744.01, 0.00, NULL, '0000-00-15 16:02:00'),
(3, 2, 3, 'อกไก่ต้ม (100 กรัม)?\0?\0?\0?\0\0?\0\0\0?\0<?҅???l)\0\0(\0e?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?\0\0ข??', '?าวสวย (1', 0.00, 0.00, 0.00, 91880064.02, 0.00, NULL, NULL),
(4, 2, 1, 'ข้าวสวย (1 ทัพพี)?\0?\0?\0(?\08(?\0\0<?҅???l\0\0\00\0Z?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?\0\0สล?', '??ดผักร??', 69038753.02, 65664.00, 0.00, 0.00, 0.00, NULL, '0000-00-00 00:00:00'),
(5, 2, 12, 'สลัดผักรวม?\0?\0#\0?\02?\0\0?\0\02?҅???l+\0\0\08\0g?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?\0\0อกไก่ต', '้ม (100 กร?', 0.00, 0.00, 0.00, 0.00, 0.00, '0000-00-00', NULL),
(6, 2, 3, 'อกไก่ต้ม (100 กรัม)?\0?\0?\0?\0\0?\0\0\0?\0<?҅???l5\0\0\0@\0q?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0?\0\0ข??', '?มปังโฮ', 0.00, 0.00, 49297192.50, 0.00, 0.00, NULL, NULL),
(7, 2, 8, 'ขนมปังโฮลวีต (2 แผ่น)?\0?\0?\0?\0\0?\0\0?\0\0?҅???l#\0\0\0H?2?\0\0\0\0\0\0\0\0?\0\0\0\0\0\0?\0\0', '?\0\0กล้ว??', 0.00, 0.00, 0.00, 0.00, 0.00, NULL, '0000-01-12 16:02:00'),
(8, 2, 4, 'กล้วยหอม (1 ผล)?\0?\0Y\0?\0\n?\0P?\0\0?҅???l\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0', '\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0\0', 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_history`
--

CREATE TABLE `password_history` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `old_password` varchar(255) DEFAULT NULL,
  `new_password` varchar(255) NOT NULL,
  `changed_at` datetime DEFAULT current_timestamp(),
  `change_type` enum('reset','change') DEFAULT 'reset'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_history`
--

INSERT INTO `password_history` (`id`, `user_id`, `email`, `old_password`, `new_password`, `changed_at`, `change_type`) VALUES
(1, 10, '022sau@gmail.com', '$2y$10$iEC83hSCzb97Nk8rWQWtB.03tXGTqotL2LnMRv1jCe4Q7gqhWygrG', '$2y$10$3qPBBJnRXbqH9BXCHxX5SeCHdHOicaAq5rNj54z.AAZlQF7KuTWQC', '2026-04-09 00:07:11', 'reset'),
(2, 10, '022sau@gmail.com', '$2y$10$3qPBBJnRXbqH9BXCHxX5SeCHdHOicaAq5rNj54z.AAZlQF7KuTWQC', '$2y$10$rn3kp7wWq3hmgr6SlVZbR.bzvF8R4KJ6Ec62SQLrAqo2tu48BJebC', '2026-04-09 00:38:44', 'reset'),
(3, 12, '024@gmail.com', '$2y$10$WLVyDCgM0nJ/yvXAX2ZwtevwlipfXb0FBaXxjDfL0AlFMI.AF6Dfu', '$2y$10$.p8q4FVeStYLvcEsnU4F5ul4ewtqFnkDOKOwnwrFmgPSTqplpxVK6', '2026-04-09 01:08:32', 'reset'),
(4, 13, 'qqq@gmil.com', '$2y$10$/lcdh6xCt54fpb427N17ouhbrpA1mzKUtzvXKsTQzMaAEnUq/PHVa', '$2y$10$UnwRXKELB1jQifcAXEe5neDvUEi6Dzuuq29b88.Lfs3YVu3..bk/G', '2026-04-11 08:48:34', 'reset');

-- --------------------------------------------------------

--
-- Table structure for table `password_history_corrupt_backup_2`
--

CREATE TABLE `password_history_corrupt_backup_2` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(190) NOT NULL,
  `old_password` varchar(255) NOT NULL,
  `new_password` varchar(255) NOT NULL,
  `change_type` varchar(30) NOT NULL DEFAULT 'reset',
  `changed_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `password_history_corrupt_backup_2`
--

INSERT INTO `password_history_corrupt_backup_2` (`id`, `user_id`, `email`, `old_password`, `new_password`, `change_type`, `changed_at`) VALUES
(1, 10, '', '022sau@gmail.com', '$2y$10$iEC83hSCzb97Nk8rWQWtB.03tXGTqotL2LnMRv1jCe4Q7gqhWygrG', '$2y$10$3qPBBJnRXbqH9BXCHxX5SeC', '2026-04-09 00:07:11'),
(2, 10, '', '022sau@gmail.com', '$2y$10$3qPBBJnRXbqH9BXCHxX5SeCHdHOicaAq5rNj54z.AAZlQF7KuTWQC', '$2y$10$rn3kp7wWq3hmgr6SlVZbR.b', '2026-04-09 00:38:44'),
(3, 12, '', '024@gmail.com', '$2y$10$WLVyDCgM0nJ/yvXAX2ZwtevwlipfXb0FBaXxjDfL0AlFMI.AF6Dfu', '$2y$10$.p8q4FVeStYLvcEsnU4F5ul', '2026-04-09 01:08:32'),
(4, 13, '', 'qqq@gmil.com', '$2y$10$/lcdh6xCt54fpb427N17ouhbrpA1mzKUtzvXKsTQzMaAEnUq/PHVa', '$2y$10$UnwRXKELB1jQifcAXEe5neD', '2026-04-11 08:48:34');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL COMMENT 'รหัสผู้ใช้ (Primary Key)',
  `full_name` varchar(100) NOT NULL COMMENT 'ชื่อ-นามสกุลเต็ม',
  `username` varchar(150) DEFAULT NULL,
  `email` varchar(150) NOT NULL COMMENT 'อีเมล (ใช้ login / ต้องไม่ซ้ำกัน)',
  `password` varchar(255) NOT NULL COMMENT 'รหัสผ่านที่เข้ารหัสด้วย bcrypt',
  `phone` varchar(20) DEFAULT NULL COMMENT 'เบอร์โทรศัพท์',
  `role` enum('user','admin') NOT NULL DEFAULT 'user' COMMENT 'สิทธิ์การใช้งาน: user=ทั่วไป, admin=ผู้ดูแล',
  `is_active` tinyint(1) NOT NULL DEFAULT 1 COMMENT '1=ใช้งานได้, 0=ระงับบัญชี',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันที่สมัครสมาชิก',
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'วันที่แก้ไขข้อมูลล่าสุด',
  `reset_token` varchar(64) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางข้อมูลผู้ใช้งานระบบ';

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `email`, `password`, `phone`, `role`, `is_active`, `created_at`, `updated_at`, `reset_token`, `reset_expires`) VALUES
(1, 'Admin CalDee', NULL, 'admin@caldee.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0800000001', 'admin', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44', NULL, NULL),
(2, 'สมชาย ใจดี', NULL, 'somchai@example.com', '$2y$10$TKh8H1.PfeyrIengez9rO.6Q3F/PKDC1DFWzmNLFYGZDFiGFQQSAq', '0812345678', 'user', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44', NULL, NULL),
(3, 'สมหญิง รักสุขภาพ', NULL, 'somying@example.com', '$2y$10$TKh8H1.PfeyrIengez9rO.6Q3F/PKDC1DFWzmNLFYGZDFiGFQQSAq', '0898765432', 'user', 1, '2026-04-07 01:13:44', '2026-04-07 01:13:44', NULL, NULL),
(10, 'Ply', NULL, '022sau@gmail.com', '$2y$10$rn3kp7wWq3hmgr6SlVZbR.bzvF8R4KJ6Ec62SQLrAqo2tu48BJebC', '0123456789', 'user', 1, '2026-04-08 23:43:20', '2026-04-09 00:38:44', NULL, NULL),
(11, 'Ploy', NULL, '023sau@gmail.com', '$2y$10$qk4LswYq5.sy00MffH7yteDvNee1nBCG6/JbgcaZhWXPHyobTZe.i', '055555555', 'user', 1, '2026-04-09 00:35:21', '2026-04-09 00:35:21', NULL, NULL),
(12, 'Pom', NULL, '024@gmail.com', '$2y$10$.p8q4FVeStYLvcEsnU4F5ul4ewtqFnkDOKOwnwrFmgPSTqplpxVK6', '0222222222', 'user', 1, '2026-04-09 01:04:38', '2026-04-09 01:08:32', NULL, NULL),
(13, 'qqq', NULL, 'qqq@gmil.com', '$2y$10$UnwRXKELB1jQifcAXEe5neDvUEi6Dzuuq29b88.Lfs3YVu3..bk/G', '0555555555', 'user', 1, '2026-04-11 08:41:52', '2026-04-11 08:48:34', NULL, NULL),
(14, 'www', NULL, 'www@hotmail.com', '$2y$10$fwf3hARvTsepz/MN1DOJHOy9SpmCA8MTnomhtr5uPQjtqVzGpFBoi', '0222222222', 'user', 1, '2026-04-11 08:45:38', '2026-04-11 08:45:38', NULL, NULL),
(15, 'kkk', NULL, 'kkk@gmail.com', '$2y$10$EaSdiChz20rw1F4LEhSM/e8.lE8gcrxevCI.ztK9emikCR.Qza.Ci', '0989998888', 'user', 1, '2026-04-11 22:45:46', '2026-04-11 22:48:22', '58482af55cd8787d578ec3b6eb0b398d0ede8721f10ab6cd665cb389bb25b6b7', '2026-04-11 23:48:22'),
(16, 'Olaf', NULL, '027sau@gmail.com', '$2y$10$3pAJoXklEAvHOg8PNM64FeFcGlCe.23sOglPqQsyt0ImoybHAK5UK', '0232323232', 'user', 1, '2026-04-27 15:47:25', '2026-04-27 15:47:25', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users_corrupt_backup_2`
--

CREATE TABLE `users_corrupt_backup_2` (
  `id` int(11) NOT NULL,
  `full_name` varchar(120) NOT NULL,
  `email` varchar(190) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) NOT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `reset_token` varchar(255) DEFAULT NULL,
  `reset_expires` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users_corrupt_backup_2`
--

INSERT INTO `users_corrupt_backup_2` (`id`, `full_name`, `email`, `password`, `phone`, `role`, `reset_token`, `reset_expires`, `created_at`) VALUES
(1, 'Admin CalDee', 'admin@caldee.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', '0800000001', 'admin', NULL, '0000-00-00 00:00:00', '1528-01-03 07:07:45'),
(2, 'สมชาย ใจดี', 'somchai@example.com', '$2y$10$TKh8H1.PfeyrIengez9rO.6Q3F/PKDC1DFWzmNLFYGZDFiGFQQSAq', '0812345678', 'user', NULL, '0000-00-00 00:00:00', '1528-01-03 07:07:45'),
(3, 'สมหญิง รักสุขภาพ', 'somying@example.com', '$2y$10$TKh8H1.PfeyrIengez9rO.6Q3F/PKDC1DFWzmNLFYGZDFiGFQQSAq', '0898765432', 'user', NULL, '0000-00-00 00:00:00', '1528-01-03 07:07:45'),
(10, 'Ply', '022sau@gmail.com', '$2y$10$rn3kp7wWq3hmgr6SlVZbR.bzvF8R4KJ6Ec62SQLrAqo2tu48BJebC', '0123456789', 'user', NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(11, 'Ploy', '023sau@gmail.com', '$2y$10$qk4LswYq5.sy00MffH7yteDvNee1nBCG6/JbgcaZhWXPHyobTZe.i', '055555555', 'user', NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(12, 'Pom', '024@gmail.com', '$2y$10$.p8q4FVeStYLvcEsnU4F5ul4ewtqFnkDOKOwnwrFmgPSTqplpxVK6', '0222222222', 'user', NULL, '0000-00-00 00:00:00', '7041-12-03 06:55:46'),
(13, 'qqq', 'qqq@gmil.com', '$2y$10$UnwRXKELB1jQifcAXEe5neDvUEi6Dzuuq29b88.Lfs3YVu3..bk/G', '0555555555', 'user', NULL, '0000-00-00 00:00:00', '0897-12-03 06:37:52'),
(14, 'www', 'www@hotmail.com', '$2y$10$fwf3hARvTsepz/MN1DOJHOy9SpmCA8MTnomhtr5uPQjtqVzGpFBoi', '0222222222', 'user', NULL, '0000-00-00 00:00:00', '2000-09-03 06:37:53'),
(15, 'kkk', 'kkk@gmail.com', '$2y$10$EaSdiChz20rw1F4LEhSM/e8.lE8gcrxevCI.ztK9emikCR.Qza.Ci', '0989998888', 'user', NULL, '0000-00-00 00:00:00', '1370-07-03 06:34:20'),
(16, 'mee', 's6635410001@sau.ac.th', '$2y$10$yawMopra/kv.Fuy5.thT6.yhvQZ/gaq22l3XFIw.gd9SzvFGm9s7G', '0987654321', 'user', NULL, '0000-00-00 00:00:00', '1921-12-03 04:51:30'),
(17, 'จิตตานันท์', 's6635410017@sau.ac.th', '$2y$10$Tsg0mEUiwRcUeEIyrGLHIeHSxfInnL.6Fo9AtPx983wdiXykY5YUy', '0888888888', 'admin', NULL, '0000-00-00 00:00:00', '7987-02-03 05:04:24'),
(18, '11 สุภชา', 'supacha928@gmail.com', '$2y$10$uGwFo6uRYcCINTnwBNR6f.LLigbU4dC7LQGNfZZhMfaqtCgBvbisS', '0926893040', 'user', NULL, '0000-00-00 00:00:00', '0000-00-00 00:00:00'),
(19, 'meem', 'asdf@gmail.com', '$2y$10$AfgSgYX/9pekCqwxp9czDO5dJxElUabDGOp.LnyVpjM9OGdVVpZ9K', '0987541236', 'user', NULL, '0000-00-00 00:00:00', '7514-07-03 04:51:09'),
(20, '111', 'fff@gmail.com', '$2y$10$t0xy47rnjYXgincQFOLH/eT/dX/AN3sjsINZNuEscyAARQO2shgKm', '0147852369', 'user', NULL, NULL, '2026-04-26 23:18:11');

-- --------------------------------------------------------

--
-- Table structure for table `user_progress`
--

CREATE TABLE `user_progress` (
  `id` int(11) NOT NULL COMMENT 'รหัส (Primary Key)',
  `user_id` int(11) NOT NULL COMMENT 'รหัสผู้ใช้ (FK -> users.id)',
  `progress_date` date NOT NULL COMMENT 'วันที่ของข้อมูล',
  `bmi_history_id` int(11) DEFAULT NULL COMMENT 'FK -> bmi_history.id (การคำนวณล่าสุดของวัน)',
  `weight` decimal(5,1) DEFAULT NULL COMMENT 'น้ำหนัก (กก.)',
  `bmi` decimal(5,2) DEFAULT NULL COMMENT 'ค่า BMI',
  `bmr` decimal(8,2) DEFAULT NULL COMMENT 'BMR (kcal)',
  `tdee` decimal(8,2) DEFAULT NULL COMMENT 'TDEE (kcal)',
  `total_calories_consumed` decimal(8,2) DEFAULT 0.00 COMMENT 'แคลอรี่รวมที่กินทั้งวัน (kcal)',
  `total_protein_consumed` decimal(7,2) DEFAULT 0.00 COMMENT 'โปรตีนรวมที่กินทั้งวัน (กรัม)',
  `total_carbs_consumed` decimal(7,2) DEFAULT 0.00 COMMENT 'คาร์บรวมที่กินทั้งวัน (กรัม)',
  `total_fat_consumed` decimal(7,2) DEFAULT 0.00 COMMENT 'ไขมันรวมที่กินทั้งวัน (กรัม)',
  `calorie_goal` decimal(8,2) DEFAULT NULL COMMENT 'เป้าหมายแคลอรี่ของวัน',
  `calorie_balance` decimal(8,2) DEFAULT NULL COMMENT 'ส่วนต่าง: goal - consumed (บวก=ขาด, ลบ=เกิน)',
  `health_score` tinyint(4) DEFAULT NULL COMMENT 'คะแนนสุขภาพโดยรวมของวัน (0-100)',
  `weight_change` decimal(4,1) DEFAULT NULL COMMENT 'น้ำหนักเปลี่ยนจากวันก่อน (กก.) บวก=เพิ่ม ลบ=ลด',
  `bmi_change` decimal(4,2) DEFAULT NULL COMMENT 'BMI เปลี่ยนจากวันก่อน',
  `score_change` tinyint(4) DEFAULT NULL COMMENT 'คะแนนสุขภาพเปลี่ยนจากวันก่อน',
  `created_at` datetime NOT NULL DEFAULT current_timestamp() COMMENT 'วันเวลาที่บันทึก'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตารางสรุปความคืบหน้าและการเปลี่ยนแปลงรายวันของผู้ใช้';

-- --------------------------------------------------------

--
-- Structure for view `bmi_latest`
--
DROP TABLE IF EXISTS `bmi_latest`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `bmi_latest`  AS SELECT `r`.`id` AS `id`, `r`.`user_id` AS `user_id`, `r`.`birth_year` AS `birth_year`, `r`.`birth_month` AS `birth_month`, `r`.`birth_day` AS `birth_day`, `r`.`age` AS `age`, `r`.`gender` AS `gender`, `r`.`height_cm` AS `height_cm`, `r`.`weight_kg` AS `weight_kg`, `r`.`activity_level` AS `activity_level`, `r`.`activity_factor` AS `activity_factor`, `r`.`goal` AS `goal`, `r`.`bmi` AS `bmi`, `r`.`bmi_status` AS `bmi_status`, `r`.`bmr` AS `bmr`, `r`.`tdee` AS `tdee`, `r`.`daily_goal_kcal` AS `daily_goal_kcal`, `r`.`protein_g` AS `protein_g`, `r`.`carbs_g` AS `carbs_g`, `r`.`fat_g` AS `fat_g`, `r`.`health_score` AS `health_score`, `r`.`calculated_at` AS `calculated_at` FROM (`bmi_records` `r` join (select `bmi_records`.`user_id` AS `user_id`,max(`bmi_records`.`calculated_at`) AS `last_calc` from `bmi_records` group by `bmi_records`.`user_id`) `latest` on(`r`.`user_id` = `latest`.`user_id` and `r`.`calculated_at` = `latest`.`last_calc`)) ;

-- --------------------------------------------------------

--
-- Structure for view `bmi_progress`
--
DROP TABLE IF EXISTS `bmi_progress`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `bmi_progress`  AS SELECT `curr`.`id` AS `id`, `curr`.`user_id` AS `user_id`, `curr`.`calculated_at` AS `calculated_at`, `curr`.`weight_kg` AS `weight_kg`, `curr`.`bmi` AS `bmi`, `curr`.`bmr` AS `bmr`, `curr`.`tdee` AS `tdee`, `curr`.`daily_goal_kcal` AS `daily_goal_kcal`, `curr`.`health_score` AS `health_score`, `curr`.`goal` AS `goal`, round(`curr`.`weight_kg` - `prev`.`weight_kg`,1) AS `weight_change`, round(`curr`.`bmi` - `prev`.`bmi`,2) AS `bmi_change`, `curr`.`health_score`- `prev`.`health_score` AS `score_change` FROM (`bmi_records` `curr` left join `bmi_records` `prev` on(`prev`.`user_id` = `curr`.`user_id` and `prev`.`calculated_at` = (select max(`p2`.`calculated_at`) from `bmi_records` `p2` where `p2`.`user_id` = `curr`.`user_id` and `p2`.`calculated_at` < `curr`.`calculated_at`))) ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_target_user` (`target_user_id`,`created_at`),
  ADD KEY `idx_actor_user` (`actor_user_id`,`created_at`),
  ADD KEY `idx_action` (`action`,`created_at`);

--
-- Indexes for table `audit_logs_corrupt_backup_2`
--
ALTER TABLE `audit_logs_corrupt_backup_2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_target_user` (`target_user_id`,`created_at`),
  ADD KEY `idx_actor_user` (`actor_user_id`,`created_at`),
  ADD KEY `idx_action` (`action`,`created_at`);

--
-- Indexes for table `bmi_history`
--
ALTER TABLE `bmi_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_bmi_user` (`user_id`),
  ADD KEY `idx_bmi_recorded` (`user_id`,`recorded_at`);

--
-- Indexes for table `bmi_history_corrupt_backup`
--
ALTER TABLE `bmi_history_corrupt_backup`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bmi_recorded` (`recorded_at`),
  ADD KEY `idx_bmi_user` (`user_id`);

--
-- Indexes for table `bmi_records`
--
ALTER TABLE `bmi_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_date` (`user_id`,`calculated_at`);

--
-- Indexes for table `bmi_records_corrupt_backup_2`
--
ALTER TABLE `bmi_records_corrupt_backup_2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_bmi_user` (`user_id`),
  ADD KEY `idx_bmi_calc_at` (`calculated_at`);

--
-- Indexes for table `calculator_history`
--
ALTER TABLE `calculator_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_calc_user` (`user_id`),
  ADD KEY `idx_calc_created_at` (`created_at`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_is_read` (`is_read`);

--
-- Indexes for table `contact_messages_corrupt_backup_2`
--
ALTER TABLE `contact_messages_corrupt_backup_2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_contact_user_id` (`user_id`),
  ADD KEY `idx_contact_created_at` (`created_at`);

--
-- Indexes for table `foods`
--
ALTER TABLE `foods`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_foods_category` (`category`),
  ADD KEY `fk_foods_created_by` (`created_by`);

--
-- Indexes for table `food_logs`
--
ALTER TABLE `food_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_foodlog_user` (`user_id`),
  ADD KEY `fk_foodlog_food` (`food_id`),
  ADD KEY `idx_foodlog_date` (`user_id`,`log_date`);

--
-- Indexes for table `password_history`
--
ALTER TABLE `password_history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_users_email` (`email`),
  ADD KEY `idx_users_role` (`role`);

--
-- Indexes for table `user_progress`
--
ALTER TABLE `user_progress`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_progress_user_date` (`user_id`,`progress_date`),
  ADD KEY `fk_progress_user` (`user_id`),
  ADD KEY `fk_progress_bmi` (`bmi_history_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bmi_history`
--
ALTER TABLE `bmi_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสประวัติ (Primary Key)', AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `bmi_records`
--
ALTER TABLE `bmi_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสการคำนวณ (PK)', AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `calculator_history`
--
ALTER TABLE `calculator_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสข้อความ (Primary Key)';

--
-- AUTO_INCREMENT for table `foods`
--
ALTER TABLE `foods`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสอาหาร (Primary Key)', AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `food_logs`
--
ALTER TABLE `food_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสการบันทึก (Primary Key)', AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `password_history`
--
ALTER TABLE `password_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัสผู้ใช้ (Primary Key)', AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `user_progress`
--
ALTER TABLE `user_progress`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT COMMENT 'รหัส (Primary Key)';

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bmi_history`
--
ALTER TABLE `bmi_history`
  ADD CONSTRAINT `fk_bmi_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `bmi_records`
--
ALTER TABLE `bmi_records`
  ADD CONSTRAINT `fk_bmi_records_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `foods`
--
ALTER TABLE `foods`
  ADD CONSTRAINT `fk_foods_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `food_logs`
--
ALTER TABLE `food_logs`
  ADD CONSTRAINT `fk_foodlog_food` FOREIGN KEY (`food_id`) REFERENCES `foods` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_foodlog_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `user_progress`
--
ALTER TABLE `user_progress`
  ADD CONSTRAINT `fk_progress_bmi` FOREIGN KEY (`bmi_history_id`) REFERENCES `bmi_history` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_progress_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
