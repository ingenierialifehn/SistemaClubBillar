<?php
require_once('config.php');

/**
 * Función para añadir una columna si no existe (compatible con MySQL/MariaDB antiguos)
 */
function addColumnIfNotExists($conn, $table, $column, $definition) {
    $check = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$column'");
    if($check->num_rows == 0) {
        $sql = "ALTER TABLE `$table` ADD COLUMN `$column` $definition";
        if($conn->query($sql)) {
            echo "Columna '$column' añadida a '$table'.<br>";
        } else {
            echo "Error al añadir '$column' a '$table': " . $conn->error . "<br>";
        }
    } else {
        echo "La columna '$column' ya existe en '$table'.<br>";
    }
}

echo "<h3>Iniciando Migración de Base de Datos...</h3>";

// 1. Columnas y Tabla de Pausa en Reservas
addColumnIfNotExists($conn, 'reservas', 'estado_pausa', "enum('Activa','Pausada') DEFAULT 'Activa'");
addColumnIfNotExists($conn, 'reservas', 'tiempo_pausado', "int(11) DEFAULT 0");
addColumnIfNotExists($conn, 'reservas', 'ultima_pausa', "datetime DEFAULT NULL");

$sql_pausas_table = "CREATE TABLE IF NOT EXISTS `pausas_reserva` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reserva_id` int(11) NOT NULL,
  `hora_inicio_pausa` datetime NOT NULL,
  `hora_fin_pausa` datetime DEFAULT NULL,
  `duracion_segundos` int(11) DEFAULT 0,
  `motivo` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reserva_id` (`reserva_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if($conn->query($sql_pausas_table)) {
    echo "Tabla 'pausas_reserva' verificada/creada correctamente.<br>";
} else {
    echo "Error al crear tabla 'pausas_reserva': " . $conn->error . "<br>";
}

// 2. Columnas en Mesas
addColumnIfNotExists($conn, 'mesas', 'estado', "varchar(50) DEFAULT 'Disponible'");
addColumnIfNotExists($conn, 'mesas', 'descripcion', "varchar(100) DEFAULT 'Mesa Profesional'");

// 3. Tabla de Configuraciones del Marcador
$sql_config_table = "CREATE TABLE IF NOT EXISTS `configuraciones` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(50) NOT NULL,
  `valor` text DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `clave` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";

if($conn->query($sql_config_table)) {
    echo "Tabla 'configuraciones' verificada/creada correctamente.<br>";
} else {
    echo "Error al crear tabla 'configuraciones': " . $conn->error . "<br>";
}

// 4. Insertar configuración por defecto if not exists
$conn->query("INSERT IGNORE INTO `configuraciones` (clave, valor) VALUES ('moneda', 'L.'), ('nombre_negocio', 'Billares La Republica')");

// 5. Tabla de Proveedores
$conn->query("CREATE TABLE IF NOT EXISTS `supplier_list` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// 6. Columna de Permisos en Usuarios
addColumnIfNotExists($conn, 'users', 'permissions', "text DEFAULT NULL");

// 7. Columnas faltantes en order_list
addColumnIfNotExists($conn, 'order_list', 'order_id', "int(30) DEFAULT NULL");
addColumnIfNotExists($conn, 'order_list', 'queue', "varchar(100) DEFAULT NULL");

echo "<br><strong>Proceso de migración finalizado con éxito.</strong>";
?>
