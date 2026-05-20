-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 11, 2024 at 08:18 PM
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
-- Database: `iskina_pares`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `branches`
--

CREATE TABLE `branches` (
  `id` int(11) NOT NULL,
  `branch_name` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `branches`
--

INSERT INTO `branches` (`id`, `branch_name`) VALUES
(1, 'Branch 1'),
(2, 'Branch 2'),
(3, 'Branch 3'),
(4, 'Branch 4'),
(5, 'Branch 5'),
(6, 'Branch 6'),
(7, 'Branch 7');

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `id` int(11) NOT NULL,
  `employee_name` varchar(255) NOT NULL,
  `branch_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employees`
--

INSERT INTO `employees` (`id`, `employee_name`, `branch_id`) VALUES
(1, 'John Doe', 1),
(2, 'Jane Smith', 1),
(3, 'Alice Johnson', 1),
(4, 'Bob Brown', 1),
(5, 'Chris Green', 1),
(6, 'Emma White', 1),
(7, 'Daniel Black', 1),
(8, 'Sophia Adams', 1),
(9, 'Michael Johnson', 1),
(10, 'Isabella Turner', 1),
(11, 'Oliver Scott', 1),
(12, 'Amelia Wright', 1),
(13, 'Ethan Harris', 1),
(14, 'Charlotte Davis', 1),
(15, 'Liam Clark', 2),
(16, 'Mia Rodriguez', 2),
(17, 'Lucas Walker', 2),
(18, 'Ava Martinez', 2),
(19, 'Noah Garcia', 2),
(20, 'Emily Hernandez', 2),
(21, 'Benjamin Wilson', 2),
(22, 'Sophia Lopez', 2),
(23, 'Henry Perez', 2),
(24, 'Evelyn Young', 2),
(25, 'Alexander Allen', 2),
(26, 'Mason King', 2),
(27, 'James Baker', 2),
(28, 'Abigail Gonzalez', 2),
(29, 'Logan Hill', 3),
(30, 'Aria Rivera', 3),
(31, 'Sebastian Torres', 3),
(32, 'Ella Cooper', 3),
(33, 'Jackson Reed', 3),
(34, 'Grace Howard', 3),
(35, 'Jack Nelson', 3),
(36, 'Victoria Carter', 3),
(37, 'Aiden Ward', 3),
(38, 'Sofia Ramirez', 3),
(39, 'Samuel Torres', 3),
(40, 'Hannah Brooks', 3),
(41, 'David Campbell', 3),
(42, 'Chloe Bailey', 3),
(43, 'Joshua Flores', 4),
(44, 'Maya Sanders', 4),
(45, 'Owen Mitchell', 4),
(46, 'Lily Butler', 4),
(47, 'Gabriel Stewart', 4),
(48, 'Aubrey Hughes', 4),
(49, 'Carter Price', 4),
(50, 'Zoey Foster', 4),
(51, 'Wyatt Morales', 4),
(52, 'Layla Perry', 4),
(53, 'Isaac Richardson', 4),
(54, 'Mila Powell', 4),
(55, 'Matthew Barnes', 4),
(56, 'Scarlett Murphy', 4),
(57, 'Luke Bell', 5),
(58, 'Harper Rogers', 5),
(59, 'Levi Jenkins', 5),
(60, 'Ella Rivera', 5),
(61, 'Isaiah Wood', 5),
(62, 'Ellie Gray', 5),
(63, 'Mateo Long', 5),
(64, 'Avery Hughes', 5),
(65, 'Dylan Sanders', 5),
(66, 'Lily Howard', 5),
(67, 'Ryan Bryant', 5),
(68, 'Madison Adams', 5),
(69, 'Nathan Ward', 5),
(70, 'Zoe Phillips', 5),
(71, 'Elijah Russell', 6),
(72, 'Bella Coleman', 6),
(73, 'Hunter Cox', 6),
(74, 'Mia Ortiz', 6),
(75, 'Christian Foster', 6),
(76, 'Lucy Simmons', 6),
(77, 'Jayden Cook', 6),
(78, 'Audrey Diaz', 6),
(79, 'Isaac Ross', 6),
(80, 'Samantha Watson', 6),
(81, 'Andrew Torres', 6),
(82, 'Savannah Sanders', 6),
(83, 'Caleb Brooks', 6),
(84, 'Nora Butler', 6),
(85, 'Ethan Ramirez', 7),
(86, 'Lily Collins', 7),
(87, 'Henry James', 7),
(88, 'Evelyn Bell', 7),
(89, 'Oliver Parker', 7),
(90, 'Amelia Stewart', 7),
(91, 'William Mitchell', 7),
(92, 'Sophia Bailey', 7),
(93, 'James Turner', 7),
(94, 'Isabella Carter', 7),
(95, 'Mason Hall', 7),
(96, 'Charlotte Scott', 7),
(97, 'Logan Ward', 7),
(98, 'Emily Green', 7);

-- --------------------------------------------------------

--
-- Table structure for table `employee_form`
--

CREATE TABLE `employee_form` (
  `employee_id` varchar(12) NOT NULL,
  `fingerprint_id` varchar(50) DEFAULT NULL,
  `branch` varchar(100) DEFAULT NULL,
  `position` varchar(100) DEFAULT NULL,
  `first_name` varchar(100) DEFAULT NULL,
  `middle_name` varchar(100) DEFAULT NULL,
  `last_name` varchar(100) DEFAULT NULL,
  `suffix` varchar(20) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `birthday` date DEFAULT NULL,
  `place_birth` varchar(255) DEFAULT NULL,
  `sex` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `department` varchar(100) DEFAULT NULL,
  `supervisor` varchar(100) DEFAULT NULL,
  `employee_type` varchar(50) DEFAULT NULL,
  `employee_status` varchar(50) DEFAULT NULL,
  `role` varchar(50) DEFAULT NULL,
  `pagibig_no` varchar(50) DEFAULT NULL,
  `philhealth_no` varchar(50) DEFAULT NULL,
  `sss_no` varchar(50) DEFAULT NULL,
  `tin_no` varchar(50) DEFAULT NULL,
  `emergency_contact_person` varchar(100) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `relationship` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `employee_form`
--

INSERT INTO `employee_form` (`employee_id`, `fingerprint_id`, `branch`, `position`, `first_name`, `middle_name`, `last_name`, `suffix`, `age`, `birthday`, `place_birth`, `sex`, `address`, `email`, `start_date`, `department`, `supervisor`, `employee_type`, `employee_status`, `role`, `pagibig_no`, `philhealth_no`, `sss_no`, `tin_no`, `emergency_contact_person`, `contact_no`, `relationship`, `photo`) VALUES
('000001111111', '12345', 'Branch 1', 'Chief Executive Officer', 'Iskina', 'Pares', 'Diliman', 'Not Applicable', 24, '2000-01-01', 'Quezon City', 'Male', 'Quezon City', 'iskina.pares@gmail.com', '2024-11-12', 'Executive Management', 'N/A', 'Full-time', 'Regular', 'Admin', '12345', '1234546', '1234567', '12345678', 'Iskina Pares Morato', '09653452377', 'Sibling', 'UPLOADS/Screenshot 2024-11-06 232737.png');

-- --------------------------------------------------------

--
-- Table structure for table `schedules`
--

CREATE TABLE `schedules` (
  `id` int(11) NOT NULL,
  `employee_id` int(11) DEFAULT NULL,
  `branch_id` int(11) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `day_off` enum('Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `created_at`) VALUES
(26, 'IskinaPares@00', 'iskina.pares@gmail.com', '$2y$10$LqHJ.Ma8KTnTaY1zlq803er0eF6A4/.yaqfOywsccUSBjPRMB.UVm', '2024-11-11 18:29:15');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`);

--
-- Indexes for table `branches`
--
ALTER TABLE `branches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `branch_name` (`branch_name`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`id`),
  ADD KEY `branch_id` (`branch_id`);

--
-- Indexes for table `employee_form`
--
ALTER TABLE `employee_form`
  ADD PRIMARY KEY (`employee_id`);

--
-- Indexes for table `schedules`
--
ALTER TABLE `schedules`
  ADD PRIMARY KEY (`id`),
  ADD KEY `employee_id` (`employee_id`),
  ADD KEY `branch_id` (`branch_id`);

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
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `branches`
--
ALTER TABLE `branches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `schedules`
--
ALTER TABLE `schedules`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `employees`
--
ALTER TABLE `employees`
  ADD CONSTRAINT `employees_ibfk_1` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `schedules`
--
ALTER TABLE `schedules`
  ADD CONSTRAINT `schedules_ibfk_1` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `schedules_ibfk_2` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
