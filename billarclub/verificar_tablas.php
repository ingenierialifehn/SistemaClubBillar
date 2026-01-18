<?php
require_once('config.php');

echo "<h2>Verificación de Tablas de Pausa</h2>";

// Verificar si existe la tabla pausas_reserva
$sql_check = "SHOW TABLES LIKE 'pausas_reserva'";
$result = $conn->query($sql_check);

if ($result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Tabla 'pausas_reserva' existe</p>";
    
    // Verificar estructura
    $sql_structure = "DESCRIBE pausas_reserva";
    $structure = $conn->query($sql_structure);
    
    echo "<h3>Estructura de la tabla pausas_reserva:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Campo</th><th>Tipo</th><th>Nulo</th><th>Clave</th><th>Default</th></tr>";
    while ($row = $structure->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p style='color: red;'>❌ Tabla 'pausas_reserva' NO existe</p>";
}

// Verificar campos en tabla reservas
$sql_check_fields = "SHOW COLUMNS FROM reservas LIKE 'tiempo_pausado'";
$result_fields = $conn->query($sql_check_fields);

if ($result_fields->num_rows > 0) {
    echo "<p style='color: green;'>✅ Campo 'tiempo_pausado' existe en tabla reservas</p>";
} else {
    echo "<p style='color: red;'>❌ Campo 'tiempo_pausado' NO existe en tabla reservas</p>";
}

$sql_check_estado = "SHOW COLUMNS FROM reservas LIKE 'estado_pausa'";
$result_estado = $conn->query($sql_check_estado);

if ($result_estado->num_rows > 0) {
    echo "<p style='color: green;'>✅ Campo 'estado_pausa' existe en tabla reservas</p>";
} else {
    echo "<p style='color: red;'>❌ Campo 'estado_pausa' NO existe en tabla reservas</p>";
}

// Verificar vista
$sql_check_view = "SHOW TABLES LIKE 'vista_tiempo_real'";
$result_view = $conn->query($sql_check_view);

if ($result_view->num_rows > 0) {
    echo "<p style='color: green;'>✅ Vista 'vista_tiempo_real' existe</p>";
} else {
    echo "<p style='color: red;'>❌ Vista 'vista_tiempo_real' NO existe</p>";
}

echo "<hr>";
echo "<p><strong>Si alguna tabla o campo no existe, ejecuta el script actualizar_db_pausa.sql</strong></p>";
?>
