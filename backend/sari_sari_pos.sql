-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2026 at 11:17 AM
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
-- Database: `sari_sari_pos`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL DEFAULT 'Other',
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `category`, `price`, `cost`, `stock`, `created_at`) VALUES
(1, 'Lucky Me Pancit Canton', 'Noodles', 15.00, 10.00, 49, '2026-05-08 09:05:42'),
(2, 'Chippy BBQ', 'Snacks', 20.00, 14.00, 39, '2026-05-08 09:05:42'),
(3, 'Royal Tru-Orange 500ml', 'Drinks', 30.00, 22.00, 29, '2026-05-08 09:05:42'),
(4, 'Eden Cheese 165g', 'Dairy', 85.00, 65.00, 20, '2026-05-08 09:05:42'),
(5, 'Sky Flakes Crackers', 'Snacks', 12.00, 8.00, 59, '2026-05-08 09:05:42'),
(6, 'Milo Sachet 22g', 'Beverages', 12.00, 8.00, 165, '2026-05-08 09:05:42'),
(7, 'Tide Powder 55g', 'Household', 10.00, 7.00, 44, '2026-05-08 09:05:42'),
(8, 'Colgate 25ml', 'Personal Care', 18.00, 13.00, 34, '2026-05-08 09:05:42'),
(9, 'Marlboro Red', 'Tobacco', 150.00, 130.00, 25, '2026-05-08 09:05:42'),
(10, 'Alaska Evaporated Milk', 'Dairy', 28.00, 20.00, 30, '2026-05-08 09:05:42');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
