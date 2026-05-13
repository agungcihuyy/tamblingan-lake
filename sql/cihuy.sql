-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 13, 2026 at 03:18 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cihuy`
--

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id_order` int NOT NULL,
  `user_id` int NOT NULL,
  `total` decimal(12,2) NOT NULL DEFAULT '0.00',
  `status` enum('pending','confirmed','done','cancelled') COLLATE utf8mb4_general_ci DEFAULT 'pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_detail`
--

CREATE TABLE `order_detail` (
  `id_detail` int NOT NULL,
  `order_id` int NOT NULL,
  `product_id` int NOT NULL,
  `qty` int NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id_product` int NOT NULL,
  `nama_product` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `kategori` enum('camping','food','drink') COLLATE utf8mb4_general_ci NOT NULL,
  `harga` decimal(10,2) NOT NULL,
  `stok` int DEFAULT '0',
  `gambar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `status` enum('available','soldout') COLLATE utf8mb4_general_ci DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id_product`, `nama_product`, `kategori`, `harga`, `stok`, `gambar`, `deskripsi`, `status`) VALUES
(1, 'Paket Solo Adventure', 'camping', '150000.00', 12, 'camp.jpg', 'Tent 1P, Sleeping Bag, Mat, Cookware, Stove', 'available'),
(2, 'Paket Couple Adventure', 'camping', '250000.00', 8, 'camp2.jpg', 'Tent 2P, Sleeping Bag x2, Stove, Portable Lamp', 'available'),
(3, 'Paket Family Camp', 'camping', '450000.00', 5, 'camp3.jpg', 'Tent 4P, Mat, Stove, Cooking Set, Lantern', 'available'),
(6, 'Sunrise Coffee', 'drink', '25000.00', 50, 'coffee.jpg', 'Fresh brewed arabica coffee from Bali Highlands', 'available'),
(7, 'Lemon Tea Ice', 'drink', '18000.00', 40, 'tea.jpg', 'Refreshing cold lemon tea', 'available'),
(8, 'Nasi Goreng Tamblingan', 'food', '45000.00', 25, 'nasgor.jpg', 'Special fried rice with Balinese spices', 'available'),
(9, 'Mie Goreng Campfire', 'food', '40000.00', 20, 'mie.jpg', 'Fried noodles served hot for campers', 'available');

-- --------------------------------------------------------

--
-- Table structure for table `reservation`
--

CREATE TABLE `reservation` (
  `id_reservation` int NOT NULL,
  `id_user` int DEFAULT NULL,
  `id_restaurant` int DEFAULT NULL,
  `tanggal` date DEFAULT NULL,
  `jam` time DEFAULT NULL,
  `jumlah_orang` int DEFAULT NULL,
  `harga_reservasi` decimal(12,2) NOT NULL DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `reservation`
--

INSERT INTO `reservation` (`id_reservation`, `id_user`, `id_restaurant`, `tanggal`, `jam`, `jumlah_orang`, `harga_reservasi`) VALUES
(8, 2, 1, '2026-05-13', '21:50:00', 1, '0.00'),
(9, 2, 1, '2026-05-13', '23:53:00', 1, '0.00'),
(10, 2, 1, '2026-05-14', '08:59:00', 1, '0.00'),
(11, 2, 1, '2026-05-13', '11:05:00', 1, '0.00'),
(12, 2, 0, '2026-05-20', '21:13:00', 2, '0.00'),
(13, 2, 0, '2026-05-14', '01:16:00', 1, '0.00'),
(14, 2, 1, '2026-05-13', '00:29:00', 1, '0.00'),
(15, 2, 1, '2026-05-13', '13:48:00', 1, '10000.00'),
(16, 2, 1, '2026-05-13', '01:49:00', 1, '10000.00'),
(17, 2, 1, '2026-05-13', '10:55:00', 1, '10000.00'),
(18, 2, 1, '2026-05-14', '22:56:00', 4, '40000.00'),
(19, 2, 1, '2026-05-13', '10:01:00', 1, '10000.00'),
(20, 2, 1, '2026-05-13', '12:11:00', 1, '48000.00'),
(21, 2, 1, '2026-05-13', '15:13:00', 2, '30000.00'),
(22, 2, 1, '2026-05-13', '14:16:00', 1, '15000.00'),
(23, 2, 1, '2026-05-20', '14:16:00', 1, '15000.00'),
(24, 2, 1, '2026-05-13', '15:19:00', 1, '98000.00'),
(25, 2, 1, '2026-05-22', '15:23:00', 2, '196000.00'),
(26, 2, 1, '2026-05-14', '14:23:00', 2, '196000.00'),
(27, 2, 1, '2026-05-13', '16:26:00', 2, '196000.00'),
(28, 2, 3, '2026-05-13', '16:37:00', 1, '102000.00'),
(29, 2, 1, '2026-05-13', '13:54:00', 1, '98000.00'),
(30, 3, 1, '2026-05-13', '17:52:00', 2, '196000.00'),
(31, 3, 2, '2026-05-12', '15:49:00', 2, '176000.00'),
(32, 3, 3, '2026-05-11', '04:52:00', 3, '306000.00'),
(33, 2, 1, '2026-05-14', '14:01:00', 1, '98000.00');

-- --------------------------------------------------------

--
-- Table structure for table `restaurants`
--

CREATE TABLE `restaurants` (
  `id_restaurant` int NOT NULL,
  `nama_restaurant` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `gambar` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `rating` decimal(2,1) DEFAULT NULL,
  `jarak` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jam_buka` time DEFAULT NULL,
  `jam_tutup` time DEFAULT NULL,
  `deskripsi` text COLLATE utf8mb4_general_ci,
  `menu1` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga1` int DEFAULT NULL,
  `menu2` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga2` int DEFAULT NULL,
  `menu3` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga3` int DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_general_ci DEFAULT 'Open'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `restaurants`
--

INSERT INTO `restaurants` (`id_restaurant`, `nama_restaurant`, `gambar`, `rating`, `jarak`, `jam_buka`, `jam_tutup`, `deskripsi`, `menu1`, `harga1`, `menu2`, `harga2`, `menu3`, `harga3`, `status`) VALUES
(1, 'Ulekan Munduk', 'ulekan1.jpg', '4.8', '1.2 KM', '08:00:00', '22:00:00', 'Restoran bernuansa alam pegunungan Munduk', 'Ayam Betutu Ulekan', 48000, 'Nasi Campur Bali', 35000, 'Es Daluman', 15000, 'Open'),
(2, 'Babi Guling Depot Betty 2', 'depot.jpg', '4.4', '31.7 KM', '06:00:00', '19:00:00', 'Warung babi guling legendaris dengan cita rasa khas Bali.', 'Babi Guling', 45000, 'Sate Babi', 25000, 'Lawar Bali', 18000, 'Open'),
(3, 'The Northview Bali', 'resto3.jpg', '4.6', '16 KM', '10:00:00', '18:00:00', 'Restoran dengan panorama pegunungan dan danau yang indah.', 'Nasi Genyol', 38000, 'Ayam Sambal Matah', 34000, 'Sate Lilit Ikan', 30000, 'Open');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `email` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `foto`) VALUES
(1, 'Baksowkwk', 'fadhilfirja09@gmail.com', '$2y$10$535x1X37acBP5Cz2vc2E3eD2/NVkXzhltAcXlVj2BEaf3ftOKiUkq', '1778409618_putih tamb.jpeg'),
(2, 'admin', 'agungpandu36@gmail.com', '$2y$10$oGF9REVCGWLperli6DJZMueaG.pK1qfk6MCA5KY.NpYLQhCRP/s/S', '1778638176_wallhaven-zpolro.jpg'),
(3, 'semangat wira', 'selingkuhan1@gmail.com', '$2y$10$TRSU61ecP3UBM0gtC.h4/Ozx.0exVofOuadiUaNZCHE6h04p5QFBG', 'wir.jpeg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id_order`),
  ADD KEY `fk_orders_user` (`user_id`);

--
-- Indexes for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `fk_detail_order` (`order_id`),
  ADD KEY `fk_detail_product` (`product_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id_product`);

--
-- Indexes for table `reservation`
--
ALTER TABLE `reservation`
  ADD PRIMARY KEY (`id_reservation`);

--
-- Indexes for table `restaurants`
--
ALTER TABLE `restaurants`
  ADD PRIMARY KEY (`id_restaurant`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id_order` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `order_detail`
--
ALTER TABLE `order_detail`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id_product` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `reservation`
--
ALTER TABLE `reservation`
  MODIFY `id_reservation` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT for table `restaurants`
--
ALTER TABLE `restaurants`
  MODIFY `id_restaurant` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `order_detail`
--
ALTER TABLE `order_detail`
  ADD CONSTRAINT `fk_detail_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id_order`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detail_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id_product`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
