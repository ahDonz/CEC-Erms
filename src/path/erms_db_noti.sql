-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 28, 2025 at 03:44 AM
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
(1, 'CECADMIN', 'CecErmsystem@gmail.com', '123', 'super', NULL),
(2, 'SAS', 'orgsAdmin@gmail.com', '123', 'admin', NULL),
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
(44, 'test2', 'test@gmail.com', '123', 'dept', 44);

-- --------------------------------------------------------

--
-- Table structure for table `equipment_request`
--

CREATE TABLE `equipment_request` (
  `id` int(11) NOT NULL,
  `event_id` int(11) DEFAULT NULL,
  `equipment_id` int(11) DEFAULT NULL,
  `equipment_name` text NOT NULL,
  `requested_quantity` int(11) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment_request`
--

INSERT INTO `equipment_request` (`id`, `event_id`, `equipment_id`, `equipment_name`, `requested_quantity`) VALUES
(45, 41, 7, 'Laptop or Computer', 1),
(46, 41, 8, 'Whiteboard or Chalkboard', 1),
(47, 42, 4, 'Podium or Lectern', 1),
(48, 43, 3, 'Chairs', 1),
(49, 43, 4, 'Podium or Lectern', 1),
(50, 43, 14, 'First Aid Kit', 1);

-- --------------------------------------------------------

--
-- Table structure for table `event_equipments`
--

CREATE TABLE `event_equipments` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 0,
  `status` enum('Available','Unavailable') GENERATED ALWAYS AS (case when `quantity` > 0 then 'Available' else 'Unavailable' end) STORED
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `event_equipments`
--

INSERT INTO `event_equipments` (`id`, `name`, `quantity`) VALUES
(1, 'Medals/Certificates', 12),
(2, 'Tables', 0),
(3, 'Chairs', 4),
(4, 'Podium or Lectern', 0),
(5, 'Microphones and PA System', 2),
(6, 'Projector and Screen', 0),
(7, 'Laptop or Computer', 6),
(8, 'Whiteboard or Chalkboard', 1),
(9, 'Decorations', 20),
(10, 'Signage', 15),
(11, 'Stage', 3),
(12, 'Lighting', 10),
(13, 'Extension Cords and Power Strips', 30),
(14, 'First Aid Kit', 4),
(15, 'Safety Barriers or Cones', 20),
(16, 'Name Tags or Badges', 500),
(17, 'Tents or Canopies', 10),
(18, 'Catering Equipment', 10),
(19, 'Sound and Music Equipment', 5),
(20, 'Photography and Videography Equipment', 8),
(21, 'Event Programs or Brochures', 10),
(22, 'Raffle or Auction Equipment', 3),
(23, 'Barricades', 15),
(24, 'Stage Platforms', 5);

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
(35, 36, NULL, NULL, NULL, 'alumni.jpg'),
(36, 37, NULL, NULL, NULL, 'atalaya.jpg'),
(40, 41, NULL, NULL, NULL, 'band.jpg'),
(41, 42, 0, NULL, NULL, 'atalaya.jpg'),
(42, 43, NULL, NULL, NULL, 'band.jpg');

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
(36, 36, 'High School Building', '305', '231'),
(37, 37, 'High School Building', '303', '123'),
(41, 41, 'High School Building', '306', 't123'),
(42, 42, 'High School Building', '306', '123'),
(43, 43, 'ANNEX Building', '202', '123');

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
(35, 36, 'admin', 'sas'),
(36, 37, 'super', 'sas'),
(40, 41, 'orgs', 'Atalaya Publication'),
(41, 42, 'orgs', 'Atalaya Publication'),
(42, 43, 'orgs', 'Task-Force');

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
(41, 'test1', '2025-03-09', '2025-03-09', '10:00:00', '11:00:00', 'test1', 'test2', 'test123', 123, '2025-02-28 01:47:11', 'Approved', ''),
(42, 'test2', '2025-04-01', '2025-04-01', '14:00:00', '17:00:00', 'test2', 'test2', '123', 123, '2025-02-28 02:14:01', 'Revised', '123'),
(43, '123', '2025-03-12', '2025-04-12', '14:02:00', '16:00:00', 'test2', 'test2', '123', 123, '2025-02-28 02:32:58', 'Approved', '');

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `org_user_id` int(11) NOT NULL,
  `event_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `org_user_id`, `event_id`, `user_id`, `message`, `status`, `created_at`) VALUES
(2, 1, 41, 0, 'Your event \'test1\' has been approved.', 'read', '2025-02-28 02:09:51'),
(3, 1, 42, 0, 'Your event \'test2\' has been revised: 123.', 'read', '2025-02-28 02:14:11'),
(4, 4, 43, 0, 'Your event \'123\' has been approved.', 'read', '2025-02-28 02:33:10');

-- --------------------------------------------------------

--
-- Table structure for table `orgs_member`
--

CREATE TABLE `orgs_member` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `position` varchar(255) NOT NULL,
  `course` varchar(50) DEFAULT NULL,
  `year` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone_number` varchar(20) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `orgs_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orgs_member`
--

INSERT INTO `orgs_member` (`id`, `name`, `position`, `course`, `year`, `email`, `phone_number`, `address`, `image`, `orgs_id`) VALUES
(26, 'test1', 'Dance Captains', 'BEED', '4', 'test1@gmail.com', '123123123', 'test11', 'img_67c10d67952963.00779762.jpg', 1),
(27, 'test2', 'Dance owner', 'ABM', '11', 'test1231231@gmail.com', '12312312', '123123', 'img_67c10dbeae7b70.00661545.jpg', 1);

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
(14, 1, 'Dance owner');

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
(1, 'Atalaya Publication', 'Atalaya Coordinator', 'Atalaya_Publication@gmail.com', 'atalaya.jpg', 'Details about Atalaya Republication', 'Mission of Atalaya Republication', 'Vision of Atalaya Republication', 'Goal of Atalaya Republication', 1),
(2, 'Kahayag Dance Company', 'Kahayag Coordinator', 'kahayagdancecompany@gmail.com', 'kahayag.jpg', 'Details about Kahayag Dance Company', 'Mission of Kahayag Dance Company', 'Vision of Kahayag Dance Company', 'Goal of Kahayag Dance Company', 2),
(3, 'Obon de Tentro Chorale', 'Obon Coordinator', 'obondetentrochorale@gmail.com', 'obra.jpg', 'Details about Obon de Tentro Chorale', 'Mission of Obon de Tentro Chorale', 'Vision of Obon de Tentro Chorale', 'Goal of Obon de Tentro Chorale', 3),
(4, 'Task-Force', 'TaskForce Coordinator', 'taskforce@gmail.com', 'taskforce.jpg', 'Details about Task-Force', 'Mission of Task-Force', 'Vision of Task-Force', 'Goal of Task-Force', 4),
(5, 'Multi-Faith', 'Multi-Faith Coordinator', 'multifaith@gmail.com', 'multifaith.jpg', 'Details about Multi-Faith', 'Mission of Multi-Faith', 'Vision of Multi-Faith', 'Goal of Multi-Faith', 5),
(6, 'Leadership Training Program', 'Leadership Coordinator', 'leadershiptrainingprogram@gmail.com', 'leadership.jpg', 'Details about Leadership Training Program', 'Mission of Leadership Training Program', 'Vision of Leadership Training Program', 'Goal of Leadership Training Program', 6),
(7, 'Sports Program', 'Sports Coordinator', 'sportsprogram@gmail.com', 'atalaya.jpg', 'Details about Sports Program', 'Mission of Sports Program', 'Vision of Sports Program', 'Goal of Sports Program', 7),
(8, 'Student Supreme Government', 'SSG Coordinator', 'ssa@gmail.com', 'supreme.jpg', 'Details about Student Supreme Government', 'Mission of Student Supreme Government', 'Vision of Student Supreme Government', 'Goal of Student Supreme Government', 8),
(9, 'Chorale', 'Chorale Coordinator', 'chorale@gmail.com', 'chorale.jpg', 'Details about Chorale', 'Mission of Chorale', 'Vision of Chorale', 'Goal of Chorale', 9),
(10, 'Marching Band', 'Marching Band Coordinator', 'marchingBand@gmail.com', 'band.jpg', 'Details about Marching Band', 'Mission of Marching Band', 'Vision of Marching Band', 'Goal of Marching Band', 10);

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
-- Indexes for table `equipment_request`
--
ALTER TABLE `equipment_request`
  ADD PRIMARY KEY (`id`),
  ADD KEY `event_id` (`event_id`),
  ADD KEY `equipment_id` (`equipment_id`);

--
-- Indexes for table `event_equipments`
--
ALTER TABLE `event_equipments`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `org_user_id` (`org_user_id`),
  ADD KEY `event_id` (`event_id`);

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `equipment_request`
--
ALTER TABLE `equipment_request`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `event_equipments`
--
ALTER TABLE `event_equipments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `event_files`
--
ALTER TABLE `event_files`
  MODIFY `file_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `event_location`
--
ALTER TABLE `event_location`
  MODIFY `location_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `event_organization`
--
ALTER TABLE `event_organization`
  MODIFY `org_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `event_request`
--
ALTER TABLE `event_request`
  MODIFY `event_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=44;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `orgs_member`
--
ALTER TABLE `orgs_member`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `orgs_position`
--
ALTER TABLE `orgs_position`
  MODIFY `position_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orgs_user`
--
ALTER TABLE `orgs_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `equipment_request`
--
ALTER TABLE `equipment_request`
  ADD CONSTRAINT `equipment_request_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `event_request` (`event_id`),
  ADD CONSTRAINT `equipment_request_ibfk_2` FOREIGN KEY (`equipment_id`) REFERENCES `event_equipments` (`id`);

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
-- Constraints for table `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`org_user_id`) REFERENCES `orgs_user` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notifications_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `event_request` (`event_id`) ON DELETE CASCADE;

--
-- Constraints for table `orgs_member`
--
ALTER TABLE `orgs_member`
  ADD CONSTRAINT `orgs_member_ibfk_1` FOREIGN KEY (`orgs_id`) REFERENCES `orgs_user` (`id`);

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
