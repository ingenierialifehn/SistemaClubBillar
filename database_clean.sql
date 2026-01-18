-- Billares La Republica - Clean Database Script
-- Generated for Docker/New Installation
-- Contains: Structure for all modules + Base Data (Products, Categories, Users, Tables)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

--
-- Database: `billares_inventario`
--

-- --------------------------------------------------------

-- Table: `category_list`
DROP TABLE IF EXISTS `category_list`;
CREATE TABLE `category_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(30) NOT NULL,
  `delete_flag` int(2) NOT NULL DEFAULT 0,
  `status` int(2) NOT NULL DEFAULT 1,
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `description` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

INSERT INTO `category_list` (`id`, `name`, `delete_flag`, `status`, `description`) VALUES
(1, 'Bebidas', 0, 1, 'Refrescos y Cervezas'),
(2, 'Churros', 0, 1, 'Snacks y Boquitas'),
(3, 'Sopas Instantaneas', 0, 1, 'Sopas alimenticias'),
(4, 'Cigarros', 0, 1, 'Tabaco y derivados');

-- --------------------------------------------------------

-- Table: `menu_list` (Products)
DROP TABLE IF EXISTS `menu_list`;
CREATE TABLE `menu_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `name` varchar(100) NOT NULL,
  `description` varchar(100) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `delete_flag` int(2) NOT NULL DEFAULT 0,
  `category_id` int(11) NOT NULL,
  `code` varchar(50) DEFAULT NULL,
  `status` int(2) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- Sample Base Products (From current list)
INSERT INTO `menu_list` (`id`, `name`, `price`, `stock`, `category_id`, `code`, `status`) VALUES
(1, 'Salva Vida', '25.00', 0, 1, '001', 1),
(2, 'Imperial', '25.00', 0, 1, '002', 1),
(3, 'Corona', '80.00', 0, 1, '003', 1),
(4, 'Ultra', '45.00', 0, 1, '004', 1),
(5, 'Zambos', '12.00', 0, 2, '005', 1),
(6, 'Belmont Rojo', '5.00', 0, 4, '006', 1);

-- --------------------------------------------------------

-- Table: `users`
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `firstname` varchar(30) NOT NULL,
  `middlename` varchar(30) DEFAULT NULL,
  `lastname` varchar(30) NOT NULL,
  `username` varchar(30) NOT NULL,
  `password` varchar(100) NOT NULL,
  `type` tinyint(2) NOT NULL DEFAULT 2 COMMENT '1=SuperAdmin, 2=Admin',
  `avatar` varchar(255) DEFAULT NULL,
  `permissions` text DEFAULT NULL,
  `date_added` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_updated` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- Default User: SuperAdmin (demo / demo) - Password is '4b67deeb9aba04a5b54632ad19934f26' (demo)
INSERT INTO `users` (`id`, `firstname`, `lastname`, `username`, `password`, `type`) VALUES
(1, 'Super', 'Administrador', 'admin', '0192023a7bbd73250516f069df18b500', 1);

-- --------------------------------------------------------

-- Table: `mesas` (Tables)
DROP TABLE IF EXISTS `mesas`;
CREATE TABLE `mesas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero_mesa` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `costo_por_hora` decimal(10,2) NOT NULL,
  `estado` varchar(50) DEFAULT 'Disponible',
  `descripcion` varchar(100) DEFAULT 'Mesa Profesional',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mesas` (`id`, `numero_mesa`, `tipo`, `costo_por_hora`, `estado`, `descripcion`) VALUES
(1, 1, 'VIP', '80.00', 'Disponible', 'Mesa Profesional VIP'),
(2, 2, 'Normal', '50.00', 'Disponible', 'Mesa Profesional'),
(3, 3, 'Normal', '50.00', 'Disponible', 'Mesa Profesional'),
(4, 4, 'Normal', '50.00', 'Disponible', 'Mesa Profesional'),
(5, 5, 'Normal', '50.00', 'Disponible', 'Mesa Profesional'),
(6, 6, 'Normal', '50.00', 'Disponible', 'Mesa Profesional');

-- --------------------------------------------------------

-- Table: `order_list` (Orders)
DROP TABLE IF EXISTS `order_list`;
CREATE TABLE `order_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(30) DEFAULT NULL,
  `code` varchar(100) NOT NULL,
  `queue` varchar(100) DEFAULT NULL,
  `cliente` varchar(250) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `tendered_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(2) NOT NULL DEFAULT 0 COMMENT '0=Open, 1=Paid',
  `user_id` int(11) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- Table: `order_items` (Order Details)
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `order_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_order` FOREIGN KEY (`order_id`) REFERENCES `order_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- --------------------------------------------------------

-- Table: `purchase_list` (Purchases)
DROP TABLE IF EXISTS `purchase_list`;
CREATE TABLE `purchase_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `code` varchar(100) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `remarks` text DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- Table: `purchase_items`
DROP TABLE IF EXISTS `purchase_items`;
CREATE TABLE `purchase_items` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `purchase_id` int(11) NOT NULL,
  `menu_id` int(11) NOT NULL,
  `cost` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `unit` varchar(50) DEFAULT NULL,
  `conversion` int(11) DEFAULT 1,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_purchase` FOREIGN KEY (`purchase_id`) REFERENCES `purchase_list` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

-- --------------------------------------------------------

-- Table: `supplier_list`
DROP TABLE IF EXISTS `supplier_list`;
CREATE TABLE `supplier_list` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `contact_person` varchar(255) DEFAULT NULL,
  `contact` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` tinyint(2) NOT NULL DEFAULT 1,
  `delete_flag` tinyint(2) NOT NULL DEFAULT 0,
  `date_created` datetime DEFAULT CURRENT_TIMESTAMP,
  `date_updated` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table: `reservas` (Reservations)
DROP TABLE IF EXISTS `reservas`;
CREATE TABLE `reservas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mesa_id` int(11) DEFAULT NULL,
  `hora_inicio` datetime DEFAULT NULL,
  `hora_fin` datetime DEFAULT NULL,
  `estado` enum('Iniciada','Finalizada') DEFAULT 'Iniciada',
  `total_pago` decimal(10,2) DEFAULT NULL,
  `estado_pausa` enum('Activa','Pausada') DEFAULT 'Activa',
  `tiempo_pausado` int(11) DEFAULT 0,
  `ultima_pausa` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_mesa` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

-- Table: `pausas_reserva`
DROP TABLE IF EXISTS `pausas_reserva`;
CREATE TABLE `pausas_reserva` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reserva_id` int(11) NOT NULL,
  `hora_inicio_pausa` datetime NOT NULL,
  `hora_fin_pausa` datetime DEFAULT NULL,
  `duracion_segundos` int(11) DEFAULT 0,
  `motivo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reserva_id` (`reserva_id`),
  CONSTRAINT `fk_pausa_reserva` FOREIGN KEY (`reserva_id`) REFERENCES `reservas` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

-- Table: `configuraciones`
DROP TABLE IF EXISTS `configuraciones`;
CREATE TABLE `configuraciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(50) NOT NULL,
  `valor` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `configuraciones` (clave, valor) VALUES ('moneda', 'L.'), ('nombre_negocio', 'Billares La Republica');

-- --------------------------------------------------------

-- Table: `system_info`
DROP TABLE IF EXISTS `system_info`;
CREATE TABLE `system_info` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `meta_field` varchar(100) NOT NULL,
  `meta_value` text NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_spanish_ci;

INSERT INTO `system_info` (`meta_field`, `meta_value`) VALUES
('name', 'Billares La Republica'),
('short_name', 'BillarApp'),
('logo', 'uploads/billareslarepublica.png'),
('user_avatar', 'uploads/avatars/1.png');

-- --------------------------------------------------------

-- Tournament Tables
DROP TABLE IF EXISTS `tournament_matches`;
DROP TABLE IF EXISTS `tournament_inscriptions`;
DROP TABLE IF EXISTS `tournament_players`;
DROP TABLE IF EXISTS `tournaments`;

CREATE TABLE `tournaments` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) NOT NULL,
  `player_count` int(10) NOT NULL,
  `modality` varchar(50) NOT NULL,
  `type` varchar(50) NOT NULL DEFAULT 'Single Elimination',
  `status` tinyint(4) NOT NULL DEFAULT 0,
  `winner_id` int(30) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tournament_players` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) NOT NULL,
  `department` varchar(250) NOT NULL,
  `club` varchar(250) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tournament_inscriptions` (
  `tournament_id` int(30) NOT NULL,
  `player_id` int(30) NOT NULL,
  `seed` int(10) DEFAULT NULL,
  PRIMARY KEY (`tournament_id`, `player_id`),
  FOREIGN KEY (`tournament_id`) REFERENCES `tournaments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`player_id`) REFERENCES `tournament_players`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE `tournament_matches` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `tournament_id` int(30) NOT NULL,
  `match_round` int(10) NOT NULL,
  `match_index` int(10) NOT NULL,
  `player1_id` int(30) DEFAULT NULL,
  `player2_id` int(30) DEFAULT NULL,
  `score1` int(10) NOT NULL DEFAULT 0,
  `score2` int(10) NOT NULL DEFAULT 0,
  `winner_id` int(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`tournament_id`) REFERENCES `tournaments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
