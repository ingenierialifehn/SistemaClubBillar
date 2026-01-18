<?php
require_once('config.php');

$db_check = "billar_db";
$table_check = "mesas";

// Try to select from the other database
$sql = "SELECT * FROM {$db_check}.{$table_check} LIMIT 5";
$query = $conn->query($sql);

if($query){
    echo "Access Successful! Found " . $query->num_rows . " tables.<br>";
    while($row = $query->fetch_assoc()){
        echo "Mesa: " . $row['numero_mesa'] . " - " . $row['tipo'] . "<br>";
    }
} else {
    echo "Error accessing {$db_check}.{$table_check}: " . $conn->error;
}
?>
