<?php
require_once('initialize.php');
require_once('classes/DBConnection.php');

$db = new DBConnection();
$conn = $db->conn;

$username = 'jrodriguez';
$password_plain = '1994';
$password_hash = md5($password_plain);

echo "Fixing user: $username\n";
echo "Setting password to MD5('$password_plain') = $password_hash\n";

$sql = "UPDATE users SET password = '$password_hash' WHERE username = '$username'";
if ($conn->query($sql) === TRUE) {
    echo "User updated successfully.\n";
} else {
    echo "Error updating record: " . $conn->error . "\n";
}

$conn->close();
?>
