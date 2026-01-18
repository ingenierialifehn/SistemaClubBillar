<?php
require_once('config.php');

echo "Actualizando estructura de tournament_matches para soportar equipos...<br>";

// Change player1_id, player2_id, and winner_id to VARCHAR to support 'team_X' format
$sql1 = "ALTER TABLE `tournament_matches` MODIFY COLUMN `player1_id` VARCHAR(50) DEFAULT NULL";
$sql2 = "ALTER TABLE `tournament_matches` MODIFY COLUMN `player2_id` VARCHAR(50) DEFAULT NULL";
$sql3 = "ALTER TABLE `tournament_matches` MODIFY COLUMN `winner_id` VARCHAR(50) DEFAULT NULL";

if($conn->query($sql1)){
    echo "✓ player1_id actualizado a VARCHAR(50)<br>";
} else {
    echo "✗ Error en player1_id: " . $conn->error . "<br>";
}

if($conn->query($sql2)){
    echo "✓ player2_id actualizado a VARCHAR(50)<br>";
} else {
    echo "✗ Error en player2_id: " . $conn->error . "<br>";
}

if($conn->query($sql3)){
    echo "✓ winner_id actualizado a VARCHAR(50)<br>";
} else {
    echo "✗ Error en winner_id: " . $conn->error . "<br>";
}

echo "<br><strong>Actualización completada!</strong><br>";
echo "Ahora puedes generar brackets para torneos de Duos.";
?>
