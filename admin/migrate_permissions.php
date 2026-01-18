<?php
$host = 'localhost:3308';
$username = 'root';
$password = 'root';
$database = 'billares_inventario';

$conn = new mysqli($host, $username, $password, $database);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$check = $conn->query("SHOW COLUMNS FROM `users` LIKE 'permissions'");
if($check->num_rows == 0){
    if($conn->query("ALTER TABLE users ADD COLUMN permissions TEXT;")){
        echo "Column 'permissions' added successfully.";
    } else {
        echo "Error adding column: " . $conn->error;
    }
} else {
    echo "Column 'permissions' already exists.";
}
$conn->close();
?>
