-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 19, 2025 at 02:41 PM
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
-- Database: `cinema_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`) VALUES
(2, 'admin@demo.com', '$2y$10$Yw4CqFpuYl8yJvTqSlRV5eQ0C5H6eX/uYLVYV8nZQ6qB2IhV2fN1K'),
(3, 'admin@gmail.com', '$2y$10$IJNph7aK9BUUGRzzka9djuLFerCgAzfqpOLqkDtbJmkNIvHs1YMNK');

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `booking_id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `movie_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL,
  `booking_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`booking_id`, `name`, `email`, `movie_id`, `seat_number`, `booking_date`) VALUES
(11, 'Shammi Nethupul', 'nethupulmax143@gmail.com', 1, 'A1,A2', '2025-11-19 12:58:14');

-- --------------------------------------------------------

--
-- Table structure for table `movies`
--

CREATE TABLE `movies` (
  `movie_id` int(11) NOT NULL,
  `title` varchar(100) DEFAULT NULL,
  `time` varchar(50) DEFAULT NULL,
  `poster` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `movies`
--

INSERT INTO `movies` (`movie_id`, `title`, `time`, `poster`) VALUES
(1, 'Eternal Horizon', '18:00', '/uploads/poster_1763531653_7bad148f.jpg'),
(2, 'Fast and Furious', '11:30', '/uploads/poster_1763531616_111befd1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `seats`
--

CREATE TABLE `seats` (
  `seat_id` int(11) NOT NULL,
  `movie_id` int(11) DEFAULT NULL,
  `seat_number` varchar(10) DEFAULT NULL,
  `status` enum('available','booked') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `seats`
--

INSERT INTO `seats` (`seat_id`, `movie_id`, `seat_number`, `status`) VALUES
(1, 1, 'A1', 'booked'),
(2, 1, 'B1', 'available'),
(3, 1, 'C1', 'available'),
(4, 1, 'D1', 'available'),
(5, 1, 'E1', 'available'),
(6, 1, 'A2', 'booked'),
(7, 1, 'B2', 'available'),
(8, 1, 'C2', 'available'),
(9, 1, 'D2', 'available'),
(10, 1, 'E2', 'available'),
(11, 1, 'A3', 'available'),
(12, 1, 'B3', 'available'),
(13, 1, 'C3', 'available'),
(14, 1, 'D3', 'available'),
(15, 1, 'E3', 'available'),
(16, 1, 'A4', 'available'),
(17, 1, 'B4', 'available'),
(18, 1, 'C4', 'available'),
(19, 1, 'D4', 'available'),
(20, 1, 'E4', 'available'),
(21, 1, 'A5', 'available'),
(22, 1, 'B5', 'available'),
(23, 1, 'C5', 'available'),
(24, 1, 'D5', 'available'),
(25, 1, 'E5', 'available'),
(26, 1, 'A6', 'available'),
(27, 1, 'B6', 'available'),
(28, 1, 'C6', 'available'),
(29, 1, 'D6', 'available'),
(30, 1, 'E6', 'available'),
(31, 1, 'A7', 'available'),
(32, 1, 'B7', 'available'),
(33, 1, 'C7', 'available'),
(34, 1, 'D7', 'available'),
(35, 1, 'E7', 'available'),
(36, 1, 'A8', 'available'),
(37, 1, 'B8', 'available'),
(38, 1, 'C8', 'available'),
(39, 1, 'D8', 'available'),
(40, 1, 'E8', 'available'),
(41, 2, 'A1', 'available'),
(42, 2, 'A2', 'available'),
(43, 2, 'A3', 'available'),
(44, 2, 'A4', 'available'),
(45, 2, 'A5', 'available'),
(46, 2, 'A6', 'available'),
(47, 2, 'A7', 'available'),
(48, 2, 'A8', 'available'),
(49, 2, 'B1', 'available'),
(50, 2, 'B2', 'available'),
(51, 2, 'B3', 'available'),
(52, 2, 'B4', 'available'),
(53, 2, 'B5', 'available'),
(54, 2, 'B6', 'available'),
(55, 2, 'B7', 'available'),
(56, 2, 'B8', 'available'),
(57, 2, 'C1', 'available'),
(58, 2, 'C2', 'available'),
(59, 2, 'C3', 'available'),
(60, 2, 'C4', 'available'),
(61, 2, 'C5', 'available'),
(62, 2, 'C6', 'available'),
(63, 2, 'C7', 'available'),
(64, 2, 'C8', 'available'),
(65, 2, 'D1', 'available'),
(66, 2, 'D2', 'available'),
(67, 2, 'D3', 'available'),
(68, 2, 'D4', 'available'),
(69, 2, 'D5', 'available'),
(70, 2, 'D6', 'available'),
(71, 2, 'D7', 'available'),
(72, 2, 'D8', 'available'),
(73, 2, 'E1', 'available'),
(74, 2, 'E2', 'available'),
(75, 2, 'E3', 'available'),
(76, 2, 'E4', 'available'),
(77, 2, 'E5', 'available'),
(78, 2, 'E6', 'available'),
(79, 2, 'E7', 'available'),
(80, 2, 'E8', 'available');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`booking_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- Indexes for table `movies`
--
ALTER TABLE `movies`
  ADD PRIMARY KEY (`movie_id`);

--
-- Indexes for table `seats`
--
ALTER TABLE `seats`
  ADD PRIMARY KEY (`seat_id`),
  ADD KEY `movie_id` (`movie_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `booking_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `movies`
--
ALTER TABLE `movies`
  MODIFY `movie_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `seats`
--
ALTER TABLE `seats`
  MODIFY `seat_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`);

--
-- Constraints for table `seats`
--
ALTER TABLE `seats`
  ADD CONSTRAINT `seats_ibfk_1` FOREIGN KEY (`movie_id`) REFERENCES `movies` (`movie_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
