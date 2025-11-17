<?php
$servername = "localhost";   // Localhost since you're running XAMPP
$username   = "root";        // Default MySQL user in XAMPP
$password   = "";            // Leave empty (default in XAMPP)
$database   = "buspass";     // Must match the database you created in phpMyAdmin

// Create connection
$conn = mysqli_connect("localhost", "root", "", "buspass");
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>
