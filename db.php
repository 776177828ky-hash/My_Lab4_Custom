<?php
// Database connection for My Lab 4
$host = "localhost";
$dbname = "school_db";
$username = "root";
$password = ""; // Change this if your MySQL account has a password.

$conn = new mysqli($host, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
