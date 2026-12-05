-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 05, 2026 at 02:12 PM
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
-- Database: `tiketin`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `activity` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) UNSIGNED NOT NULL,
  `booking_code` varchar(30) NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `event_id` int(11) UNSIGNED NOT NULL,
  `buyer_name` varchar(100) NOT NULL,
  `buyer_email` varchar(150) NOT NULL,
  `subtotal` decimal(12,0) NOT NULL DEFAULT 0,
  `admin_fee` decimal(12,0) NOT NULL DEFAULT 0,
  `discount` decimal(12,0) NOT NULL DEFAULT 0,
  `total_amount` decimal(12,0) NOT NULL DEFAULT 0,
  `status` enum('pending','paid','expired','cancelled','refunded') NOT NULL DEFAULT 'pending',
  `expired_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `booking_code`, `user_id`, `event_id`, `buyer_name`, `buyer_email`, `subtotal`, `admin_fee`, `discount`, `total_amount`, `status`, `expired_at`, `created_at`, `updated_at`) VALUES
(1, 'TKT-261205-96282C', 4, 2, 'Customer Demo', 'customer@tiketin.test', 100000, 5000, 0, 105000, 'paid', '2026-12-05 20:06:00', '2026-12-05 19:51:00', '2026-12-05 19:51:38');

-- --------------------------------------------------------

--
-- Table structure for table `booking_items`
--

CREATE TABLE `booking_items` (
  `id` int(11) UNSIGNED NOT NULL,
  `booking_id` int(11) UNSIGNED NOT NULL,
  `ticket_category_id` int(11) UNSIGNED NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `unit_price` decimal(12,0) NOT NULL DEFAULT 0,
  `subtotal` decimal(12,0) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `booking_items`
--

INSERT INTO `booking_items` (`id`, `booking_id`, `ticket_category_id`, `quantity`, `unit_price`, `subtotal`) VALUES
(1, 1, 7, 2, 50000, 100000);

-- --------------------------------------------------------

--
-- Table structure for table `check_ins`
--

CREATE TABLE `check_ins` (
  `id` int(11) UNSIGNED NOT NULL,
  `e_ticket_id` int(11) UNSIGNED NOT NULL,
  `officer_id` int(11) UNSIGNED NOT NULL,
  `checkin_time` datetime DEFAULT NULL,
  `status` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `check_ins`
--

INSERT INTO `check_ins` (`id`, `e_ticket_id`, `officer_id`, `checkin_time`, `status`) VALUES
(1, 2, 3, '2026-12-05 19:56:59', 'success');

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int(11) UNSIGNED NOT NULL,
  `organizer_id` int(11) UNSIGNED NOT NULL,
  `category_id` int(11) UNSIGNED NOT NULL,
  `event_name` varchar(200) NOT NULL,
  `slug` varchar(220) NOT NULL,
  `description` text DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL,
  `event_date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `venue` varchar(200) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `status` enum('draft','published','archived') NOT NULL DEFAULT 'draft',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `organizer_id`, `category_id`, `event_name`, `slug`, `description`, `poster`, `event_date`, `start_time`, `end_time`, `venue`, `address`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 'Workshop CodeIgniter 4 Dasar', 'workshop-codeigniter-4-dasar', 'Belajar membuat aplikasi web dengan CodeIgniter 4 dari nol sampai deploy.', 'uploads/posters/1796472637_7559c6186ca68e315d6a.jpg', '2027-01-04', '09:00:00', '15:00:00', 'Gedung Serbaguna Surabaya', 'Jl. Contoh No. 1, Surabaya', 'draft', '2026-12-05 17:46:46', '2026-12-05 19:22:29'),
(2, 1, 1, 'TechConnect: AI & Future Technology', 'techconnect-ai-future-technology', 'TechConnect: AI & Future Technology merupakan seminar dan workshop yang membahas perkembangan Artificial Intelligence (AI), software development, serta inovasi teknologi masa depan. Acara ini menghadirkan sesi pemaparan materi, diskusi interaktif, dan workshop untuk meningkatkan wawasan serta keterampilan peserta di bidang teknologi.', 'uploads/posters/1796472580_18384e108a3985e1b5ee.jpg', '2027-02-20', '09:00:00', '15:00:00', 'Auditorium ITS', 'Kampus Institut Teknologi Sepuluh Nopember, Sukolilo, Surabaya, Jawa Timur', 'published', '2026-12-05 19:09:40', '2026-12-05 19:09:40'),
(3, 1, 2, 'Soundwave: A Night to Remember', 'soundwave-a-night-to-remember', 'Pertunjukan musik yang menghadirkan berbagai musisi indie dengan beragam genre musik. Nikmati pengalaman konser yang seru bersama teman dan komunitas dalam suasana penuh hiburan.', 'uploads/posters/1796472903_af7ca722ccbe3e5447e0.jpg', '2027-02-28', '18:00:00', '22:00:00', 'Grand City Convention Hall', 'Grand City Convention Hall', 'published', '2026-12-05 19:15:03', '2026-12-05 19:15:03'),
(4, 1, 3, 'Future Scholars: Career Preparation', 'future-scholars-career-preparation', 'Seminar edukasi yang membahas persiapan karier, pengembangan keterampilan, pembuatan CV, serta strategi menghadapi dunia kerja. Acara ini ditujukan bagi mahasiswa dan pelajar yang ingin mempersiapkan masa depan profesional.', 'uploads/posters/1796473193_be1a45221ab09429fd69.jpg', '2026-12-31', '09:00:00', '12:00:00', 'Gedung Robotika ITS', 'Kampus ITS, Sukolilo, Surabaya, Jawa Timur', 'published', '2026-12-05 19:19:53', '2026-12-05 19:19:53'),
(5, 1, 3, 'Future Scholars: Career Preparation', 'future-scholars-career-preparation-112e4', 'Seminar edukasi yang membahas persiapan karier, pengembangan keterampilan, pembuatan CV, serta strategi menghadapi dunia kerja. Acara ini ditujukan bagi mahasiswa dan pelajar yang ingin mempersiapkan masa depan profesional.', 'uploads/posters/1796473193_5948ee31f3010cca0091.jpg', '2026-12-31', '09:00:00', '12:00:00', 'Gedung Robotika ITS', 'Kampus ITS, Sukolilo, Surabaya, Jawa Timur', 'published', '2026-12-05 19:19:53', '2026-12-05 19:19:53'),
(6, 1, 4, 'Artspace: Creative Exhibition 2027', 'artspace-creative-exhibition-2027', 'Pameran karya seni, fotografi, dan desain kreatif yang menampilkan hasil karya seniman serta mahasiswa. Pengunjung dapat menikmati berbagai instalasi seni dan mengeksplorasi kreativitas dari berbagai perspektif.', 'uploads/posters/1796473263_d0c4e3b872f9afb254a7.jpg', '2026-12-22', '10:00:00', '17:00:00', 'Balai Pemuda', 'Jl. Gubernur Suryo No. 15, Surabaya, Jawa Timur', 'published', '2026-12-05 19:21:03', '2026-12-05 19:21:03'),
(7, 1, 5, 'ConnectUp: Youth Community Gathering', 'connectup-youth-community-gathering', 'Acara pertemuan komunitas anak muda untuk berbagi pengalaman, memperluas relasi, dan membangun kolaborasi. Kegiatan mencakup sesi diskusi, networking, serta aktivitas interaktif antarpeserta.', 'uploads/posters/1796473340_e000569327b939858ecd.jpg', '2026-12-15', '13:00:00', '17:00:00', 'Surabaya Town Square', 'Jl. Hayam Wuruk No. 6, Surabaya, Jawa Timur', 'published', '2026-12-05 19:22:20', '2026-12-05 19:22:20');

-- --------------------------------------------------------

--
-- Table structure for table `event_categories`
--

CREATE TABLE `event_categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_categories`
--

INSERT INTO `event_categories` (`id`, `category_name`, `description`) VALUES
(1, 'Seminar & Workshop', NULL),
(2, 'Konser & Pertunjukan', NULL),
(3, 'Pendidikan', NULL),
(4, 'Festival & Pameran', NULL),
(5, 'Komunitas', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `event_officers`
--

CREATE TABLE `event_officers` (
  `id` int(11) UNSIGNED NOT NULL,
  `event_id` int(11) UNSIGNED NOT NULL,
  `officer_id` int(11) UNSIGNED NOT NULL,
  `assigned_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_officers`
--

INSERT INTO `event_officers` (`id`, `event_id`, `officer_id`, `assigned_at`) VALUES
(1, 1, 3, '2026-12-05 17:46:46'),
(2, 2, 3, '2026-12-05 19:28:10');

-- --------------------------------------------------------

--
-- Table structure for table `e_tickets`
--

CREATE TABLE `e_tickets` (
  `id` int(11) UNSIGNED NOT NULL,
  `booking_item_id` int(11) UNSIGNED NOT NULL,
  `ticket_code` varchar(30) NOT NULL,
  `attendee_name` varchar(100) NOT NULL,
  `attendee_email` varchar(150) NOT NULL,
  `qr_token` varchar(64) NOT NULL,
  `status` enum('valid','used','cancelled') NOT NULL DEFAULT 'valid',
  `issued_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `e_tickets`
--

INSERT INTO `e_tickets` (`id`, `booking_item_id`, `ticket_code`, `attendee_name`, `attendee_email`, `qr_token`, `status`, `issued_at`) VALUES
(1, 1, 'ETK-E6CF8E4E', 'Customer Demo', 'customer@tiketin.test', '59ba911909a337bc484f62b56d68091d', 'valid', '2026-12-05 19:51:38'),
(2, 1, 'ETK-544934A0', 'Customer Demo', 'customer@tiketin.test', 'f209672fa7b86ceb8c3145347bbd9632', 'used', '2026-12-05 19:51:38');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `version` varchar(255) NOT NULL,
  `class` varchar(255) NOT NULL,
  `group` varchar(255) NOT NULL,
  `namespace` varchar(255) NOT NULL,
  `time` int(11) NOT NULL,
  `batch` int(11) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `version`, `class`, `group`, `namespace`, `time`, `batch`) VALUES
(1, '2026-12-05-000001', 'App\\Database\\Migrations\\CreateTiketinTables', 'default', 'App', 1796467530, 1);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) UNSIGNED NOT NULL,
  `booking_id` int(11) UNSIGNED NOT NULL,
  `payment_reference` varchar(60) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `amount` decimal(12,0) NOT NULL DEFAULT 0,
  `payment_status` enum('pending','paid','failed','expired','refunded') NOT NULL DEFAULT 'pending',
  `paid_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `booking_id`, `payment_reference`, `payment_method`, `amount`, `payment_status`, `paid_at`, `created_at`) VALUES
(1, 1, 'PAY-C91F299E23', 'QRIS', 105000, 'paid', '2026-12-05 19:51:38', '2026-12-05 19:51:38');

-- --------------------------------------------------------

--
-- Table structure for table `payment_logs`
--

CREATE TABLE `payment_logs` (
  `id` int(11) UNSIGNED NOT NULL,
  `payment_id` int(11) UNSIGNED DEFAULT NULL,
  `gateway_event_id` varchar(100) DEFAULT NULL,
  `payload` text DEFAULT NULL,
  `signature_valid` tinyint(1) NOT NULL DEFAULT 0,
  `processed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) UNSIGNED NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'admin', 'Super Admin'),
(2, 'organizer', 'Event Organizer'),
(3, 'officer', 'Ticket Officer'),
(4, 'customer', 'Customer');

-- --------------------------------------------------------

--
-- Table structure for table `ticket_categories`
--

CREATE TABLE `ticket_categories` (
  `id` int(11) UNSIGNED NOT NULL,
  `event_id` int(11) UNSIGNED NOT NULL,
  `ticket_name` varchar(100) NOT NULL,
  `price` decimal(12,0) NOT NULL DEFAULT 0,
  `quota` int(11) NOT NULL DEFAULT 0,
  `reserved_qty` int(11) NOT NULL DEFAULT 0,
  `sold_qty` int(11) NOT NULL DEFAULT 0,
  `max_per_order` int(11) NOT NULL DEFAULT 5,
  `sale_start` datetime DEFAULT NULL,
  `sale_end` datetime DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ticket_categories`
--

INSERT INTO `ticket_categories` (`id`, `event_id`, `ticket_name`, `price`, `quota`, `reserved_qty`, `sold_qty`, `max_per_order`, `sale_start`, `sale_end`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Early Bird', 50000, 20, 0, 0, 5, NULL, NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46'),
(2, 1, 'Regular', 100000, 100, 0, 0, 5, NULL, NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46'),
(3, 1, 'VIP', 250000, 10, 0, 0, 4, NULL, NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46'),
(4, 2, 'Early Bird', 50000, 20, 0, 0, 5, '2027-01-01 00:00:00', '2026-12-05 23:24:00', 'inactive', '2026-12-05 19:24:43', '2026-12-05 19:45:15'),
(5, 2, 'Regular', 75000, 50, 0, 0, 5, '2027-11-02 00:00:00', '2027-12-02 23:59:00', 'active', '2026-12-05 19:26:08', '2026-12-05 19:26:08'),
(6, 2, 'VIP', 120000, 15, 0, 0, 5, '2027-01-01 00:00:00', '2027-02-20 09:00:00', 'active', '2026-12-05 19:27:34', '2026-12-05 19:27:34'),
(7, 2, 'Early Bird', 50000, 20, 0, 2, 5, '2026-11-12 00:00:00', '2027-02-01 00:00:00', 'active', '2026-12-05 19:46:00', '2026-12-05 19:46:00');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) UNSIGNED NOT NULL,
  `role_id` int(11) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(30) DEFAULT NULL,
  `status` enum('active','inactive') NOT NULL DEFAULT 'active',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `name`, `email`, `password`, `phone`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Admin Tiketin', 'admin@tiketin.test', '$2y$10$r16.wz1UcimNMPjylYG6..a4UZop063BR41wLx5MMCvq72F4FYNhu', NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46'),
(2, 2, 'Organizer Demo', 'organizer@tiketin.test', '$2y$10$iNghac7SgKpoEWHBIdwVSO1OQBnlzSKSjD6REdPXKQZv.lGOHLcdW', NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46'),
(3, 3, 'Petugas Demo', 'officer@tiketin.test', '$2y$10$4JUkLVblI4kcNzjupnGRMur1JgtusSP2NPkZNRRnbz3K7dm3cSs1S', NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46'),
(4, 4, 'Customer Demo', 'customer@tiketin.test', '$2y$10$XtWYtEdjp4vgz6LcI5u7eOcAtZhDdAxitr.4ivPKMFi8T0PDeDaxK', NULL, 'active', '2026-12-05 17:46:46', '2026-12-05 17:46:46');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_code` (`booking_code`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `booking_items`
--
ALTER TABLE `booking_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `booking_items_booking_id_foreign` (`booking_id`),
  ADD KEY `booking_items_ticket_category_id_foreign` (`ticket_category_id`);

--
-- Indexes for table `check_ins`
--
ALTER TABLE `check_ins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `check_ins_e_ticket_id_foreign` (`e_ticket_id`),
  ADD KEY `check_ins_officer_id_foreign` (`officer_id`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`),
  ADD KEY `events_organizer_id_foreign` (`organizer_id`),
  ADD KEY `events_category_id_foreign` (`category_id`),
  ADD KEY `status` (`status`);

--
-- Indexes for table `event_categories`
--
ALTER TABLE `event_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `event_officers`
--
ALTER TABLE `event_officers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `event_id_officer_id` (`event_id`,`officer_id`),
  ADD KEY `event_officers_officer_id_foreign` (`officer_id`);

--
-- Indexes for table `e_tickets`
--
ALTER TABLE `e_tickets`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ticket_code` (`ticket_code`),
  ADD UNIQUE KEY `qr_token` (`qr_token`),
  ADD KEY `e_tickets_booking_item_id_foreign` (`booking_item_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `payment_reference` (`payment_reference`),
  ADD KEY `payments_booking_id_foreign` (`booking_id`);

--
-- Indexes for table `payment_logs`
--
ALTER TABLE `payment_logs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `gateway_event_id` (`gateway_event_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `role_name` (`role_name`);

--
-- Indexes for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `users_role_id_foreign` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `booking_items`
--
ALTER TABLE `booking_items`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `check_ins`
--
ALTER TABLE `check_ins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `event_categories`
--
ALTER TABLE `event_categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `event_officers`
--
ALTER TABLE `event_officers`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `e_tickets`
--
ALTER TABLE `e_tickets`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `payment_logs`
--
ALTER TABLE `payment_logs`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `booking_items`
--
ALTER TABLE `booking_items`
  ADD CONSTRAINT `booking_items_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `booking_items_ticket_category_id_foreign` FOREIGN KEY (`ticket_category_id`) REFERENCES `ticket_categories` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `check_ins`
--
ALTER TABLE `check_ins`
  ADD CONSTRAINT `check_ins_e_ticket_id_foreign` FOREIGN KEY (`e_ticket_id`) REFERENCES `e_tickets` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `check_ins_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `events`
--
ALTER TABLE `events`
  ADD CONSTRAINT `events_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `event_categories` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `events_organizer_id_foreign` FOREIGN KEY (`organizer_id`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `event_officers`
--
ALTER TABLE `event_officers`
  ADD CONSTRAINT `event_officers_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `event_officers_officer_id_foreign` FOREIGN KEY (`officer_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `e_tickets`
--
ALTER TABLE `e_tickets`
  ADD CONSTRAINT `e_tickets_booking_item_id_foreign` FOREIGN KEY (`booking_item_id`) REFERENCES `booking_items` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `ticket_categories`
--
ALTER TABLE `ticket_categories`
  ADD CONSTRAINT `ticket_categories_event_id_foreign` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
