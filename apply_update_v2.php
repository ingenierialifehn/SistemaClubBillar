<?php
require_once('config.php');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE `tournaments` ADD COLUMN `house_percent` double DEFAULT 10;";

if ($conn->query($sql) === TRUE) {
    echo "Column house_percent added successfully";
} else {
    // Check if column exists error to avoid noise if re-run
    if (strpos($conn->error, "Duplicate column name") !== false) {
        echo "Column already exists";
    } else {
        echo "Error updating table: " . $conn->error;
    }
}

$conn->close();
?>
