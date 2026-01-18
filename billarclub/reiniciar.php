<?php
include('conexion.php');
date_default_timezone_set('America/Tegucigalpa');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    //$mesa_id = $_POST['mesa_id'];
    $reserva_id = $_POST['reserva_id'];
    // Verificar si la mesa existe
    

  
    // Insertar una nueva reserva
    $hora_inicio = date('Y-m-d H:i:s');
    $sql = "UPDATE reservas SET hora_inicio=hora_fin, estado='Iniciada' WHERE id=$reserva_id";

    if ($conn->query($sql) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>
