<?php
require_once('config.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $mesa_id = isset($_GET['mesa_id']) ? intval($_GET['mesa_id']) : 0;

    if ($mesa_id <= 0) {
        echo json_encode(['success' => false, 'error' => 'ID de mesa inválido']);
        exit;
    }

    // Obtener las últimas 5 reservas finalizadas
    $sql = "SELECT 
                DATE_FORMAT(hora_inicio, '%d/%m/%Y %h:%i %p') as inicio,
                DATE_FORMAT(hora_fin, '%h:%i %p') as fin,
                total_pago,
                TIMESTAMPDIFF(MINUTE, hora_inicio, hora_fin) as duracion_minutos
            FROM reservas 
            WHERE mesa_id = ? AND estado = 'Finalizada' 
            ORDER BY id DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $mesa_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $historial = [];
    while ($row = $result->fetch_assoc()) {
        $historial[] = $row;
    }

    // Obtener total del día
    $sql_total = "SELECT SUM(total_pago) as total_dia 
                  FROM reservas 
                  WHERE mesa_id = ? 
                  AND estado = 'Finalizada' 
                  AND DATE(hora_fin) = CURDATE()";
    
    $stmt_total = $conn->prepare($sql_total);
    $stmt_total->bind_param("i", $mesa_id);
    $stmt_total->execute();
    $result_total = $stmt_total->get_result();
    $total_dia = $result_total->fetch_assoc()['total_dia'] ?? 0;

    echo json_encode([
        'success' => true,
        'historial' => $historial,
        'total_dia' => floatval($total_dia)
    ]);

} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>
