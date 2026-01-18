-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql108.ezyro.com
-- Generation Time: Sep 17, 2024 at 03:30 PM
-- Server version: 10.6.19-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ezyro_37061082_billar`
--

-- --------------------------------------------------------

--
-- Table structure for table `mesas`
--

CREATE TABLE `mesas` (
  `id` int(11) NOT NULL,
  `numero_mesa` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `costo_por_hora` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_general_ci;

--
-- Dumping data for table `mesas`
--

INSERT INTO `mesas` (`id`, `numero_mesa`, `tipo`, `costo_por_hora`) VALUES
(1, 1, 'Normal', '50.00'),
(2, 2, 'Normal', '50.00'),
(3, 3, 'Normal', '50.00'),
(4, 4, 'Normal', '50.00'),
(5, 5, 'Normal', '50.00'),
(6, 6, 'VIP', '80.00');

-- --------------------------------------------------------

--
-- Table structure for table `reservas`
--

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL,
  `mesa_id` int(11) DEFAULT NULL,
  `hora_inicio` datetime DEFAULT NULL,
  `hora_fin` datetime DEFAULT NULL,
  `estado` enum('Iniciada','Finalizada') DEFAULT 'Iniciada',
  `total_pago` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin2 COLLATE=latin2_general_ci;

--
-- Dumping data for table `reservas`
--

INSERT INTO `reservas` (`id`, `mesa_id`, `hora_inicio`, `hora_fin`, `estado`, `total_pago`) VALUES
(21, 1, '2024-09-13 13:39:39', '2024-09-13 13:41:01', 'Finalizada', '0.83'),
(22, 2, '2024-09-13 13:39:52', '2024-09-13 13:41:40', 'Finalizada', '0.83'),
(23, 3, '2024-09-13 13:39:53', '2024-09-13 13:41:31', 'Finalizada', '0.83'),
(24, 4, '2024-09-13 13:39:54', '2024-09-13 13:40:13', 'Finalizada', '0.00'),
(25, 6, '2024-09-13 13:41:27', '2024-09-13 13:41:38', 'Finalizada', '0.00'),
(26, 6, '2024-09-13 13:44:10', '2024-09-13 13:44:23', 'Finalizada', '0.00'),
(27, 6, '2024-09-13 13:44:27', '2024-09-13 13:44:28', 'Finalizada', '0.00'),
(28, 6, '2024-09-13 13:46:39', '2024-09-13 13:46:47', 'Finalizada', '0.00'),
(29, 4, '2024-09-13 13:47:44', '2024-09-13 13:47:47', 'Finalizada', '0.00'),
(30, 4, '2024-09-13 13:47:55', '2024-09-13 13:50:26', 'Finalizada', '1.67'),
(31, 1, '2024-09-13 13:50:05', '2024-09-13 13:50:09', 'Finalizada', '0.00'),
(32, 2, '2024-09-13 13:50:30', '2024-09-13 13:50:32', 'Finalizada', '0.00'),
(33, 1, '2024-09-13 13:51:24', '2024-09-13 13:51:41', 'Finalizada', '0.00'),
(34, 4, '2024-09-13 13:51:26', '2024-09-13 13:51:32', 'Finalizada', '0.00'),
(35, 2, '2024-09-13 13:51:28', '2024-09-13 13:51:38', 'Finalizada', '0.00'),
(36, 3, '2024-09-13 13:51:28', '2024-09-13 13:51:45', 'Finalizada', '0.00'),
(37, 5, '2024-09-13 13:51:29', '2024-09-13 13:51:36', 'Finalizada', '0.00'),
(38, 6, '2024-09-13 13:51:30', '2024-09-13 13:51:43', 'Finalizada', '0.00'),
(39, 1, '2024-09-13 13:54:24', '2024-09-13 14:09:24', 'Finalizada', '12.50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `mesas`
--
ALTER TABLE `mesas`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reservas`
--
ALTER TABLE `reservas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mesa_id` (`mesa_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `mesas`
--
ALTER TABLE `mesas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `reservas`
--
ALTER TABLE `reservas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reservas`
--
ALTER TABLE `reservas`
  ADD CONSTRAINT `reservas_ibfk_1` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
