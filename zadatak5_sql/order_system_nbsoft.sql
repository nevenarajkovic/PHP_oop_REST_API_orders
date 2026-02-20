-- phpMyAdmin SQL Dump - radjeno u phpMyAdmin
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Feb 15, 2026 at 08:21 PM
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
-- Database: `order_system_nbsoft`
--





-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(11) NOT NULL,
  `firstname` varchar(50) NOT NULL,
  `lastname` varchar(50) NOT NULL,
  `phone` varchar(50) DEFAULT NULL,
  `email` varchar(64) DEFAULT NULL, --UNIQUE
  `dateCreate` datetime DEFAULT current_timestamp(),
  `dateEdit` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `firstname`, `lastname`, `phone`, `email`, `dateCreate`, `dateEdit`) VALUES
(1, 'Nevena', 'Rajkovic', '060111111', 'nevena.rajkovic@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(2, 'Igor', 'Grba', '060222222', 'igor.grba@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(3, 'Slavica', 'Rajkovic', '060333333', 'slavica.rajkovic@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(4, 'Anastasija', 'Maksimovic', '060444444', 'anastasija.maksimovic@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(5, 'Julije', 'Cezar', '060555555', 'julije.cezar@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(6, 'Tomislav', 'Pesic', '060666666', 'tomislav.pesic@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(7, 'Anka', 'Pavlovic', '060777777', 'anka.pavlovic@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22'),
(8, 'Maksim', 'Gorki', '060888888', 'maksim.gorki@gmail.com', '2026-02-15 20:01:22', '2026-02-15 20:01:22');

-- --------------------------------------------------------

--
-- Table structure for table `order`
--

CREATE TABLE `order` (
  `id` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `value` decimal(10,2) DEFAULT 0.00,
  `dateCreate` datetime DEFAULT current_timestamp(),
  `dateEdit` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order`
--

INSERT INTO `order` (`id`, `userId`, `value`, `dateCreate`, `dateEdit`) VALUES
(1, 1, 0.00, '2026-02-14 20:09:02', '2026-02-15 20:09:02'),
(2, 2, 0.00, '2026-02-13 20:09:02', '2026-02-15 20:09:02'),
(3, 3, 0.00, '2026-02-10 20:09:02', '2026-02-15 20:09:02'),
(4, 4, 0.00, '2026-02-12 20:09:02', '2026-02-15 20:09:02'),
(5, 5, 0.00, '2026-02-05 20:09:02', '2026-02-15 20:09:02'),
(6, 6, 0.00, '2026-02-14 20:09:02', '2026-02-15 20:09:02'),
(7, 7, 0.00, '2026-02-08 20:09:02', '2026-02-15 20:09:02'),
(8, 8, 0.00, '2026-02-13 20:09:02', '2026-02-15 20:09:02');

-- --------------------------------------------------------

--
-- Table structure for table `orderitem`
--

CREATE TABLE `orderitem` (
  `id` int(11) NOT NULL,
  `orderId` int(11) NOT NULL,
  `value` decimal(10,2) NOT NULL,
  `productId` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orderitem`
--

INSERT INTO `orderitem` (`id`, `orderId`, `value`, `productId`) VALUES
(1, 1, 2500.00, 1),
(2, 1, 9500.00, 3),
(3, 2, 3200.00, 4),
(4, 2, 4200.00, 7),
(5, 3, 45000.00, 6),
(6, 4, 6000.00, 2),
(7, 4, 800.00, 9),
(8, 5, 5000.00, 10),
(9, 6, 3500.00, 5),
(10, 6, 1200.00, 8),
(11, 7, 9500.00, 3),
(12, 8, 2500.00, 1);

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `name`, `price`) VALUES
(1, 'Sportska majica', 2500.00),
(2, 'Trenerka', 6000.00),
(3, 'Patike za trcanje', 9500.00),
(4, 'Fudbalska lopta', 3200.00),
(5, 'Kosarkaska lopta', 3500.00),
(6, 'Bicikl', 45000.00),
(7, 'Sportski ranac', 4200.00),
(8, 'Stucne', 1200.00),
(9, 'Sportske carape', 800.00),
(10, 'Dres', 5000.00);


--
-- Indexes for table `order`
--
ALTER TABLE `order`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_order_user` (`userId`);

--
-- Indexes for table `orderitem`
--
ALTER TABLE `orderitem`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_orderitem_order` (`orderId`),
  ADD KEY `fk_orderitem_product` (`productId`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `order`
--
ALTER TABLE `order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `orderitem`
--
ALTER TABLE `orderitem`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `order`
--
ALTER TABLE `order`
  ADD CONSTRAINT `fk_order_user` FOREIGN KEY (`userId`) REFERENCES `user` (`id`);

--
-- Constraints for table `orderitem`
--
ALTER TABLE `orderitem`
  ADD CONSTRAINT `fk_orderitem_order` FOREIGN KEY (`orderId`) REFERENCES `order` (`id`),
  ADD CONSTRAINT `fk_orderitem_product` FOREIGN KEY (`productId`) REFERENCES `product` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
