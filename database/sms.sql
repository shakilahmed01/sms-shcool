-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jul 26, 2026 at 07:07 PM
-- Server version: 9.1.0
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sms`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_sessions`
--

DROP TABLE IF EXISTS `academic_sessions`;
CREATE TABLE IF NOT EXISTS `academic_sessions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `academic_sessions_name_unique` (`name`),
  KEY `academic_sessions_is_current_index` (`is_current`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `academic_sessions`
--

INSERT INTO `academic_sessions` (`id`, `name`, `start_date`, `end_date`, `is_current`, `created_at`, `updated_at`) VALUES
(1, '2026-2027', '2026-07-01', '2027-06-30', 1, '2026-07-26 11:30:25', '2026-07-26 11:34:47'),
(2, '2027-2028', '2027-07-01', '2028-06-30', 0, '2026-07-26 11:34:28', '2026-07-26 11:34:47');

-- --------------------------------------------------------

--
-- Table structure for table `admissions`
--

DROP TABLE IF EXISTS `admissions`;
CREATE TABLE IF NOT EXISTS `admissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `application_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `applied_class_id` bigint UNSIGNED NOT NULL,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reviewed_by` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `student_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admissions_application_no_unique` (`application_no`),
  KEY `admissions_reviewed_by_foreign` (`reviewed_by`),
  KEY `admissions_student_id_foreign` (`student_id`),
  KEY `admissions_status_index` (`status`),
  KEY `admissions_session_status_index` (`academic_session_id`,`status`),
  KEY `admissions_applied_class_id_index` (`applied_class_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admissions`
--

INSERT INTO `admissions` (`id`, `application_no`, `first_name`, `last_name`, `dob`, `gender`, `blood_group`, `address`, `applied_class_id`, `academic_session_id`, `status`, `reviewed_by`, `reviewed_at`, `notes`, `student_id`, `created_at`, `updated_at`) VALUES
(1, 'APP00000001', 'Amina', 'Begum', NULL, 'female', NULL, NULL, 6, 1, 'approved', 1, '2026-07-26 12:11:51', NULL, 22, '2026-07-26 12:10:51', '2026-07-26 12:11:51');

-- --------------------------------------------------------

--
-- Table structure for table `attendances`
--

DROP TABLE IF EXISTS `attendances`;
CREATE TABLE IF NOT EXISTS `attendances` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `enrollment_id` bigint UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `marked_by` bigint UNSIGNED NOT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendances_enrollment_id_date_unique` (`enrollment_id`,`date`),
  KEY `attendances_date_status_index` (`date`,`status`),
  KEY `attendances_marked_by_index` (`marked_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('school-management-system-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:40:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"academic.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:15:\"academic.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:15:\"academic.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:15:\"academic.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:13:\"students.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:6;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"students.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:15:\"students.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:15:\"students.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:13:\"teachers.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:15:\"teachers.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:15:\"teachers.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:15:\"teachers.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:12:\"parents.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:13;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:14:\"parents.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:14;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:14:\"parents.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:15;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:14:\"parents.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:16;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:15:\"admissions.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:17;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:17:\"admissions.create\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:18;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:17:\"admissions.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:19;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:17:\"admissions.delete\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:20;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:18:\"admissions.approve\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:21;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:15:\"attendance.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:22;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:15:\"attendance.mark\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:23;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:17:\"attendance.report\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:24;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:14:\"timetable.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:25;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:16:\"timetable.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:26;a:4:{s:1:\"a\";i:27;s:1:\"b\";s:10:\"exams.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:27;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:12:\"exams.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:28;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:12:\"results.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;}}i:29;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:13:\"results.enter\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:30;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:15:\"results.publish\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:31;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:9:\"fees.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:4;i:3;i:5;i:4;i:6;}}i:32;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:11:\"fees.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:33;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:13:\"payments.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:34;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:16:\"payments.collect\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:35;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:12:\"notices.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:6:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;i:4;i:5;i:5;i:6;}}i:36;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:14:\"notices.manage\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:37;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:12:\"reports.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:6;}}i:38;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:13:\"settings.view\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:39;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:15:\"settings.update\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}}s:5:\"roles\";a:6:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:11:\"super_admin\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:7:\"teacher\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:6;s:1:\"b\";s:10:\"accountant\";s:1:\"c\";s:3:\"web\";}i:4;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:7:\"student\";s:1:\"c\";s:3:\"web\";}i:5;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:6:\"parent\";s:1:\"c\";s:3:\"web\";}}}', 1785174655);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

DROP TABLE IF EXISTS `classes`;
CREATE TABLE IF NOT EXISTS `classes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `numeric_order` tinyint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `classes_name_unique` (`name`),
  KEY `classes_numeric_order_index` (`numeric_order`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `numeric_order`, `created_at`, `updated_at`) VALUES
(1, 'Class 1', 1, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(2, 'Class 2', 2, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(3, 'Class 3', 3, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(4, 'Class 4', 4, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(5, 'Class 5', 5, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(6, 'Class 6', 6, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(7, 'Class 7', 7, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(8, 'Class 8', 8, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(9, 'Class 9', 9, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(10, 'Class 10', 10, '2026-07-26 11:30:25', '2026-07-26 11:30:25');

-- --------------------------------------------------------

--
-- Table structure for table `class_sections`
--

DROP TABLE IF EXISTS `class_sections`;
CREATE TABLE IF NOT EXISTS `class_sections` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `class_id` bigint UNSIGNED NOT NULL,
  `section_id` bigint UNSIGNED NOT NULL,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `capacity` smallint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `class_sections_class_id_section_id_academic_session_id_unique` (`class_id`,`section_id`,`academic_session_id`),
  KEY `class_sections_section_id_foreign` (`section_id`),
  KEY `class_sections_academic_session_id_class_id_index` (`academic_session_id`,`class_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_sections`
--

INSERT INTO `class_sections` (`id`, `class_id`, `section_id`, `academic_session_id`, `capacity`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(2, 1, 2, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(3, 2, 1, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(4, 2, 2, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(5, 3, 1, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(6, 3, 2, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(7, 4, 1, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(8, 4, 2, 1, 40, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(9, 5, 1, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(10, 5, 2, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(11, 6, 1, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(12, 6, 2, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(13, 7, 1, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(14, 7, 2, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(15, 8, 1, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(16, 8, 2, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(17, 9, 1, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(18, 9, 2, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(19, 10, 1, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(20, 10, 2, 1, 40, '2026-07-26 11:30:26', '2026-07-26 11:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `class_subjects`
--

DROP TABLE IF EXISTS `class_subjects`;
CREATE TABLE IF NOT EXISTS `class_subjects` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `class_id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `full_marks` smallint UNSIGNED NOT NULL DEFAULT '100',
  `pass_marks` smallint UNSIGNED NOT NULL DEFAULT '33',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `class_subjects_class_id_subject_id_academic_session_id_unique` (`class_id`,`subject_id`,`academic_session_id`),
  KEY `class_subjects_subject_id_foreign` (`subject_id`),
  KEY `class_subjects_academic_session_id_class_id_index` (`academic_session_id`,`class_id`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `class_subjects`
--

INSERT INTO `class_subjects` (`id`, `class_id`, `subject_id`, `academic_session_id`, `full_marks`, `pass_marks`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(2, 1, 2, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(3, 1, 3, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(4, 1, 4, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(5, 1, 5, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(6, 1, 6, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(7, 1, 7, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(8, 1, 8, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(9, 2, 1, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(10, 2, 2, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(11, 2, 3, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(12, 2, 4, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(13, 2, 5, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(14, 2, 6, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(15, 2, 7, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(16, 2, 8, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(17, 3, 1, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(18, 3, 2, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(19, 3, 3, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(20, 3, 4, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(21, 3, 5, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(22, 3, 6, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(23, 3, 7, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(24, 3, 8, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(25, 4, 1, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(26, 4, 2, 1, 100, 33, '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(27, 4, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(28, 4, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(29, 4, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(30, 4, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(31, 4, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(32, 4, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(33, 5, 1, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(34, 5, 2, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(35, 5, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(36, 5, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(37, 5, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(38, 5, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(39, 5, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(40, 5, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(41, 6, 1, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(42, 6, 2, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(43, 6, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(44, 6, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(45, 6, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(46, 6, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(47, 6, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(48, 6, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(49, 7, 1, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(50, 7, 2, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(51, 7, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(52, 7, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(53, 7, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(54, 7, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(55, 7, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(56, 7, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(57, 8, 1, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(58, 8, 2, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(59, 8, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(60, 8, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(61, 8, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(62, 8, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(63, 8, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(64, 8, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(65, 9, 1, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(66, 9, 2, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(67, 9, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(68, 9, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(69, 9, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(70, 9, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(71, 9, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(72, 9, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(73, 10, 1, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(74, 10, 2, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(75, 10, 3, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(76, 10, 4, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(77, 10, 5, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(78, 10, 6, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(79, 10, 7, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(80, 10, 8, 1, 100, 33, '2026-07-26 11:30:26', '2026-07-26 11:30:26');

-- --------------------------------------------------------

--
-- Table structure for table `exams`
--

DROP TABLE IF EXISTS `exams`;
CREATE TABLE IF NOT EXISTS `exams` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `published_at` timestamp NULL DEFAULT NULL,
  `published_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exams_published_by_foreign` (`published_by`),
  KEY `exams_academic_session_id_status_index` (`academic_session_id`,`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `exam_schedules`
--

DROP TABLE IF EXISTS `exam_schedules`;
CREATE TABLE IF NOT EXISTS `exam_schedules` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `exam_id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `exam_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `full_marks` decimal(8,2) NOT NULL,
  `pass_marks` decimal(8,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `exam_schedules_unique` (`exam_id`,`class_id`,`subject_id`),
  KEY `exam_schedules_class_id_foreign` (`class_id`),
  KEY `exam_schedules_subject_id_foreign` (`subject_id`),
  KEY `exam_schedules_exam_id_exam_date_index` (`exam_id`,`exam_date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `fee_structures`
--

DROP TABLE IF EXISTS `fee_structures`;
CREATE TABLE IF NOT EXISTS `fee_structures` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED NOT NULL,
  `fee_type_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `due_day` tinyint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fee_structures_unique` (`academic_session_id`,`class_id`,`fee_type_id`),
  KEY `fee_structures_class_id_foreign` (`class_id`),
  KEY `fee_structures_fee_type_id_foreign` (`fee_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fee_structures`
--

INSERT INTO `fee_structures` (`id`, `academic_session_id`, `class_id`, `fee_type_id`, `amount`, `due_day`, `created_at`, `updated_at`) VALUES
(1, 1, 6, 1, 1600.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(2, 1, 6, 2, 2000.00, NULL, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(3, 1, 6, 3, 500.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(4, 1, 7, 1, 1700.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(5, 1, 7, 2, 2000.00, NULL, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(6, 1, 7, 3, 500.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(7, 1, 8, 1, 1800.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(8, 1, 8, 2, 2000.00, NULL, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(9, 1, 8, 3, 500.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(10, 1, 9, 1, 1900.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(11, 1, 9, 2, 2000.00, NULL, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(12, 1, 9, 3, 500.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(13, 1, 10, 1, 2000.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(14, 1, 10, 2, 2000.00, NULL, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(15, 1, 10, 3, 500.00, 10, '2026-07-26 12:39:30', '2026-07-26 12:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `fee_types`
--

DROP TABLE IF EXISTS `fee_types`;
CREATE TABLE IF NOT EXISTS `fee_types` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_recurring` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fee_types_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `fee_types`
--

INSERT INTO `fee_types` (`id`, `name`, `description`, `is_recurring`, `created_at`, `updated_at`) VALUES
(1, 'Tuition Fee', 'Monthly tuition', 1, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(2, 'Admission Fee', 'One-time admission', 0, '2026-07-26 12:39:30', '2026-07-26 12:39:30'),
(3, 'Lab Fee', 'Science lab', 1, '2026-07-26 12:39:30', '2026-07-26 12:39:30');

-- --------------------------------------------------------

--
-- Table structure for table `grades`
--

DROP TABLE IF EXISTS `grades`;
CREATE TABLE IF NOT EXISTS `grades` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `min_mark` decimal(5,2) NOT NULL,
  `max_mark` decimal(5,2) NOT NULL,
  `remark` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `grades_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `grades`
--

INSERT INTO `grades` (`id`, `name`, `min_mark`, `max_mark`, `remark`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'A+', 80.00, 100.00, 'Outstanding', 1, '2026-07-26 12:34:26', '2026-07-26 12:34:26'),
(2, 'A', 70.00, 79.99, 'Excellent', 2, '2026-07-26 12:34:26', '2026-07-26 12:34:26'),
(3, 'A-', 60.00, 69.99, 'Very Good', 3, '2026-07-26 12:34:26', '2026-07-26 12:34:26'),
(4, 'B', 50.00, 59.99, 'Good', 4, '2026-07-26 12:34:26', '2026-07-26 12:34:26'),
(5, 'C', 40.00, 49.99, 'Satisfactory', 5, '2026-07-26 12:34:26', '2026-07-26 12:34:26'),
(6, 'D', 33.00, 39.99, 'Pass', 6, '2026-07-26 12:34:26', '2026-07-26 12:34:26'),
(7, 'F', 0.00, 32.99, 'Fail', 7, '2026-07-26 12:34:26', '2026-07-26 12:34:26');

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE IF NOT EXISTS `invoices` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `enrollment_id` bigint UNSIGNED NOT NULL,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `paid` decimal(10,2) NOT NULL DEFAULT '0.00',
  `due` decimal(10,2) NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unpaid',
  `due_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_no_unique` (`invoice_no`),
  KEY `invoices_academic_session_id_status_index` (`academic_session_id`,`status`),
  KEY `invoices_enrollment_id_index` (`enrollment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

DROP TABLE IF EXISTS `invoice_items`;
CREATE TABLE IF NOT EXISTS `invoice_items` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `fee_type_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `invoice_items_fee_type_id_foreign` (`fee_type_id`),
  KEY `invoice_items_invoice_id_index` (`invoice_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `marks`
--

DROP TABLE IF EXISTS `marks`;
CREATE TABLE IF NOT EXISTS `marks` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `exam_schedule_id` bigint UNSIGNED NOT NULL,
  `enrollment_id` bigint UNSIGNED NOT NULL,
  `marks_obtained` decimal(8,2) NOT NULL,
  `grade` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entered_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `marks_exam_schedule_id_enrollment_id_unique` (`exam_schedule_id`,`enrollment_id`),
  KEY `marks_entered_by_foreign` (`entered_by`),
  KEY `marks_enrollment_id_index` (`enrollment_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=32 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_26_170500_create_permission_tables', 1),
(5, '2026_07_26_170600_create_school_settings_table', 1),
(6, '2026_07_26_172000_create_academic_sessions_table', 2),
(7, '2026_07_26_172100_create_classes_table', 2),
(8, '2026_07_26_172200_create_sections_table', 2),
(9, '2026_07_26_172300_create_class_sections_table', 2),
(10, '2026_07_26_172400_create_subjects_table', 2),
(11, '2026_07_26_172500_create_class_subjects_table', 2),
(12, '2026_07_26_180000_create_teachers_table', 3),
(13, '2026_07_26_180100_create_students_table', 3),
(14, '2026_07_26_180200_create_parents_table', 3),
(15, '2026_07_26_180300_create_student_parent_table', 3),
(16, '2026_07_26_180400_create_student_enrollments_table', 4),
(17, '2026_07_26_190000_create_admissions_table', 5),
(18, '2026_07_26_200000_create_attendances_table', 6),
(19, '2026_07_26_210000_create_periods_table', 7),
(20, '2026_07_26_210100_create_timetables_table', 7),
(21, '2026_07_26_220000_create_grades_table', 8),
(22, '2026_07_26_220100_create_exams_table', 8),
(23, '2026_07_26_220200_create_exam_schedules_table', 8),
(24, '2026_07_26_220300_create_marks_table', 8),
(25, '2026_07_26_230000_create_fee_types_table', 9),
(26, '2026_07_26_230100_create_fee_structures_table', 9),
(27, '2026_07_26_230200_create_invoices_table', 9),
(28, '2026_07_26_230300_create_invoice_items_table', 9),
(29, '2026_07_26_230400_create_payments_table', 9),
(30, '2026_07_26_240000_create_notices_table', 10),
(31, '2026_07_26_240100_create_notice_recipients_table', 10);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(1, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(3, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(5, 'App\\Models\\User', 7),
(5, 'App\\Models\\User', 8),
(5, 'App\\Models\\User', 9),
(5, 'App\\Models\\User', 10),
(5, 'App\\Models\\User', 11),
(5, 'App\\Models\\User', 12),
(5, 'App\\Models\\User', 13),
(5, 'App\\Models\\User', 14);

-- --------------------------------------------------------

--
-- Table structure for table `notices`
--

DROP TABLE IF EXISTS `notices`;
CREATE TABLE IF NOT EXISTS `notices` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `audience` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'all',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notices_created_by_foreign` (`created_by`),
  KEY `notices_published_at_index` (`published_at`),
  KEY `notices_audience_index` (`audience`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notice_recipients`
--

DROP TABLE IF EXISTS `notice_recipients`;
CREATE TABLE IF NOT EXISTS `notice_recipients` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `notice_id` bigint UNSIGNED NOT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `class_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notice_recipients_class_id_foreign` (`class_id`),
  KEY `notice_recipients_notice_id_role_index` (`notice_id`,`role`),
  KEY `notice_recipients_notice_id_class_id_index` (`notice_id`,`class_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `parents`
--

DROP TABLE IF EXISTS `parents`;
CREATE TABLE IF NOT EXISTS `parents` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `occupation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parents_user_id_index` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `parents`
--

INSERT INTO `parents` (`id`, `user_id`, `phone`, `occupation`, `address`, `created_at`, `updated_at`) VALUES
(1, 5, '01800000001', 'Guardian', 'Parent address 1', '2026-07-26 11:47:37', '2026-07-26 11:47:37'),
(2, 6, '01800000002', 'Guardian', 'Parent address 2', '2026-07-26 11:47:37', '2026-07-26 11:47:37'),
(3, 7, '01800000003', 'Guardian', 'Parent address 3', '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(4, 8, '01800000004', 'Guardian', 'Parent address 4', '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(5, 9, '01800000005', 'Guardian', 'Parent address 5', '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(6, 10, '01800000006', 'Guardian', 'Parent address 6', '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(7, 11, '01800000007', 'Guardian', 'Parent address 7', '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(8, 12, '01800000008', 'Guardian', 'Parent address 8', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(9, 13, '01800000009', 'Guardian', 'Parent address 9', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(10, 14, '01800000010', 'Guardian', 'Parent address 10', '2026-07-26 11:47:39', '2026-07-26 11:47:39');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
CREATE TABLE IF NOT EXISTS `payments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `transaction_ref` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `received_by` bigint UNSIGNED NOT NULL,
  `paid_at` timestamp NOT NULL,
  `remarks` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_received_by_foreign` (`received_by`),
  KEY `payments_invoice_id_paid_at_index` (`invoice_id`,`paid_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `periods`
--

DROP TABLE IF EXISTS `periods`;
CREATE TABLE IF NOT EXISTS `periods` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `sort_order` smallint UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `periods_name_unique` (`name`),
  KEY `periods_sort_order_index` (`sort_order`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `periods`
--

INSERT INTO `periods` (`id`, `name`, `start_time`, `end_time`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 'Period 1', '08:00:00', '08:40:00', 1, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(2, 'Period 2', '08:45:00', '09:25:00', 2, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(3, 'Period 3', '09:30:00', '10:10:00', 3, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(4, 'Period 4', '10:25:00', '11:05:00', 4, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(5, 'Period 5', '11:10:00', '11:50:00', 5, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(6, 'Period 6', '11:55:00', '12:35:00', 6, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(7, 'Period 7', '13:20:00', '14:00:00', 7, '2026-07-26 12:27:11', '2026-07-26 12:27:11'),
(8, 'Period 8', '14:05:00', '14:45:00', 8, '2026-07-26 12:27:11', '2026-07-26 12:27:11');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'academic.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(2, 'academic.create', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(3, 'academic.update', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(4, 'academic.delete', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(5, 'students.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(6, 'students.create', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(7, 'students.update', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(8, 'students.delete', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(9, 'teachers.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(10, 'teachers.create', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(11, 'teachers.update', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(12, 'teachers.delete', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(13, 'parents.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(14, 'parents.create', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(15, 'parents.update', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(16, 'parents.delete', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(17, 'admissions.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(18, 'admissions.create', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(19, 'admissions.update', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(20, 'admissions.delete', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(21, 'admissions.approve', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(22, 'attendance.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(23, 'attendance.mark', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(24, 'attendance.report', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(25, 'timetable.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(26, 'timetable.manage', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(27, 'exams.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(28, 'exams.manage', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(29, 'results.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(30, 'results.enter', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(31, 'results.publish', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(32, 'fees.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(33, 'fees.manage', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(34, 'payments.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(35, 'payments.collect', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(36, 'notices.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(37, 'notices.manage', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(38, 'reports.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(39, 'settings.view', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(40, 'settings.update', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(2, 'admin', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(3, 'teacher', 'web', '2026-07-26 11:08:51', '2026-07-26 11:08:51'),
(4, 'student', 'web', '2026-07-26 11:08:52', '2026-07-26 11:08:52'),
(5, 'parent', 'web', '2026-07-26 11:08:52', '2026-07-26 11:08:52'),
(6, 'accountant', 'web', '2026-07-26 11:08:52', '2026-07-26 11:08:52');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(12, 2),
(13, 2),
(14, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2),
(30, 2),
(31, 2),
(32, 2),
(33, 2),
(34, 2),
(35, 2),
(36, 2),
(37, 2),
(38, 2),
(39, 2),
(40, 2),
(5, 3),
(22, 3),
(23, 3),
(24, 3),
(25, 3),
(27, 3),
(29, 3),
(30, 3),
(36, 3),
(22, 4),
(25, 4),
(27, 4),
(29, 4),
(32, 4),
(36, 4),
(22, 5),
(25, 5),
(27, 5),
(29, 5),
(32, 5),
(36, 5),
(5, 6),
(32, 6),
(33, 6),
(34, 6),
(35, 6),
(36, 6),
(38, 6);

-- --------------------------------------------------------

--
-- Table structure for table `school_settings`
--

DROP TABLE IF EXISTS `school_settings`;
CREATE TABLE IF NOT EXISTS `school_settings` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `school_settings`
--

INSERT INTO `school_settings` (`id`, `name`, `logo`, `address`, `phone`, `email`, `created_at`, `updated_at`) VALUES
(1, 'Greenfield High School', 'settings/0VKclN8LEbxLnTUvhMhxYwt3YuGgWtZD0qclOqXp.jpg', NULL, '01700000000', NULL, '2026-07-26 11:08:52', '2026-07-26 13:06:38');

-- --------------------------------------------------------

--
-- Table structure for table `sections`
--

DROP TABLE IF EXISTS `sections`;
CREATE TABLE IF NOT EXISTS `sections` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `sections_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sections`
--

INSERT INTO `sections` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'A', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(2, 'B', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(3, 'C', '2026-07-26 11:33:14', '2026-07-26 11:33:14');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('d8vyrV9l21aFiJcQ2O3ktZ8sTAxvMX9rAYDIW76r', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Cursor/3.13.10 Chrome/144.0.7559.236 Electron/40.10.3 Safari/537.36', 'eyJfdG9rZW4iOiJwNTN5Tm12RXRYRnVEaVVNdDlVdlhUU25WUEtCYTBrc0FseUt3SnBLIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL2xvY2FsaG9zdDo4MDAwXC9hZG1pblwvYWRtaXNzaW9uc1wvMSIsInJvdXRlIjoiYWRtaW4uYWRtaXNzaW9ucy5zaG93In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjF9', 1785089511),
('gMWsjcPFc4pJ8VwKfAOinT7Vb02odmQKgjNE8Jhb', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJkdGdwUGdLT2ZxN2Q2cFZyMml4eVNLcGtYVDYzOHlBTlJGVDdzM291IiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2Rhc2hib2FyZCIsInJvdXRlIjoiZGFzaGJvYXJkIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==', 1785092858),
('msDv7K3EgGZu3fqyJakwN26afk5wjgcKDqBiSzT3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Cursor/3.13.10 Chrome/144.0.7559.236 Electron/40.10.3 Safari/537.36', 'eyJfdG9rZW4iOiJVV0thUDFvUkNBSmRhZEhNdlM4Tmw2QzZHcVl5RnRCODZJWUIzRGZ2IiwidXJsIjp7ImludGVuZGVkIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2FkbWluXC9hdHRlbmRhbmNlIn0sIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvbG9naW4iLCJyb3V0ZSI6ImxvZ2luIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1785089998);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

DROP TABLE IF EXISTS `students`;
CREATE TABLE IF NOT EXISTS `students` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `admission_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blood_group` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_admission_no_unique` (`admission_no`),
  KEY `students_status_index` (`status`),
  KEY `students_user_id_index` (`user_id`),
  KEY `students_last_name_first_name_index` (`last_name`,`first_name`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `user_id`, `admission_no`, `first_name`, `last_name`, `dob`, `gender`, `blood_group`, `address`, `photo`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'ADM0001', 'Student', '1', '2012-01-15', 'male', 'O+', 'Address 1', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(2, NULL, 'ADM0002', 'Student', '2', '2012-02-15', 'female', 'O+', 'Address 2', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(3, NULL, 'ADM0003', 'Student', '3', '2012-03-15', 'male', 'O+', 'Address 3', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(4, NULL, 'ADM0004', 'Student', '4', '2012-04-15', 'female', 'O+', 'Address 4', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(5, NULL, 'ADM0005', 'Student', '5', '2012-05-15', 'male', 'O+', 'Address 5', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(6, NULL, 'ADM0006', 'Student', '6', '2012-06-15', 'female', 'O+', 'Address 6', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(7, NULL, 'ADM0007', 'Student', '7', '2012-07-15', 'male', 'O+', 'Address 7', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(8, NULL, 'ADM0008', 'Student', '8', '2012-08-15', 'female', 'O+', 'Address 8', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(9, NULL, 'ADM0009', 'Student', '9', '2012-09-15', 'male', 'O+', 'Address 9', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(10, NULL, 'ADM0010', 'Student', '10', '2012-10-15', 'female', 'O+', 'Address 10', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(11, NULL, 'ADM0011', 'Student', '11', '2012-11-15', 'male', 'O+', 'Address 11', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(12, NULL, 'ADM0012', 'Student', '12', '2012-12-15', 'female', 'O+', 'Address 12', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(13, NULL, 'ADM0013', 'Student', '13', '2012-01-15', 'male', 'O+', 'Address 13', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(14, NULL, 'ADM0014', 'Student', '14', '2012-02-15', 'female', 'O+', 'Address 14', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(15, NULL, 'ADM0015', 'Student', '15', '2012-03-15', 'male', 'O+', 'Address 15', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(16, NULL, 'ADM0016', 'Student', '16', '2012-04-15', 'female', 'O+', 'Address 16', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(17, NULL, 'ADM0017', 'Student', '17', '2012-05-15', 'male', 'O+', 'Address 17', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(18, NULL, 'ADM0018', 'Student', '18', '2012-06-15', 'female', 'O+', 'Address 18', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(19, NULL, 'ADM0019', 'Student', '19', '2012-07-15', 'male', 'O+', 'Address 19', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(20, NULL, 'ADM0020', 'Student', '20', '2012-08-15', 'female', 'O+', 'Address 20', NULL, 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37', NULL),
(21, NULL, 'UI9001', 'Browser', 'Student', NULL, NULL, NULL, NULL, NULL, 'active', '2026-07-26 11:55:35', '2026-07-26 11:55:35', NULL),
(22, NULL, 'ADM0021', 'Amina', 'Begum', NULL, 'female', NULL, NULL, NULL, 'active', '2026-07-26 12:11:51', '2026-07-26 12:11:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `student_enrollments`
--

DROP TABLE IF EXISTS `student_enrollments`;
CREATE TABLE IF NOT EXISTS `student_enrollments` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` bigint UNSIGNED NOT NULL,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED NOT NULL,
  `section_id` bigint UNSIGNED NOT NULL,
  `roll_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_enrollments_student_id_academic_session_id_unique` (`student_id`,`academic_session_id`),
  UNIQUE KEY `enrollment_roll_unique` (`academic_session_id`,`class_id`,`section_id`,`roll_no`),
  KEY `student_enrollments_class_id_foreign` (`class_id`),
  KEY `student_enrollments_section_id_foreign` (`section_id`),
  KEY `enrollment_session_class_section_index` (`academic_session_id`,`class_id`,`section_id`),
  KEY `student_enrollments_status_index` (`status`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_enrollments`
--

INSERT INTO `student_enrollments` (`id`, `student_id`, `academic_session_id`, `class_id`, `section_id`, `roll_no`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 1, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(2, 2, 1, 1, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(3, 3, 1, 2, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(4, 4, 1, 2, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(5, 5, 1, 3, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(6, 6, 1, 3, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(7, 7, 1, 4, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(8, 8, 1, 4, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(9, 9, 1, 5, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(10, 10, 1, 5, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(11, 11, 1, 6, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(12, 12, 1, 6, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(13, 13, 1, 7, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(14, 14, 1, 7, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(15, 15, 1, 8, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(16, 16, 1, 8, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(17, 17, 1, 9, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(18, 18, 1, 9, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(19, 19, 1, 10, 1, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(20, 20, 1, 10, 2, '1', 'active', '2026-07-26 11:49:56', '2026-07-26 11:49:56'),
(21, 21, 1, 1, 1, '99', 'active', '2026-07-26 11:58:36', '2026-07-26 11:58:36'),
(22, 22, 1, 6, 1, '88', 'active', '2026-07-26 12:11:51', '2026-07-26 12:11:51');

-- --------------------------------------------------------

--
-- Table structure for table `student_parent`
--

DROP TABLE IF EXISTS `student_parent`;
CREATE TABLE IF NOT EXISTS `student_parent` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` bigint UNSIGNED NOT NULL,
  `parent_id` bigint UNSIGNED NOT NULL,
  `relation` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `student_parent_student_id_parent_id_unique` (`student_id`,`parent_id`),
  KEY `student_parent_parent_id_index` (`parent_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_parent`
--

INSERT INTO `student_parent` (`id`, `student_id`, `parent_id`, `relation`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(2, 2, 1, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(3, 3, 1, 'guardian', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(4, 3, 2, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(5, 4, 2, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(6, 5, 3, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(7, 6, 3, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(8, 7, 4, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(9, 8, 4, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(10, 9, 5, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(11, 10, 5, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(12, 11, 6, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(13, 12, 6, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(14, 13, 7, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(15, 14, 7, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(16, 15, 8, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(17, 16, 8, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(18, 17, 9, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(19, 18, 9, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(20, 19, 10, 'father', '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(21, 20, 10, 'mother', '2026-07-26 11:47:39', '2026-07-26 11:47:39');

-- --------------------------------------------------------

--
-- Table structure for table `subjects`
--

DROP TABLE IF EXISTS `subjects`;
CREATE TABLE IF NOT EXISTS `subjects` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'theory',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subjects_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `subjects`
--

INSERT INTO `subjects` (`id`, `name`, `code`, `type`, `created_at`, `updated_at`) VALUES
(1, 'Bangla', 'BAN', 'theory', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(2, 'English', 'ENG', 'theory', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(3, 'Mathematics', 'MATH', 'theory', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(4, 'Science', 'SCI', 'theory', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(5, 'Social Science', 'SOC', 'theory', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(6, 'Religion', 'REL', 'theory', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(7, 'ICT', 'ICT', 'practical', '2026-07-26 11:30:25', '2026-07-26 11:30:25'),
(8, 'Physical Education', 'PE', 'practical', '2026-07-26 11:30:25', '2026-07-26 11:30:25');

-- --------------------------------------------------------

--
-- Table structure for table `teachers`
--

DROP TABLE IF EXISTS `teachers`;
CREATE TABLE IF NOT EXISTS `teachers` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint UNSIGNED NOT NULL,
  `employee_no` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `join_date` date DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `teachers_employee_no_unique` (`employee_no`),
  KEY `teachers_status_index` (`status`),
  KEY `teachers_user_id_index` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `teachers`
--

INSERT INTO `teachers` (`id`, `user_id`, `employee_no`, `phone`, `join_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, 'T1001', '01700000001', '2024-01-01', 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37'),
(2, 4, 'T1002', '01700000001', '2024-01-01', 'active', '2026-07-26 11:47:37', '2026-07-26 11:47:37');

-- --------------------------------------------------------

--
-- Table structure for table `timetables`
--

DROP TABLE IF EXISTS `timetables`;
CREATE TABLE IF NOT EXISTS `timetables` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `academic_session_id` bigint UNSIGNED NOT NULL,
  `class_id` bigint UNSIGNED NOT NULL,
  `section_id` bigint UNSIGNED NOT NULL,
  `day_of_week` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `period_id` bigint UNSIGNED NOT NULL,
  `subject_id` bigint UNSIGNED NOT NULL,
  `teacher_id` bigint UNSIGNED NOT NULL,
  `room` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `timetables_class_slot_unique` (`academic_session_id`,`class_id`,`section_id`,`day_of_week`,`period_id`),
  UNIQUE KEY `timetables_teacher_slot_unique` (`academic_session_id`,`teacher_id`,`day_of_week`,`period_id`),
  KEY `timetables_class_id_foreign` (`class_id`),
  KEY `timetables_section_id_foreign` (`section_id`),
  KEY `timetables_period_id_foreign` (`period_id`),
  KEY `timetables_subject_id_foreign` (`subject_id`),
  KEY `timetables_teacher_id_foreign` (`teacher_id`),
  KEY `timetables_academic_session_id_class_id_section_id_index` (`academic_session_id`,`class_id`,`section_id`),
  KEY `timetables_day_of_week_period_id_index` (`day_of_week`,`period_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', 'admin@admin', '2026-07-26 11:08:52', '$2y$12$PJAFSfvl9hcs6UVoqlyAI.Kyk4dYRkfI44wERTL9HoZPriX.0evf.', NULL, '2026-07-26 11:08:52', '2026-07-26 11:23:11'),
(2, 'Super Admin', 'admin@school.test', '2026-07-26 11:30:26', '$2y$12$RdFP3Bg.1uwsBM16jXKDpeA0Olutw/JsSkJ/mNbvrqLA57p33qcOe', NULL, '2026-07-26 11:30:26', '2026-07-26 11:30:26'),
(3, 'Teacher One', 'teacher1@teacher', '2026-07-26 11:47:37', '$2y$12$7B8hRXymiHGo/8nCkzvG/eNL985x.M39erxBxCJj0gnPcN6KVWILa', NULL, '2026-07-26 11:47:37', '2026-07-26 13:01:36'),
(4, 'Teacher Two', 'teacher2@school.test', '2026-07-26 11:47:37', '$2y$12$OUOKd8FCk7.oKwIZq1lyVu0YrgUVYiXCAZT7OJL2AwF0sHz9Yqyvq', NULL, '2026-07-26 11:47:37', '2026-07-26 11:47:37'),
(5, 'Parent 1', 'parent1@school.test', '2026-07-26 11:47:37', '$2y$12$Lb3bJiVlKky8NGiUTO.tUOD9el8CXsdLUxo01N0kMNGaQ8srzhnqK', NULL, '2026-07-26 11:47:37', '2026-07-26 11:47:37'),
(6, 'Parent 2', 'parent2@school.test', '2026-07-26 11:47:37', '$2y$12$teOUMICmAUFA0DZar1vLoOVs411L/7aKtmno5AWyoUZeUOXmeQKqe', NULL, '2026-07-26 11:47:37', '2026-07-26 11:47:37'),
(7, 'Parent 3', 'parent3@school.test', '2026-07-26 11:47:38', '$2y$12$iMaYQLmowIPlggqdkfBESO24aXMp9fZE/o5ibZaGEX28EVz2TQPTy', NULL, '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(8, 'Parent 4', 'parent4@school.test', '2026-07-26 11:47:38', '$2y$12$HnSmyX963dGrtN0nBKh4BOg5v.Irl.nyaTq7v67VNheG5ZGJgD6Fi', NULL, '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(9, 'Parent 5', 'parent5@school.test', '2026-07-26 11:47:38', '$2y$12$HWPzXogTxoZ3xv6APT8bOuEJcwl24fbNIM5xTSQr78I.l5jnGjjlW', NULL, '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(10, 'Parent 6', 'parent6@school.test', '2026-07-26 11:47:38', '$2y$12$nTWGsnxLFd9jlj/2xuYlaeF.udC0.yJ/SJSvpOfAbczcno6S6ZbP.', NULL, '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(11, 'Parent 7', 'parent7@school.test', '2026-07-26 11:47:38', '$2y$12$Z7ZjDB5gj.ENmjrBxN8DiOHXpv3HYQVAXWm1DULDVV9OPjpFUhEQy', NULL, '2026-07-26 11:47:38', '2026-07-26 11:47:38'),
(12, 'Parent 8', 'parent8@school.test', '2026-07-26 11:47:39', '$2y$12$5BxO2CXjXsa.bSprRz7QguEY6BnWDjo5vE9jq9sIXvDBaJj6iNqAG', NULL, '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(13, 'Parent 9', 'parent9@school.test', '2026-07-26 11:47:39', '$2y$12$5v/3ysmxeSxH3s7qe1kWNua9DpQp1.ECRFcAHgWoVYvs1WoOqjuha', NULL, '2026-07-26 11:47:39', '2026-07-26 11:47:39'),
(14, 'Parent 10', 'parent10@school.test', '2026-07-26 11:47:39', '$2y$12$Tu/EUcSq7LWdzRxpGfDl/eMQGTWkKM430PvKsSvJMyZSgXXqLEvfW', NULL, '2026-07-26 11:47:39', '2026-07-26 11:47:39');

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admissions`
--
ALTER TABLE `admissions`
  ADD CONSTRAINT `admissions_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `admissions_applied_class_id_foreign` FOREIGN KEY (`applied_class_id`) REFERENCES `classes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `admissions_reviewed_by_foreign` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `admissions_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `attendances`
--
ALTER TABLE `attendances`
  ADD CONSTRAINT `attendances_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `student_enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendances_marked_by_foreign` FOREIGN KEY (`marked_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `class_sections`
--
ALTER TABLE `class_sections`
  ADD CONSTRAINT `class_sections_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_sections_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_sections_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `class_subjects`
--
ALTER TABLE `class_subjects`
  ADD CONSTRAINT `class_subjects_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_subjects_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_subjects_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `exams`
--
ALTER TABLE `exams`
  ADD CONSTRAINT `exams_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exams_published_by_foreign` FOREIGN KEY (`published_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `exam_schedules`
--
ALTER TABLE `exam_schedules`
  ADD CONSTRAINT `exam_schedules_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_schedules_exam_id_foreign` FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `exam_schedules_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `fee_structures`
--
ALTER TABLE `fee_structures`
  ADD CONSTRAINT `fee_structures_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fee_structures_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fee_structures_fee_type_id_foreign` FOREIGN KEY (`fee_type_id`) REFERENCES `fee_types` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `student_enrollments` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_fee_type_id_foreign` FOREIGN KEY (`fee_type_id`) REFERENCES `fee_types` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `marks`
--
ALTER TABLE `marks`
  ADD CONSTRAINT `marks_enrollment_id_foreign` FOREIGN KEY (`enrollment_id`) REFERENCES `student_enrollments` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `marks_entered_by_foreign` FOREIGN KEY (`entered_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `marks_exam_schedule_id_foreign` FOREIGN KEY (`exam_schedule_id`) REFERENCES `exam_schedules` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notices`
--
ALTER TABLE `notices`
  ADD CONSTRAINT `notices_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notice_recipients`
--
ALTER TABLE `notice_recipients`
  ADD CONSTRAINT `notice_recipients_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notice_recipients_notice_id_foreign` FOREIGN KEY (`notice_id`) REFERENCES `notices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `parents`
--
ALTER TABLE `parents`
  ADD CONSTRAINT `parents_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `payments_received_by_foreign` FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `student_enrollments`
--
ALTER TABLE `student_enrollments`
  ADD CONSTRAINT `student_enrollments_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_enrollments_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `student_enrollments_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `student_enrollments_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `student_parent`
--
ALTER TABLE `student_parent`
  ADD CONSTRAINT `student_parent_parent_id_foreign` FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `student_parent_student_id_foreign` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `timetables`
--
ALTER TABLE `timetables`
  ADD CONSTRAINT `timetables_academic_session_id_foreign` FOREIGN KEY (`academic_session_id`) REFERENCES `academic_sessions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `timetables_class_id_foreign` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `timetables_period_id_foreign` FOREIGN KEY (`period_id`) REFERENCES `periods` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `timetables_section_id_foreign` FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `timetables_subject_id_foreign` FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `timetables_teacher_id_foreign` FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE RESTRICT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
