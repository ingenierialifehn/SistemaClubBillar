<?php
require_once('config.php');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "ALTER TABLE `tournaments` 
ADD COLUMN `table_count` int(11) DEFAULT 0,
ADD COLUMN `match_win_criteria` varchar(100) DEFAULT '',
ADD COLUMN `entry_fee` double DEFAULT 0,
ADD COLUMN `total_pool` double DEFAULT 0,
ADD COLUMN `house_commission` double DEFAULT 0,
ADD COLUMN `net_prize_pool` double DEFAULT 0,
ADD COLUMN `places_paid` int(11) DEFAULT 1,
ADD COLUMN `prize_distribution` text DEFAULT NULL;";

if ($conn->query($sql) === TRUE) {
    echo "Table updated successfully";
} else {
    echo "Error updating table: " . $conn->error;
}

$conn->close();
?>
