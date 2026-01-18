<?php
require_once('config.php');

$check = $conn->query("SHOW COLUMNS FROM `tournaments` LIKE 'active_round'");
if($check->num_rows == 0){
    $sql = "ALTER TABLE `tournaments` ADD COLUMN `active_round` int(11) DEFAULT 0 AFTER `status`";
    if($conn->query($sql)){
        echo "Column 'active_round' added successfully.<br>";
        // Initialize existing started tournaments to 1 or calculated
        $conn->query("UPDATE `tournaments` SET active_round = 1 WHERE status = 1");
    } else {
        echo "Error adding column: " . $conn->error . "<br>";
    }
} else {
    echo "Column 'active_round' already exists.<br>";
}
echo "Database update script completed.";
?>
