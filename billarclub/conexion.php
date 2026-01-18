<?php
$host = getenv('DB_HOST') ?: 'localhost:3308';
$db   = getenv('DB_NAME') ?: 'billares_inventario';
$user = getenv('DB_USER') ?: 'root';
$pass = getenv('DB_PASS') ?: 'root';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}
?>
