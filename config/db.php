<?php
$servername = "localhost";
$username = "root";
$password = ""; // Default XAMPP MySQL password is blank
$database = "cafe_db";
$port = 3307; // Your custom port

// Create connection
$conn = new mysqli($servername, $username, $password, $database, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>