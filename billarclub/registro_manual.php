<?php
require_once('config.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $mesa_id = cleanInput($_POST['mesa_id']);
        $hora_inicio = cleanInput($_POST['hora_inicio']);
        $hora_fin = cleanInput($_POST['hora_fin']);
        $total_pago = cleanInput($_POST['total_pago']);

        // Validar que los datos sean válidos
        if (!is_numeric($total_pago) || $total_pago < 0) {
            echo json_encode(['error' => 'El total debe ser un número válido mayor o igual a 0']);
            exit;
        }

        // Validar formato de fecha (Flatpickr envía Y-m-d h:i K, que PHP interpreta con 'h:i A')
        $fecha_inicio = DateTime::createFromFormat('Y-m-d h:i A', $hora_inicio);
        if (!$fecha_inicio) {
             // Fallback para otros formatos
             $fecha_inicio = DateTime::createFromFormat('Y-m-d H:i', $hora_inicio);
        }
        
        $fecha_fin = DateTime::createFromFormat('Y-m-d h:i A', $hora_fin);
        if (!$fecha_fin) {
             $fecha_fin = DateTime::createFromFormat('Y-m-d H:i', $hora_fin);
        }

        if (!$fecha_inicio || !$fecha_fin) {
            echo json_encode(['error' => 'Formato de fecha inválido. Recibido: ' . $hora_inicio . ' - ' . $hora_fin]);
            exit;
        }

        // Convertir a formato MySQL
        $hora_inicio = $fecha_inicio->format('Y-m-d H:i:s');
        $hora_fin = $fecha_fin->format('Y-m-d H:i:s');

        // Verificar que la hora fin sea posterior a la hora inicio
        if ($fecha_fin <= $fecha_inicio) {
            echo json_encode(['error' => 'La hora de fin debe ser posterior a la hora de inicio']);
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

        // Insertar el registro manual
        $sql_insert = "INSERT INTO reservas (mesa_id, hora_inicio, hora_fin, total_pago, estado, estado_pausa) VALUES (?, ?, ?, ?, 'Finalizada', 'Activa')";
        $stmt = $conn->prepare($sql_insert);
        $stmt->bind_param("issd", $mesa_id, $hora_inicio, $hora_fin, $total_pago);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'mensaje' => 'Registro manual agregado correctamente']);
        } else {
            echo json_encode(['error' => 'Error al agregar el registro: ' . $stmt->error]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Método no permitido']);
}
?>
