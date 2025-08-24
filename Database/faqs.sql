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
-- Table structure for table `faqs`
--

CREATE TABLE `faqs` (
  `id` int(11) NOT NULL,
  `question` varchar(255) NOT NULL,
  `answer` text DEFAULT NULL,
  `category` varchar(50) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL,
  `is_active` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faqs`
--

INSERT INTO `faqs` (`id`, `question`, `answer`, `category`, `user_name`, `user_email`, `is_active`, `created_at`) VALUES
(2, 'What is property tax?', 'Property tax is a levy on property that the owner is required to pay to the local government. The tax is based on the value of the owned property, including land and buildings.', 'General', 'John Smith', 'john.smith@example.com', 1, '2025-03-28 23:15:21'),
(3, 'How often do I need to pay property taxes?', 'Property taxes are typically paid annually, but some jurisdictions may allow or require semi-annual or quarterly payments. Check with your local tax authority for specific due dates.', 'Payment', 'Sarah Johnson', 'sarah.j@example.com', 1, '2025-03-28 23:15:21'),
(4, 'Can I deduct property taxes on my federal income tax return?', 'Yes, if you itemize deductions on your federal income tax return, you can generally deduct property taxes you pay on your primary residence and any other real estate you own, up to certain limits.', 'Deductions', 'Mike Brown', 'mike.brown@example.com', 1, '2025-03-28 23:15:21'),
(5, 'What happens if I don\'t pay my property taxes?', 'Failure to pay property taxes can result in penalties, interest charges, and eventually a tax lien on your property. In extreme cases, the government may foreclose on the property.', 'Payment', 'Lisa Wong', 'lisa.w@example.com', 1, '2025-03-28 23:15:21'),
(6, 'How is my property tax calculated?', 'Property tax is typically calculated by multiplying the assessed value of your property by the local tax rate (mill rate). The assessed value is usually a percentage of the market value.', 'Calculation', 'David Miller', 'david.m@example.com', 1, '2025-03-28 23:15:21'),
(7, 'Can I appeal my property tax assessment?', 'Yes, most jurisdictions have a process for appealing your property tax assessment if you believe it\'s too high. You\'ll typically need to provide evidence such as recent comparable sales or an independent appraisal.', 'Assessment', 'Emily Davis', 'emily.d@example.com', 1, '2025-03-28 23:15:21'),
(8, 'Are there any property tax exemptions available?', 'Many areas offer exemptions for certain groups like seniors, veterans, disabled persons, or for specific uses like homestead exemptions. Check with your local tax assessor\'s office for available exemptions.', 'Exemptions', 'Robert Wilson', 'robert.w@example.com', 1, '2025-03-28 23:15:21'),
(9, 'How can I pay my property taxes online?', 'Many local governments now offer online payment options through their official websites. You may need your property ID or tax bill number to make a payment.', 'Payment', 'Jennifer Lee', 'jennifer.l@example.com', 1, '2025-03-28 23:15:21'),
(10, 'Do I pay property taxes if I have a mortgage?', 'If you have a mortgage, your lender may collect property taxes as part of your monthly payment and pay them on your behalf through an escrow account. Check your mortgage statement or contact your lender to confirm.', 'Mortgage', 'Thomas Clark', 'thomas.c@example.com', 1, '2025-03-28 23:15:21'),
(11, 'What\'s the difference between assessed value and market value?', 'Assessed value is the value placed on your property by the tax assessor for tax purposes, which is often lower than market value. Market value is what your property would likely sell for in the current real estate market.', 'Assessment', 'Amanda Taylor', 'amanda.t@example.com', 1, '2025-03-28 23:15:21'),
(12, 'ertw', 'erwtre', 'property', 'Mahesh', 'imaheshdarekar@gmail.com', 1, '2025-03-28 23:26:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `faqs`
--
ALTER TABLE `faqs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `faqs`
--
ALTER TABLE `faqs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
