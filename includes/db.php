<?php
$host = "localhost";
$dbname = "skillmate";
$username = "root";
$password = ""; // XAMPP's default MySQL password is usually blank

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>