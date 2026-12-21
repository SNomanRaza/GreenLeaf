-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 21, 2026 at 10:50 AM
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
-- Database: `greenleaf`
--
CREATE DATABASE IF NOT EXISTS `greenleaf` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `greenleaf`;

-- --------------------------------------------------------

--
-- Table structure for table `plants`
--

CREATE TABLE `plants` (
  `id` int(11) NOT NULL,
  `plant_name` varchar(100) NOT NULL,
  `botanical_name` varchar(100) NOT NULL,
  `plant_category` varchar(100) NOT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `available_quantity` int(11) NOT NULL,
  `sunlight_requirement` varchar(100) NOT NULL,
  `watering_frequency` varchar(100) NOT NULL,
  `supplier_email` varchar(100) NOT NULL,
  `added_date` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `plants`
--

INSERT INTO `plants` (`id`, `plant_name`, `botanical_name`, `plant_category`, `selling_price`, `available_quantity`, `sunlight_requirement`, `watering_frequency`, `supplier_email`, `added_date`) VALUES
(1, 'Aloe Vera', 'Aloe barbadensis miller', 'Succulent', 150.00, 25, 'Full Sun', 'Once a week', 'supplier1@greenleaf.com', '2026-01-10'),
(2, 'Rose', 'Rosa indica', 'Flowering', 200.00, 40, 'Full Sun', 'Daily', 'supplier2@greenleaf.com', '2026-02-05'),
(3, 'Money Plant', 'Epipremnum aureum', 'Indoor', 120.00, 60, 'Indirect Light', 'Twice a week', 'supplier3@greenleaf.com', '2026-03-12'),
(4, 'Tulsi', 'Ocimum tenuiflorum', 'Medicinal', 80.00, 50, 'Full Sun', 'Daily', 'supplier4@greenleaf.com', '2026-04-01');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `dob` date NOT NULL,
  `address` text NOT NULL,
  `city` varchar(50) NOT NULL,
  `account_type` enum('Customer','Staff') NOT NULL,
  `preferred_contact` enum('Email','Phone','SMS') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `dob`, `address`, `city`, `account_type`, `preferred_contact`) VALUES
(1, 'Noman', 'noman@gmail.com', '$2y$10$swaRjWd0bMe9EXuQJFFR9uh30B4.IRJp87YvbC.yeMXF.GpZqBfli', '9137777125', '2017-07-21', 'Borivali East', 'Mumbai', 'Customer', 'Email'),
(2, 'Raza', 'raza@gmail.com', '$2y$10$EzIvn4w2pwQlw23iK/mZh.w5oTZz2VEpxQZU6tF0qjkwFQ/PoMYVO', '9874563210', '2015-06-21', 'Kandivali mumbai', 'Mumbai', 'Staff', 'SMS'),
(4, 'Demo', 'demo@gmail.com', '$2y$10$7/jwYRkIV9wXX0IywBpx6.sf2LbnpRYhj.0r.K1dYmckQfm4JQnLy', '9999999999', '2000-01-01', 'test addr', 'Mumbai', 'Customer', 'Email');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `plants`
--
ALTER TABLE `plants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `plants`
--
ALTER TABLE `plants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
