-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 29, 2025 at 12:35 AM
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
-- Database: `hometax_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `property_tax_receipts`
--

CREATE TABLE `property_tax_receipts` (
  `id` int(11) NOT NULL,
  `receipt_number` varchar(50) NOT NULL,
  `date` date NOT NULL,
  `received_from` varchar(100) NOT NULL,
  `owner` varchar(100) NOT NULL,
  `guardian_name` varchar(100) DEFAULT NULL,
  `mobile_number` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `peth_name` varchar(100) NOT NULL,
  `built_up_area` decimal(10,2) NOT NULL,
  `age_of_property` int(11) NOT NULL,
  `building_type` varchar(50) NOT NULL,
  `category_of_use` varchar(50) NOT NULL,
  `floor_level` varchar(50) NOT NULL,
  `base_tax_amount` decimal(10,2) NOT NULL,
  `fine_amount` decimal(10,2) DEFAULT 0.00,
  `total_amount` decimal(10,2) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `property_tax_receipts`
--
ALTER TABLE `property_tax_receipts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `receipt_number` (`receipt_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `property_tax_receipts`
--
ALTER TABLE `property_tax_receipts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
