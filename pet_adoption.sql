-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3307
-- Generation Time: Nov 14, 2025 at 04:26 AM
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
-- Database: `pet_adoption`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `email`, `password`, `full_name`) VALUES
(1, 'admin@purrfect.com', '$2y$10$fI.tqN.T1QJ.G.rf1.yvX..0g02g.Xv.t/Q.1I/E.J/R.t/Q.1I/E', 'Default Admin');

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `species` varchar(50) DEFAULT NULL,
  `breed` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(10) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `name`, `species`, `breed`, `age`, `gender`, `description`, `image_url`, `available`, `created_at`) VALUES
(2, 'Sky', 'Small Dog', 'Dachshunds', 3, 'Male', 'Hotdog', 'uploads/pet_6915dc09072b62.84304863.jpg', 0, '2025-11-13 13:24:25'),
(4, '1111', 'Other', 'Puspin', 111, 'Female', 'Orange Cat', 'uploads/pet_6916850781e768.65439172.jpg', 0, '2025-11-14 01:25:27');

-- --------------------------------------------------------

--
-- Table structure for table `registrations`
--

CREATE TABLE `registrations` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `pet_type` varchar(50) DEFAULT NULL,
  `adoption_reason` text DEFAULT NULL,
  `reg_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` varchar(20) NOT NULL DEFAULT 'Pending' COMMENT 'Pending, Approved, Rejected'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `registrations`
--

INSERT INTO `registrations` (`id`, `full_name`, `email`, `phone`, `pet_type`, `adoption_reason`, `reg_date`, `status`) VALUES
(1, 'Chou Tzuyu', 'itstzuyu1@gmail.com', '09123456789', 'Chii', 'Get ready for an amazing return on your kindness. You are bringing home a source of unconditional love and companionship. Your new pet will be there to greet you, reduce your stress after a long day, and get you off the couch for a walk or playtime. You\'re not just filling an empty space in your home; you\'re gaining a loyal friend who will improve your mental and physical health.', '2025-11-13 15:04:47', 'Approve'),
(2, 'markl', 'cyron1520@gmail.com', '09615173716', 'Sky', 'dasd das das d sad as dsa d dsa d dsa', '2025-11-14 01:16:50', 'Reject'),
(3, '111111', 'feratero.markcyron@ue.edu.ph', '09615173716', 'Sky', 'ddsad das das d asdas  das', '2025-11-14 01:19:52', 'Approve'),
(4, 'XAYOO', 'feratero.markcyron@ue.edu.ph', '09615173716', '1111', 'dsad da dsa dsa d das das d sa d', '2025-11-14 01:26:35', 'Pending'),
(5, 'Costin', 'feratero.markcyron@ue.edu.ph', '09615173716', '1111', 'f sdf dsf sdf sdf sf', '2025-11-14 01:27:17', 'Pending'),
(6, 'Costin', 'costin@ue.edu.ph', '09615173716', '1111', 'ds  dsa dsa dsa  das', '2025-11-14 01:27:43', 'Approve');

-- --------------------------------------------------------

--
-- Table structure for table `wall_posts`
--

CREATE TABLE `wall_posts` (
  `id` int(11) NOT NULL,
  `username` varchar(100) DEFAULT 'Anonymous',
  `pet_id` int(11) NOT NULL,
  `pet_name` varchar(100) NOT NULL,
  `content` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `wall_posts`
--

INSERT INTO `wall_posts` (`id`, `username`, `pet_id`, `pet_name`, `content`, `image`, `created_at`) VALUES
(2, 'Anonymous', 2, 'Sky', 'das d sad as dsa d dsa', NULL, '2025-11-14 01:57:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registrations`
--
ALTER TABLE `registrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `wall_posts`
--
ALTER TABLE `wall_posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pet_id` (`pet_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `registrations`
--
ALTER TABLE `registrations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `wall_posts`
--
ALTER TABLE `wall_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `wall_posts`
--
ALTER TABLE `wall_posts`
  ADD CONSTRAINT `wall_posts_ibfk_1` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
