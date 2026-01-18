<?php
require_once('config.php');

$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "
CREATE TABLE IF NOT EXISTS `tournaments` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) NOT NULL,
  `player_count` int(10) NOT NULL, 
  `modality` varchar(50) NOT NULL, 
  `type` varchar(50) NOT NULL DEFAULT 'Single Elimination',
  `status` tinyint(4) NOT NULL DEFAULT 0, 
  `winner_id` int(30) DEFAULT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  `date_updated` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tournament_players` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `name` varchar(250) NOT NULL,
  `department` varchar(250) NOT NULL,
  `club` varchar(250) NOT NULL,
  `date_created` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tournament_inscriptions` (
  `tournament_id` int(30) NOT NULL,
  `player_id` int(30) NOT NULL,
  `seed` int(10) DEFAULT NULL,
  PRIMARY KEY (`tournament_id`, `player_id`),
  FOREIGN KEY (`tournament_id`) REFERENCES `tournaments`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`player_id`) REFERENCES `tournament_players`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS `tournament_matches` (
  `id` int(30) NOT NULL AUTO_INCREMENT,
  `tournament_id` int(30) NOT NULL,
  `match_round` int(10) NOT NULL,
  `match_index` int(10) NOT NULL,
  `player1_id` int(30) DEFAULT NULL,
  `player2_id` int(30) DEFAULT NULL,
  `score1` int(10) NOT NULL DEFAULT 0,
  `score2` int(10) NOT NULL DEFAULT 0,
  `winner_id` int(30) DEFAULT NULL,
  PRIMARY KEY (`id`),
  FOREIGN KEY (`tournament_id`) REFERENCES `tournaments`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
";

if ($conn->multi_query($sql) === TRUE) {
    echo "Tables created successfully";
} else {
    echo "Error creating tables: " . $conn->error;
}

$conn->close();
?>
