-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 04, 2025 at 01:38 PM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.0.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ls`
--

-- --------------------------------------------------------

--
-- Table structure for table `borrow_request`
--

CREATE TABLE `borrow_request` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `equipment_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `date_requested` datetime NOT NULL,
  `borrow_date` datetime DEFAULT NULL,
  `return_date` datetime DEFAULT NULL,
  `status` enum('pending','approved','returned','overdue','rejected') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `borrow_request`
--

INSERT INTO `borrow_request` (`request_id`, `user_id`, `equipment_id`, `quantity`, `date_requested`, `borrow_date`, `return_date`, `status`) VALUES
(1, 1, 1, 1, '2025-10-23 17:41:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', ''),
(2, 2, 4, 2, '2025-10-29 11:13:44', '2025-10-29 11:27:33', '2025-10-29 11:56:47', 'returned'),
(3, 5, 1, 1, '2025-10-29 18:12:31', '2025-10-29 18:22:00', '2025-11-05 00:00:00', 'approved'),
(4, 5, 4, 1, '2025-10-29 19:16:25', '2025-10-29 00:00:00', '2025-11-05 00:00:00', 'pending');

-- --------------------------------------------------------

--
-- Table structure for table `equipment`
--

CREATE TABLE `equipment` (
  `equipment_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `condition` enum('good','damaged','under maintenance','') NOT NULL,
  `quantity` int(11) NOT NULL,
  `status` enum('available','borrowed','','') NOT NULL,
  `image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `equipment`
--

INSERT INTO `equipment` (`equipment_id`, `name`, `condition`, `quantity`, `status`, `image`) VALUES
(1, 'Microscope', 'good', 2, 'available', 'Microscope.jpg'),
(3, 'Multimeter', 'good', 5, 'available', 'multimeter.webp'),
(4, 'Arduino Kit', 'good', 2, '', 'arduino kit.jpg'),
(5, 'Beaker Set', 'good', 10, 'available', 'Beaker Set.jpg'),
(6, 'Power Supply', 'good', 4, 'available', 'power supply.jpg'),
(7, 'Oscilloscope', 'good', 1, 'available', 'oscilloscope.jpg'),
(8, 'Soldering Iron', 'good', 6, 'available', 'soldering iron.jpg'),
(9, 'Test Tube Rack', 'good', 8, 'available', 'Test Tube Rack.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `role` enum('admin','user') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Zei', 'zei@gmail.com', '$2y$10$iCjsM0o4kThh5WuOCksj5uPHfMemWOSpmZs7Yl7tGv6tONLwAl9ie', 'admin'),
(2, 'skye', 'skye@gmail.com', '$2y$10$z8aot0v2aZiJL1juaytGqe0G9QBsDiI.YdbxNY0GrXDJ.EPT58.02', 'user'),
(3, 'Niezl', 'niezl@gmail.com', '$2y$10$9iGFk5HV4nyma40Y/2U6wu.1emAQvelkW.sxFhHgwwGjUkcNe67TG', 'admin'),
(4, 'jei', 'jei@gmail.com', '$2y$10$VHUNFTy1H9KH/o51tRbHPuejw60ZgLm.40OpZa/Rwv0JM7Nho081i', 'user'),
(5, '123 123 123', '123@gmail.com', '$2y$10$pgr71LbvnTDCvRcjTuVMXe4RRCKqCiZbDr1zxY1kvaxiUdPK02lk.', 'user');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `borrow_request`
--
ALTER TABLE `borrow_request`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `FK_user_id_borrow_request` (`user_id`),
  ADD KEY `FK_equipment_id_borrow_request` (`equipment_id`);

--
-- Indexes for table `equipment`
--
ALTER TABLE `equipment`
  ADD PRIMARY KEY (`equipment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `borrow_request`
--
ALTER TABLE `borrow_request`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `equipment`
--
ALTER TABLE `equipment`
  MODIFY `equipment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `borrow_request`
--
ALTER TABLE `borrow_request`
  ADD CONSTRAINT `FK_equipment_id_borrow_request` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`equipment_id`),
  ADD CONSTRAINT `FK_user_id_borrow_request` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
