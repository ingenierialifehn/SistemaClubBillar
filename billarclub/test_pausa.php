<?php
require_once('config.php');

echo "<h2>Prueba de Conexión y Tablas</h2>";

// Verificar conexión
try {
    checkConnection();
    echo "<p style='color: green;'>✅ Conexión exitosa</p>";
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error de conexión: " . $e->getMessage() . "</p>";
    exit;
}

// Verificar si existe la tabla pausas_reserva
$sql_check = "SHOW TABLES LIKE 'pausas_reserva'";
$result = $conn->query($sql_check);

if ($result && $result->num_rows > 0) {
    echo "<p style='color: green;'>✅ Tabla 'pausas_reserva' existe</p>";
} else {
    echo "<p style='color: red;'>❌ Tabla 'pausas_reserva' NO existe</p>";
    echo "<p><strong>Ejecuta el script actualizar_db_pausa.sql en phpMyAdmin</strong></p>";
}

// Verificar campos en tabla reservas
$sql_check_fields = "SHOW COLUMNS FROM reservas LIKE 'tiempo_pausado'";
$result_fields = $conn->query($sql_check_fields);

if ($result_fields && $result_fields->num_rows > 0) {
    echo "<p style='color: green;'>✅ Campo 'tiempo_pausado' existe</p>";
} else {
    echo "<p style='color: red;'>❌ Campo 'tiempo_pausado' NO existe</p>";
}

$sql_check_estado = "SHOW COLUMNS FROM reservas LIKE 'estado_pausa'";
$result_estado = $conn->query($sql_check_estado);

if ($result_estado && $result_estado->num_rows > 0) {
    echo "<p style='color: green;'>✅ Campo 'estado_pausa' existe</p>";
} else {
    echo "<p style='color: red;'>❌ Campo 'estado_pausa' NO existe</p>";
}

// Probar una consulta simple
echo "<h3>Prueba de consulta simple:</h3>";
try {
    $test_sql = "SELECT COUNT(*) as total FROM reservas";
    $test_result = $conn->query($test_sql);
    if ($test_result) {
        $row = $test_result->fetch_assoc();
        echo "<p style='color: green;'>✅ Consulta exitosa. Total reservas: " . $row['total'] . "</p>";
    } else {
        echo "<p style='color: red;'>❌ Error en consulta: " . $conn->error . "</p>";
    }
} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error en consulta: " . $e->getMessage() . "</p>";
}

echo "<hr>";
echo "<p><strong>Si faltan tablas o campos, ejecuta el script actualizar_db_pausa.sql en phpMyAdmin</strong></p>";
?>
