<?php
require_once('config.php');
date_default_timezone_set('America/Tegucigalpa');

header('Content-Type: application/json');

// Verificar conexión
try {
    checkConnection();
} catch (Exception $e) {
    echo json_encode(['error' => 'Error de conexión: ' . $e->getMessage()]);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $reserva_id = $_POST['reserva_id'] ?? '';
        $accion = $_POST['accion'] ?? '';
        
        if (!$reserva_id || !$accion) {
            echo json_encode(['error' => 'Parámetros faltantes: reserva_id=' . $reserva_id . ', accion=' . $accion]);
            exit;
        }
        
        // Verificar que la tabla pausas_reserva existe
        $check_table = "SHOW TABLES LIKE 'pausas_reserva'";
        $table_result = $conn->query($check_table);
        if (!$table_result || $table_result->num_rows == 0) {
            echo json_encode(['error' => 'Tabla pausas_reserva no existe. Ejecuta actualizar_db_pausa.sql']);
            exit;
        }
        
        // Obtener la reserva actual
        $sql_reserva = "SELECT * FROM reservas WHERE id = ?";
        $stmt = $conn->prepare($sql_reserva);
        if (!$stmt) {
            echo json_encode(['error' => 'Error preparando consulta: ' . $conn->error]);
            exit;
        }
        
        $stmt->bind_param("i", $reserva_id);
        $stmt->execute();
        $reserva = $stmt->get_result()->fetch_assoc();
        
        if (!$reserva) {
            echo json_encode(['error' => 'Reserva no encontrada con ID: ' . $reserva_id]);
            exit;
        }
        
        $hora_actual = date('Y-m-d H:i:s');
        
        if ($accion === 'pausar') {
            // Verificar si ya está pausada
            if (($reserva['estado_pausa'] ?? 'Activa') === 'Pausada') {
                echo json_encode(['error' => 'La reserva ya está pausada']);
                exit;
            }
            
            // Insertar registro de pausa
            $sql_pausa = "INSERT INTO pausas_reserva (reserva_id, hora_inicio_pausa, motivo) VALUES (?, ?, ?)";
            $stmt = $conn->prepare($sql_pausa);
            if (!$stmt) {
                echo json_encode(['error' => 'Error preparando inserción: ' . $conn->error]);
                exit;
            }
            
            $motivo = 'Pausa manual';
            $stmt->bind_param("iss", $reserva_id, $hora_actual, $motivo);
            if (!$stmt->execute()) {
                echo json_encode(['error' => 'Error ejecutando inserción: ' . $stmt->error]);
                exit;
            }
            
            // Actualizar estado de la reserva
            $sql_update = "UPDATE reservas SET estado_pausa = 'Pausada', ultima_pausa = ? WHERE id = ?";
            $stmt = $conn->prepare($sql_update);
            if (!$stmt) {
                echo json_encode(['error' => 'Error preparando actualización: ' . $conn->error]);
                exit;
            }
            
            $stmt->bind_param("si", $hora_actual, $reserva_id);
            if (!$stmt->execute()) {
                echo json_encode(['error' => 'Error ejecutando actualización: ' . $stmt->error]);
                exit;
            }
            
            echo json_encode([
                'success' => true,
                'mensaje' => 'Reserva pausada correctamente',
                'estado' => 'Pausada',
                'hora_pausa' => $hora_actual
            ]);
            
        } elseif ($accion === 'reanudar') {
            // Verificar si está pausada
            if (($reserva['estado_pausa'] ?? 'Activa') !== 'Pausada') {
                echo json_encode(['error' => 'La reserva no está pausada']);
                exit;
            }
            
            // Obtener la última pausa sin finalizar
            $sql_ultima_pausa = "SELECT * FROM pausas_reserva WHERE reserva_id = ? AND hora_fin_pausa IS NULL ORDER BY id DESC LIMIT 1";
            $stmt = $conn->prepare($sql_ultima_pausa);
            if (!$stmt) {
                echo json_encode(['error' => 'Error preparando consulta de pausa: ' . $conn->error]);
                exit;
            }
            
            $stmt->bind_param("i", $reserva_id);
            $stmt->execute();
            $ultima_pausa = $stmt->get_result()->fetch_assoc();
            
            if ($ultima_pausa) {
                // Calcular duración de la pausa actual
                $inicio_pausa = new DateTime($ultima_pausa['hora_inicio_pausa']);
                $hora_actual_obj = new DateTime($hora_actual);
                $duracion_segundos = $hora_actual_obj->getTimestamp() - $inicio_pausa->getTimestamp();
                
                // Finalizar la pausa
                $sql_fin_pausa = "UPDATE pausas_reserva SET hora_fin_pausa = ?, duracion_segundos = ? WHERE id = ?";
                $stmt = $conn->prepare($sql_fin_pausa);
                if (!$stmt) {
                    echo json_encode(['error' => 'Error preparando finalización de pausa: ' . $conn->error]);
                    exit;
                }
                
                $stmt->bind_param("sii", $hora_actual, $duracion_segundos, $ultima_pausa['id']);
                if (!$stmt->execute()) {
                    echo json_encode(['error' => 'Error ejecutando finalización de pausa: ' . $stmt->error]);
                    exit;
                }
                
                // Actualizar tiempo total pausado en la reserva
                $tiempo_pausado_actual = $reserva['tiempo_pausado'] ?? 0;
                $tiempo_pausado_total = $tiempo_pausado_actual + $duracion_segundos;
                
                $sql_update_pausa = "UPDATE reservas SET tiempo_pausado = ? WHERE id = ?";
                $stmt = $conn->prepare($sql_update_pausa);
                if (!$stmt) {
                    echo json_encode(['error' => 'Error preparando actualización de tiempo pausado: ' . $conn->error]);
                    exit;
                }
                
                $stmt->bind_param("ii", $tiempo_pausado_total, $reserva_id);
                if (!$stmt->execute()) {
                    echo json_encode(['error' => 'Error ejecutando actualización de tiempo pausado: ' . $stmt->error]);
                    exit;
                }
            }
            
            // Actualizar estado de la reserva
            $sql_update = "UPDATE reservas SET estado_pausa = 'Activa', ultima_pausa = NULL WHERE id = ?";
            $stmt = $conn->prepare($sql_update);
            if (!$stmt) {
                echo json_encode(['error' => 'Error preparando actualización: ' . $conn->error]);
                exit;
            }
            
            $stmt->bind_param("i", $reserva_id);
            if (!$stmt->execute()) {
                echo json_encode(['error' => 'Error ejecutando actualización: ' . $stmt->error]);
                exit;
            }
            
            echo json_encode([
                'success' => true,
                'mensaje' => 'Reserva reanudada correctamente',
                'estado' => 'Activa',
                'hora_reanudacion' => $hora_actual
            ]);
        } else {
            echo json_encode(['error' => 'Acción no válida: ' . $accion]);
        }
        
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Método no permitido']);
}
?>
