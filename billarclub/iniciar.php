<?php
require_once('config.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $mesa_id = cleanInput($_POST['mesa_id']);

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

        // Verificar si ya hay una reserva activa para esta mesa
        $sql_reserva = "SELECT * FROM reservas WHERE mesa_id = ? AND estado = 'Iniciada'";
        $stmt = $conn->prepare($sql_reserva);
        $stmt->bind_param("i", $mesa_id);
        $stmt->execute();
        $reserva_actual = $stmt->get_result();

        if ($reserva_actual->num_rows > 0) {
            echo json_encode(['error' => 'La mesa ya está ocupada']);
            exit;
        }

        // Insertar una nueva reserva
        $hora_inicio = date('Y-m-d H:i:s');
        $sql_insert = "INSERT INTO reservas (mesa_id, hora_inicio, estado, estado_pausa) VALUES (?, ?, 'Iniciada', 'Activa')";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("is", $mesa_id, $hora_inicio);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'mensaje' => 'Reserva iniciada correctamente']);
        } else {
            echo json_encode(['error' => 'Error al crear la reserva: ' . $stmt->error]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Método no permitido']);
}
?>
