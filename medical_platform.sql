-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 27 ديسمبر 2025 الساعة 11:24
-- إصدار الخادم: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `medical_platform`
--

-- --------------------------------------------------------

--
-- بنية الجدول `appointments`
--

CREATE TABLE `appointments` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `pharmacy_id` int(11) DEFAULT NULL,
  `appointment_date` datetime DEFAULT NULL,
  `status` enum('pending','approved','completed') DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `appointments`
--

INSERT INTO `appointments` (`id`, `patient_id`, `doctor_id`, `pharmacy_id`, `appointment_date`, `status`) VALUES
(3, NULL, 1, NULL, '2025-12-31 00:00:00', 'pending'),
(4, 12, NULL, NULL, '0000-00-00 00:00:00', 'pending'),
(5, 12, 1, NULL, '2025-12-15 07:02:00', 'pending'),
(6, 12, NULL, NULL, '0000-00-00 00:00:00', 'pending'),
(7, 12, NULL, 1, '1111-11-11 11:11:11', 'pending'),
(8, 12, NULL, NULL, '2011-11-11 11:11:11', 'pending'),
(9, 5, NULL, NULL, '0000-00-00 00:00:00', 'pending'),
(10, NULL, 1, NULL, '2025-12-26 22:28:00', 'pending'),
(11, NULL, 1, NULL, '2025-12-26 22:28:00', 'pending'),
(12, NULL, 1, NULL, '2025-12-27 22:28:00', 'pending'),
(13, NULL, NULL, NULL, '0000-00-00 00:00:00', 'pending'),
(14, NULL, NULL, 1, '0000-00-00 00:00:00', 'pending'),
(15, NULL, NULL, NULL, '1111-11-11 11:11:00', 'pending'),
(16, NULL, 1, NULL, '2025-12-27 22:35:00', 'pending'),
(17, NULL, 1, NULL, '2025-12-26 22:33:00', 'pending'),
(18, NULL, 1, NULL, '2025-12-26 22:33:00', 'pending'),
(19, NULL, 1, NULL, '2025-12-26 22:39:00', 'pending'),
(20, NULL, 1, NULL, '2025-12-26 22:41:00', 'pending'),
(21, NULL, 1, NULL, '2025-12-26 22:41:00', 'pending'),
(22, NULL, 1, NULL, '2025-12-26 22:41:00', 'pending'),
(23, NULL, 1, NULL, '2025-12-26 22:41:00', 'pending'),
(24, NULL, 1, NULL, '2025-12-26 22:42:00', 'pending'),
(25, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(26, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(27, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(28, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(29, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(30, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(31, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(32, NULL, 1, NULL, '2025-12-26 22:43:00', 'pending'),
(33, NULL, 1, NULL, '2025-12-26 22:45:00', 'pending'),
(34, NULL, NULL, NULL, '0000-00-00 00:00:00', 'pending'),
(35, NULL, NULL, NULL, '2025-12-26 00:00:00', 'pending'),
(36, NULL, NULL, 1, '2025-12-26 23:01:00', 'pending'),
(37, 1, 1, NULL, '2025-12-27 10:00:00', 'pending'),
(38, NULL, NULL, NULL, '2025-12-27 00:00:00', 'pending');

-- --------------------------------------------------------

--
-- بنية الجدول `doctors`
--

CREATE TABLE `doctors` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `specialty` varchar(100) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `is_available` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `doctors`
--

INSERT INTO `doctors` (`id`, `user_id`, `specialty`, `phone`, `bio`, `is_available`) VALUES
(1, 2, 'باطنية', '099999999', 'طبيب متخصص في الأمراض الباطنية', 1),
(2, NULL, 'د ااا', '01111111111', 'دكتور', 1),
(3, NULL, 'دد', '088888888888', 'طبيب', 1),
(4, 2, 'باطنة', '0123456789', NULL, 1);

-- --------------------------------------------------------

--
-- بنية الجدول `labs`
--

CREATE TABLE `labs` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `labs`
--

INSERT INTO `labs` (`id`, `name`, `location`, `phone`) VALUES
(1, 'معمل النيل', 'الخرطوم', '011111111'),
(2, 'معمل', 'مدني', '01111111111'),
(3, 'معمل', 'مدني', '01111111111'),
(4, 'معممل', 'مددني', '09999999999999'),
(5, 'معممل', 'مددني', '09999999999999');

-- --------------------------------------------------------

--
-- بنية الجدول `pharmacies`
--

CREATE TABLE `pharmacies` (
  `id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `phone` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `pharmacies`
--

INSERT INTO `pharmacies` (`id`, `name`, `location`, `phone`) VALUES
(1, 'صيدلية الرحمة', 'أم درمان', '022222222');

-- --------------------------------------------------------

--
-- بنية الجدول `prescriptions`
--

CREATE TABLE `prescriptions` (
  `id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `medicines` text DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `prescriptions`
--

INSERT INTO `prescriptions` (`id`, `doctor_id`, `patient_id`, `medicines`, `notes`, `created_at`) VALUES
(6, 1, 1, 'Panadol 500mg', 'تناول قرص كل 8 ساعات عند الحاجة للألم', '2025-12-26 07:00:00'),
(7, 2, 1, 'Amoxicillin 250mg', 'تناول قرص كل 12 ساعة لمدة 7 أيام', '2025-12-25 08:30:00'),
(8, 1, 2, 'Vitamin D 1000IU', 'قرص يومياً لمدة شهر', '2025-12-24 09:15:00'),
(9, 3, 3, 'Metformin 500mg', 'قرص مرتين يومياً مع الطعام', '2025-12-23 06:45:00'),
(10, 2, 3, 'Ibuprofen 400mg', 'تناول عند الحاجة للألم', '2025-12-22 12:20:00'),
(11, NULL, 1, 'سامكسون', 'حقنه كل ست ساعات', '2025-12-26 21:45:17');

-- --------------------------------------------------------

--
-- بنية الجدول `queries`
--

CREATE TABLE `queries` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `query_type` enum('doctor','lab','pharmacy') DEFAULT NULL,
  `keyword` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `queries`
--

INSERT INTO `queries` (`id`, `user_id`, `query_type`, `keyword`, `created_at`) VALUES
(1, 1, '', 'دكتور أحمد', '2025-12-26 08:00:00'),
(2, 1, '', 'تحليل دم CBC', '2025-12-25 13:30:00'),
(3, 1, '', 'أموكسيسيلين', '2025-12-24 09:45:00'),
(4, 2, '', 'دكتور سارة', '2025-12-26 07:20:00'),
(5, 2, '', 'فحص السكر', '2025-12-25 12:10:00'),
(6, 3, '', 'باراسيتامول', '2025-12-23 11:50:00');

-- --------------------------------------------------------

--
-- بنية الجدول `results`
--

CREATE TABLE `results` (
  `id` int(11) NOT NULL,
  `patient_id` int(11) DEFAULT NULL,
  `lab_id` int(11) DEFAULT NULL,
  `title` varchar(150) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `results`
--

INSERT INTO `results` (`id`, `patient_id`, `lab_id`, `title`, `notes`, `created_at`) VALUES
(5, 1, 1, 'تحليل دم CBC', 'النتيجة طبيعية', '2025-12-26 08:30:00'),
(6, 1, 2, 'فحص السكر', 'مستوى السكر 95 ملغ/ديسيلتر', '2025-12-25 07:15:00'),
(7, 2, 1, 'تحاليل وظائف الكبد', 'ارتفاع طفيف في ALT', '2025-12-24 12:20:00'),
(8, 3, 3, 'تحاليل الكوليسترول', 'النتيجة مرتفعة قليلاً', '2025-12-23 09:05:00');

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `role` enum('patient','doctor','lab','pharmacy') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'محمد', 'm@test.com', '123', 'patient', '2025-12-25 09:32:04'),
(2, 'د. أحمد', 'd@test.com', '123', 'doctor', '2025-12-25 09:32:04'),
(3, 'معمل النيل', 'lab@test.com', '123', 'lab', '2025-12-25 09:32:04'),
(4, 'صيدلية الرحمة', 'p@test.com', '123', 'pharmacy', '2025-12-25 09:32:04'),
(5, 'بكري', 'mohamed@gmail.com', '$2y$10$0UwY4N2GyyxbXGDg7GCWDe6rmlhdTugMSuFtLVRDTdUTzohiJtVRm', 'doctor', '2025-12-25 09:44:30'),
(6, '', '', '$2y$10$Z.fcvH4fbZc2z.UdFj6Bbuu2smNO4ou9eT2vBbNmS9yad82MIxZee', '', '2025-12-25 16:31:20'),
(9, 'محمد', 'v@test.com', '$2y$10$kHL1WAvN4sLtt8ZtPyygbepg/MC3xRpnXl9LGPSZGC3k83PwUIxp6', 'patient', '2025-12-26 11:06:25'),
(10, 'محمد', 's@test.com', '$2y$10$u0LyYngMOzdC/T41EGeQF.tmMXhUfmqu2hw9tXwgfeFca8mHhCzru', 'patient', '2025-12-26 11:07:36'),
(11, 'محمد', 'l@test.com', '$2y$10$cmVxopbPt/cxHSWmcNsEmuT1/EAYsCho6cguNTIAaGWvvR2H1lU4.', 'patient', '2025-12-26 11:10:19'),
(12, 'بكري', 'q@m.com', '$2y$10$bLyPzbc13cGd/7TsI2HIheAjibbv2n.pu0IH0IeWtY0CczeAQHcUO', 'patient', '2025-12-26 13:53:15'),
(13, 'محمد', 'm@a.com', '$2y$10$WPokVWMXqYFp2fZ3.xpZg.9WtU6UQvDl2slcW.KG8av.obfx7R.Me', 'patient', '2025-12-26 19:30:33'),
(14, 'بكري', 'm@l.com', '$2y$10$Ec4IhExarx6cfcx2KWA0QOlfC8dElvSGzBtzz1QhZ/IKhDtCkF11i', 'patient', '2025-12-26 20:25:44'),
(15, 'محمد', 'mohamed@example.com', '1234', 'patient', '2025-12-26 21:21:55'),
(16, 'د. أحمد', 'ahmed@example.com', '1234', 'doctor', '2025-12-26 21:21:55'),
(17, 'بكري', 'l@m.com', '$2y$10$aVCutVFnM5vFDRTKkiNaVuLguB4GroDmIRziUsmoMJTnvvXCvJuti', 'doctor', '2025-12-26 21:43:40'),
(18, 'بكري', 'a@q.com', '$2y$10$AU1Aj9/IkZ/6xzKG3JEoduGYK49MZoloS91JrURPNoIH7Qvg3bTcW', 'patient', '2025-12-27 08:59:18'),
(19, 'بكري', 'm@tst.com', '$2y$10$RDFl6MU3S.1G62odDa6CueheU04585Pscso..tSRPrZWZDOH.CPWS', 'doctor', '2025-12-27 10:23:19');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `appointments`
--
ALTER TABLE `appointments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `doctor_id` (`doctor_id`);

--
-- Indexes for table `doctors`
--
ALTER TABLE `doctors`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `labs`
--
ALTER TABLE `labs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pharmacies`
--
ALTER TABLE `pharmacies`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `doctor_id` (`doctor_id`),
  ADD KEY `patient_id` (`patient_id`);

--
-- Indexes for table `queries`
--
ALTER TABLE `queries`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `results`
--
ALTER TABLE `results`
  ADD PRIMARY KEY (`id`),
  ADD KEY `patient_id` (`patient_id`),
  ADD KEY `lab_id` (`lab_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `appointments`
--
ALTER TABLE `appointments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `doctors`
--
ALTER TABLE `doctors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `labs`
--
ALTER TABLE `labs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `pharmacies`
--
ALTER TABLE `pharmacies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `prescriptions`
--
ALTER TABLE `prescriptions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=48;

--
-- AUTO_INCREMENT for table `queries`
--
ALTER TABLE `queries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `results`
--
ALTER TABLE `results`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `appointments`
--
ALTER TABLE `appointments`
  ADD CONSTRAINT `appointments_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `appointments_ibfk_2` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`);

--
-- قيود الجداول `doctors`
--
ALTER TABLE `doctors`
  ADD CONSTRAINT `doctors_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- قيود الجداول `prescriptions`
--
ALTER TABLE `prescriptions`
  ADD CONSTRAINT `prescriptions_ibfk_1` FOREIGN KEY (`doctor_id`) REFERENCES `doctors` (`id`),
  ADD CONSTRAINT `prescriptions_ibfk_2` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`);

--
-- قيود الجداول `queries`
--
ALTER TABLE `queries`
  ADD CONSTRAINT `queries_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- قيود الجداول `results`
--
ALTER TABLE `results`
  ADD CONSTRAINT `results_ibfk_1` FOREIGN KEY (`patient_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `results_ibfk_2` FOREIGN KEY (`lab_id`) REFERENCES `labs` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
