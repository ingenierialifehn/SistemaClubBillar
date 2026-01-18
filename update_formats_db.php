<?php
require_once('config.php');

// Add 'format' column if not exists
$check = $conn->query("SHOW COLUMNS FROM `tournaments` LIKE 'format'");
if($check->num_rows == 0){
    $sql = "ALTER TABLE `tournaments` ADD COLUMN `format` ENUM('individual', 'duos') DEFAULT 'individual' AFTER `name`";
    if($conn->query($sql)){
        echo "Column 'format' added successfully.<br>";
    } else {
        echo "Error adding column format: " . $conn->error . "<br>";
    }
}

// Add 'bracket_type' to matches if we need it for double elim/league (or reuse/modify existing structure)
// Actually for Double Elim, we need to distinguish Winners vs Losers bracket matches.
// We can use a 'bracket_group' column in tournament_matches. 
// Default 'winners' (or 0). Losers 'losers' (or 1). Finals 'finals'.
$check_m = $conn->query("SHOW COLUMNS FROM `tournament_matches` LIKE 'bracket_group'");
if($check_m->num_rows == 0){
    $sql_m = "ALTER TABLE `tournament_matches` ADD COLUMN `bracket_group` varchar(50) DEFAULT 'winners' AFTER `match_round`";
    if($conn->query($sql_m)){
         echo "Column 'bracket_group' added to tournament_matches.<br>";
    } else {
         echo "Error adding bracket_group: " . $conn->error . "<br>";
    }
}

echo "Database schema update for Tournament Formats completed.";
?>
