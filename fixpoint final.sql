-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 21, 2025 at 06:45 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `fixpoint`
--

-- --------------------------------------------------------

--
-- Table structure for table `company_profits`
--

CREATE TABLE `company_profits` (
  `profit_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `profit_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `technician_id` int(11) DEFAULT NULL,
  `rating` int(11) NOT NULL,
  `comments` text NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `request_id`, `user_id`, `technician_id`, `rating`, `comments`, `created_at`) VALUES
(1, 13, 1, 3, 5, 'this good', '2025-03-18 13:24:25'),
(2, 17, 1, NULL, 1, 'bad services', '2025-03-19 03:04:59'),
(3, 16, 1, 1, 2, 'ugly site', '2025-03-19 03:07:17');

-- --------------------------------------------------------

--
-- Table structure for table `job_completion`
--

CREATE TABLE `job_completion` (
  `jobdone_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `technician_id` int(11) NOT NULL,
  `completion_date` datetime NOT NULL,
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `job_completion`
--

INSERT INTO `job_completion` (`jobdone_id`, `request_id`, `technician_id`, `completion_date`, `image_path`) VALUES
(1, 9, 2, '2025-03-21 00:50:50', 'uploads/UGCR-510_top_2048x2048.jpg'),
(2, 9, 2, '2025-03-21 00:52:12', 'uploads/UGCR-510_top_2048x2048.jpg'),
(3, 16, 2, '2025-03-21 01:13:42', NULL),
(4, 7, 2, '2025-03-21 01:18:05', 'uploads/ref.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `message_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `sender_id` int(11) NOT NULL,
  `receiver_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `messages`
--

INSERT INTO `messages` (`message_id`, `request_id`, `sender_id`, `receiver_id`, `message`, `sent_at`) VALUES
(1, 1, 2, 1, 'sadada', '2025-03-17 14:54:53'),
(2, 1, 2, 1, 'sadada', '2025-03-17 14:54:55'),
(3, 1, 2, 1, 'sada', '2025-03-17 14:59:40'),
(4, 1, 2, 1, 'sdadasd', '2025-03-18 01:21:03'),
(5, 1, 2, 1, 'hello', '2025-03-18 01:21:17'),
(6, 1, 1, 1, 'hello', '2025-03-18 04:33:17'),
(7, 1, 2, 1, 'are you fine with the service', '2025-03-18 04:56:13'),
(8, 1, 1, 1, 'yes sir', '2025-03-18 04:56:21'),
(9, 10, 2, 1, 'hello', '2025-03-18 05:11:39'),
(10, 14, 1, 1, 'sorry sir', '2025-03-18 19:13:40');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `payment_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_status` enum('Pending','Completed') DEFAULT 'Pending',
  `payment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `payment_method` varchar(50) NOT NULL DEFAULT 'Cash'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`payment_id`, `request_id`, `user_id`, `amount`, `payment_status`, `payment_date`, `payment_method`) VALUES
(1, 10, 1, 1000.00, 'Completed', '2025-03-11 06:45:09', 'Cash'),
(2, 11, 1, 800.00, 'Completed', '2025-03-11 07:15:53', 'Cash'),
(3, 12, 1, 1000.00, 'Completed', '2025-03-11 00:47:32', 'Cash'),
(4, 13, 1, 500.00, 'Completed', '2025-03-11 00:47:48', 'Cash'),
(5, 14, 1, 1800.00, 'Completed', '2025-03-11 00:53:48', 'Online'),
(6, 15, 1, 1200.00, 'Completed', '2025-03-12 03:48:28', 'Cash'),
(7, 16, 1, 1000.00, 'Completed', '2025-03-13 09:13:27', 'Cash'),
(8, 17, 1, 1200.00, 'Completed', '2025-03-13 09:21:41', 'Cash'),
(9, 18, 5, 1000.00, 'Completed', '2025-03-18 17:15:31', 'Cash'),
(10, 19, 5, 1200.00, 'Completed', '2025-03-18 19:52:02', 'Online'),
(11, 20, 5, 1200.00, 'Completed', '2025-03-18 19:56:25', 'Online'),
(12, 21, 5, 1000.00, '', '2025-03-21 13:18:47', 'Cash'),
(13, 22, 5, 1800.00, '', '2025-03-21 16:50:50', 'Cash'),
(14, 23, 5, 1000.00, '', '2025-03-21 16:56:56', 'Cash');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `services_id` int(11) NOT NULL,
  `appliances` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `appliance_size` enum('Small','Medium','Large') NOT NULL DEFAULT 'Medium'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`services_id`, `appliances`, `description`, `img_url`, `created_at`, `updated_at`, `appliance_size`) VALUES
(1, 'Aircon', 'Air conditioner repair and maintenance services.', 'aircon.jpg', '2025-03-05 05:56:44', '2025-03-18 17:15:34', 'Medium'),
(2, 'Refrigerator', 'Refrigerator repair and cooling system checks.', 'ref.jpg', '2025-03-05 05:56:44', '2025-03-21 16:57:44', 'Medium'),
(3, 'Washing Machine', 'Washing machine repair and drum servicing.', 'wash.jpg', '2025-03-05 05:56:44', '2025-03-21 16:59:32', 'Medium'),
(4, 'Oven', 'Oven heating element replacement and cleaning.', 'oven.jpg', '2025-03-05 05:56:44', '2025-03-21 17:01:14', 'Medium'),
(5, 'Dishwasher', 'Dishwasher repair, drain cleaning, and maintenance.', 'dish.jpg', '2025-03-05 05:56:44', '2025-03-21 17:02:13', 'Medium'),
(6, 'Microwave', 'Microwave repair, magnetron replacement, and power issues.', 'microwave.jpg', '2025-03-05 05:56:44', '2025-03-21 17:05:10', 'Medium'),
(7, 'Television', 'TV screen and circuit repair.', 'television.jpg', '2025-03-05 05:56:44', '2025-03-21 17:05:21', 'Medium'),
(8, 'Electric Fan', 'Electric fan motor repair and blade cleaning.', 'fan.jpg', '2025-03-05 05:56:44', '2025-03-21 17:05:35', 'Medium'),
(9, 'Electric Stove', 'heating, and cooking stove', 'stove.jpg', '2025-03-05 05:56:44', '2025-03-21 17:07:36', 'Medium'),
(10, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:20:32', '2025-03-21 17:20:32', 'Medium'),
(11, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:21:01', '2025-03-21 17:21:01', 'Medium'),
(12, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:21:13', '2025-03-21 17:21:13', 'Medium'),
(13, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:21:54', '2025-03-21 17:21:54', 'Medium'),
(14, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:22:02', '2025-03-21 17:22:02', 'Medium'),
(15, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:22:47', '2025-03-21 17:22:47', 'Medium'),
(16, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:23:32', '2025-03-21 17:23:32', 'Medium'),
(17, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:26:03', '2025-03-21 17:26:03', 'Medium'),
(18, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:27:29', '2025-03-21 17:27:29', 'Medium'),
(19, 'Coffee Maker', 'A coffee maker is a kitchen appliance used to brew coffee quickly and efficiently.', NULL, '2025-03-21 17:27:55', '2025-03-21 17:27:55', 'Medium');

-- --------------------------------------------------------

--
-- Table structure for table `service_assignments`
--

CREATE TABLE `service_assignments` (
  `assignment_id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `technician_id` int(11) NOT NULL,
  `assigned_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('Pending','In Progress','Completed') DEFAULT 'Pending',
  `completion_date` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_assignments`
--

INSERT INTO `service_assignments` (`assignment_id`, `request_id`, `technician_id`, `assigned_at`, `status`, `completion_date`) VALUES
(1, 1, 1, '2025-03-11 00:30:26', 'Completed', NULL),
(2, 2, 1, '2025-03-11 00:30:36', 'Completed', NULL),
(3, 3, 1, '2025-03-11 00:31:31', 'Completed', NULL),
(4, 4, 1, '2025-03-11 00:33:29', 'Completed', NULL),
(5, 6, 1, '2025-03-11 00:35:41', 'Completed', NULL),
(6, 5, 6, '2025-03-11 00:36:11', 'Completed', NULL),
(7, 7, 1, '2025-03-11 00:37:32', 'Completed', NULL),
(8, 10, 2, '2025-03-11 06:37:00', 'Pending', NULL),
(9, 15, 7, '2025-03-12 10:48:54', 'Completed', NULL),
(10, 14, 3, '2025-03-12 10:48:59', 'Completed', NULL),
(11, 11, 1, '2025-03-12 10:49:05', 'Completed', NULL),
(12, 13, 3, '2025-03-12 10:51:36', 'Completed', NULL),
(13, 8, 1, '2025-03-13 16:22:15', 'Completed', NULL),
(14, 9, 1, '2025-03-13 16:22:18', 'Completed', NULL),
(15, 16, 1, '2025-03-13 16:22:22', 'Completed', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `request_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `services_id` int(11) DEFAULT NULL,
  `appliances` enum('Aircon','Refrigerator','Washing Machine','Oven','Television','Electric Fan','Other') DEFAULT NULL,
  `service_type` enum('Repair','Clean','Install') DEFAULT NULL,
  `description` text DEFAULT NULL,
  `request_date` datetime DEFAULT current_timestamp(),
  `status` enum('Pending','In Progress','Completed','Cancelled') DEFAULT 'Pending',
  `location` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `img_url` varchar(255) DEFAULT NULL,
  `schedule` datetime DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `appliance_size` enum('Small','Medium','Large') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`request_id`, `user_id`, `services_id`, `appliances`, `service_type`, `description`, `request_date`, `status`, `location`, `contact_number`, `img_url`, `schedule`, `price`, `appliance_size`) VALUES
(1, 1, 1, 'Aircon', 'Clean', '123', '2025-03-05 14:02:28', 'Completed', '1234', '12341', 'uploads/133834536296073018.jpg', '2025-03-12 11:41:00', 0.00, 'Small'),
(2, 1, 1, 'Aircon', 'Repair', '1234', '2025-03-10 20:36:48', 'Completed', 'taguig', '2345234523', 'uploads/133834536296073018.jpg', NULL, 0.00, 'Small'),
(3, 1, 1, 'Aircon', 'Repair', '1234', '2025-03-10 20:40:33', 'Completed', '1324', '1234', 'uploads/133834536296073018.jpg', NULL, 0.00, 'Small'),
(4, 1, 1, 'Aircon', 'Repair', '134', '2025-03-10 20:40:42', 'Completed', '1234', '1234', 'uploads/133834536296073018.jpg', NULL, 0.00, 'Small'),
(5, 1, 1, 'Aircon', 'Clean', '1231', '2025-03-11 08:28:12', 'Completed', '1234', '134', 'uploads/133834536296073018.jpg', NULL, 0.00, 'Small'),
(6, 1, 6, '', 'Install', '1234', '2025-03-11 08:28:23', 'Completed', '1234', '134', 'uploads/133834536296073018.jpg', NULL, 0.00, 'Small'),
(7, 1, 1, 'Aircon', 'Clean', '123', '2025-03-11 08:37:15', 'Completed', '123', '123', 'uploads/133834536296073018.jpg', NULL, 0.00, 'Small'),
(8, 1, 1, 'Aircon', 'Repair', '123', '2025-03-11 14:23:12', 'Completed', 'taguig', '1243123412341', 'uploads/133834536296073018.jpg', NULL, 1500.00, 'Medium'),
(9, 1, 1, 'Aircon', 'Repair', 'EDE', '2025-03-11 14:24:35', 'Completed', 'taguig', '132123', 'uploads/133834536296073018.jpg', NULL, 2000.00, 'Large'),
(10, 1, 2, 'Refrigerator', 'Repair', '123', '2025-03-11 14:35:25', 'Pending', '12', '123', 'uploads/133834536296073018.jpg', '2025-03-12 14:37:00', 1000.00, 'Small'),
(11, 1, 1, 'Aircon', 'Clean', '123', '2025-03-11 15:15:45', 'Completed', '12', '123', 'uploads/133834536296073018.jpg', NULL, 800.00, 'Medium'),
(12, 1, 1, 'Aircon', 'Repair', 'w546', '2025-03-11 15:19:37', 'Pending', '456', '4657', 'uploads/133834536296073018.jpg', NULL, 1000.00, 'Small'),
(13, 1, 3, 'Washing Machine', 'Clean', 'wrw', '2025-03-11 15:21:43', 'Completed', 'wer', '0', 'uploads/133834536296073018.jpg', NULL, 500.00, 'Small'),
(14, 1, 3, 'Washing Machine', 'Install', '1234', '2025-03-11 15:50:42', 'Completed', '1234', '1234', 'uploads/133834536296073018.jpg', NULL, 1800.00, 'Medium'),
(15, 1, 7, 'Television', 'Clean', 'qwe', '2025-03-12 18:48:24', 'Completed', 'qwer', '0', 'uploads/133834536296073018.jpg', '2025-03-21 18:49:00', 1200.00, 'Large'),
(16, 1, 1, 'Aircon', 'Repair', '123', '2025-03-14 00:10:11', 'Completed', '123', '123', 'uploads/133834536296073018.jpg', NULL, 1000.00, 'Small'),
(17, 1, 6, '', 'Install', '123', '2025-03-14 00:21:37', 'Pending', '123', '1234123', 'uploads/133834536296073018.jpg', NULL, 1200.00, 'Small'),
(18, 5, 1, 'Aircon', 'Repair', 'not cooling', '2025-03-19 08:15:14', 'Pending', 'Tanyag', '97767456645', 'uploads/northern lights.png', NULL, 1000.00, 'Small'),
(19, 5, 8, 'Electric Fan', 'Clean', 'Not working', '2025-03-19 10:23:39', 'Pending', 'Seoul, Korea', '97767456645', 'uploads/northern lights.png', NULL, 1200.00, 'Large'),
(20, 5, 1, 'Aircon', 'Install', 'Install', '2025-03-19 10:53:12', 'Pending', 'Tanyag', '964363532', 'uploads/northern lights.png', NULL, 1200.00, 'Small'),
(21, 5, 1, 'Aircon', 'Repair', 'not cooling', '2025-03-21 21:18:47', 'Pending', 'Tanyag', '924765232', 'uploads/northern lights.png', NULL, 1000.00, 'Small'),
(22, 5, 5, '', 'Install', 'Too heavy', '2025-03-22 00:50:50', 'Pending', 'Tanyag', '924765232', 'uploads/northern lights.png', NULL, 1800.00, 'Medium'),
(23, 5, 2, 'Refrigerator', 'Repair', 'not working', '2025-03-22 00:56:56', 'Pending', 'Seoul, Korea', '964363532', 'uploads/ref.jpg', NULL, 1000.00, 'Small');

-- --------------------------------------------------------

--
-- Table structure for table `technicians`
--

CREATE TABLE `technicians` (
  `technician_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL DEFAULT 2,
  `name` varchar(255) NOT NULL,
  `status` enum('Available','Busy') DEFAULT 'Available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `technicians`
--

INSERT INTO `technicians` (`technician_id`, `user_id`, `name`, `status`, `created_at`) VALUES
(1, 2, 'Aircon Technician', 'Available', '2025-03-10 12:18:24'),
(2, 2, 'Refrigerator Technician', 'Available', '2025-03-10 12:18:24'),
(3, 2, 'Washing Machine Technician', 'Available', '2025-03-10 12:18:24'),
(4, 2, 'Oven Technician', 'Available', '2025-03-10 12:18:24'),
(5, 2, 'Dishwasher Technician', 'Available', '2025-03-10 12:18:24'),
(6, 2, 'Microwave Technician', 'Available', '2025-03-10 12:18:24'),
(7, 2, 'Television Technician', 'Available', '2025-03-10 12:18:24'),
(8, 2, 'Electric Fan Technician', 'Available', '2025-03-10 12:18:24');

-- --------------------------------------------------------

--
-- Table structure for table `technician_salaries`
--

CREATE TABLE `technician_salaries` (
  `salary_id` int(11) NOT NULL,
  `technician_id` int(11) NOT NULL,
  `total_jobs` int(11) DEFAULT 0,
  `salary_amount` decimal(10,2) DEFAULT 0.00,
  `commission_amount` decimal(10,2) DEFAULT 0.00,
  `total_earnings` decimal(10,2) DEFAULT 0.00,
  `salary_date` date NOT NULL,
  `payment_status` enum('Pending','Paid') NOT NULL DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `technician_salaries`
--

INSERT INTO `technician_salaries` (`salary_id`, `technician_id`, `total_jobs`, `salary_amount`, `commission_amount`, `total_earnings`, `salary_date`, `payment_status`) VALUES
(1, 1, 10, 750.00, 240.00, 4740.00, '2025-03-19', 'Pending'),
(2, 2, 0, 750.00, 0.00, 0.00, '2025-03-19', 'Pending'),
(3, 3, 2, 750.00, 690.00, 1440.00, '2025-03-19', 'Paid'),
(4, 4, 0, 750.00, 0.00, 750.00, '2025-03-19', 'Paid'),
(5, 5, 0, 0.00, 0.00, 0.00, '2025-03-19', 'Pending'),
(6, 6, 0, 750.00, 0.00, 0.00, '2025-03-19', 'Pending'),
(7, 7, 1, 1000.00, 360.00, 1360.00, '2025-03-19', 'Paid'),
(8, 8, 0, 0.00, 0.00, 0.00, '2025-03-19', 'Pending');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `location` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `img_path` varchar(255) DEFAULT NULL,
  `role` enum('admin','technician','user') NOT NULL DEFAULT 'user',
  `status` enum('activated','deactivated') NOT NULL DEFAULT 'activated',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `contact`, `location`, `email`, `password_hash`, `img_path`, `role`, `status`, `created_at`) VALUES
(1, 'lance', '9983273323', 'Tanyag', 'lance1@gmail.com', '$2y$10$E2yBFdv.7ZpwkFY3bAkngeURl590MebtGfS2LcOQs8QIOMDjtR9hm', 'uploads/lance.jpg', 'user', 'activated', '2025-03-05 05:57:04'),
(2, 'technician', '', '', 'technician@gmail.com', '$2y$10$p3PWI1zr4xh2fwXqyidD4O2AwcR5YKnooxL6ZxlCbCdHC.vRQA0u6', 'uploads/67c7e97324e82_133834536296073018.jpg', 'technician', 'activated', '2025-03-05 06:04:35'),
(3, 'admin', '', '', 'admin@gmail.com', '$2y$10$rQFqdCp.Y.NRPPukBMM4m..aYfPNhKRfeSqob05cqXkfxcEIAtHYC', 'uploads/67c982e23026f_133834536296073018.jpg', 'admin', 'activated', '2025-03-06 11:11:30'),
(5, 'Thea', '024993748242', 'Seoul, Korea', 'thea@gmail.com', '$2y$10$QOyVYrgWdzeW2Cus/5f8F.bJd8okBKlNN11g.FNBNIg0QcruasUnq', 'uploads/67d9cb3088900_gnda.jpg', 'user', 'activated', '2025-03-18 19:36:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `company_profits`
--
ALTER TABLE `company_profits`
  ADD PRIMARY KEY (`profit_id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD UNIQUE KEY `request_id` (`request_id`);

--
-- Indexes for table `job_completion`
--
ALTER TABLE `job_completion`
  ADD PRIMARY KEY (`jobdone_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `technician_id` (`technician_id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`message_id`),
  ADD KEY `request_id` (`request_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`payment_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`services_id`);

--
-- Indexes for table `service_assignments`
--
ALTER TABLE `service_assignments`
  ADD PRIMARY KEY (`assignment_id`),
  ADD KEY `request_id` (`request_id`),
  ADD KEY `technician_id` (`technician_id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`request_id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `services_id` (`services_id`);

--
-- Indexes for table `technicians`
--
ALTER TABLE `technicians`
  ADD PRIMARY KEY (`technician_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `technician_salaries`
--
ALTER TABLE `technician_salaries`
  ADD PRIMARY KEY (`salary_id`),
  ADD UNIQUE KEY `unique_salary` (`technician_id`,`salary_date`),
  ADD UNIQUE KEY `technician_id` (`technician_id`,`salary_date`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `company_profits`
--
ALTER TABLE `company_profits`
  MODIFY `profit_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `job_completion`
--
ALTER TABLE `job_completion`
  MODIFY `jobdone_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `message_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `payment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `services_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `service_assignments`
--
ALTER TABLE `service_assignments`
  MODIFY `assignment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `request_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `technicians`
--
ALTER TABLE `technicians`
  MODIFY `technician_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `technician_salaries`
--
ALTER TABLE `technician_salaries`
  MODIFY `salary_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `company_profits`
--
ALTER TABLE `company_profits`
  ADD CONSTRAINT `company_profits_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`request_id`) ON DELETE CASCADE;

--
-- Constraints for table `job_completion`
--
ALTER TABLE `job_completion`
  ADD CONSTRAINT `job_completion_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`request_id`),
  ADD CONSTRAINT `job_completion_ibfk_2` FOREIGN KEY (`technician_id`) REFERENCES `users` (`user_id`);

--
-- Constraints for table `messages`
--
ALTER TABLE `messages`
  ADD CONSTRAINT `messages_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`request_id`) ON DELETE CASCADE;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`request_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `payments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `service_assignments`
--
ALTER TABLE `service_assignments`
  ADD CONSTRAINT `service_assignments_ibfk_1` FOREIGN KEY (`request_id`) REFERENCES `service_requests` (`request_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `service_assignments_ibfk_2` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`technician_id`) ON DELETE CASCADE;

--
-- Constraints for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD CONSTRAINT `service_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `service_requests_ibfk_2` FOREIGN KEY (`services_id`) REFERENCES `services` (`services_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `technicians`
--
ALTER TABLE `technicians`
  ADD CONSTRAINT `technicians_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `technician_salaries`
--
ALTER TABLE `technician_salaries`
  ADD CONSTRAINT `fk_salary_technician` FOREIGN KEY (`technician_id`) REFERENCES `technicians` (`technician_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
