<?php
session_start();
// Host is 'localhost' for local XAMPP server
$host = "localhost";
$username = "root";
$password = "";
$dbname = "classroom_management";

// Pinging the database to ensure connection (if needed, Docker handles standard waits)
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>