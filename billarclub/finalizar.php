<?php
require_once('config.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $reserva_id = cleanInput($_POST['reserva_id']);
        $hora_fin = date('Y-m-d H:i:s');

        // Obtener los datos de la reserva y la mesa
        $sql_reserva = "SELECT * FROM reservas WHERE id = ?";
        $stmt = $conn->prepare($sql_reserva);
        $stmt->bind_param("i", $reserva_id);
        $stmt->execute();
        $reserva = $stmt->get_result()->fetch_assoc();
        
        if (!$reserva) {
            echo json_encode(['error' => 'Reserva no encontrada']);
            exit;
        }
        
        $sql_mesa = "SELECT * FROM mesas WHERE id = ?";
        $stmt = $conn->prepare($sql_mesa);
        $stmt->bind_param("i", $reserva['mesa_id']);
        $stmt->execute();
        $mesa = $stmt->get_result()->fetch_assoc();

        // Calcular el tiempo de uso (considerando pausas)
        $hora_inicio = new DateTime($reserva['hora_inicio']);
        $hora_fin_obj = new DateTime($hora_fin);
        
        // Si la reserva está pausada, necesitamos finalizar la pausa actual antes de calcular
        if (($reserva['estado_pausa'] ?? 'Activa') === 'Pausada') {
            // Obtener la última pausa sin finalizar
            $sql_ultima_pausa = "SELECT * FROM pausas_reserva WHERE reserva_id = ? AND hora_fin_pausa IS NULL ORDER BY id DESC LIMIT 1";
            $stmt = $conn->prepare($sql_ultima_pausa);
            $stmt->bind_param("i", $reserva_id);
            $stmt->execute();
            $ultima_pausa = $stmt->get_result()->fetch_assoc();
            
            if ($ultima_pausa) {
                // Calcular duración de la pausa actual
                $inicio_pausa = new DateTime($ultima_pausa['hora_inicio_pausa']);
                $duracion_segundos = $hora_fin_obj->getTimestamp() - $inicio_pausa->getTimestamp();
                
                // Finalizar la pausa
                $sql_fin_pausa = "UPDATE pausas_reserva SET hora_fin_pausa = ?, duracion_segundos = ? WHERE id = ?";
                $stmt = $conn->prepare($sql_fin_pausa);
                $stmt->bind_param("sii", $hora_fin, $duracion_segundos, $ultima_pausa['id']);
                $stmt->execute();
                
                // Actualizar tiempo total pausado en la reserva
                $tiempo_pausado_actual = $reserva['tiempo_pausado'] ?? 0;
                $tiempo_pausado_total = $tiempo_pausado_actual + $duracion_segundos;
                
                $sql_update_pausa = "UPDATE reservas SET tiempo_pausado = ? WHERE id = ?";
                $stmt = $conn->prepare($sql_update_pausa);
                $stmt->bind_param("ii", $tiempo_pausado_total, $reserva_id);
                $stmt->execute();
                
                // Actualizar la variable para el cálculo
                $reserva['tiempo_pausado'] = $tiempo_pausado_total;
            }
        }
        
        // Calcular tiempo total y tiempo real
        $intervalo = $hora_inicio->diff($hora_fin_obj);
        $total_segundos = ($intervalo->h * 3600) + ($intervalo->i * 60) + $intervalo->s;
        
        // Restar tiempo pausado
        $tiempo_pausado = $reserva['tiempo_pausado'] ?? 0;
        $tiempo_real = $total_segundos - $tiempo_pausado;
        $horas = $tiempo_real / 3600; // Convertir a horas

        // Calcular el pago total
        $total_pago = $horas * $mesa['costo_por_hora'];

        // Actualizar la reserva con el total y el estado
        $sql_update_final = "UPDATE reservas SET hora_fin = ?, estado = 'Finalizada', total_pago = ?, estado_pausa = 'Activa' WHERE id = ?";
        $stmt = $conn->prepare($sql_update_final);
        $stmt->bind_param("sdi", $hora_fin, $total_pago, $reserva_id);
        $stmt->execute();

    // Formatear las horas para mostrarlas correctamente
    $hora_inicio_formateada = $hora_inicio->format('h:i A');
    $hora_fin_formateada = $hora_fin_obj->format('h:i A');

        // Responder en formato JSON para ser usado en SweetAlert2
        echo json_encode([
            'hora_inicio' => $hora_inicio_formateada,
            'hora_fin' => $hora_fin_formateada,
            'total_pago' => number_format($total_pago, 2)
        ]);
        
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error en el servidor: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['error' => 'Método no permitido']);
}
?>
