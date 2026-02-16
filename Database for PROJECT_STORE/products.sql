-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 18, 2025 at 10:58 AM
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
-- Database: `project_store`
--

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `description`, `price`, `image_url`, `category_id`, `created_at`) VALUES
(1, 'VGA (การ์ดจอ) GIGABYTE GEFORCE RTX 4060 GAMING OC - 8GB GDDR6 (rev.1.0) (GV-N4060GAMING OC-8GD)', NULL, 11790.00, 'products/1.png', 8, '2025-04-15 05:22:52'),
(2, 'MAINBOARD (เมนบอร์ด)(AM5) GIGABYTE X870 AORUS ELITE WIFI7 (REV.1.1)', NULL, 12490.00, 'products/2.png', 7, '2025-04-15 05:24:24'),
(3, 'NOTEBOOK (โน้ตบุ๊ค) GIGABYTE G6 KF-73TH893KH i7-13700H', NULL, 33990.00, 'products/3.png', 5, '2025-04-15 05:52:18'),
(4, 'Notebook HP Victus 16-r1265TX (Mica Silver)', NULL, 39490.00, 'products/4.png', 5, '2025-04-15 05:52:18'),
(5, 'CPU (ซีพียู) AMD AM4 RYZEN 5 5600 3.5GHz 6C 12T', NULL, 3690.00, 'products/5.png', 4, '2025-04-15 05:52:18'),
(6, 'CPU (ซีพียู) AMD AM5 RYZEN 5 9600X 3.9GHz 6C 12T (3Y)', NULL, 9990.00, 'products/6.png', 4, '2025-04-15 05:52:18'),
(7, 'MONITOR (จอมอนิเตอร์) LG ULTRAGEAR 27GS50F-B - 27 VA FHD 180Hz', NULL, 4390.00, 'products/7.png', 9, '2025-04-15 05:52:18'),
(8, 'MONITOR (จอมอนิเตอร์) LG ULTRAGEAR 27GS60F-B - 27 IPS FHD 180Hz', NULL, 4950.00, 'products/8.png', 9, '2025-04-15 05:52:18'),
(9, 'MONITOR (จอมอนิเตอร์) MSI MAG 275QF - 27 RAPID IPS 2K 180Hz', NULL, 6890.00, 'products/9.png', 9, '2025-04-15 05:52:18'),
(10, 'MAINBOARD (เมนบอร์ด)(AM5) MSI MPG X870E CARBON WIFI', NULL, 18200.00, 'products/10.png', 7, '2025-04-15 05:52:18'),
(11, 'VGA GIGABYTE RADEON RX 6500XT EAGLE - 4GB GDDR6 (REV. 1.0)', NULL, 4850.00, 'products/11.png', 8, '2025-04-15 05:52:18'),
(12, 'MAINBOARD (AM5) ASUS ROG STRIX B850-A GAMING WIFI DDR5', NULL, 11490.00, 'products/12.png', 7, '2025-04-15 05:52:18'),
(13, 'MAINBOARD (1851) ASUS ROG STRIX B860-F GAMING WIFI DDR5', NULL, 12000.00, 'products/13.png', 7, '2025-04-15 05:52:18'),
(14, 'MAINBOARD (1851) ASUS ROG MAXIMUS Z890 APEX DDR5', NULL, 26200.00, 'products/14.png', 7, '2025-04-15 05:52:18'),
(15, 'ASUS ROG Ally X RC72LA-NH011W (90NV00F1-M001H0) Black', NULL, 29990.00, 'products/15.png', 6, '2025-04-15 05:52:18'),
(16, 'Notebook Asus ROG Strix Scar 18 G835LW-SA023W (Off Black)', NULL, 149990.00, 'products/16.png', 5, '2025-04-15 05:52:18'),
(17, 'CPU INTEL CORE ULTRA 9 285 LGA 1851', NULL, 21590.00, 'products/17.png', 4, '2025-04-15 05:52:18'),
(18, 'CPU INTEL CORE ULTRA 7 265KF LGA 1851', NULL, 12590.00, 'products/18.png', 4, '2025-04-15 05:52:18'),
(19, 'RAM DDR5(6800) 32GB (16GBX2) KINGSTON FURY BEAST RGB WHITE (KF568C34BWAK2-32)', NULL, 7290.00, 'products/19.png', 3, '2025-04-15 05:52:18'),
(20, 'RAM DDR5(6400) 32GB (16GBX2) KINGSTON FURY BEAST RGB (KF564C32BBAK2-32)', NULL, 4990.00, 'products/20.png', 3, '2025-04-15 05:52:18'),
(21, 'RAM DDR5(4800) 8GB KINGSTON FURY BEAST RGB (KF548C38BBA-8)', NULL, 1250.00, 'products/21.png', 3, '2025-04-15 05:52:18'),
(22, 'WIRELESS/BLUETOOTH KEYBOARD AJAZZ AK872 MOUNTAIN MIST - RED SWITCH', NULL, 650.00, 'products/22.png', 2, '2025-04-15 05:52:18'),
(23, 'KEYBOARD AJAZZ AK681 SUMMER RED - RED SWITCH', NULL, 599.00, 'products/23.png', 2, '2025-04-15 05:52:18'),
(24, 'WIRELESS/BLUETOOTH KEYBOARD AJAZZ AK820PRO MOUNTAIN MIST GT - GIFT SWITCH', NULL, 2290.00, 'products/24.png', 2, '2025-04-15 05:52:18'),
(25, 'MOUSE WIRELESS AJAZZ AJ179 (WHITE)', NULL, 890.00, 'products/25.png', 1, '2025-04-15 05:52:18'),
(26, 'MOUSE WIRELESS AJAZZ AJ159P (BLACK)', NULL, 990.00, 'products/26.png', 1, '2025-04-15 05:52:18'),
(27, 'MOUSE WIRELESS AJAZZ AJ159 APEX (SNOW WHITE)', NULL, 1990.00, 'products/27.png', 1, '2025-04-15 05:52:18');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
