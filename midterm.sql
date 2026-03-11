-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Feb 21, 2026 at 06:35 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `midterm`
--

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `id` int(11) NOT NULL,
  `actor_id` int(11) DEFAULT NULL,
  `action` text NOT NULL,
  `target_type` varchar(20) DEFAULT NULL,
  `target_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `logs`
--

INSERT INTO `logs` (`id`, `actor_id`, `action`, `target_type`, `target_id`, `created_at`) VALUES
(1, 1, 'Logged in', NULL, NULL, '2026-02-21 15:04:49'),
(2, 1, 'Logged in', NULL, NULL, '2026-02-21 15:05:56'),
(3, 1, 'Logged in', NULL, NULL, '2026-02-21 15:08:29'),
(4, 1, 'Created user account: staff1', 'user', 2, '2026-02-21 15:10:44'),
(5, 1, 'Logged out', NULL, NULL, '2026-02-21 15:10:47'),
(6, 2, 'Logged in', NULL, NULL, '2026-02-21 15:10:52'),
(7, 2, 'Logged out', NULL, NULL, '2026-02-21 15:10:59'),
(8, 1, 'Logged in', NULL, NULL, '2026-02-21 15:11:08'),
(9, 1, 'Elevated user to admin: staff1', 'user', 2, '2026-02-21 15:11:12'),
(10, 1, 'Logged out', NULL, NULL, '2026-02-21 15:11:18'),
(11, 2, 'Logged in', NULL, NULL, '2026-02-21 15:11:26'),
(12, 2, 'Logged out', NULL, NULL, '2026-02-21 15:12:58'),
(13, 1, 'Logged in', NULL, NULL, '2026-02-21 15:13:02'),
(14, 1, 'Demoted admin to user: staff1', 'user', 2, '2026-02-21 15:13:07'),
(15, 1, 'Logged out', NULL, NULL, '2026-02-21 15:13:11'),
(16, 2, 'Logged in', NULL, NULL, '2026-02-21 15:13:16'),
(17, 2, 'Logged out', NULL, NULL, '2026-02-21 15:14:07'),
(18, 1, 'Logged in', NULL, NULL, '2026-02-21 15:14:11'),
(19, 1, 'Logged out', NULL, NULL, '2026-02-21 15:20:36'),
(20, 2, 'Logged in', NULL, NULL, '2026-02-21 15:20:40'),
(21, 2, 'Added item type: 12 oz selvedge denim (indigo) (Fabric) qty=30 yards', 'item', 1, '2026-02-21 15:21:15'),
(22, 2, 'Added item type: 2 prong donut buttons (Silver) (Hardware) qty=150 pcs', 'item', 2, '2026-02-21 15:21:35'),
(23, 2, 'Added item type: tkt 50 gold thread (Thread) qty=6 spools', 'item', 3, '2026-02-21 15:21:53'),
(24, 2, 'Updated stock: 2 prong donut buttons (Silver) changed by -10 pcs (New: 140 pcs)', 'item', 2, '2026-02-21 15:25:29'),
(25, 2, 'Changed password', NULL, NULL, '2026-02-21 15:27:53'),
(26, 2, 'Logged out', NULL, NULL, '2026-02-21 15:27:54'),
(27, 2, 'Logged in', NULL, NULL, '2026-02-21 15:28:00'),
(28, 2, 'Logged out', NULL, NULL, '2026-02-21 15:28:02'),
(29, 1, 'Logged in', NULL, NULL, '2026-02-21 15:28:07'),
(30, 1, 'Logged out', NULL, NULL, '2026-02-21 15:28:32'),
(31, 1, 'Logged in', NULL, NULL, '2026-02-21 15:30:50'),
(32, 1, 'Logged out', NULL, NULL, '2026-02-21 15:34:32'),
(33, 2, 'Logged in', NULL, NULL, '2026-02-21 15:34:43'),
(34, 2, 'Logged out', NULL, NULL, '2026-02-21 15:45:27'),
(35, 1, 'Logged in', NULL, NULL, '2026-02-21 15:45:32'),
(36, 1, 'Logged out', NULL, NULL, '2026-02-21 15:48:35'),
(37, 2, 'Logged in', NULL, NULL, '2026-02-21 15:48:56'),
(38, 2, 'Logged out', NULL, NULL, '2026-02-21 15:56:28'),
(39, 1, 'Logged in', NULL, NULL, '2026-02-21 15:56:32'),
(40, 1, 'Logged out', NULL, NULL, '2026-02-21 16:22:48'),
(41, 2, 'Logged in', NULL, NULL, '2026-02-21 16:24:20'),
(42, 2, 'Logged out', NULL, NULL, '2026-02-21 16:24:22'),
(43, 1, 'Logged in', NULL, NULL, '2026-02-21 16:31:19'),
(44, 1, 'Logged out', NULL, NULL, '2026-02-21 16:31:24'),
(45, 1, 'Logged in', NULL, NULL, '2026-02-21 16:31:43'),
(46, 1, 'Logged out', NULL, NULL, '2026-02-21 16:31:57'),
(47, 1, 'Logged in', NULL, NULL, '2026-02-21 16:32:02'),
(48, 1, 'Logged out', NULL, NULL, '2026-02-21 16:32:07'),
(49, 2, 'Logged in', NULL, NULL, '2026-02-21 16:32:17'),
(50, 2, 'Logged out', NULL, NULL, '2026-02-21 16:43:04'),
(51, 1, 'Logged in', NULL, NULL, '2026-02-21 16:44:04'),
(52, 1, 'Created user account: trini_staff', 'user', 3, '2026-02-21 16:44:20'),
(53, 1, 'Logged out', NULL, NULL, '2026-02-21 16:44:32'),
(54, 3, 'Logged in', NULL, NULL, '2026-02-21 16:44:51'),
(55, 3, 'Added item type: 15 oz slub selvedge denim (indigo) (Fabric) qty=50 yards', 'item', 4, '2026-02-21 16:45:15'),
(56, 3, 'Added item type: 2 prong donut buttons (Gold) (Hardware) qty=200 pcs', 'item', 5, '2026-02-21 16:45:29'),
(57, 3, 'Added item type: tkt 50 black thread (Thread) qty=10 spools', 'item', 6, '2026-02-21 16:45:42'),
(58, 3, 'Updated stock: 2 prong donut buttons (Gold) changed by -20 pcs (New: 180 pcs)', 'item', 5, '2026-02-21 16:46:04'),
(59, 3, 'Changed password', NULL, NULL, '2026-02-21 16:46:30'),
(60, 3, 'Logged out', NULL, NULL, '2026-02-21 16:46:32'),
(61, 3, 'Logged in', NULL, NULL, '2026-02-21 16:46:44'),
(62, 3, 'Logged out', NULL, NULL, '2026-02-21 16:46:47'),
(63, 1, 'Logged in', NULL, NULL, '2026-02-21 16:46:51'),
(64, 1, 'Elevated user to admin: trini_staff', 'user', 3, '2026-02-21 16:47:04'),
(65, 1, 'Logged out', NULL, NULL, '2026-02-21 16:47:08'),
(66, 3, 'Logged in', NULL, NULL, '2026-02-21 16:47:14'),
(67, 3, 'Logged out', NULL, NULL, '2026-02-21 16:47:34'),
(68, 1, 'Logged in', NULL, NULL, '2026-02-21 16:47:38'),
(69, 1, 'Demoted admin to user: trini_staff', 'user', 3, '2026-02-21 16:47:40'),
(70, 1, 'Logged out', NULL, NULL, '2026-02-21 16:47:42'),
(71, 3, 'Logged in', NULL, NULL, '2026-02-21 16:47:46'),
(72, 3, 'Logged out', NULL, NULL, '2026-02-21 16:47:50'),
(73, 1, 'Logged in', NULL, NULL, '2026-02-21 16:49:52'),
(74, 1, 'Logged out', NULL, NULL, '2026-02-21 16:49:54'),
(75, 1, 'Logged in', NULL, NULL, '2026-02-21 16:51:30'),
(76, 1, 'Logged out', NULL, NULL, '2026-02-21 17:19:15'),
(77, 3, 'Logged in', NULL, NULL, '2026-02-21 17:19:23'),
(78, 3, 'Updated stock: 12 oz selvedge denim (indigo) changed by -30 yards (New: 0 yards)', 'item', 1, '2026-02-21 17:19:41'),
(79, 3, 'Stock reached 0 — item removed: tkt 50 gold thread (changed by -6 spools)', 'item', 3, '2026-02-21 17:32:57'),
(80, 3, 'Added item type: 12 oz selvedge denim (indigo) (Fabric) qty=150 yards', 'item', 7, '2026-02-21 17:33:36'),
(81, 3, 'Stock reached 0 — item removed: 12 oz selvedge denim (indigo) (changed by -150 yards)', 'item', 7, '2026-02-21 17:33:50'),
(82, 3, 'Logged out', NULL, NULL, '2026-02-21 17:34:32'),
(83, 3, 'Logged in', NULL, NULL, '2026-02-21 17:34:51'),
(84, 3, 'Logged out', NULL, NULL, '2026-02-21 17:34:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `actor_id` (`actor_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `logs`
--
ALTER TABLE `logs`
  ADD CONSTRAINT `logs_ibfk_1` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
