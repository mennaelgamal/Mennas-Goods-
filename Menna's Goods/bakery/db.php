<?php
$host = 'localhost';
$user = 'root';
$pass = ''; // default XAMPP password
$db   = 'your_database_name';

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}
?>
