<?php
require_once('config.php');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
CREATE TABLE IF NOT EXISTS `mesas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `numero_mesa` int(11) NOT NULL,
  `tipo` varchar(50) NOT NULL,
  `costo_por_hora` decimal(10,2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `mesas` (`id`, `numero_mesa`, `tipo`, `costo_por_hora`) VALUES
(1, 1, 'VIP', '80.00'),
(2, 2, 'Normal', '50.00'),
(3, 3, 'Normal', '50.00'),
(4, 4, 'Normal', '50.00'),
(5, 5, 'Normal', '50.00'),
(6, 6, 'Normal', '50.00')
ON DUPLICATE KEY UPDATE id=id;

CREATE TABLE IF NOT EXISTS `reservas` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `mesa_id` int(11) DEFAULT NULL,
  `hora_inicio` datetime DEFAULT NULL,
  `hora_fin` datetime DEFAULT NULL,
  `estado` enum('Iniciada','Finalizada') DEFAULT 'Iniciada',
  `total_pago` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`mesa_id`) REFERENCES `mesas` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($conn->multi_query($sql) === TRUE) {
    echo "Tablas 'mesas' y 'reservas' integradas correctamente en " . DB_NAME;
} else {
    echo "Error creando tablas: " . $conn->error;
}

$conn->close();
?>
