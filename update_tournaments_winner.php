<?php
require_once('config.php');

echo "Actualizando columna winner_id en tournaments para soportar equipos...<br>";

$sql = "ALTER TABLE `tournaments` MODIFY COLUMN `winner_id` VARCHAR(50) DEFAULT NULL";

if($conn->query($sql)){
    echo "✓ winner_id actualizado a VARCHAR(50) en tournaments<br>";
} else {
    echo "✗ Error: " . $conn->error . "<br>";
}

echo "<br><strong>Actualización completada!</strong>";
?>
