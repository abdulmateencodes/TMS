-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 29, 2025 at 11:31 AM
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
-- Database: `etms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance_info`
--

CREATE TABLE `attendance_info` (
  `aten_id` int(20) NOT NULL,
  `atn_user_id` int(20) NOT NULL,
  `in_time` datetime DEFAULT NULL,
  `out_time` datetime DEFAULT NULL,
  `total_duration` varchar(100) DEFAULT NULL,
  `attendance_date` date NOT NULL DEFAULT curdate(),
  `status` enum('Present','Absent','Leave') NOT NULL DEFAULT 'Present'
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `attendance_info`
--

INSERT INTO `attendance_info` (`aten_id`, `atn_user_id`, `in_time`, `out_time`, `total_duration`, `attendance_date`, `status`) VALUES
(10, 38, '2025-09-28 05:09:55', '2025-09-28 05:23:17', '00:13:22', '2025-09-27', 'Present'),
(9, 36, '2025-09-28 05:09:28', NULL, NULL, '2025-09-27', 'Present'),
(11, 37, '2025-09-28 05:11:13', '2025-09-28 11:37:15', '06:26:02', '2025-09-27', 'Present'),
(12, 38, '2025-09-28 05:23:19', '2025-09-28 09:27:24', '04:04:05', '2025-09-27', 'Present'),
(17, 39, '2025-09-28 11:14:34', '2025-09-29 16:16:31', '05:01:57', '2025-09-27', 'Present'),
(15, 36, NULL, NULL, NULL, '2025-09-28', 'Leave'),
(18, 39, '2025-09-27 20:37:28', '2025-09-29 16:16:33', '19:39:05', '2025-09-27', 'Present'),
(19, 39, NULL, '2025-09-29 16:16:34', '05:59:59', '2025-09-28', 'Absent'),
(20, 39, NULL, '2025-09-29 16:16:36', '05:59:59', '2025-09-29', 'Absent'),
(21, 36, NULL, NULL, NULL, '2025-09-29', 'Absent'),
(22, 39, '2025-09-29 16:16:40', '2025-09-29 16:33:53', '00:17:13', '2025-09-29', 'Present');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` varchar(255) NOT NULL,
  `is_read` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `user_id`, `message`, `is_read`, `created_at`) VALUES
(1, 27, 'You have been promoted to Manager by Admin', 0, '2025-09-24 03:03:51'),
(2, 27, 'You have been assigned a new task: game', 0, '2025-09-24 03:30:46'),
(3, 27, 'You have been assigned a new task: game', 0, '2025-09-24 03:35:49'),
(4, 28, 'You have been assigned a new task: game', 0, '2025-09-24 15:14:44'),
(5, 27, 'You have been assigned a new task: Gta', 0, '2025-09-24 15:20:14'),
(6, 32, 'You have been assigned a new task: Website', 0, '2025-09-24 17:41:42'),
(7, 27, 'You have been assigned a new task: website', 0, '2025-09-24 17:54:13'),
(8, 27, 'You have been promoted to Manager by Admin', 0, '2025-09-24 18:36:29');

-- --------------------------------------------------------

--
-- Table structure for table `task_info`
--

CREATE TABLE `task_info` (
  `task_id` int(50) NOT NULL,
  `t_title` varchar(120) NOT NULL,
  `t_description` text DEFAULT NULL,
  `t_start_time` datetime DEFAULT NULL,
  `t_end_time` datetime DEFAULT NULL,
  `t_user_id` int(20) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0 COMMENT '0 = incomplete, 1 = In progress, 2 = complete',
  `assigned_by_role` int(11) DEFAULT NULL,
  `assigned_by_user` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `task_info`
--

INSERT INTO `task_info` (`task_id`, `t_title`, `t_description`, `t_start_time`, `t_end_time`, `t_user_id`, `status`, `assigned_by_role`, `assigned_by_user`) VALUES
(1, 'Game', 'game', '2025-09-24 12:00:00', '2025-09-30 12:00:00', 0, 2, NULL, NULL),
(2, 'dasd', 'dada', '2025-09-24 12:00:00', '2025-09-25 12:00:00', 0, 2, NULL, NULL),
(3, 'game', 'game', '2025-09-24 12:00:00', '2025-09-25 12:00:00', 0, 1, NULL, NULL),
(4, 'game', 'game', '2025-09-25 12:00:00', '2025-09-30 12:00:00', 0, 0, NULL, NULL),
(6, 'Gta', 'Gta 7', '2025-09-25 12:00:00', '2025-09-30 12:00:00', 0, 2, NULL, NULL),
(8, 'website', 'Gameeee', '2025-09-25 12:00:00', '2025-09-26 12:00:00', 0, 0, NULL, NULL),
(11, 'game', 'game', '2025-09-28 12:00:00', '2025-09-30 12:00:00', 0, 1, 1, 1),
(10, 'ff', 'ff', '2025-09-28 12:00:00', '2025-09-30 12:00:00', 0, 1, 3, 38),
(12, 'Website', 'Full Stack-website', '2025-09-28 12:00:00', '2025-09-30 12:00:00', 0, 1, 1, 1),
(13, 'website', 'website', '2025-09-27 12:00:00', '2025-09-30 12:00:00', 0, 1, 1, 1),
(14, 'website', 'website', '2025-09-27 12:00:00', '2025-09-30 12:00:00', 0, 1, 1, 1),
(15, 'Website', 'website', '2025-09-30 12:00:00', '2025-10-05 12:00:00', 0, 2, 3, 38),
(16, 'website', 'website', '2025-09-29 02:00:00', '2025-09-30 12:00:00', 39, 2, 1, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_admin`
--

CREATE TABLE `tbl_admin` (
  `user_id` int(20) NOT NULL,
  `fullname` varchar(120) NOT NULL,
  `department` enum('Junior Developer','Mid Level Developer','Senior Developer','Project Manager') DEFAULT NULL,
  `username` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `temp_password` varchar(100) DEFAULT NULL,
  `user_role` int(10) NOT NULL,
  `manager_id` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci COMMENT='2';

--
-- Dumping data for table `tbl_admin`
--

INSERT INTO `tbl_admin` (`user_id`, `fullname`, `department`, `username`, `email`, `password`, `temp_password`, `user_role`, `manager_id`) VALUES
(1, 'Admin', NULL, 'admin', 'admin@gmail.com', '0192023a7bbd73250516f069df18b500', NULL, 1, NULL),
(39, 'mateen', 'Junior Developer', 'mateen', 'mateeen@gmail.com', '202cb962ac59075b964b07152d234b70', '', 2, 37),
(43, 'ali', 'Senior Developer', 'ali', 'ali@gmail.co', '5014ca041b50c4bc597ca177765b9a8a', '8908954', 2, 44),
(36, 'employe', 'Junior Developer', 'emp', 'employe@gmail.com', '202cb962ac59075b964b07152d234b70', '', 2, 37),
(37, 'teamleader', 'Senior Developer', 'team', 'teamleader@gmail.com', '202cb962ac59075b964b07152d234b70', '', 4, 38),
(38, 'Manager', 'Project Manager', 'manager', 'manager@gmail.com', '202cb962ac59075b964b07152d234b70', '', 3, NULL),
(44, 'bro', 'Mid Level Developer', 'bro', 'bro@gmail.com', 'f821a3f40b587b2e973d01cf31394f15', '970350', 4, 38),
(45, 'Haniya', 'Mid Level Developer', 'hani', 'hani@gmail.com', 'af2ddf88cd3f6e3ff37038cacb979a55', '2114902', 4, 1),
(46, 'Raniya', 'Junior Developer', 'rani', 'rani@gmail.com', 'e01cbd4ef5beb7e3f23f160dc1609ffc', '8181081', 2, 45);

-- --------------------------------------------------------

--
-- Table structure for table `teams`
--

CREATE TABLE `teams` (
  `team_id` int(11) NOT NULL,
  `team_name` varchar(255) NOT NULL,
  `manager_id` int(11) NOT NULL,
  `leader_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `teams`
--

INSERT INTO `teams` (`team_id`, `team_name`, `manager_id`, `leader_id`) VALUES
(1, 'Team Avengers', 38, 37),
(2, 'Team Brother', 38, 44),
(3, 'Team Roler', 1, 45);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance_info`
--
ALTER TABLE `attendance_info`
  ADD PRIMARY KEY (`aten_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `task_info`
--
ALTER TABLE `task_info`
  ADD PRIMARY KEY (`task_id`);

--
-- Indexes for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `fk_manager` (`manager_id`);

--
-- Indexes for table `teams`
--
ALTER TABLE `teams`
  ADD PRIMARY KEY (`team_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance_info`
--
ALTER TABLE `attendance_info`
  MODIFY `aten_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `task_info`
--
ALTER TABLE `task_info`
  MODIFY `task_id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_admin`
--
ALTER TABLE `tbl_admin`
  MODIFY `user_id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `teams`
--
ALTER TABLE `teams`
  MODIFY `team_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
