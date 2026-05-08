-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 08, 2026 at 12:28 PM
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
(3, 'Royal Tru-Orange 500ml', 'Drinks', 30.00, 22.00, 17, '2026-05-08 09:05:42'),
(4, 'Eden Cheese 165g', 'Dairy', 85.00, 65.00, 18, '2026-05-08 09:05:42'),
(5, 'Sky Flakes Crackers', 'Snacks', 12.00, 8.00, 50, '2026-05-08 09:05:42'),
(6, 'Milo Sachet 22g', 'Beverages', 12.00, 8.00, -3434, '2026-05-08 09:05:42'),
(7, 'Tide Powder 55g', 'Household', 10.00, 7.00, 41, '2026-05-08 09:05:42'),
(8, 'Colgate 25ml', 'Personal Care', 18.00, 13.00, 33, '2026-05-08 09:05:42'),
(9, 'Marlboro Red', 'Tobacco', 150.00, 130.00, 21, '2026-05-08 09:05:42'),
(10, 'Alaska Evaporated Milk', 'Dairy', 28.00, 20.00, 30, '2026-05-08 09:05:42');

-- --------------------------------------------------------

--
-- Table structure for table `transactions`
--

CREATE TABLE `transactions` (
  `id` int(11) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `cash` decimal(10,2) NOT NULL,
  `change` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transactions`
--

INSERT INTO `transactions` (`id`, `total`, `cash`, `change`, `created_at`) VALUES
(1, 105.00, 5656656.00, 5656551.00, '2026-05-08 09:07:46'),
(2, 409.00, 700.00, 291.00, '2026-05-08 09:31:48'),
(3, 757.00, 3434.00, 2677.00, '2026-05-08 09:33:55'),
(4, 120.00, 677.00, 557.00, '2026-05-08 09:35:22'),
(5, 28280.00, 66666.00, 38386.00, '2026-05-08 09:51:42');

-- --------------------------------------------------------

--
-- Table structure for table `transaction_items`
--

CREATE TABLE `transaction_items` (
  `id` int(11) NOT NULL,
  `transaction_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `qty` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `transaction_items`
--

INSERT INTO `transaction_items` (`id`, `transaction_id`, `product_id`, `product_name`, `price`, `cost`, `qty`) VALUES
(1, 1, 7, 'Tide Powder 55g', 10.00, 7.00, 1),
(2, 1, 3, 'Royal Tru-Orange 500ml', 30.00, 22.00, 1),
(3, 1, 5, 'Sky Flakes Crackers', 12.00, 8.00, 1),
(4, 1, 2, 'Chippy BBQ', 20.00, 14.00, 1),
(5, 1, 8, 'Colgate 25ml', 18.00, 13.00, 1),
(6, 1, 1, 'Lucky Me Pancit Canton', 15.00, 10.00, 1),
(7, 2, 4, 'Eden Cheese 165g', 85.00, 65.00, 1),
(8, 2, 3, 'Royal Tru-Orange 500ml', 30.00, 22.00, 8),
(9, 2, 5, 'Sky Flakes Crackers', 12.00, 8.00, 7),
(10, 3, 8, 'Colgate 25ml', 18.00, 13.00, 1),
(11, 3, 4, 'Eden Cheese 165g', 85.00, 65.00, 1),
(12, 3, 3, 'Royal Tru-Orange 500ml', 30.00, 22.00, 1),
(13, 3, 5, 'Sky Flakes Crackers', 12.00, 8.00, 2),
(14, 3, 9, 'Marlboro Red', 150.00, 130.00, 4),
(15, 4, 3, 'Royal Tru-Orange 500ml', 30.00, 22.00, 3),
(16, 4, 7, 'Tide Powder 55g', 10.00, 7.00, 3),
(17, 5, 12, '5565', 5656.00, 5656.00, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transactions`
--
ALTER TABLE `transactions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `transaction_id` (`transaction_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `transactions`
--
ALTER TABLE `transactions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `transaction_items`
--
ALTER TABLE `transaction_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `transaction_items`
--
ALTER TABLE `transaction_items`
  ADD CONSTRAINT `transaction_items_ibfk_1` FOREIGN KEY (`transaction_id`) REFERENCES `transactions` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
