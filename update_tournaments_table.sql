ALTER TABLE `tournaments` 
ADD COLUMN `table_count` int(11) DEFAULT 0,
ADD COLUMN `match_win_criteria` varchar(100) DEFAULT '',
ADD COLUMN `entry_fee` double DEFAULT 0,
ADD COLUMN `total_pool` double DEFAULT 0,
ADD COLUMN `house_commission` double DEFAULT 0,
ADD COLUMN `net_prize_pool` double DEFAULT 0,
ADD COLUMN `places_paid` int(11) DEFAULT 1,
ADD COLUMN `prize_distribution` text DEFAULT NULL;
