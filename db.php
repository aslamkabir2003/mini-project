<?php
$servername = "localhost";
$username = "root";
$password = "";  // Default XAMPP MySQL password is empty
$database = "mini_social_media";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
