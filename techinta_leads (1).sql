-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 10:52 AM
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
-- Database: `techinta_leads`
--

-- --------------------------------------------------------

--
-- Table structure for table `conversions`
--

CREATE TABLE `conversions` (
  `id` int(11) NOT NULL,
  `lead_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `converted_date` date NOT NULL,
  `enrollment_number` varchar(50) DEFAULT NULL,
  `fees_paid` decimal(10,2) DEFAULT NULL,
  `total_fees` decimal(10,2) DEFAULT NULL,
  `payment_status` enum('pending','partial','paid') DEFAULT 'pending',
  `batch_timing` varchar(50) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `course_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `fees` decimal(10,2) DEFAULT NULL,
  `category` varchar(50) DEFAULT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `course_name`, `description`, `duration`, `fees`, `category`, `is_active`, `created_at`) VALUES
(6, 'PYTHON FULL STACK', NULL, NULL, NULL, NULL, 1, '2025-10-27 10:19:20'),
(7, 'PYTHON', NULL, NULL, NULL, NULL, 1, '2025-10-27 10:25:18');

-- --------------------------------------------------------

--
-- Table structure for table `followups`
--

CREATE TABLE `followups` (
  `id` int(11) NOT NULL,
  `lead_id` int(11) NOT NULL,
  `followup_date` date NOT NULL,
  `followup_time` time NOT NULL,
  `type` enum('call','email','meeting','message','other') NOT NULL DEFAULT 'call',
  `notes` text DEFAULT NULL,
  `status` enum('scheduled','completed','cancelled','rescheduled') NOT NULL DEFAULT 'scheduled',
  `completed` tinyint(1) NOT NULL DEFAULT 0,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `followups`
--

INSERT INTO `followups` (`id`, `lead_id`, `followup_date`, `followup_time`, `type`, `notes`, `status`, `completed`, `created_by`, `created_at`, `updated_at`) VALUES
(1, 7, '2025-11-11', '10:00:00', 'call', 'Initial follow-up call to discuss course details and fee structure', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(2, 7, '2025-11-13', '14:30:00', 'email', 'Send course curriculum and batch timing information', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(3, 8, '2025-11-15', '11:00:00', 'call', 'Follow up about course details and call back request', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(4, 8, '2025-11-10', '15:00:00', 'call', 'Initial contact - left message', 'completed', 1, 1, '2025-11-11 09:16:59', NULL),
(5, 9, '2025-11-15', '16:00:00', 'meeting', 'Discuss course with friends - group enrollment possibility', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(6, 10, '2025-11-11', '09:30:00', 'call', 'Discuss fee structure 25000-30000 for ECE background', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(7, 11, '2025-11-12', '10:30:00', 'call', 'Follow up about Java Full Stack course from Sugana College', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(8, 12, '2025-11-30', '11:00:00', 'call', 'Discuss internship opportunity and course fee for Pondicherry student', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(9, 13, '2025-11-11', '18:30:00', 'call', 'Night shift worker - call after 6:00 PM as requested', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(10, 14, '2025-11-10', '14:00:00', 'call', 'Callback for Karpagam College AI & DS student - web development interest', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(11, 15, '2025-11-10', '17:00:00', 'call', 'Evening callback for BTECH AIDS 3rd Year student', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(12, 16, '2025-11-17', '15:00:00', 'call', 'Discuss UI/UX course for final year IT student - Avina 2026', 'scheduled', 0, 1, '2025-11-11 09:16:59', NULL),
(14, 1, '2025-10-28', '10:00:00', 'call', 'Initial contact - discussed Full Stack course', 'completed', 1, 1, '2025-11-11 09:16:59', NULL),
(15, 2, '2025-10-28', '14:00:00', 'email', 'Sent course details for December batch', 'completed', 1, 1, '2025-11-11 09:16:59', NULL),
(16, 3, '2025-10-29', '11:00:00', 'call', 'Discussed walkin inquiry for December batch', 'completed', 1, 1, '2025-11-11 09:16:59', NULL),
(19, 39, '2025-11-16', '10:00:00', 'call', 'Auto-created follow-up for new lead: PRASADH\nLead Notes: Sneha Python 2.30 batch friend', 'scheduled', 0, 1, '2025-11-14 07:34:47', NULL),
(20, 40, '2025-11-16', '10:00:00', 'call', 'Auto-created follow-up for new lead: Subhalakshmi\nLead Notes: Padhamaavani hostel cbe\r\nnative tenkasi', 'scheduled', 0, 1, '2025-11-14 07:36:06', NULL),
(21, 41, '2025-11-19', '10:00:00', 'call', 'Auto-created follow-up for new lead: MOHANA PRIYA\nLead Notes: 2023\r\nDIGITAL MARKETING\r\n30000\r\n2 payments', 'scheduled', 0, 1, '2025-11-15 08:55:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `leads`
--

CREATE TABLE `leads` (
  `id` int(11) NOT NULL,
  `lead_name` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `education` varchar(100) DEFAULT NULL,
  `source` enum('website','referral','walkin','social_media','other') DEFAULT 'website',
  `interested_course_id` int(11) DEFAULT NULL,
  `expected_join_date` date DEFAULT NULL,
  `follow_up_date` date DEFAULT NULL,
  `assigned_to` int(11) DEFAULT NULL,
  `status` enum('new','contacted','qualified','converted','lost') DEFAULT 'new',
  `priority` enum('high','medium','low') DEFAULT 'medium',
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leads`
--

INSERT INTO `leads` (`id`, `lead_name`, `email`, `phone`, `address`, `education`, `source`, `interested_course_id`, `expected_join_date`, `follow_up_date`, `assigned_to`, `status`, `priority`, `notes`, `created_at`) VALUES
(1, 'NATHYA', '', '9524335252', NULL, 'B.E. CSC', 'website', NULL, NULL, NULL, 1, 'new', 'medium', 'FULL STACK', '2025-10-27 10:16:14'),
(2, 'VISHNUPRIYA', '', '6374100642', NULL, 'BE Csc', 'website', 6, NULL, NULL, 1, 'new', 'medium', 'DECEMBER 1st Wek ', '2025-10-27 10:21:52'),
(3, 'SHRUTHI', '', '9597678872', NULL, 'BE Csc', 'walkin', 6, NULL, NULL, 1, 'new', 'medium', 'DECEMBER 1st week', '2025-10-27 10:22:26'),
(4, 'Aswin', '', '9342628803', NULL, 'BA Defense', 'walkin', 6, NULL, NULL, 1, 'new', 'medium', 'Working in Non-IT,\r\nJanuary start.\r\n22000 per month (Varies)', '2025-10-27 12:14:05'),
(5, 'Thrishla', '', '8870397806', NULL, 'B.com (PA)', 'walkin', 6, NULL, NULL, 1, 'new', 'medium', 'Working in Non-IT,\r\nJanuary start.\r\n22000 per month (Varies)\r\n2024 passed out', '2025-10-27 12:15:09'),
(6, 'HARIHARAN R', 'rhariharan0212@gmail.com', '7305543020', NULL, 'BBA', 'walkin', 6, NULL, NULL, 1, 'new', 'medium', '15000\r\nEx- QTree Student', '2025-11-03 11:40:31'),
(7, 'JASMINE', '', '918012934970', NULL, 'BA ', 'website', 6, '2025-11-30', '2025-11-11', 1, 'new', 'medium', '30000', '2025-11-10 06:39:59'),
(8, 'PRAVIN', '', '918838432109', NULL, 'bsc CSC', 'social_media', 6, '2025-11-29', '2025-11-15', 1, 'new', 'medium', '918838432109\r\ncall back today ', '2025-11-10 06:44:17'),
(9, 'MUTHU KUMAR', '', '916380302370', NULL, 'bsc CSC', 'social_media', 6, '2025-11-24', '2025-11-15', 1, 'new', 'medium', 'WITH HIS FRIENDS \r\n30000', '2025-11-10 06:52:32'),
(10, 'HARINI', '', '916380479365', NULL, 'B.E. ECE', 'social_media', 6, '2025-11-24', '2025-11-11', 1, 'new', 'medium', '2018 be ece 30000 - 25000 --- 6.30 (25000 / 2)\r\n', '2025-11-10 07:08:27'),
(11, 'KEERTI ', '', 'p:+917810009287', NULL, 'B.E. CSC', 'social_media', 6, '2025-11-24', '2025-11-12', 1, 'new', 'medium', '2025 - Bsc cs Sugana College - Java FS Chithra  25000 / 2\r\n', '2025-11-10 07:17:36'),
(12, 'Manoj Kumar', '', '9150917265', NULL, 'B.E. CSC', 'social_media', 6, '2025-12-12', '2025-11-30', 1, 'new', 'medium', 'PONDICHERY 8th sem - 6000 INTERNSHIP', '2025-11-10 08:15:02'),
(13, 'Harish Kumar', '', '6362462962', NULL, '', 'website', 6, NULL, '2025-11-11', 1, 'new', 'medium', 'NIGHT SHIFT CALL AFTER 6.00', '2025-11-10 08:15:43'),
(14, '𝑺andy', '', '919342803144', NULL, '', 'website', 6, '2025-11-24', '2025-11-10', 1, 'new', 'medium', 'KARPAGAM COLLEGE AI & DS WEB DEVPLOMENT  CALL BACK 3.30', '2025-11-10 08:16:12'),
(15, 'Ahalya', '', '8122915925', NULL, '', 'website', 6, '2025-11-24', '2025-11-10', 1, 'new', 'medium', 'BTECH AIDS 3rd Year \r\nCALL BACK EVENING \r\n', '2025-11-10 08:16:46'),
(16, 'HARINI R', '', '8807511903', NULL, '', 'social_media', 6, '2025-12-25', '2025-11-17', 1, 'new', 'medium', 'Final YR IT AVINA 2026 \r\nui ux \r\n30000', '2025-11-10 08:48:34'),
(39, 'PRASADH', '', '9500971852', NULL, 'B.E EEE', 'referral', 6, '2025-11-17', '2025-11-16', 1, 'new', 'medium', 'Sneha Python 2.30 batch friend', '2025-11-14 07:34:47'),
(40, 'Subhalakshmi', 'subulakshmi@gmail.com', '7448458959', NULL, 'Mca', 'social_media', 6, '2025-11-17', '2025-11-16', 1, 'new', 'medium', 'Padhamaavani hostel cbe\r\nnative tenkasi', '2025-11-14 07:36:06'),
(41, 'MOHANA PRIYA', '', '6381888273', NULL, 'BCOM', 'website', NULL, '2025-12-01', '2025-11-19', 1, 'new', 'medium', '2023\r\nDIGITAL MARKETING\r\n30000\r\n2 payments', '2025-11-15 08:55:53');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','manager','counselor') DEFAULT 'counselor',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `full_name`, `role`, `created_at`, `is_active`) VALUES
(1, 'admin', 'admin@techinta.com', '$2y$10$IaQ9W4hU7/5H9vw/e/1QfehvaMb87mnOrQMV3FuHYlm3J58SkEj.6', 'System Administrator', 'admin', '2025-10-27 04:18:04', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `conversions`
--
ALTER TABLE `conversions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `enrollment_number` (`enrollment_number`),
  ADD KEY `lead_id` (`lead_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `followups`
--
ALTER TABLE `followups`
  ADD PRIMARY KEY (`id`),
  ADD KEY `lead_id` (`lead_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `followup_date` (`followup_date`),
  ADD KEY `status` (`status`),
  ADD KEY `completed` (`completed`);

--
-- Indexes for table `leads`
--
ALTER TABLE `leads`
  ADD PRIMARY KEY (`id`),
  ADD KEY `interested_course_id` (`interested_course_id`),
  ADD KEY `assigned_to` (`assigned_to`);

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
-- AUTO_INCREMENT for table `conversions`
--
ALTER TABLE `conversions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `followups`
--
ALTER TABLE `followups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `leads`
--
ALTER TABLE `leads`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `conversions`
--
ALTER TABLE `conversions`
  ADD CONSTRAINT `conversions_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`),
  ADD CONSTRAINT `conversions_ibfk_2` FOREIGN KEY (`course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `conversions_ibfk_3` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `followups`
--
ALTER TABLE `followups`
  ADD CONSTRAINT `followups_ibfk_1` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `leads`
--
ALTER TABLE `leads`
  ADD CONSTRAINT `leads_ibfk_1` FOREIGN KEY (`interested_course_id`) REFERENCES `courses` (`id`),
  ADD CONSTRAINT `leads_ibfk_2` FOREIGN KEY (`assigned_to`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
