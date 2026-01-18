<?php
require_once('config.php');
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Verificar conexión
checkConnection();

try {
    // Obtener estado de todas las mesas
    $mesas = getMesasStatus();
    $mesas_data = [];
    
    while ($mesa = $mesas->fetch_assoc()) {
        $mesa_data = [
            'id' => $mesa['id'],
            'numero_mesa' => $mesa['numero_mesa'],
            'descripcion' => $mesa['descripcion'],
            'costo_por_hora' => $mesa['costo_por_hora'],
            'estado' => $mesa['estado'],
            'estado_actual' => $mesa['estado_actual'],
            'reserva_id' => $mesa['reserva_id'],
            'hora_inicio' => $mesa['hora_inicio'],
            'estado_pausa' => $mesa['estado_pausa'],
            'tiempo_pausado' => $mesa['tiempo_pausado'] ?? 0
        ];
        
        // Si la mesa está ocupada, calcular tiempo y costo actual
        if ($mesa['estado_actual'] === 'Ocupada' && $mesa['hora_inicio']) {
            $mesa_data['tiempo_transcurrido'] = getTiempoTranscurrido($mesa['hora_inicio'], $mesa['tiempo_pausado'] ?? 0);
            $mesa_data['costo_actual'] = getCostoActual($mesa['hora_inicio'], $mesa['costo_por_hora'], $mesa['tiempo_pausado'] ?? 0);
        }
        
        $mesas_data[] = $mesa_data;
    }
    
    // Obtener información adicional del sistema
    $nombre_negocio = getConfig('nombre_negocio') ?: 'Billar Club';
    $timestamp = time();
    
    echo json_encode([
        'success' => true,
        'timestamp' => $timestamp,
        'nombre_negocio' => $nombre_negocio,
        'mesas' => $mesas_data,
        'total_mesas' => count($mesas_data),
        'mesas_ocupadas' => count(array_filter($mesas_data, function($m) { return $m['estado_actual'] === 'Ocupada'; })),
        'mesas_disponibles' => count(array_filter($mesas_data, function($m) { return $m['estado_actual'] === 'Disponible'; })),
        'mesas_mantenimiento' => count(array_filter($mesas_data, function($m) { return $m['estado_actual'] === 'Mantenimiento'; }))
    ]);
    
} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'error' => 'Error en el servidor: ' . $e->getMessage(),
        'timestamp' => time()
    ]);
}
?>
