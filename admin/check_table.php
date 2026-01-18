<?php
$conn = new mysqli('localhost:3308', 'root', 'root', 'billares_inventario');
$res = $conn->query("DESCRIBE users");
while($row = $res->fetch_assoc()){
    echo $row['Field'] . " - " . $row['Type'] . "\n";
}
?>
