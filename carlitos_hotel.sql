-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2025 at 06:29 AM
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
-- Database: `carlitos_hotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `guest_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `guests` int(11) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `status` enum('pending','confirmed','checked-in','checked-out','cancelled') DEFAULT 'pending',
  `special_requests` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `guest_name`, `email`, `phone`, `room_id`, `check_in`, `check_out`, `guests`, `total_amount`, `status`, `special_requests`, `created_at`) VALUES
(1, 'ysean napoles', 'penafielliezl9999@gmail.com', '09677726912', 5, '2025-12-04', '2025-12-11', 20, 2450.00, 'confirmed', 'asda', '2025-12-03 02:31:10');

-- --------------------------------------------------------

--
-- Table structure for table `menu_items`
--

CREATE TABLE `menu_items` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `category` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `available` tinyint(1) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `menu_items`
--

INSERT INTO `menu_items` (`id`, `name`, `category`, `description`, `price`, `image`, `available`, `created_at`) VALUES
(1, 'Classic Breakfast', 'Breakfast', 'Eggs, bacon, toast, and coffee', 12.99, 'breakfast.jpg', 1, '2025-12-03 02:17:37'),
(2, 'Continental Breakfast', 'Breakfast', 'Pastries, fruits, yogurt, and juice', 9.99, 'continental.jpg', 1, '2025-12-03 02:17:37'),
(3, 'Grilled Steak', 'Main Course', 'Premium ribeye steak with vegetables', 28.99, 'steak.jpg', 1, '2025-12-03 02:17:37'),
(4, 'Chicken Alfredo', 'Main Course', 'Creamy pasta with grilled chicken', 18.99, 'alfredo.jpg', 1, '2025-12-03 02:17:37'),
(5, 'Caesar Salad', 'Appetizer', 'Fresh romaine lettuce with Caesar dressing', 8.99, 'salad.jpg', 1, '2025-12-03 02:17:37'),
(6, 'Seafood Platter', 'Main Course', 'Fresh seafood selection with garlic butter', 32.99, 'seafood.jpg', 1, '2025-12-03 02:17:37'),
(7, 'Chocolate Cake', 'Dessert', 'Rich chocolate cake with vanilla ice cream', 7.99, 'cake.jpg', 1, '2025-12-03 02:17:37'),
(8, 'Fresh Fruit Bowl', 'Dessert', 'Seasonal fresh fruits', 6.99, 'fruits.jpg', 1, '2025-12-03 02:17:37'),
(9, 'House Wine', 'Beverages', 'Red or white wine selection', 8.99, 'wine.jpg', 1, '2025-12-03 02:17:37'),
(10, 'Fresh Juice', 'Beverages', 'Orange, apple, or mixed berries', 4.99, 'juice.jpg', 1, '2025-12-03 02:17:37'),
(11, 'ysean', 'Dessert', '213131', 123131.00, '692fa8cf30e27_EXISTINGCONTEXT.png', 1, '2025-12-03 03:04:47');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `room_number` varchar(10) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `capacity` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` enum('available','occupied','maintenance') DEFAULT 'available',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `room_number`, `room_type`, `capacity`, `price`, `image`, `description`, `status`, `created_at`) VALUES
(1, '101', 'Standard Single', 1, 80.00, '692fb7b26fc02_584775631_2034658204023162_117374861487017925_n.jpg', 'Cozy single room with comfortable bed and basic amenities', 'available', '2025-12-03 02:17:37'),
(2, '102', 'Standard Double', 2, 120.00, 'room2.jpg', 'Spacious double room with queen-size bed', 'available', '2025-12-03 02:17:37'),
(3, '201', 'Deluxe Suite', 3, 200.00, 'room3.jpg', 'Luxurious suite with separate living area and premium amenities', 'available', '2025-12-03 02:17:37'),
(4, '202', 'Family Room', 4, 180.00, 'room4.jpg', 'Large family room with two double beds', 'available', '2025-12-03 02:17:37'),
(5, '301', 'Presidential Suite', 4, 350.00, 'room5.jpg', 'Our finest suite with breathtaking views and exclusive services', 'available', '2025-12-03 02:17:37'),
(6, '302', 'Executive Room', 2, 150.00, 'room6.jpg', 'Modern executive room perfect for business travelers', 'available', '2025-12-03 02:17:37');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `room_id` (`room_id`);

--
-- Indexes for table `menu_items`
--
ALTER TABLE `menu_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `room_number` (`room_number`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menu_items`
--
ALTER TABLE `menu_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `bookings`
--
ALTER TABLE `bookings`
  ADD CONSTRAINT `bookings_ibfk_1` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
