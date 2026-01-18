<?php
include('conexion.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reserva_id = $_POST['reserva_id'];
    $hora_fin = date('Y-m-d H:i:s');

    // Obtener los datos de la reserva y la mesa
    $reserva = $conn->query("SELECT * FROM reservas WHERE id = $reserva_id")->fetch_assoc();
    $mesa = $conn->query("SELECT * FROM mesas WHERE id = {$reserva['mesa_id']}")->fetch_assoc();

    // Calcular el tiempo de uso
    $hora_inicio = new DateTime($reserva['hora_inicio']);
    $hora_fin_obj = new DateTime($hora_fin);  // Crear objeto DateTime para la hora de fin
    $intervalo = $hora_inicio->diff($hora_fin_obj);
    $horas = $intervalo->h + ($intervalo->i / 60); // Convertir minutos a fracción de horas

    // Calcular el pago total
    $total_pago = $horas * $mesa['costo_por_hora'];

    // Actualizar la reserva con el total y el estado
    $conn->query("UPDATE reservas SET hora_fin = '$hora_fin', estado = 'Finalizada', total_pago = $total_pago WHERE id = $reserva_id");

    // Formatear las horas para mostrarlas correctamente
    $hora_inicio_formateada = $hora_inicio->format('h:i A');
    $hora_fin_formateada = $hora_fin_obj->format('h:i A');

    // Responder en formato JSON para ser usado en SweetAlert2
    echo json_encode([
        'hora_inicio' => $hora_inicio_formateada,
        'hora_fin' => $hora_fin_formateada,
        'total_pago' => number_format($total_pago, 2)
    ]);
}
?>
