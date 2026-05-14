-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Mar 02, 2026 at 05:52 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `smart_events`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(50) DEFAULT 'admin',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Table structure for table `events`
--

CREATE TABLE `events` (
  `id` int NOT NULL,
  `event_name` varchar(100) DEFAULT NULL,
  `description` text NOT NULL,
  `event_date` date DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `status` varchar(20) DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `events`
--

INSERT INTO `events` (`id`, `event_name`, `description`, `event_date`, `location`, `status`) VALUES
(1, 'birhtday', 'precious', '2026-09-04', 'meru', 'approved'),
(4, 'anniversary', 'eloquent', '2026-07-09', 'kiambu', 'pending'),
(5, 'youth event', 'activities', '2028-05-07', 'mombasa', 'pending'),
(8, 'meeting', 'camp', '2026-08-21', 's.t ann', 'approved'),
(9, 'conference', 'official', '2026-02-27', 'hollywood arts', 'pending'),
(13, 'conference', 'formal', '2027-07-07', 'los angelas', 'declined');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','organizer','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `password`, `role`, `created_at`) VALUES
(6, 'mercy muthoni', 'mercymuthoni3@gmail.com', '$2y$10$x4kyDASCGEZwgweZT2iCPeR2B4GFSinXjs4Cn8gNVVZM1OXvJ8fjC', 'user', '2026-02-19 07:42:23'),
(8, 'rehema kawira', 'admin@gmail.com', '$2y$10$z7ICmpahUaXwzc/dAuSSwumGUNl1WrBSomsy4eATwVjA8hQPlxrru', 'admin', '2026-02-19 07:50:59'),
(11, 'precious gatwiri', 'preshi74@gmail.com', '$2y$10$5Lbhr01m93RIh4smQ7FA.uZ5oC4D1HlTW3bRkxYI0l70ysxbcD.0a', 'user', '2026-02-19 10:53:41'),
(12, 'blessing nkatha', 'blessie77@gmail.com', '$2y$10$L18Pp8EeZjQkuul2A2DrXOneQtNRjtimZx1m6XuQwTd/2uErJioj6', 'user', '2026-02-19 10:58:07'),
(13, 'mwendwa faith', 'mwendwafaith3@gmail.com', '$2y$10$H1heX3hoKiL1LndVVAZ5TOBjfTXV..iKYhXIgSpwQcY6CAYW9HVJ2', 'user', '2026-02-19 11:04:06'),
(15, 'frank kiogora', 'franko@gmail.com', '$2y$10$ZRepBNgA357onEbHS86QJuM1VEYMEAAdEy0x2Uchw88o0VKusOO4q', 'user', '2026-02-20 02:35:54'),
(18, 'patrick jane', 'jane@gmail.com', '$2y$10$jQr2WmmBR.MWo/iui./nyeia1pTALWV1muwpZopmdneCAfAa2snCC', 'user', '2026-02-20 08:15:28'),
(19, 'doris k mwenda', 'dkamba@gmail.com', '$2y$10$OVfx9Ib21BIGZJApbCxPuOM4eqAHAtqol3K6QgqoUTqsqHkEO.3AC', 'user', '2026-02-26 18:20:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `events`
--
ALTER TABLE `events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `events`
--
ALTER TABLE `events`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
