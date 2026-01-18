<?php
require_once('config.php');

$conn->query("ALTER TABLE purchase_items ADD COLUMN unit varchar(50) DEFAULT 'Unidad' AFTER product_id");
$conn->query("ALTER TABLE purchase_items ADD COLUMN conversion float DEFAULT 1 AFTER unit");

echo "Columns added successfully";
?>
