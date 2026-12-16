<?php
// Database connection (MySQLi object-oriented, same style as sir's example)
// XAMPP default: user "root", no password
$conn = new mysqli("localhost", "root", "", "foodierest");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
