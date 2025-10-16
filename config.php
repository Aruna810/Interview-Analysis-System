<?php
$servername = "localhost";
$username = "root";
$password = "";        // default is empty for XAMPP
$database = "interview_system";  // make sure this database exists

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
