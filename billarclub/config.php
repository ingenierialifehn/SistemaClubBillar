<?php
// Configuración del sistema de billar
session_start();

// Configuración de la zona horaria
date_default_timezone_set('America/Tegucigalpa');

// Configuración de la base de datos
$host = getenv('DB_HOST') ?: 'localhost:3308';
$db   = getenv('DB_NAME') ?: 'billares_inventario';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root';

// Función para redirección
function redirect($page) {
    header("Location: $page.php");
    exit();
}

// Función para obtener configuración de la base de datos
function getConfig($key) {
    global $conn;
    $sql = "SELECT valor FROM configuraciones WHERE clave = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $key);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        return $row['valor'];
    }
    return null;
}

// Función para formatear moneda
function formatMoney($amount) {
    $moneda = getConfig('moneda') ?: 'L.';
    return $moneda . ' ' . number_format($amount, 2);
}

// Función para verificar si hay errores de conexión
function checkConnection() {
    global $conn;
    if ($conn->connect_error) {
        die("Error de conexión: " . $conn->connect_error);
    }
}

// Función para limpiar entrada de datos
function cleanInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Función para validar sesión de administrador
function isAdmin() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Función para obtener el estado actual de las mesas
function getMesasStatus() {
    global $conn;
    $sql = "SELECT m.*, 
            CASE WHEN r.id IS NOT NULL THEN 'Ocupada' ELSE m.estado END as estado_actual,
            r.hora_inicio,
            r.id as reserva_id,
            r.estado_pausa,
            r.tiempo_pausado
            FROM mesas m 
            LEFT JOIN reservas r ON m.id = r.mesa_id AND r.estado = 'Iniciada'
            ORDER BY m.numero_mesa";
    return $conn->query($sql);
}

// Función para calcular tiempo transcurrido (considerando pausas)
function getTiempoTranscurrido($hora_inicio, $tiempo_pausado = 0) {
    $inicio = new DateTime($hora_inicio);
    $ahora = new DateTime();
    $intervalo = $inicio->diff($ahora);
    $total_segundos = ($intervalo->h * 3600) + ($intervalo->i * 60) + $intervalo->s;
    $tiempo_real = $total_segundos - $tiempo_pausado;
    
    $horas = floor($tiempo_real / 3600);
    $minutos = floor(($tiempo_real % 3600) / 60);
    $segundos = $tiempo_real % 60;
    
    return sprintf('%02d:%02d:%02d', $horas, $minutos, $segundos);
}

// Función para calcular costo actual (considerando pausas)
function getCostoActual($hora_inicio, $costo_por_hora, $tiempo_pausado = 0) {
    $inicio = new DateTime($hora_inicio);
    $ahora = new DateTime();
    $intervalo = $inicio->diff($ahora);
    $total_segundos = ($intervalo->h * 3600) + ($intervalo->i * 60) + $intervalo->s;
    $tiempo_real = $total_segundos - $tiempo_pausado;
    $horas = $tiempo_real / 3600;
    return $horas * $costo_por_hora;
}

// Configuración de errores (solo en desarrollo)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Incluir conexión a la base de datos
require_once('conexion.php');
?>
