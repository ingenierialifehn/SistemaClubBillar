<?php
require_once('initialize.php');
require_once('classes/DBConnection.php');

$db = new DBConnection();
$conn = $db->conn;

$username = 'jrodriguez';
echo "Checking user: $username\n";

$result = $conn->query("SELECT * FROM users WHERE username = '$username'");
if ($result && $result->num_rows > 0) {
    $row = $result->fetch_assoc();
    echo "ID: " . $row['id'] . "\n";
    echo "Stored Password (DB): " . $row['password'] . "\n";
    echo "Length: " . strlen($row['password']) . "\n";
} else {
    echo "User found not found.\n";
}
?>
