<?php
require_once('config.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $mesa_id = cleanInput($_POST['mesa_id']);
        $nuevo_precio = cleanInput($_POST['nuevo_precio']);

        // Validar que el precio sea un número válido
        if (!is_numeric($nuevo_precio) || $nuevo_precio <= 0) {
            echo json_encode(['error' => 'El precio debe ser un número válido mayor a 0']);
            exit;
        }

        // Verificar si la mesa existe
        $sql_mesa = "SELECT * FROM mesas WHERE id = ?";
        $stmt = $conn->prepare($sql_mesa);
        $stmt->bind_param("i", $mesa_id);
        $stmt->execute();
        $mesa = $stmt->get_result();

        if ($mesa->num_rows == 0) {
            echo json_encode(['error' => 'La mesa no existe']);
            exit;
        }

        // Actualizar el precio de la mesa
        $sql_update = "UPDATE mesas SET costo_por_hora = ? WHERE id = ?";
        $stmt = $conn->prepare($sql_update);
        $stmt->bind_param("di", $nuevo_precio, $mesa_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'mensaje' => 'Precio actualizado correctamente']);
        } else {
            echo json_encode(['error' => 'Error al actualizar el precio: ' . $stmt->error]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Método no permitido']);
}
?>
