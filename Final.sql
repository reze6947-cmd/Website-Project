-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 28, 2025 at 09:12 PM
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
-- Database: `websiteproject`
--

-- --------------------------------------------------------

--
-- Table structure for table `acc_payments`
--

CREATE TABLE `acc_payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `payment_type` varchar(255) NOT NULL,
  `payment_key` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `or_number` varchar(255) DEFAULT NULL,
  `payment_date` date DEFAULT NULL,
  `due_date` varchar(255) DEFAULT NULL,
  `is_misc_fee` tinyint(1) NOT NULL DEFAULT 0,
  `notes` text DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `uploaded_file_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `acc_payment_types`
--

CREATE TABLE `acc_payment_types` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `payment_key` varchar(255) NOT NULL,
  `label` varchar(255) NOT NULL,
  `due_date` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `is_custom` tinyint(1) NOT NULL DEFAULT 0,
  `is_misc_fee` tinyint(1) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `acc_payment_types`
--

INSERT INTO `acc_payment_types` (`id`, `payment_key`, `label`, `due_date`, `display_order`, `is_custom`, `is_misc_fee`, `is_archived`, `archived_at`, `created_at`, `updated_at`) VALUES
(1, 'downpayment', 'Downpayment', 'NOV 25, 2025', 1, 0, 0, 0, NULL, NULL, NULL),
(2, '1st', '1st Payment (DEC 2025)', 'DEC 2025', 2, 0, 0, 0, NULL, NULL, NULL),
(3, '2nd', '2nd Payment (JAN 2026)', 'JAN 2026', 3, 0, 0, 0, NULL, NULL, NULL),
(4, '3rd', '3rd Payment (FEB 2026)', 'FEB 2026', 4, 0, 0, 0, NULL, NULL, NULL),
(5, '4th', '4th Payment (MAR 2026)', 'MAR 2026', 5, 0, 0, 0, NULL, NULL, NULL),
(6, '5th', '5th Payment (APR 2026)', 'APR 2026', 6, 0, 0, 0, NULL, NULL, NULL),
(7, '6th', '6th Payment (MAY 2026)', 'MAY 2026', 7, 0, 0, 0, NULL, NULL, NULL),
(8, 'misc_fee', 'Miscellaneous Fee', 'AS APPLICABLE', 8, 0, 1, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `acc_students`
--

CREATE TABLE `acc_students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `student_code` varchar(255) DEFAULT NULL,
  `student_number` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `batch` varchar(255) NOT NULL,
  `batch_schedule` varchar(255) DEFAULT NULL,
  `vc_info` varchar(255) DEFAULT NULL,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `uploaded_file_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `acc_uploaded_files`
--

CREATE TABLE `acc_uploaded_files` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `filename` varchar(255) NOT NULL,
  `original_name` varchar(255) NOT NULL,
  `course` varchar(255) DEFAULT NULL,
  `batch_name` varchar(255) DEFAULT NULL,
  `student_count` int(11) NOT NULL DEFAULT 0,
  `payment_count` int(11) NOT NULL DEFAULT 0,
  `total_amount` decimal(15,2) NOT NULL DEFAULT 0.00,
  `payment_due_map` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payment_due_map`)),
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `batch_subject`
--

CREATE TABLE `batch_subject` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `batch_teacher`
--

CREATE TABLE `batch_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `parent_course` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`, `parent_course`, `is_active`, `description`, `created_at`, `updated_at`) VALUES
(1, 'HEALTH CARE SERVICES NC II', NULL, 1, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(2, 'CAREGIVING NC II', NULL, 1, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(3, 'CAREGIVING NC II - ELDERLY', NULL, 1, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

CREATE TABLE `grades` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `student_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `grade` decimal(5,2) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hrs`
--

CREATE TABLE `hrs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT 'hr',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hrs`
--

INSERT INTO `hrs` (`id`, `name`, `email`, `password`, `avatar`, `role`, `created_at`, `updated_at`) VALUES
(1, 'Main HR', 'admin@school.com', '$2y$12$8Ep4bGKO6VNJwRZaNNLMbeSLEm5bT.BKl.jHPX9amekseiSwzMlFO', NULL, 'admin', '2025-12-28 20:10:43', '2025-12-28 20:10:43'),
(2, 'Vice HR', 'accounting@school.com', '$2y$12$y67JabzKaJbhsM/ZFx.oJeNzJGKojbGyUNcmvB50HYCfNV87heUoO', NULL, 'accounting', '2025-12-28 20:10:44', '2025-12-28 20:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2025_01_01_000001_create_subjects_table', 1),
(2, '2025_01_01_000002_create_batches_table', 1),
(3, '2025_01_01_000003_create_teachers_table', 1),
(4, '2025_01_01_000004_create_students_table', 1),
(5, '2025_10_19_111438_create_sessions_table', 1),
(6, '2025_10_19_111916_create_hrs_table', 1),
(7, '2025_10_22_162717_create_cache_table', 1),
(8, '2025_11_05_133305_create_teacher_assignments_table', 1),
(9, '2025_11_05_134417_create_batch_teacher_and_subject_teacher_tables', 1),
(10, '2025_11_05_140334_create_teacher_subject_batch_pivot_tables', 1),
(11, '2025_11_05_141335_create_teacher_assignment_tables', 1),
(12, '2025_11_05_143437_create_teacher_subject_batch_table', 1),
(13, '2025_11_06_013517_create_grades_table', 1),
(14, '2025_12_08_144533_create_accounting_tables', 1),
(15, '2025_12_10_122107_modify_acc_students_table', 1),
(16, '2025_12_16_000001_add_avatar_to_hrs_table', 1),
(17, '2025_12_16_000002_add_avatar_to_teachers_table', 1),
(18, '2025_12_16_000002_create_site_settings_table', 1),
(19, '2025_12_16_000003_create_batch_subject_table', 1),
(20, '2025_12_17_000001_add_payment_due_map_to_acc_uploaded_files', 1),
(21, '2025_12_19_000001_add_program_to_students_table', 1),
(22, '2025_12_19_000002_create_programs_table', 1),
(23, '2025_12_19_000003_add_program_id_to_students_table', 1),
(24, '2025_12_19_000010_add_unique_index_to_programs_name', 1),
(25, '2025_12_19_000011_add_archived_at_to_archivable_tables', 1),
(26, '2025_12_19_add_student_number_to_students', 1),
(27, '2025_12_20_000001_add_program_id_to_batches', 1),
(28, '2025_12_20_120000_add_role_to_hrs_table', 1),
(29, '2025_12_20_add_category_to_subjects', 1),
(30, '2025_12_23_000001_add_class_time_to_students_table', 1),
(31, '2025_12_23_000002_remove_program_column_from_students_table', 1),
(32, '2025_12_24_000001_add_status_to_batches_table', 1),
(33, '2025_12_24_153000_add_course_to_acc_uploaded_files', 1),
(34, '2025_12_24_210000_create_courses_table', 1),
(35, '2025_12_26_002732_remove_program_id_from_batches', 1),
(36, '2025_12_26_020629_drop_unit_code_unique_from_subjects', 1),
(37, '2025_12_26_021350_remove_unit_code_unique_from_subjects_table_safely', 1),
(38, '2025_12_26_021611_remove_unit_code_unique_from_subjects_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `programs`
--

CREATE TABLE `programs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `programs`
--

INSERT INTO `programs` (`id`, `name`, `archived`, `archived_at`, `created_at`, `updated_at`) VALUES
(1, 'CAREGIVING NC II', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(2, 'CAREGIVING (ELDERLY) NC II', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(3, 'HEALTH CARE SERVICES NC II', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `program_subject`
--

CREATE TABLE `program_subject` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `program_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `program_subject`
--

INSERT INTO `program_subject` (`id`, `program_id`, `subject_id`, `created_at`, `updated_at`) VALUES
(1, 1, 1, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(2, 1, 2, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(3, 1, 3, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(4, 1, 4, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(5, 1, 5, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(6, 1, 6, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(7, 1, 7, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(8, 1, 8, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(9, 1, 9, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(10, 1, 10, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(11, 1, 11, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(12, 1, 12, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(13, 1, 13, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(14, 1, 14, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(15, 1, 15, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(16, 1, 16, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(17, 1, 17, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(18, 1, 18, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(19, 1, 19, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(20, 2, 20, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(21, 2, 21, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(22, 2, 22, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(23, 2, 23, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(24, 2, 24, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(25, 2, 25, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(26, 2, 26, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(27, 2, 27, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(28, 2, 28, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(29, 2, 5, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(30, 2, 6, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(31, 2, 7, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(32, 2, 8, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(33, 2, 29, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(34, 2, 30, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(35, 2, 31, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(36, 2, 32, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(37, 2, 33, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(38, 3, 1, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(39, 3, 2, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(40, 3, 3, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(41, 3, 4, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(42, 3, 5, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(43, 3, 6, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(44, 3, 7, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(45, 3, 8, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(46, 3, 34, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(47, 3, 35, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(48, 3, 36, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(49, 3, 37, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(50, 3, 38, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(51, 3, 39, '2025-12-28 20:10:44', '2025-12-28 20:10:44');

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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `site_settings`
--

CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `site_name` varchar(255) NOT NULL DEFAULT 'ABC School',
  `site_subtitle` varchar(255) NOT NULL DEFAULT 'Administrative Portal',
  `logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `student_no` varchar(255) DEFAULT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `class_time` varchar(255) DEFAULT NULL COMMENT 'Class time period (AM or PM)',
  `program_id` bigint(20) UNSIGNED DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

CREATE TABLE `subjects` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `unit_code` varchar(255) DEFAULT NULL,
  `category` varchar(255) DEFAULT NULL COMMENT 'basic, common, core, or other',
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `unit_code`, `category`, `archived`, `archived_at`, `created_at`, `updated_at`) VALUES
(1, 'Participate in workplace communication', '500311105', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(2, 'Work in a team environment', '500311106', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(3, 'Practice career professionalism', '500311107', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(4, 'Practice occupational health and safety procedures', '500311108', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(5, 'Implement and monitor infection control policies and procedures', 'HCS323201', 'common', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(6, 'Respond effectively to difficult/challenging behavior', 'HCS323202', 'common', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(7, 'Apply basic first aid', 'HCS323203', 'common', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(8, 'Maintain high standard of patient services', 'HCS323204', 'common', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(9, 'Provide care and support to infants/toddlers', 'HCS323301', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(10, 'Provide care and support to children', 'HCS323302', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(11, 'Foster social, intellectual, creative and emotional development of children', 'HCS323303', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(12, 'Foster the physical development of children', 'HCS323304', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(13, 'Provide care and support to elderly', 'HCS323305', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(14, 'Provide care and support to people with special needs', 'HCS323306', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(15, 'Maintain healthy and safe environment', 'HCS323307', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(16, 'Respond to emergency', 'HCS323308', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(17, 'Clean living room, dining room, bedrooms, toilet and bathroom', 'HCS323309', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(18, 'Wash and iron clothes, linen and fabric', 'HCS323310', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(19, 'Prepare hot and cold meals', 'HCS323311', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(20, 'Participate in workplace communication', '400311210', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(21, 'Work in a team environment', '400311211', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(22, 'Solve/address general workplace problems', '400311212', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(23, 'Develop career and life decisions', '400311214', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(24, 'Contribute to workplace innovation', '400311213', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(25, 'Present relevant information', '400311215', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(26, 'Practice occupational safety and health policies and procedures', '400311216', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(27, 'Exercise efficient and effective sustainable practices in the workplace', '400311217', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(28, 'Practice entrepreneurial skills in the workplace', '400311218', 'basic', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(29, 'Develop the ability to recognize aging process', 'HHC532320', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(30, 'Participate in the implementation and monitoring of client\'s care plan', 'HHC532321', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(31, 'Perform caring skills', 'HHC532322', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(32, 'Perform specialty care procedures', 'HHC532323', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(33, 'Assist client in administering prescribed medication', 'HHC532324', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(34, 'Prepare and maintain beds', 'HCS323314', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(35, 'Collect and maintain linen stocks at end-users location', 'HCS323315', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(36, 'Assist in patient mobility', 'HCS323316', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(37, 'Assist in transporting patients', 'HCS323317', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(38, 'Assist in bio-psychosocial support care of patients', 'HCS323318', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44'),
(39, 'Handle waste in a health care environment', 'HCS323319', 'core', 0, NULL, '2025-12-28 20:10:44', '2025-12-28 20:10:44');

-- --------------------------------------------------------

--
-- Table structure for table `subject_teacher`
--

CREATE TABLE `subject_teacher` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

CREATE TABLE `teachers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` varchar(255) DEFAULT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `batch_id` bigint(20) UNSIGNED DEFAULT NULL,
  `archived` tinyint(1) NOT NULL DEFAULT 0,
  `archived_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_assignments`
--

CREATE TABLE `teacher_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_batch`
--

CREATE TABLE `teacher_batch` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_batch_assignments`
--

CREATE TABLE `teacher_batch_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subject`
--

CREATE TABLE `teacher_subject` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subject_assignments`
--

CREATE TABLE `teacher_subject_assignments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `teacher_subject_batches`
--

CREATE TABLE `teacher_subject_batches` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `teacher_id` bigint(20) UNSIGNED NOT NULL,
  `subject_id` bigint(20) UNSIGNED NOT NULL,
  `batch_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `acc_payments`
--
ALTER TABLE `acc_payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `acc_payments_student_id_foreign` (`student_id`),
  ADD KEY `acc_payments_uploaded_file_id_foreign` (`uploaded_file_id`),
  ADD KEY `acc_payments_payment_key_payment_date_index` (`payment_key`,`payment_date`),
  ADD KEY `acc_payments_or_number_index` (`or_number`);

--
-- Indexes for table `acc_payment_types`
--
ALTER TABLE `acc_payment_types`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `acc_payment_types_payment_key_unique` (`payment_key`);

--
-- Indexes for table `acc_students`
--
ALTER TABLE `acc_students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_batch_student` (`batch`,`student_number`),
  ADD KEY `acc_students_uploaded_file_id_foreign` (`uploaded_file_id`),
  ADD KEY `acc_students_batch_name_index` (`batch`,`name`);

--
-- Indexes for table `acc_uploaded_files`
--
ALTER TABLE `acc_uploaded_files`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `batch_subject`
--
ALTER TABLE `batch_subject`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `batch_subject_batch_id_subject_id_unique` (`batch_id`,`subject_id`),
  ADD KEY `batch_subject_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `batch_teacher`
--
ALTER TABLE `batch_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `batch_teacher_teacher_id_foreign` (`teacher_id`),
  ADD KEY `batch_teacher_batch_id_foreign` (`batch_id`);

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
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `grades`
--
ALTER TABLE `grades`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `grades_teacher_id_student_id_subject_id_batch_id_unique` (`teacher_id`,`student_id`,`subject_id`,`batch_id`),
  ADD KEY `grades_student_id_foreign` (`student_id`),
  ADD KEY `grades_subject_id_foreign` (`subject_id`),
  ADD KEY `grades_batch_id_foreign` (`batch_id`);

--
-- Indexes for table `hrs`
--
ALTER TABLE `hrs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `hrs_email_unique` (`email`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `programs`
--
ALTER TABLE `programs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `programs_name_unique` (`name`);

--
-- Indexes for table `program_subject`
--
ALTER TABLE `program_subject`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `program_subject_program_id_subject_id_unique` (`program_id`,`subject_id`),
  ADD KEY `program_subject_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `site_settings`
--
ALTER TABLE `site_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `students_email_unique` (`email`),
  ADD UNIQUE KEY `students_student_no_unique` (`student_no`),
  ADD KEY `students_batch_id_foreign` (`batch_id`),
  ADD KEY `students_program_id_foreign` (`program_id`);

--
-- Indexes for table `subjects`
--
ALTER TABLE `subjects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  ADD PRIMARY KEY (`id`),
  ADD KEY `subject_teacher_teacher_id_foreign` (`teacher_id`),
  ADD KEY `subject_teacher_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teachers_email_unique` (`email`),
  ADD KEY `teachers_subject_id_foreign` (`subject_id`),
  ADD KEY `teachers_batch_id_foreign` (`batch_id`);

--
-- Indexes for table `teacher_assignments`
--
ALTER TABLE `teacher_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_assignments_teacher_id_subject_id_batch_id_unique` (`teacher_id`,`subject_id`,`batch_id`),
  ADD KEY `teacher_assignments_subject_id_foreign` (`subject_id`),
  ADD KEY `teacher_assignments_batch_id_foreign` (`batch_id`);

--
-- Indexes for table `teacher_batch`
--
ALTER TABLE `teacher_batch`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_batch_teacher_id_batch_id_unique` (`teacher_id`,`batch_id`),
  ADD KEY `teacher_batch_batch_id_foreign` (`batch_id`);

--
-- Indexes for table `teacher_batch_assignments`
--
ALTER TABLE `teacher_batch_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_batch_assignments_teacher_id_batch_id_unique` (`teacher_id`,`batch_id`),
  ADD KEY `teacher_batch_assignments_batch_id_foreign` (`batch_id`);

--
-- Indexes for table `teacher_subject`
--
ALTER TABLE `teacher_subject`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_subject_teacher_id_subject_id_unique` (`teacher_id`,`subject_id`),
  ADD KEY `teacher_subject_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `teacher_subject_assignments`
--
ALTER TABLE `teacher_subject_assignments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_subject_assignments_teacher_id_subject_id_unique` (`teacher_id`,`subject_id`),
  ADD KEY `teacher_subject_assignments_subject_id_foreign` (`subject_id`);

--
-- Indexes for table `teacher_subject_batches`
--
ALTER TABLE `teacher_subject_batches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `teacher_subject_batches_teacher_id_subject_id_batch_id_unique` (`teacher_id`,`subject_id`,`batch_id`),
  ADD KEY `teacher_subject_batches_subject_id_foreign` (`subject_id`),
  ADD KEY `teacher_subject_batches_batch_id_foreign` (`batch_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `acc_payments`
--
ALTER TABLE `acc_payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `acc_payment_types`
--
ALTER TABLE `acc_payment_types`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `acc_students`
--
ALTER TABLE `acc_students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `acc_uploaded_files`
--
ALTER TABLE `acc_uploaded_files`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `batch_subject`
--
ALTER TABLE `batch_subject`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `batch_teacher`
--
ALTER TABLE `batch_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `grades`
--
ALTER TABLE `grades`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hrs`
--
ALTER TABLE `hrs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `programs`
--
ALTER TABLE `programs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `program_subject`
--
ALTER TABLE `program_subject`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `site_settings`
--
ALTER TABLE `site_settings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `subjects`
--
ALTER TABLE `subjects`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teachers`
--
ALTER TABLE `teachers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_assignments`
--
ALTER TABLE `teacher_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_batch`
--
ALTER TABLE `teacher_batch`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_batch_assignments`
--
ALTER TABLE `teacher_batch_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_subject`
--
ALTER TABLE `teacher_subject`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_subject_assignments`
--
ALTER TABLE `teacher_subject_assignments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `teacher_subject_batches`
--
ALTER TABLE `teacher_subject_batches`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `acc_payments`
--
ALTER TABLE `acc_payments`
  ADD CONSTRAINT `acc_payments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `acc_students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `acc_payments_uploaded_file_id_foreign` FOREIGN KEY (`uploaded_file_id`) REFERENCES `acc_uploaded_files` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `acc_students`
--
ALTER TABLE `acc_students`
  ADD CONSTRAINT `acc_students_uploaded_file_id_foreign` FOREIGN KEY (`uploaded_file_id`) REFERENCES `acc_uploaded_files` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `batch_subject`
--
ALTER TABLE `batch_subject`
  ADD CONSTRAINT `batch_subject_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `batch_subject_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `batch_teacher`
--
ALTER TABLE `batch_teacher`
  ADD CONSTRAINT `batch_teacher_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `batch_teacher_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `grades`
--
ALTER TABLE `grades`
  ADD CONSTRAINT `grades_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `grades_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `grades_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `program_subject`
--
ALTER TABLE `program_subject`
  ADD CONSTRAINT `program_subject_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `program_subject_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `students_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `subject_teacher`
--
ALTER TABLE `subject_teacher`
  ADD CONSTRAINT `subject_teacher_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `subject_teacher_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teachers_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_assignments`
--
ALTER TABLE `teacher_assignments`
  ADD CONSTRAINT `teacher_assignments_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_assignments_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_assignments_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_batch`
--
ALTER TABLE `teacher_batch`
  ADD CONSTRAINT `teacher_batch_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_batch_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_batch_assignments`
--
ALTER TABLE `teacher_batch_assignments`
  ADD CONSTRAINT `teacher_batch_assignments_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_batch_assignments_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_subject`
--
ALTER TABLE `teacher_subject`
  ADD CONSTRAINT `teacher_subject_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_subject_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_subject_assignments`
--
ALTER TABLE `teacher_subject_assignments`
  ADD CONSTRAINT `teacher_subject_assignments_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_subject_assignments_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teacher_subject_batches`
--
ALTER TABLE `teacher_subject_batches`
  ADD CONSTRAINT `teacher_subject_batches_batch_id_foreign` FOREIGN KEY (`batch_id`) REFERENCES `batches` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_subject_batches_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `teacher_subject_batches_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
