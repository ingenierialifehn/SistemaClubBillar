<?php
require_once('config.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        $reserva_id = intval($_GET['reserva_id']);

        // Obtener datos de reserva y mesa
        $sql = "SELECT r.*, m.costo_por_hora 
                FROM reservas r 
                JOIN mesas m ON r.mesa_id = m.id 
                WHERE r.id = ?";
        
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $reserva_id);
        $stmt->execute();
        $reserva = $stmt->get_result()->fetch_assoc();

        if (!$reserva) {
            echo json_encode(['success' => false, 'error' => 'Reserva no encontrada']);
            exit;
        }

        $ahora = new DateTime();
        $inicio = new DateTime($reserva['hora_inicio']);
        
        // Calcular tiempo transcurrido total
        $total_segundos = $ahora->getTimestamp() - $inicio->getTimestamp();
        
        // Restar tiempo pausado acumulado
        $tiempo_pausado = $reserva['tiempo_pausado'] ?? 0;
        
        // Si está actualmente pausada, restar el tiempo de la pausa actual hasta ahora
        // Nota: Si ya la pausamos ANTES de llamar a este script, la pausa está abierta.
        // El tiempo "real" debe excluir la pausa actual.
        // Pero si la acabamos de pausar, la diferencia entre "inicio de pausa" y "ahora" es mínima.
        // Sin embargo, para previsualizar, queremos el monto CONGELADO.
        // Si está pausada, el tiempo corre, pero el "tiempo real de juego" se detuvo al iniciar la pausa.
        
        if (($reserva['estado_pausa'] ?? 'Activa') === 'Pausada') {
            // Buscar la pausa activa
            $sql_pausa = "SELECT hora_inicio_pausa FROM pausas_reserva WHERE reserva_id = ? AND hora_fin_pausa IS NULL ORDER BY id DESC LIMIT 1";
            $stmt_pausa = $conn->prepare($sql_pausa);
            $stmt_pausa->bind_param("i", $reserva_id);
            $stmt_pausa->execute();
            $pausa_activa = $stmt_pausa->get_result()->fetch_assoc();
            
            if ($pausa_activa) {
                // El tiempo transcurrido "real" se detuvo en `hora_inicio_pausa`
                // Total real = (Inicio Pausa) - (Inicio Reserva) - (Pausas Anteriores)
                $inicio_pausa = new DateTime($pausa_activa['hora_inicio_pausa']);
                $total_segundos = $inicio_pausa->getTimestamp() - $inicio->getTimestamp();
            }
        }

        $tiempo_real = $total_segundos - $tiempo_pausado;
        if ($tiempo_real < 0) $tiempo_real = 0;
        
        $horas = $tiempo_real / 3600;
        $total_pago = $horas * $reserva['costo_por_hora'];
        
        // Evitar negativos o muy pequeños
        if ($total_pago < 0) $total_pago = 0;

        echo json_encode([
            'success' => true,
            'total_pago' => $total_pago,
            'tiempo_real_min' => floor($tiempo_real / 60)
        ]);

    } catch (Exception $e) {
        echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>
