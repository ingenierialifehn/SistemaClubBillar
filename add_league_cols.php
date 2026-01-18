<?php
require_once('config.php');

// $conn is already initialized in config.php

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Add columns to tournaments table
$cols = [
    "start_date" => "DATE NULL DEFAULT NULL",
    "play_days" => "VARCHAR(255) NULL DEFAULT NULL",
    "start_time" => "TIME NULL DEFAULT NULL",
    "end_time" => "TIME NULL DEFAULT NULL",
    "match_duration" => "INT DEFAULT 60",
    "league_config" => "TEXT NULL DEFAULT NULL" // To store JSON config for groups/qualifiers
];

foreach ($cols as $col => $def) {
    $check = $conn->query("SHOW COLUMNS FROM `tournaments` LIKE '$col'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE `tournaments` ADD COLUMN `$col` $def";
        if ($conn->query($sql) === TRUE) {
            echo "Added column $col to tournaments table.<br>";
        } else {
            echo "Error adding column $col: " . $conn->error . "<br>";
        }
    } else {
        echo "Column $col already exists in tournaments.<br>";
    }
}

// Add columns to tournament_matches table
$match_cols = [
    "scheduled_datetime" => "DATETIME NULL DEFAULT NULL",
    "match_group" => "VARCHAR(50) NULL DEFAULT NULL" // 'A', 'B', etc.
];

foreach ($match_cols as $col => $def) {
    $check = $conn->query("SHOW COLUMNS FROM `tournament_matches` LIKE '$col'");
    if ($check->num_rows == 0) {
        $sql = "ALTER TABLE `tournament_matches` ADD COLUMN `$col` $def";
        if ($conn->query($sql) === TRUE) {
            echo "Added column $col to tournament_matches table.<br>";
        } else {
            echo "Error adding column $col: " . $conn->error . "<br>";
        }
    } else {
        echo "Column $col already exists in tournament_matches.<br>";
    }
}

echo "Database update complete.";
?>
