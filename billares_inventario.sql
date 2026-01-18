-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Sep 20, 2024 at 09:58 PM
-- Server version: 11.3.0-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `billares_inventario`
--

-- --------------------------------------------------------

--
-- Table structure for table `category_list`
--

CREATE TABLE `category_list` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `delete_flag` int(2) NOT NULL,
  `status` int(2) NOT NULL,
  `date_created` datetime DEFAULT NULL,
  `description` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Dumping data for table `category_list`
--

INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `date_created`, `description`) VALUES
(11, 'Bebidas', 0, 1, NULL, 'Refrescos y Cervezas'),
(12, 'Churros', 0, 1, NULL, 'Churros\r\n'),
(13, 'Sopas Instantaneas', 0, 1, NULL, 'Sopas'),
(14, 'Cigarros', 0, 1, NULL, 'Cigarros');

-- --------------------------------------------------------

--
-- Table structure for table `customer_list`
--

CREATE TABLE `customer_list` (
  `id` int(10) NOT NULL,
  `fistname` varchar(40) NOT NULL,
  `middlename` varchar(40) NOT NULL,
  `lastname` varchar(40) NOT NULL,
  `gender` varchar(40) NOT NULL,
  `contact` varchar(40) NOT NULL,
  `email` varchar(40) NOT NULL,
  `status` int(10) NOT NULL,
  `avatar` longblob NOT NULL,
  `login_type` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `facturacion`
--

CREATE TABLE `facturacion` (
  `id` int(10) NOT NULL,
  `fecha` datetime DEFAULT current_timestamp(),
  `rango_inicial` bigint(255) NOT NULL,
  `rango_final` bigint(255) NOT NULL,
  `numero_factura` bigint(255) NOT NULL,
  `status` int(2) NOT NULL,
  `delete_flag` int(2) NOT NULL,
  `fecha_expiracion` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Dumping data for table `facturacion`
--

INSERT INTO `facturacion` (`id`, `fecha`, `rango_inicial`, `rango_final`, `numero_factura`, `status`, `delete_flag`, `fecha_expiracion`) VALUES
(19, '2022-10-14 17:34:10', 1, 1000, 12, 0, 0, '2022-12-31'),
(20, '2023-06-23 20:53:40', 125, 300, 125, 0, 0, '2023-06-23');

-- --------------------------------------------------------

--
-- Table structure for table `menu_list`
--

CREATE TABLE `menu_list` (
  `id` int(2) NOT NULL,
  `date_created` datetime DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `price` decimal(5,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `delete_flag` int(2) NOT NULL,
  `category_id` int(2) NOT NULL,
  `code` int(2) NOT NULL,
  `status` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Dumping data for table `menu_list`
--

INSERT INTO `menu_list` (`id`, `date_created`, `name`, `description`, `price`, `stock`, `delete_flag`, `category_id`, `code`, `status`) VALUES
(16, NULL, 'Salva Vida', '', '30.00', 50, 0, 11, 1, 1),
(17, NULL, 'Imperial', '', '30.00', 47, 0, 11, 2, 1),
(18, NULL, 'Corona', '', '80.00', 47, 0, 11, 3, 1),
(19, NULL, 'Michelob Ulra', '', '45.00', 44, 0, 11, 4, 1),
(20, NULL, 'Zambos Chicharrones', '', '12.00', 50, 0, 12, 5, 1),
(21, NULL, 'Sopa Issima', '', '20.00', 49, 0, 13, 6, 1),
(22, NULL, 'Belmont Rojo', '', '5.00', 78, 0, 14, 7, 1),
(23, NULL, 'Belmont Verde', '', '6.00', 84, 0, 14, 8, 1),
(24, NULL, 'Raptor', 'adsfafd', '25.00', 89, 0, 11, 9, 1),
(25, NULL, 'Marinero', 'afdasf', '15.00', 100, 0, 11, 10, 1),
(26, NULL, 'Barena', '', '35.00', 100, 0, 11, 11, 1),
(27, NULL, 'Coors Light', '', '45.00', 100, 0, 11, 12, 1),
(28, NULL, 'Miller Lite', '', '45.00', 1000, 0, 11, 13, 1);

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) NOT NULL,
  `order_id` int(10) NOT NULL,
  `price` decimal(5,2) NOT NULL,
  `quantity` int(10) NOT NULL,
  `menu_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `order_list`
--

CREATE TABLE `order_list` (
  `id` int(10) NOT NULL,
  `order_id` int(10) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `code` varchar(100) NOT NULL,
  `queue` int(10) NOT NULL,
  `user_id` int(10) NOT NULL,
  `status` int(10) NOT NULL,
  `tendered_amount` decimal(5,2) NOT NULL,
  `total_amount` decimal(5,2) NOT NULL,
  `cliente` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `submenu_list`
--

CREATE TABLE `submenu_list` (
  `id` int(2) NOT NULL,
  `date_created` datetime NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `description` varchar(100) NOT NULL,
  `price` decimal(5,2) NOT NULL,
  `delete_flag` int(2) NOT NULL,
  `category_id` int(2) NOT NULL,
  `code` int(2) NOT NULL,
  `status` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `system_info`
--

CREATE TABLE `system_info` (
  `id` int(11) NOT NULL,
  `name` varchar(30) NOT NULL,
  `short_name` varchar(15) NOT NULL,
  `meta_field` varchar(100) NOT NULL,
  `meta_value` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Dumping data for table `system_info`
--

INSERT INTO `system_info` (`id`, `name`, `short_name`, `meta_field`, `meta_value`) VALUES
(1, 'RestauranteIL App', 'RestauranteIL', '3.png', 'billareslarepublica.png'),
(4, '', '', 'name', 'Billares La RepÃºblica'),
(5, '', '', 'short_name', 'BillaresLaRepublica');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `firstname` varchar(30) NOT NULL,
  `middlename` varchar(30) NOT NULL,
  `lastname` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `date_updated` date DEFAULT NULL,
  `avatar` varchar(100) NOT NULL,
  `type` varchar(15) NOT NULL,
  `date_added` date DEFAULT NULL,
  `login_type` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `firstname`, `middlename`, `lastname`, `username`, `password`, `date_updated`, `avatar`, `type`, `date_added`, `login_type`) VALUES
(1, 'Fernando', 'Fernando', 'Caceres', 'demo', '03011991', '2022-09-14', 'C:\\xamppp\\htdocs\\AplicacionesJFCC\\restaurante-pedidos\\uploads\\avatars\\7.png', '1', NULL, 2);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category_list`
--
ALTER TABLE `category_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_list`
--
ALTER TABLE `customer_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `facturacion`
--
ALTER TABLE `facturacion`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menu_list`
--
ALTER TABLE `menu_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `order_list`
--
ALTER TABLE `order_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `submenu_list`
--
ALTER TABLE `submenu_list`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `system_info`
--
ALTER TABLE `system_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category_list`
--
ALTER TABLE `category_list`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `customer_list`
--
ALTER TABLE `customer_list`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `facturacion`
--
ALTER TABLE `facturacion`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `menu_list`
--
ALTER TABLE `menu_list`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=509;

--
-- AUTO_INCREMENT for table `order_list`
--
ALTER TABLE `order_list`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=207;

--
-- AUTO_INCREMENT for table `submenu_list`
--
ALTER TABLE `submenu_list`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `system_info`
--
ALTER TABLE `system_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
