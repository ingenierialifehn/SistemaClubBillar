<?php
require_once('initialize.php');
require_once('classes/DBConnection.php');

$db = new DBConnection();
$conn = $db->conn;

$data = [];

// Fetch categories
$categories = $conn->query("SELECT * FROM category_list");
$data['categories'] = $categories->fetch_all(MYSQLI_ASSOC);

// Fetch products
$products = $conn->query("SELECT * FROM menu_list");
$data['products'] = $products->fetch_all(MYSQLI_ASSOC);

echo json_encode($data, JSON_PRETTY_PRINT);
?>
