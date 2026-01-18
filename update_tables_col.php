<?php
require_once('config.php');

// Add 'assigned_tables' column to tournaments if not exists
$check = $conn->query("SHOW COLUMNS FROM `tournaments` LIKE 'assigned_tables'");
if($check->num_rows == 0){
    $sql = "ALTER TABLE `tournaments` ADD COLUMN `assigned_tables` TEXT DEFAULT NULL AFTER `format`";
    if($conn->query($sql)){
        echo "Column 'assigned_tables' added successfully.<br>";
        
        // Also force the table to accept 'tables' key from POST without error if using strict mode?
        // Actually, the generic loop in Master.php saves ALL keys in POST that are not 'id'.
        // So if I send 'tables' in POST, Master.php tries to INSERT 'tables' column.
        // I named the checkbox name="tables[]". So key is "tables".
        // The column MUST be named "tables" or I must map it.
        // Let's rename the column to 'tables' or map keys.
        // Master.php generic loop is risky if POST keys don't match DB columns.
        // I should have named the input "assigned_tables" to match my DB column idea, or name the column "tables".
        // Let's name the column "tables" for simplicity as the generic loop dictates it.
    } else {
        echo "Error adding assigned_tables: " . $conn->error . "<br>";
    }
}

// Rename 'assigned_tables' to 'tables' if I made a mistake above vs input name
// Input name is 'tables[]'. POST key is 'tables'.
// DB column should be 'tables'.
$check_tables = $conn->query("SHOW COLUMNS FROM `tournaments` LIKE 'tables'");
if($check_tables->num_rows == 0){
     // Check if I just added assigned_tables
     $check_at = $conn->query("SHOW COLUMNS FROM `tournaments` LIKE 'assigned_tables'");
     if($check_at->num_rows > 0){
         $conn->query("ALTER TABLE `tournaments` CHANGE `assigned_tables` `tables` TEXT DEFAULT NULL");
         echo "Renamed assigned_tables to tables.<br>";
     } else {
         $conn->query("ALTER TABLE `tournaments` ADD COLUMN `tables` TEXT DEFAULT NULL");
         echo "Added 'tables' column.<br>";
     }
}

echo "DB Update Complete.";
?>
