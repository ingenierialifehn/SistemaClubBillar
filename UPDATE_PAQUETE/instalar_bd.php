<?php
// installer.php - Single file installer for Tournaments Module
// Instructions: Place this in the root of your application (where config.php resides) and run it in browser.

// Try to load config from current dir, if not, try parent dir (useful for testing inside UPDATE_PAQUETE)
if(file_exists('config.php')){
    require_once('config.php');
} elseif(file_exists('../config.php')){
    require_once('../config.php');
} else {
    die("Error: No se encuentra config.php. Asegurate de poner este archivo en la raiz del sistema.");
}

// Config.php already initializes $conn. Check if it works.
if (!isset($conn) || $conn->connect_error) {
    die("Connection failed: " . (isset($conn) ? $conn->connect_error : "Database object not initialized."));
}

echo "<h2>Instalación modulo Torneos</h2>";

// 1. Create Tables
$tables_sql = [
    "CREATE TABLE IF NOT EXISTS `tournaments` (
      `id` int(30) NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `modality` varchar(100) NOT NULL,
      `start_date` date DEFAULT NULL,
      `end_date` date DEFAULT NULL,
      `status` tinyint(1) NOT NULL DEFAULT 0,
      `date_created` datetime NOT NULL DEFAULT current_timestamp(),
      `date_updated` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
      `format` varchar(50) DEFAULT 'individual',
      `player_count` int(11) DEFAULT 64,
      `type` varchar(50) DEFAULT 'Single Elimination',
      `tables` varchar(255) DEFAULT '',
      `prize_distribution` text DEFAULT NULL,
      `entry_fee` decimal(10,2) DEFAULT 0.00,
      `play_days` varchar(255) DEFAULT NULL,
      `start_time` time DEFAULT NULL,
      `end_time` time DEFAULT NULL,
      `match_duration` int(11) DEFAULT 60,
      `active_round` int(11) DEFAULT 0,
      `winner_id` varchar(50) DEFAULT NULL,
      `league_config` text DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    "CREATE TABLE IF NOT EXISTS `tournament_players` (
      `id` int(30) NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `club` varchar(255) DEFAULT NULL,
      `department` varchar(255) DEFAULT NULL,
      `date_created` datetime NOT NULL DEFAULT current_timestamp(),
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    "CREATE TABLE IF NOT EXISTS `tournament_inscriptions` (
      `id` int(30) NOT NULL AUTO_INCREMENT,
      `tournament_id` int(30) NOT NULL,
      `player_id` int(30) NOT NULL,
      `status` tinyint(1) NOT NULL DEFAULT 1,
      `date_created` datetime NOT NULL DEFAULT current_timestamp(),
      `team_id` varchar(50) DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    "CREATE TABLE IF NOT EXISTS `tournament_matches` (
      `id` int(30) NOT NULL AUTO_INCREMENT,
      `tournament_id` int(30) NOT NULL,
      `match_round` int(11) NOT NULL,
      `match_index` int(11) NOT NULL,
      `player1_id` varchar(50) DEFAULT NULL,
      `player2_id` varchar(50) DEFAULT NULL,
      `score1` int(11) NOT NULL DEFAULT 0,
      `score2` int(11) NOT NULL DEFAULT 0,
      `winner_id` varchar(50) DEFAULT NULL,
      `bracket_group` varchar(50) DEFAULT 'winners',
      `scheduled_datetime` datetime DEFAULT NULL,
      `match_group` varchar(50) DEFAULT NULL,
      `assigned_table_id` int(11) DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
];

foreach($tables_sql as $sql){
    if($conn->query($sql) === TRUE){
        echo "Table check/create OK.<br>";
    } else {
        echo "Error creating table: " . $conn->error . "<br>";
    }
}

// 2. Add Missing Columns (If tables existed but were old)
$updates = [
    'tournaments' => [
        'start_date' => 'DATE NULL DEFAULT NULL',
        'play_days' => 'VARCHAR(255) NULL DEFAULT NULL',
        'league_config' => 'TEXT NULL DEFAULT NULL',
        'active_round' => 'INT DEFAULT 0'
    ],
    'tournament_matches' => [
        'scheduled_datetime' => 'DATETIME NULL DEFAULT NULL',
        'match_group' => 'VARCHAR(50) NULL DEFAULT NULL',
        'bracket_group' => "VARCHAR(50) DEFAULT 'winners'"
    ],
    'tournament_inscriptions' => [
        'team_id' => 'VARCHAR(50) DEFAULT NULL'
    ]
];

foreach ($updates as $table => $cols) {
    foreach ($cols as $col => $def) {
        $check = $conn->query("SHOW COLUMNS FROM `$table` LIKE '$col'");
        if ($check->num_rows == 0) {
            $sql = "ALTER TABLE `$table` ADD COLUMN `$col` $def";
            if ($conn->query($sql) === TRUE) {
                echo "Added column $col to $table.<br>";
            } else {
                echo "Error adding column $col: " . $conn->error . "<br>";
            }
        }
    }
}

echo "<h3>Instalación Completa. Borra este archivo por seguridad.</h3>";
?>
