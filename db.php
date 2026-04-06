<?php
$host = "localhost";
$user = "root";       
$password = "";       
$dbname = "hostel_management";

$conn = new mysqli("localhost", "root", "", "hostel_management", 3307);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
