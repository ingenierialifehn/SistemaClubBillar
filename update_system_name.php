<?php
// Script para actualizar el nombre del sistema
require_once('config.php');

// Conexión a la base de datos
$db = new DBConnection;
$conn = $db->conn;

// Actualizar el nombre del sistema
$sql1 = "UPDATE system_info SET meta_value = 'Club de Billar La República' WHERE meta_field = 'name'";
$sql2 = "UPDATE system_info SET meta_value = 'ClubBillarLaRepublica' WHERE meta_field = 'short_name'";

try {
    // Ejecutar las actualizaciones
    $conn->query($sql1);
    $conn->query($sql2);
    
    echo "<h2>✅ Nombre del sistema actualizado correctamente</h2>";
    echo "<p>El nombre ha sido cambiado a: <strong>Club de Billar La República</strong></p>";
    echo "<p><a href='admin/login.php'>Ir al login</a></p>";
    
    // Limpiar la sesión para que se recargue la nueva información
    if (isset($_SESSION['system_info'])) {
        unset($_SESSION['system_info']);
    }
    
} catch (Exception $e) {
    echo "<h2>❌ Error al actualizar el nombre</h2>";
    echo "<p>Error: " . $e->getMessage() . "</p>";
}
?>
