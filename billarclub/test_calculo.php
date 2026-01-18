<?php
require_once('config.php');

echo "<h2>Prueba de Cálculos de Precio</h2>";

// Ejemplo 1: Mesa con L. 15.00 por hora, 30 minutos de uso
$costo_por_hora = 15.00;
$tiempo_minutos = 30;
$tiempo_horas = $tiempo_minutos / 60;
$costo_calculado = $tiempo_horas * $costo_por_hora;

echo "<h3>Ejemplo 1: Mesa L. 15.00/hora, 30 minutos</h3>";
echo "Tiempo: {$tiempo_minutos} minutos = {$tiempo_horas} horas<br>";
echo "Costo: {$tiempo_horas} × L. {$costo_por_hora} = L. {$costo_calculado}<br>";
echo "Resultado esperado: L. 7.50<br><br>";

// Ejemplo 2: Mesa con L. 20.00 por hora, 45 minutos de uso
$costo_por_hora = 20.00;
$tiempo_minutos = 45;
$tiempo_horas = $tiempo_minutos / 60;
$costo_calculado = $tiempo_horas * $costo_por_hora;

echo "<h3>Ejemplo 2: Mesa L. 20.00/hora, 45 minutos</h3>";
echo "Tiempo: {$tiempo_minutos} minutos = {$tiempo_horas} horas<br>";
echo "Costo: {$tiempo_horas} × L. {$costo_por_hora} = L. {$costo_calculado}<br>";
echo "Resultado esperado: L. 15.00<br><br>";

// Ejemplo 3: Mesa con L. 50.00 por hora, 30 minutos de uso (como mencionaste)
$costo_por_hora = 50.00;
$tiempo_minutos = 30;
$tiempo_horas = $tiempo_minutos / 60;
$costo_calculado = $tiempo_horas * $costo_por_hora;

echo "<h3>Ejemplo 3: Mesa L. 50.00/hora, 30 minutos</h3>";
echo "Tiempo: {$tiempo_minutos} minutos = {$tiempo_horas} horas<br>";
echo "Costo: {$tiempo_horas} × L. {$costo_por_hora} = L. {$costo_calculado}<br>";
echo "Resultado esperado: L. 25.00<br><br>";

// Probar la función getCostoActual
echo "<h3>Prueba de función getCostoActual</h3>";
$hora_inicio = date('Y-m-d H:i:s', strtotime('-30 minutes')); // 30 minutos atrás
$costo_por_hora = 50.00;
$costo_calculado = getCostoActual($hora_inicio, $costo_por_hora, 0);
echo "Hora inicio: {$hora_inicio}<br>";
echo "Costo por hora: L. {$costo_por_hora}<br>";
echo "Costo calculado: " . formatMoney($costo_calculado) . "<br>";
echo "Resultado esperado: aproximadamente L. 25.00<br><br>";

echo "<h3>Estado actual de las mesas:</h3>";
$mesas = getMesasStatus();
while ($mesa = $mesas->fetch_assoc()) {
    echo "Mesa {$mesa['numero_mesa']}: L. {$mesa['costo_por_hora']}/hora - Estado: {$mesa['estado_actual']}<br>";
}
?>
