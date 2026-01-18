<?php
require_once('initialize.php');
require_once('classes/DBConnection.php');

$db = new DBConnection();
$conn = $db->conn;

// Obtener jugadores locales
$players = $conn->query("SELECT * FROM `tournament_players`")->fetch_all(MYSQLI_ASSOC);

$script = "<?php\n";
$script .= "require_once('initialize.php');\n";
$script .= "require_once('classes/DBConnection.php');\n";
$script .= "\$db = new DBConnection();\n";
$script .= "\$conn = \$db->conn;\n\n";

$script .= "// Limpiar tabla de jugadores en el servidor para evitar duplicados\n";
$script .= "\$conn->query('SET FOREIGN_KEY_CHECKS = 0');\n";
$script .= "\$conn->query('TRUNCATE TABLE `tournament_players`');\n";
$script .= "\$conn->query('SET FOREIGN_KEY_CHECKS = 1');\n\n";

$script .= "echo 'Tabla de jugadores vaciada correctamente.<br>';\n\n";

$script .= "// Insertar Jugadores\n";
foreach ($players as $player) {
    $cols = implode('`, `', array_keys($player));
    $vals_sql = array_map(function($v) use ($conn) {
        if ($v === null) return "NULL";
        return "'" . $conn->real_escape_string($v) . "'";
    }, array_values($player));
    $vals_string = implode(", ", $vals_sql);

    $script .= "\$conn->query(\"INSERT INTO `tournament_players` (`$cols`) VALUES ($vals_string)\");\n";
}

$script .= "echo 'Jugadores sincronizados: " . count($players) . "<br>';\n";
$script .= "echo '<strong>Sincronización de jugadores completada con éxito.</strong>';\n";
$script .= "?>";

if (file_put_contents('sync_tournament_players.php', $script)) {
    echo "Script 'sync_tournament_players.php' generado con éxito con " . count($players) . " jugadores.";
} else {
    echo "Error al generar el archivo.";
}
?>
