-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 19, 2025 at 09:17 AM
-- Server version: 10.11.10-MariaDB
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u656083409_pass`
--

-- --------------------------------------------------------

--
-- Table structure for table `records`
--

CREATE TABLE `records` (
  `record_id` varchar(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `company_id` varchar(50) NOT NULL,
  `company_name` varchar(100) DEFAULT NULL,
  `phone_number` varchar(15) DEFAULT NULL,
  `vehicle_number` varchar(20) NOT NULL,
  `vehicle_type` varchar(30) DEFAULT NULL,
  `goods_type` varchar(50) NOT NULL,
  `goods_quantity` varchar(15) DEFAULT NULL,
  `goods_desc` varchar(255) DEFAULT NULL,
  `status` enum('No-Check-in','Checked-in','Checked-out') NOT NULL DEFAULT 'No-Check-in',
  `auth_code` varchar(100) NOT NULL,
  `check_in_date` varchar(10) DEFAULT NULL,
  `check_out_date` varchar(10) DEFAULT NULL,
  `check_in_time` time DEFAULT NULL,
  `check_out_time` time DEFAULT NULL,
  `driver_name` varchar(100) NOT NULL,
  `driver_phone_number` varchar(15) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `records`
--

INSERT INTO `records` (`record_id`, `name`, `company_id`, `company_name`, `phone_number`, `vehicle_number`, `vehicle_type`, `goods_type`, `goods_quantity`, `goods_desc`, `status`, `auth_code`, `check_in_date`, `check_out_date`, `check_in_time`, `check_out_time`, `driver_name`, `driver_phone_number`, `created_at`) VALUES
('20250119142309MAmu', 'hari', '1234', 'mabif', '123456789', '', '', 'milk', '1null', NULL, 'No-Check-in', '38907774a9b982627146acdf86af4ca5', '', NULL, NULL, NULL, '', '', '2025-01-19 08:53:09');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `username`, `password`) VALUES
(32, 'admin', '$2y$10$7wUu.8mdjWC0CdDGABccwOa/LvSIxElyrMkOBlm.xrr5HJO0bbdve');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `records`
--
ALTER TABLE `records`
  ADD PRIMARY KEY (`record_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=74;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
