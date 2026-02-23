<?php
// 1. Configuration for XAMPP
$host = "localhost";    
$user = "root";         // Default XAMPP username is root
$pass = "";             // Default XAMPP password is empty
$dbname = "task_manager"; // The database name you created in phpMyAdmin

// 2. Establish the connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// 3. Check if the connection worked
if (!$conn) {
    // If it fails, we show the exact error
    die("Database connection failed: " . mysqli_connect_error());
}

// 4. Set the character set to utf8mb4 (Recommended)
// This prevents errors with emojis or special characters in your tasks
mysqli_set_charset($conn, "utf8mb4");

?>