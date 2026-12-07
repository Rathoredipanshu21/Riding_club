-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 07, 2026 at 06:32 AM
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
-- Database: `rider`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `created_at`) VALUES
(1, 'admin', 'admin', '2026-12-05 08:09:18');

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` int(11) NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `contact_no` varchar(25) NOT NULL,
  `email` varchar(150) NOT NULL,
  `subject` varchar(200) NOT NULL,
  `message` text NOT NULL,
  `status` enum('NEW','READ','REPLIED') NOT NULL DEFAULT 'NEW',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_enquiries`
--

INSERT INTO `contact_enquiries` (`id`, `full_name`, `contact_no`, `email`, `subject`, `message`, `status`, `created_at`) VALUES
(1, 'Dipanshu Singh', '97865890', 'rohit.sharma45@gmail.com', 'New Rider Membership', 'test', 'NEW', '2026-12-05 08:33:47');

-- --------------------------------------------------------

--
-- Table structure for table `gallery`
--

CREATE TABLE `gallery` (
  `id` int(11) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `gallery`
--

INSERT INTO `gallery` (`id`, `image_path`, `title`, `created_at`) VALUES
(1, 'uploads/gallery/GAL_1796459211_0_4784.png', 'bg4', '2026-12-05 08:26:51'),
(2, 'uploads/gallery/GAL_1796459221_0_4794.png', 'bg3', '2026-12-05 08:27:01'),
(3, 'uploads/gallery/GAL_1796459221_1_6084.png', 'bg2', '2026-12-05 08:27:01'),
(4, 'uploads/gallery/GAL_1796459221_2_4503.png', 'bg1', '2026-12-05 08:27:01'),
(5, 'uploads/gallery/GAL_1796459221_3_3393.png', 'blanket', '2026-12-05 08:27:01'),
(6, 'uploads/gallery/GAL_1796459221_4_2868.png', 'castrol', '2026-12-05 08:27:01'),
(7, 'uploads/gallery/GAL_1796459221_5_4161.png', 'ChatGPT Image Dec 5, 2026, 01_02_49 PM', '2026-12-05 08:27:01'),
(8, 'uploads/gallery/GAL_1796459221_6_4117.png', 'donation', '2026-12-05 08:27:01'),
(9, 'uploads/gallery/GAL_1796459221_7_8434.png', 'wedding', '2026-12-05 08:27:01'),
(10, 'uploads/gallery/GAL_1796459221_8_3225.png', 'Bengal Riding Club Sunset Lineup', '2026-12-05 08:27:01'),
(11, 'uploads/gallery/GAL_1796459221_9_3690.png', 'Bengal Riding Club_ Roads, Rides and Community', '2026-12-05 08:27:01'),
(12, 'uploads/gallery/GAL_1796459221_10_3043.png', 'hero5', '2026-12-05 08:27:01'),
(13, 'uploads/gallery/GAL_1796459221_11_8763.png', 'hero4', '2026-12-05 08:27:01'),
(14, 'uploads/gallery/GAL_1796459221_12_5339.png', 'Sunset Motorcycle Rally Celebration', '2026-12-05 08:27:01');

-- --------------------------------------------------------

--
-- Table structure for table `meetup_registrations`
--

CREATE TABLE `meetup_registrations` (
  `id` int(11) NOT NULL,
  `booking_no` varchar(50) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` varchar(100) NOT NULL,
  `start_time` varchar(50) NOT NULL,
  `rider_name` varchar(150) NOT NULL,
  `bike_name` varchar(150) DEFAULT NULL,
  `age` int(3) NOT NULL,
  `contact` varchar(25) NOT NULL,
  `email` varchar(150) NOT NULL,
  `address` text NOT NULL,
  `payment_utr` varchar(120) DEFAULT NULL,
  `payment_screenshot` varchar(255) DEFAULT NULL,
  `remarks` text DEFAULT NULL,
  `status` enum('PENDING_PAYMENT','PAYMENT_SUBMITTED','APPROVED','REJECTED') NOT NULL DEFAULT 'PENDING_PAYMENT',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `meetup_registrations`
--

INSERT INTO `meetup_registrations` (`id`, `booking_no`, `event_name`, `event_date`, `start_time`, `rider_name`, `bike_name`, `age`, `contact`, `email`, `address`, `payment_utr`, `payment_screenshot`, `remarks`, `status`, `created_at`, `updated_at`) VALUES
(1, 'MIL-RC-531823', 'BENGAL RIDERS MEETUP 2026 - ARAMBAGH TO BARDHAMAN', '20 Dec 2026', '06:30:00 AM', 'Dipanshu Singh', 'TVS Apache 160 4v', 25, '6201403690', 'rathoredipanshu6@gmail.com', 'India', '09876671238', 'uploads/payments/PAY_1_1796457776.png', '', 'APPROVED', '2026-12-05 08:02:37', '2026-12-05 08:04:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `gallery`
--
ALTER TABLE `gallery`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `meetup_registrations`
--
ALTER TABLE `meetup_registrations`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_no` (`booking_no`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `gallery`
--
ALTER TABLE `gallery`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `meetup_registrations`
--
ALTER TABLE `meetup_registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
