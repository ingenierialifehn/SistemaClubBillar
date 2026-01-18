<?php
require_once('config.php');

// Add 'team_id' column to tournament_inscriptions if not exists
$check = $conn->query("SHOW COLUMNS FROM `tournament_inscriptions` LIKE 'team_id'");
if($check->num_rows == 0){
    $sql = "ALTER TABLE `tournament_inscriptions` ADD COLUMN `team_id` INT DEFAULT NULL AFTER `player_id`";
    if($conn->query($sql)){
        echo "Column 'team_id' added successfully to tournament_inscriptions.<br>";
    } else {
        echo "Error adding team_id: " . $conn->error . "<br>";
    }
}
echo "DB Update Complete.";
?>
