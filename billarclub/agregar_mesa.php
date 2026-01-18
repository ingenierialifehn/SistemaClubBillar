<?php
require_once('config.php');

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Obtener datos del POST
    $numero_mesa = cleanInput($_POST['numero_mesa'] ?? '');
    $costo = floatval($_POST['costo'] ?? 0);
    $descripcion = cleanInput($_POST['descripcion'] ?? 'Mesa de billar profesional');

    // Validar datos
    if (empty($numero_mesa)) {
        echo json_encode(['success' => false, 'error' => 'El número de mesa es obligatorio']);
        exit;
    }

    if ($costo <= 0) {
        echo json_encode(['success' => false, 'error' => 'El costo debe ser mayor a 0']);
        exit;
    }

    // Verificar si ya existe
    $sql_check = "SELECT id FROM mesas WHERE numero_mesa = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("s", $numero_mesa);
    $stmt_check->execute();
    if ($stmt_check->get_result()->num_rows > 0) {
        echo json_encode(['success' => false, 'error' => 'Ya existe una mesa con este número']);
        exit;
    }

    // Insertar nueva mesa
    $sql = "INSERT INTO mesas (numero_mesa, costo_por_hora, descripcion, estado) VALUES (?, ?, ?, 'Disponible')";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sds", $numero_mesa, $costo, $descripcion);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Mesa agregada correctamente']);
    } else {
        echo json_encode(['success' => false, 'error' => 'Error al guardar en la base de datos']);
    }

} else {
    echo json_encode(['success' => false, 'error' => 'Método no permitido']);
}
?>
