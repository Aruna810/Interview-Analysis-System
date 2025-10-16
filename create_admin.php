<?php
include 'config.php';

// Admin credentials
$username = 'aruna';
$password = 'aruna8104';

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert into database
$sql = "INSERT INTO admin (username, password) VALUES ('$username', '$hashed_password')";
if($conn->query($sql)){
    echo "Admin created successfully!";
} else {
    echo "Error: " . $conn->error;
}
?>
