-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 14, 2025 at 04:35 PM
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
-- Database: `check`
--

-- --------------------------------------------------------

--
-- Table structure for table `bill`
--

CREATE TABLE `bill` (
  `bill_id` int(11) NOT NULL,
  `total_meal_charge_` decimal(10,2) NOT NULL,
  `Closing_balance` decimal(10,2) NOT NULL,
  `is_settled_` tinyint(4) NOT NULL,
  `date` date NOT NULL,
  `meal_rate` decimal(10,2) NOT NULL,
  `member_id` int(11) NOT NULL,
  `Cycle_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bill`
--

INSERT INTO `bill` (`bill_id`, `total_meal_charge_`, `Closing_balance`, `is_settled_`, `date`, `meal_rate`, `member_id`, `Cycle_id`) VALUES
(1, 300.00, 0.00, 1, '2024-03-31', 50.00, 3, 1),
(2, 450.00, 0.00, 0, '2024-03-31', 50.00, 4, 1),
(3, 350.00, 0.00, 0, '2024-03-31', 50.00, 5, 1),
(4, 150.00, 0.00, 1, '2024-03-31', 50.00, 6, 1),
(5, 0.00, 0.00, 1, '2024-03-31', 50.00, 1, 1),
(6, 0.00, 0.00, 1, '2024-03-31', 50.00, 2, 1),
(7, 0.00, 0.00, 0, '2025-12-14', 660.00, 8, 2),
(8, 233.33, 0.00, 1, '2025-12-14', 440.00, 8, 1);

-- --------------------------------------------------------

--
-- Table structure for table `deposit`
--

CREATE TABLE `deposit` (
  `deposit_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `member_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `deposit`
--

INSERT INTO `deposit` (`deposit_id`, `date`, `amount`, `payment_method`, `member_id`) VALUES
(1, '2024-03-02', 2000.00, 'Cash', 3),
(2, '2024-03-02', 2500.00, 'Cash', 4),
(3, '2024-03-03', 1800.00, 'bkash', 5),
(4, '2024-03-03', 1500.00, 'Cash', 6),
(5, '2024-03-04', 3000.00, 'Nagad', 1),
(6, '2024-03-04', 2000.00, 'Cash', 2),
(7, '2025-12-13', 300.00, 'Bkash', 7),
(8, '2025-12-13', 500.00, 'Bkash', 7),
(9, '2025-12-13', 3000.00, 'Cash', 7),
(10, '2025-12-13', 3000.00, 'Cash', 6),
(11, '2025-12-13', 1000.00, 'Cash', 6),
(12, '2025-12-14', 300.00, 'Bkash', 8);

-- --------------------------------------------------------

--
-- Table structure for table `expense`
--

CREATE TABLE `expense` (
  `expense_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `description` varchar(255) NOT NULL,
  `category_id` int(11) NOT NULL,
  `Cycle_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense`
--

INSERT INTO `expense` (`expense_id`, `date`, `amount`, `description`, `category_id`, `Cycle_id`) VALUES
(1, '2024-03-02', 1200.00, 'Vegetable market purchase', 2, 1),
(2, '2024-03-05', 2500.00, 'Meat for weekend', 3, 1),
(3, '2024-03-10', 800.00, 'Snacks for members', 4, 1),
(4, '2024-03-15', 13000.00, 'Grocery bulk buy', 1, 1),
(5, '2025-12-13', 1400.00, 'Bills', 5, 1),
(7, '2025-12-13', 800.00, 'misc', 3, 2),
(8, '2025-12-13', 500.00, 'misc', 2, 2),
(9, '2025-12-13', 20.00, 'misc', 4, 2);

-- --------------------------------------------------------

--
-- Table structure for table `expense_category`
--

CREATE TABLE `expense_category` (
  `category_id` int(11) NOT NULL,
  `category_name_` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expense_category`
--

INSERT INTO `expense_category` (`category_id`, `category_name_`) VALUES
(1, 'Grocery'),
(2, 'Vegetables'),
(3, 'Meat'),
(4, 'Snacks'),
(5, 'Utilities');

-- --------------------------------------------------------

--
-- Table structure for table `meal`
--

CREATE TABLE `meal` (
  `meal_id` int(11) NOT NULL,
  `date` date NOT NULL,
  `meal_count` int(11) NOT NULL,
  `member_id` int(11) DEFAULT NULL,
  `Cycle_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `meal`
--

INSERT INTO `meal` (`meal_id`, `date`, `meal_count`, `member_id`, `Cycle_id`) VALUES
(1, '2024-03-01', 2, 3, 1),
(2, '2024-03-01', 3, 4, 1),
(3, '2024-03-01', 2, 5, 1),
(4, '2024-03-02', 1, 6, 1),
(5, '2024-03-02', 2, 3, 1),
(6, '2024-03-03', 4, 4, 1),
(7, '2025-12-13', 3, 5, 1),
(8, '2025-12-13', 2, 3, 1),
(9, '2025-12-13', 1, 2, 1),
(12, '2025-12-13', 1, 7, 1),
(13, '2025-12-13', 1, 7, 1),
(14, '2025-12-13', 2, 7, 2),
(15, '2025-12-14', 1, 8, 2);

-- --------------------------------------------------------

--
-- Table structure for table `member`
--

CREATE TABLE `member` (
  `member_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `join_date` date NOT NULL,
  `is_active` tinyint(4) NOT NULL,
  `exit_date` date NOT NULL,
  `Role_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `member`
--

INSERT INTO `member` (`member_id`, `name`, `email`, `password`, `phone`, `join_date`, `is_active`, `exit_date`, `Role_id`) VALUES
(1, 'Rayyan', 'rayyan@example.com', '$2y$10$CYV5ui6T/m0j.xG5y1ups.P3Hd8Eu1hgm5WqBhCTRv3o312N9wlw6', '01710000001', '2024-01-01', 1, '0000-00-00', 1),
(2, 'Farhan', 'farhan@example.com', 'pass', '01710000002', '2024-01-05', 1, '0000-00-00', 2),
(3, 'Imran', 'imran@example.com', 'pass', '01710000003', '2024-02-01', 1, '0000-00-00', 3),
(4, 'Sakib', 'sakib@example.com', 'pass', '01710000004', '2024-02-10', 1, '0000-00-00', 3),
(5, 'Hasib', 'hasib@example.com', 'pass', '01710000005', '2024-03-01', 1, '0000-00-00', 3),
(6, 'Nayeem', 'nayeem@example.com', 'pass', '01710000006', '2024-03-05', 1, '2025-12-13', 3),
(7, 'wafis', 'waif@gmail.com', 'pass', '0181111222', '2025-12-13', 1, '2025-12-14', 3),
(8, 'OCC', 'oc45@example.com', '$2y$10$Xal15CZ6g908mcj88DGhQuuCKNQTfkAgX5kS2boNnhocYK8eOMAvq', '0171200000', '2025-12-14', 1, '0000-00-00', 2);

-- --------------------------------------------------------

--
-- Table structure for table `messcycle`
--

CREATE TABLE `messcycle` (
  `Cycle_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `total_expense_` decimal(10,2) NOT NULL,
  `calculated_rate_` decimal(10,2) NOT NULL,
  `closing_balance` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messcycle`
--

INSERT INTO `messcycle` (`Cycle_id`, `start_date`, `end_date`, `total_expense_`, `calculated_rate_`, `closing_balance`) VALUES
(1, '2024-03-01', '2024-03-31', 18900.00, 795.45, 0.00),
(2, '2025-12-01', '2025-12-31', 0.00, 0.00, 0.00);

-- --------------------------------------------------------

--
-- Table structure for table `permission`
--

CREATE TABLE `permission` (
  `Permission_id` int(11) NOT NULL,
  `Permission_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `permission`
--

INSERT INTO `permission` (`Permission_id`, `Permission_name`) VALUES
(5, 'manage_bills'),
(4, 'manage_cycles'),
(3, 'manage_expenses'),
(2, 'manage_meals'),
(1, 'manage_members'),
(6, 'manage_seats');

-- --------------------------------------------------------

--
-- Table structure for table `role`
--

CREATE TABLE `role` (
  `Role_id` int(11) NOT NULL,
  `Role_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role`
--

INSERT INTO `role` (`Role_id`, `Role_name`) VALUES
(1, 'Manager'),
(2, 'Assistant Manager'),
(3, 'Member');

-- --------------------------------------------------------

--
-- Table structure for table `role_permission`
--

CREATE TABLE `role_permission` (
  `Role_id` int(11) NOT NULL,
  `Permission_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `role_permission`
--

INSERT INTO `role_permission` (`Role_id`, `Permission_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(1, 4),
(1, 5),
(1, 6),
(2, 2),
(2, 3);

-- --------------------------------------------------------

--
-- Table structure for table `room`
--

CREATE TABLE `room` (
  `room_id` int(11) NOT NULL,
  `room_number` varchar(20) NOT NULL,
  `total_seats` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `room`
--

INSERT INTO `room` (`room_id`, `room_number`, `total_seats`) VALUES
(1, '101', 3),
(2, '102', 3),
(3, '103', 3);

-- --------------------------------------------------------

--
-- Table structure for table `seat`
--

CREATE TABLE `seat` (
  `seat_id` int(11) NOT NULL,
  `seat_number` int(11) NOT NULL,
  `is_available` tinyint(4) NOT NULL,
  `room_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat`
--

INSERT INTO `seat` (`seat_id`, `seat_number`, `is_available`, `room_id`) VALUES
(1, 1, 1, 1),
(2, 2, 1, 1),
(3, 3, 0, 1),
(4, 1, 0, 2),
(5, 2, 0, 2),
(6, 3, 0, 2),
(7, 1, 0, 3);

-- --------------------------------------------------------

--
-- Table structure for table `seat_assignment`
--

CREATE TABLE `seat_assignment` (
  `assign_id` int(11) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `member_id` int(11) NOT NULL,
  `seat_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seat_assignment`
--

INSERT INTO `seat_assignment` (`assign_id`, `start_date`, `end_date`, `member_id`, `seat_id`) VALUES
(1, '2024-03-01', '2025-12-12', 3, 1),
(2, '2024-03-01', '2025-12-12', 4, 2),
(3, '2024-03-01', '2025-12-13', 5, 3),
(4, '2024-03-02', '0000-00-00', 6, 4),
(5, '2024-03-03', '2025-12-13', 1, 5),
(6, '2024-03-03', '0000-00-00', 2, 6),
(7, '2025-12-13', '2025-12-13', 7, 7),
(8, '2025-12-02', '2025-12-12', 1, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bill`
--
ALTER TABLE `bill`
  ADD PRIMARY KEY (`bill_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `Cycle_id` (`Cycle_id`);

--
-- Indexes for table `deposit`
--
ALTER TABLE `deposit`
  ADD PRIMARY KEY (`deposit_id`),
  ADD KEY `member_id` (`member_id`);

--
-- Indexes for table `expense`
--
ALTER TABLE `expense`
  ADD PRIMARY KEY (`expense_id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `Cycle_id` (`Cycle_id`);

--
-- Indexes for table `expense_category`
--
ALTER TABLE `expense_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `meal`
--
ALTER TABLE `meal`
  ADD PRIMARY KEY (`meal_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `Cycle_id` (`Cycle_id`);

--
-- Indexes for table `member`
--
ALTER TABLE `member`
  ADD PRIMARY KEY (`member_id`),
  ADD KEY `Role_id` (`Role_id`);

--
-- Indexes for table `messcycle`
--
ALTER TABLE `messcycle`
  ADD PRIMARY KEY (`Cycle_id`);

--
-- Indexes for table `permission`
--
ALTER TABLE `permission`
  ADD PRIMARY KEY (`Permission_id`),
  ADD UNIQUE KEY `Permission_name` (`Permission_name`);

--
-- Indexes for table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`Role_id`);

--
-- Indexes for table `role_permission`
--
ALTER TABLE `role_permission`
  ADD PRIMARY KEY (`Role_id`,`Permission_id`),
  ADD KEY `Permission_id` (`Permission_id`);

--
-- Indexes for table `room`
--
ALTER TABLE `room`
  ADD PRIMARY KEY (`room_id`);

--
-- Indexes for table `seat`
--
ALTER TABLE `seat`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `seat_assignment`
--
ALTER TABLE `seat_assignment`
  ADD PRIMARY KEY (`assign_id`),
  ADD KEY `member_id` (`member_id`),
  ADD KEY `seat_id` (`seat_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bill`
--
ALTER TABLE `bill`
  MODIFY `bill_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `deposit`
--
ALTER TABLE `deposit`
  MODIFY `deposit_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `expense`
--
ALTER TABLE `expense`
  MODIFY `expense_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `expense_category`
--
ALTER TABLE `expense_category`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `meal`
--
ALTER TABLE `meal`
  MODIFY `meal_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `member`
--
ALTER TABLE `member`
  MODIFY `member_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `messcycle`
--
ALTER TABLE `messcycle`
  MODIFY `Cycle_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `permission`
--
ALTER TABLE `permission`
  MODIFY `Permission_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `role`
--
ALTER TABLE `role`
  MODIFY `Role_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `room`
--
ALTER TABLE `room`
  MODIFY `room_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `seat`
--
ALTER TABLE `seat`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `seat_assignment`
--
ALTER TABLE `seat_assignment`
  MODIFY `assign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bill`
--
ALTER TABLE `bill`
  ADD CONSTRAINT `bill_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`),
  ADD CONSTRAINT `bill_ibfk_2` FOREIGN KEY (`Cycle_id`) REFERENCES `messcycle` (`Cycle_id`);

--
-- Constraints for table `deposit`
--
ALTER TABLE `deposit`
  ADD CONSTRAINT `deposit_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`);

--
-- Constraints for table `expense`
--
ALTER TABLE `expense`
  ADD CONSTRAINT `expense_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `expense_category` (`category_id`),
  ADD CONSTRAINT `expense_ibfk_2` FOREIGN KEY (`Cycle_id`) REFERENCES `messcycle` (`Cycle_id`);

--
-- Constraints for table `meal`
--
ALTER TABLE `meal`
  ADD CONSTRAINT `meal_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`),
  ADD CONSTRAINT `meal_ibfk_2` FOREIGN KEY (`Cycle_id`) REFERENCES `messcycle` (`Cycle_id`);

--
-- Constraints for table `member`
--
ALTER TABLE `member`
  ADD CONSTRAINT `member_ibfk_1` FOREIGN KEY (`Role_id`) REFERENCES `role` (`Role_id`);

--
-- Constraints for table `role_permission`
--
ALTER TABLE `role_permission`
  ADD CONSTRAINT `role_permission_ibfk_1` FOREIGN KEY (`Role_id`) REFERENCES `role` (`Role_id`),
  ADD CONSTRAINT `role_permission_ibfk_2` FOREIGN KEY (`Permission_id`) REFERENCES `permission` (`Permission_id`);

--
-- Constraints for table `seat`
--
ALTER TABLE `seat`
  ADD CONSTRAINT `seat_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `room` (`room_id`);

--
-- Constraints for table `seat_assignment`
--
ALTER TABLE `seat_assignment`
  ADD CONSTRAINT `seat_assignment_ibfk_1` FOREIGN KEY (`member_id`) REFERENCES `member` (`member_id`),
  ADD CONSTRAINT `seat_assignment_ibfk_2` FOREIGN KEY (`seat_id`) REFERENCES `seat` (`seat_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
