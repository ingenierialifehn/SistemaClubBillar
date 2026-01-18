-- Billares La Republica - Mesas & Reservas Clean Script
-- Solo incluye la estructura y datos de las mesas, limpiando las reservas.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;

DROP TABLE IF EXISTS `reservas`;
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

CREATE TABLE `reservas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mesa_id` int(11) DEFAULT NULL,
  `hora_inicio` datetime DEFAULT NULL,
  `hora_fin` datetime DEFAULT NULL,
  `estado` enum('Iniciada','Finalizada') DEFAULT 'Iniciada',
  `total_pago` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_mesa_clean` FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

COMMIT;
