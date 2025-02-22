-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 22, 2025 at 07:09 AM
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
-- Database: `erms_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `buildings`
--

CREATE TABLE `buildings` (
  `building_id` int(11) NOT NULL,
  `building_name` varchar(100) NOT NULL,
  `building_code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `buildings`
--

INSERT INTO `buildings` (`building_id`, `building_name`, `building_code`) VALUES
(1, 'High School Building', 'H'),
(2, 'ANNEX Building', 'A'),
(3, 'College Building', 'C'),
(4, 'Gaisano Building', 'G'),
(5, 'Kinder Building', 'K'),
(6, 'Elementary Building', 'E');

-- --------------------------------------------------------

--
-- Table structure for table `calendar_events`
--

CREATE TABLE `calendar_events` (
  `id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `event_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `organization_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `calendar_events`
--

INSERT INTO `calendar_events` (`id`, `event_name`, `event_date`, `created_at`, `organization_name`) VALUES
(1, '12312', '2312-12-31', '2025-02-03 05:50:18', 'Atalaya Republication'),
(2, '21312', '0023-12-31', '2025-02-03 05:51:38', 'Atalaya Republication');

-- --------------------------------------------------------

--
-- Table structure for table `cec_account`
--

CREATE TABLE `cec_account` (
  `id` int(11) NOT NULL,
  `account_username` varchar(50) NOT NULL,
  `account_email` varchar(100) NOT NULL,
  `account_password` varchar(255) NOT NULL,
  `role` varchar(50) NOT NULL,
  `org_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cec_account`
--

INSERT INTO `cec_account` (`id`, `account_username`, `account_email`, `account_password`, `role`, `org_id`) VALUES
(1, 'Admin', 'CecErmsystem@gmail.com', '123', 'super', NULL),
(2, 'orgs_admin', 'orgsAdmin@gmail.com', '123', 'admin', NULL),
(3, 'Atalaya Republication', 'Atalaya_Publication@gmail.com', '123', 'orgs', 1),
(4, 'Kahayag Dance Company', 'kahayagdancecompany@gmail.com', '123', 'orgs', 2),
(5, 'Obon de Tentro Chorale', 'obondetentrochorale@gmail.com', '123', 'orgs', 3),
(6, 'Task-Force', 'taskforce@gmail.com', '123', 'orgs', 4),
(7, 'Multi-Faith', 'multifaith@gmail.com', '123', 'orgs', 5),
(8, 'Leadership Training Program', 'leadershiptrainingprogram@gmail.com', '123', 'orgs', 6),
(9, 'Sports Program', 'sportsprogram@gmail.com', '123', 'dept', 7),
(10, 'Student Supreme Government', 'ssa@gmail.com', '123', 'orgs', 8),
(11, 'Chorale', 'chorale@gmail.com', '123', 'orgs', 9),
(12, 'Marching Band', 'marchingBand@gmail.com', '123', 'orgs', 10),
(40, 'Esport', 'esport@gmail.com', '123', 'orgs', 40),
(41, 'gad', 'gad@gmail.com', '$2y$10$SW8D8refFLUXJfFLLAoIeOXRfVjyHMZ9YcHykd96QNkL/cBVJUguW', 'orgs', 41),
(42, 'nstp', 'nstp@gmail.com', '$2y$10$YaVX30PGV5a6XNTNZhSJzOXHqt1K6266iFvzVkJ/F7cswfQ.xsTj6', 'orgs', 42);

-- --------------------------------------------------------

--
-- Table structure for table `event_files`
--

CREATE TABLE `event_files` (
  `file_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `safety_check` tinyint(1) DEFAULT 0,
  `additional_files` varchar(255) DEFAULT NULL,
  `agenda_file` varchar(255) DEFAULT NULL,
  `event_picture` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_files`
--

INSERT INTO `event_files` (`file_id`, `event_id`, `safety_check`, `additional_files`, `agenda_file`, `event_picture`) VALUES
(10, 10, 0, NULL, NULL, ''),
(11, 11, 5, NULL, NULL, ''),
(12, 12, 0, NULL, NULL, ''),
(13, 13, 123, NULL, NULL, ''),
(14, 14, 0, NULL, NULL, ''),
(15, 15, NULL, NULL, NULL, NULL),
(16, 16, NULL, NULL, 'public/asset/fileUploads/474994024_635917435620235_5670856787459615272_n.jpg', NULL),
(17, 17, NULL, NULL, 'public/asset/fileUploads/474994024_635917435620235_5670856787459615272_n.jpg', NULL),
(18, 18, NULL, NULL, 'public/asset/fileUploads/474994024_635917435620235_5670856787459615272_n.jpg', 'public/asset/fileUploads/474994024_635917435620235_5670856787459615272_n.jpg'),
(19, 19, NULL, NULL, '474994024_635917435620235_5670856787459615272_n.jpg', '1000050838.jpg'),
(20, 20, NULL, NULL, 'default.png', 'logocec.JPG'),
(21, 21, 0, 'logoForm.png', 'default.png', 'logocec.JPG'),
(22, 22, 0, 'logoForm.png', 'default.png', 'logocec.JPG'),
(23, 23, NULL, NULL, 'taskforce.jpg', 'atalaya.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `event_location`
--

CREATE TABLE `event_location` (
  `location_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `building_name` varchar(255) DEFAULT NULL,
  `room_number` varchar(50) DEFAULT NULL,
  `specific_location` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_location`
--

INSERT INTO `event_location` (`location_id`, `event_id`, `building_name`, `room_number`, `specific_location`) VALUES
(10, 10, 'Kinder Building', '201', '15'),
(11, 11, 'Elementary Building', '204', '12'),
(12, 12, 'High School Building', '201', '123'),
(13, 13, 'ANNEX Building', '201', '123'),
(14, 14, 'High School Building', '303', '123'),
(15, 15, 'High School Building', '202', NULL),
(16, 16, 'High School Building', '303', 'AS'),
(17, 17, 'High School Building', '302', '21'),
(18, 18, 'High School Building', '302', '123'),
(19, 19, 'ANNEX Building', '201', '121'),
(20, 20, 'High School Building', '201', '12'),
(21, 21, 'High School Building', '201', '12321'),
(22, 22, 'Elementary Building', '204', 'SDKASLD'),
(23, 23, 'Elementary Building', '204', 'rally2');

-- --------------------------------------------------------

--
-- Table structure for table `event_organization`
--

CREATE TABLE `event_organization` (
  `org_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `role` varchar(100) DEFAULT NULL,
  `organization_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_organization`
--

INSERT INTO `event_organization` (`org_id`, `event_id`, `role`, `organization_name`) VALUES
(10, 10, 'orgs', 'Atalaya Republication'),
(11, 11, 'orgs', 'Obon de Tentro Chorale'),
(12, 12, 'orgs', 'Task-Force'),
(13, 13, 'orgs', 'Kahayag Dance Company'),
(14, 14, 'orgs', 'Atalaya Republication'),
(15, 15, 'orgs', 'Atalaya Republication'),
(16, 16, 'orgs', 'Atalaya Republication'),
(17, 17, 'orgs', 'Atalaya Republication'),
(18, 18, 'orgs', 'Atalaya Republication'),
(19, 19, 'orgs', 'Atalaya Republication'),
(20, 20, 'orgs', 'Atalaya Republication'),
(21, 21, 'orgs', 'Atalaya Republication'),
(22, 22, 'orgs', 'Atalaya Republication'),
(23, 23, 'orgs', 'Atalaya Republication');

-- --------------------------------------------------------

--
-- Table structure for table `event_request`
--

CREATE TABLE `event_request` (
  `event_id` int(11) NOT NULL,
  `event_name` varchar(255) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `rationale` varchar(255) NOT NULL,
  `objectives` varchar(255) NOT NULL,
  `event_description` text DEFAULT NULL,
  `expected_participants` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(50) DEFAULT 'pending',
  `revision_comment` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_request`
--

INSERT INTO `event_request` (`event_id`, `event_name`, `start_date`, `end_date`, `start_time`, `end_time`, `rationale`, `objectives`, `event_description`, `expected_participants`, `created_at`, `status`, `revision_comment`) VALUES
(10, 'photo booth', '2025-03-11', '2025-03-15', '08:23:00', '17:30:00', '', '', '123', 12, '2025-02-02 13:53:10', 'Pending', ''),
(11, 'singing', '2025-12-15', '2025-12-17', '07:00:00', '12:00:00', '', '', '123', 23, '2025-02-02 14:54:58', 'Pending', ''),
(12, 'prison break', '2025-11-21', '2025-11-25', '09:00:00', '10:30:00', '', '', '123', 123, '2025-02-02 15:04:35', 'Pending', ''),
(13, 'dance party', '2025-05-24', '2025-06-12', '08:00:00', '10:00:00', '', '', '123', 123, '2025-02-02 15:07:10', 'Pending', ''),
(14, '1213', '2025-12-31', '2025-12-31', '07:31:00', '12:31:00', '', '', '213', 23, '2025-02-03 05:58:25', 'Pending', ''),
(15, 'ad', '2025-02-25', '2025-02-26', '09:00:00', '10:00:00', 'asd', 'ad', 'weqw', 21, '2025-02-20 14:41:44', 'Pending', ''),
(16, 'TEST1', '2025-02-25', '2025-02-25', '08:09:00', '12:00:00', 'TEST1', 'TEST1', 'TEST1', 21, '2025-02-20 14:47:22', 'Pending', ''),
(17, 'TEST2', '2025-02-25', '2025-02-25', '09:09:00', '10:09:00', 'TEST2', 'TEST2', 'TEST2', 21, '2025-02-20 14:50:39', 'Pending', ''),
(18, 'test3', '2025-02-25', '2025-02-25', '14:00:00', '16:00:00', 'test', '3', '123', 123, '2025-02-20 14:52:45', 'Pending', ''),
(19, 'test4', '2025-02-25', '2025-02-25', '08:00:00', '09:00:00', 'test4', 'test4', 'asdasd', 112, '2025-02-20 14:58:42', 'Pending', ''),
(20, 'test5', '2025-02-25', '2025-02-25', '10:00:00', '12:00:00', 'test5', 'test5', 'ewe', 21, '2025-02-20 15:03:55', 'Pending', ''),
(21, 'test 6', '2025-02-25', '2025-02-26', '13:00:00', '14:00:00', 'test6', 'test 6', 'sd', 123, '2025-02-20 15:12:15', 'Pending', ''),
(22, 'RALLY', '2025-02-25', '2025-02-25', '08:00:00', '09:00:00', 'RALY', 'TWO', 'ASDLASKLDAKL', 21, '2025-02-22 05:07:09', 'Pending', ''),
(23, 'rally2', '2025-02-28', '2025-02-28', '08:00:00', '09:00:00', 'rally2', 'rally2', 'arally2', 21, '2025-02-22 05:57:23', 'Pending', '');

-- --------------------------------------------------------

--
-- Table structure for table `orgs_member`
--

CREATE TABLE `orgs_member` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `course_year` varchar(50) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `orgs_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orgs_member`
--

INSERT INTO `orgs_member` (`id`, `name`, `position`, `course_year`, `email`, `phone_number`, `address`, `image`, `orgs_id`) VALUES
(1, 'asd', '123', '123', 'atalaya@gmail.com', '123', '123', 'uploads/default.png', 1),
(2, 'asd', 'seas', '123', 'asdsd@gmaol.cpom', 'asdas', 'asdsadas', 'uploads/default.png', 4),
(3, '123', 'asd13', '123', 'asd@asd', 'asd', 'asd', 'uploads/default.png', 4),
(5, 'asd', 'writer', '123', '123@gasd', '123', '123', 'uploads/default.png', 1),
(7, 'Bornaga  Cheinvirlie Rose C.', 'Dance Captain', 'bstm 4', 'rose@gmail.com', '09123123', 'cebu', 'uploads/default.png', 2),
(8, 'Batidor , Christian Ray', 'Dance Captain', 'Beed', 'christain@gmail.com', '09212841', 'cebu', 'uploads/default.png', 2),
(9, 'jason', 'PRINTER', 'bsit 4', 'jason@gmail.com', '0912312', 'tisa', 'uploads/default.png', 1),
(10, 'cristine jean colina', 'journalist', 'bsed 4', 'colina@gmal.com', '09123123', 'tejero atbang sapa', 'uploads/default.png', 1);

-- --------------------------------------------------------

--
-- Table structure for table `orgs_position`
--

CREATE TABLE `orgs_position` (
  `position_id` int(11) NOT NULL,
  `organization_id` int(11) DEFAULT NULL,
  `position_name` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orgs_position`
--

INSERT INTO `orgs_position` (`position_id`, `organization_id`, `position_name`) VALUES
(4, 4, 'seas'),
(5, 4, 'asd13'),
(7, 2, 'Dance Captain'),
(8, 1, 'Writer'),
(9, 1, 'journalist');

-- --------------------------------------------------------

--
-- Table structure for table `orgs_user`
--

CREATE TABLE `orgs_user` (
  `id` int(11) NOT NULL,
  `organization_name` varchar(100) NOT NULL,
  `organization_coordinator` varchar(100) DEFAULT NULL,
  `organization_email` varchar(100) NOT NULL,
  `img_org` varchar(255) DEFAULT NULL,
  `organization_details` text DEFAULT NULL,
  `organization_mission` text DEFAULT NULL,
  `organization_vision` text DEFAULT NULL,
  `organization_goal` text DEFAULT NULL,
  `org_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orgs_user`
--

INSERT INTO `orgs_user` (`id`, `organization_name`, `organization_coordinator`, `organization_email`, `img_org`, `organization_details`, `organization_mission`, `organization_vision`, `organization_goal`, `org_id`) VALUES
(1, 'Atalaya Republication', 'Atalaya Coordinator', 'Atalaya_Publication@gmail.com', 'atalaya.jpg', 'Details about Atalaya Republication', 'Mission of Atalaya Republication', 'Vision of Atalaya Republication', 'Goal of Atalaya Republication', 1),
(2, 'Kahayag Dance Company', 'Kahayag Coordinator', 'kahayagdancecompany@gmail.com', 'kahayag.jpg', 'Details about Kahayag Dance Company', 'Mission of Kahayag Dance Company', 'Vision of Kahayag Dance Company', 'Goal of Kahayag Dance Company', 2),
(3, 'Obon de Tentro Chorale', 'Obon Coordinator', 'obondetentrochorale@gmail.com', 'obra.jpg', 'Details about Obon de Tentro Chorale', 'Mission of Obon de Tentro Chorale', 'Vision of Obon de Tentro Chorale', 'Goal of Obon de Tentro Chorale', 3),
(4, 'Task-Force', 'TaskForce Coordinator', 'taskforce@gmail.com', 'taskforce.jpg', 'Details about Task-Force', 'Mission of Task-Force', 'Vision of Task-Force', 'Goal of Task-Force', 4),
(5, 'Multi-Faith', 'Multi-Faith Coordinator', 'multifaith@gmail.com', 'multifaith.jpg', 'Details about Multi-Faith', 'Mission of Multi-Faith', 'Vision of Multi-Faith', 'Goal of Multi-Faith', 5),
(6, 'Leadership Training Program', 'Leadership Coordinator', 'leadershiptrainingprogram@gmail.com', 'leadership.jpg', 'Details about Leadership Training Program', 'Mission of Leadership Training Program', 'Vision of Leadership Training Program', 'Goal of Leadership Training Program', 6),
(7, 'Sports Program', 'Sports Coordinator', 'sportsprogram@gmail.com', 'atalaya.jpg', 'Details about Sports Program', 'Mission of Sports Program', 'Vision of Sports Program', 'Goal of Sports Program', 7),
(8, 'Student Supreme Government', 'SSG Coordinator', 'ssa@gmail.com', 'supreme.jpg', 'Details about Student Supreme Government', 'Mission of Student Supreme Government', 'Vision of Student Supreme Government', 'Goal of Student Supreme Government', 8),
(9, 'Chorale', 'Chorale Coordinator', 'chorale@gmail.com', 'chorale.jpg', 'Details about Chorale', 'Mission of Chorale', 'Vision of Chorale', 'Goal of Chorale', 9),
(10, 'Marching Band', 'Marching Band Coordinator', 'marchingBand@gmail.com', 'band.jpg', 'Details about Marching Band', 'Mission of Marching Band', 'Vision of Marching Band', 'Goal of Marching Band', 10),
(40, 'Esport', 'Esport Coordinator', 'esport@gmail.com', 'hat.jpg', NULL, NULL, NULL, NULL, 40),
(41, 'gad', 'gad Coordinator', 'gad@gmail.com', NULL, NULL, NULL, NULL, NULL, 41),
(42, 'nstp', 'nstp Coordinator', 'nstp@gmail.com', NULL, NULL, NULL, NULL, NULL, 42);

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `room_id` int(11) NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `building_code` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`room_id`, `room_number`, `building_code`) VALUES
(63, '201', 'H'),
(64, '202', 'H'),
(65, '203', 'H'),
(66, '204', 'H'),
(67, '205', 'H'),
(68, '206', 'H'),
(69, '207', 'H'),
(70, '208', 'H'),
(71, '209', 'H'),
(72, '210', 'H'),
(73, '301', 'H'),
(74, '302', 'H'),
(75, '303', 'H'),
(76, '304', 'H'),
(77, '305', 'H'),
(78, '306', 'H'),
(79, '307', 'H'),
(80, '308', 'H'),
(81, '309', 'H'),
(82, '310', 'H'),
(83, '311', 'H'),
(84, '201', 'A'),
(85, '202', 'A'),
(86, '203', 'A'),
(87, '204', 'A'),
(88, '205', 'A'),
(89, '401', 'A'),
(90, '402', 'A'),
(91, '403', 'A'),
(92, '404', 'A'),
(93, '405', 'A'),
(94, '203', 'G'),
(95, '301', 'G'),
(96, '302', 'G'),
(97, '303', 'G'),
(98, '401', 'G'),
(99, '402', 'G'),
(100, '403', 'G'),
(101, '101', 'K'),
(102, '102', 'K'),
(103, '103', 'K'),
(104, '104', 'K'),
(105, '105', 'K'),
(106, '201', 'K'),
(107, '202', 'K'),
(132, '101', 'E'),
(133, '102', 'E'),
(134, '103', 'E'),
(135, '104', 'E'),
(136, '105', 'E'),
(137, '106', 'E'),
(138, '201', 'E'),
(139, '202', 'E'),
(140, '203', 'E'),
(141, '204', 'E'),
(142, '205', 'E'),
(143, '206', 'E');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `buildings`
--
ALTER TABLE `buildings`
  ADD PRIMARY KEY (`building_id`),
  ADD UNIQUE KEY `building_code` (`building_code`);

--
-- Indexes for table `calendar_events`
--
ALTER TABLE `calendar_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cec_account`
--
ALTER TABLE `cec_account`
  ADD PRIMARY KEY (`id`);
ALTER TABLE `cec_account` ADD FULLTEXT KEY `account_username` (`account_username`,`account_email`);

--
-- Indexes for table `event_files`
--
ALTER TABLE `event_files`
  ADD PRIMARY KEY (`file_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_location`
--
ALTER TABLE `event_location`
  ADD PRIMARY KEY (`location_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_organization`
--
ALTER TABLE `event_organization`
  ADD PRIMARY KEY (`org_id`),
  ADD KEY `event_id` (`event_id`);

--
-- Indexes for table `event_request`
--
ALTER TABLE `event_request`
  ADD PRIMARY KEY (`event_id`);

--
-- Indexes for table `orgs_member`
--
ALTER TABLE `orgs_member`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_orgs_id` (`orgs_id`);

--
-- Indexes for table `orgs_position`
--
ALTER TABLE `orgs_position`
  ADD PRIMARY KEY (`position_id`),
  ADD KEY `organization_id` (`organization_id`);

--
-- Indexes for table `orgs_user`
--
ALTER TABLE `orgs_user`
  ADD PRIMARY KEY (`id`),
  ADD KEY `org_id` (`org_id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`room_id`),
  ADD KEY `building_code` (`building_code`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `buildings`
--
ALTER TABLE `buildings`
  MODIFY `building_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `calendar_events`
--
ALTER TABLE `calendar_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `cec_account`
--
ALTER TABLE `cec_account`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `event_files`
--
ALTER TABLE `event_files`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `event_location`
--
ALTER TABLE `event_location`
  MODIFY `location_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `event_organization`
--
ALTER TABLE `event_organization`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `event_request`
--
ALTER TABLE `event_request`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `orgs_member`
--
ALTER TABLE `orgs_member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orgs_position`
--
ALTER TABLE `orgs_position`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `orgs_user`
--
ALTER TABLE `orgs_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `event_files`
--
ALTER TABLE `event_files`
  ADD CONSTRAINT `event_files_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event_request` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_location`
--
ALTER TABLE `event_location`
  ADD CONSTRAINT `event_location_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event_request` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `event_organization`
--
ALTER TABLE `event_organization`
  ADD CONSTRAINT `event_organization_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event_request` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `orgs_member`
--
ALTER TABLE `orgs_member`
  ADD CONSTRAINT `orgs_member_ibfk_1` FOREIGN KEY (`id`) REFERENCES `orgs_user` (`id`);

--
-- Constraints for table `orgs_position`
--
ALTER TABLE `orgs_position`
  ADD CONSTRAINT `orgs_position_ibfk_1` FOREIGN KEY (`organization_id`) REFERENCES `orgs_user` (`id`);

--
-- Constraints for table `orgs_user`
--
ALTER TABLE `orgs_user`
  ADD CONSTRAINT `orgs_user_ibfk_1` FOREIGN KEY (`org_id`) REFERENCES `cec_account` (`id`);

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`building_code`) REFERENCES `buildings` (`building_code`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
