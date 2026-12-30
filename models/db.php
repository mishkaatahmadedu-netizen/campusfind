<?php
// Database connection using MySQLi (same simple style as faculty's models/db.php)
$conn = mysqli_connect("localhost", "root", "", "campusfind_db");

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Support emojis and special characters properly
mysqli_set_charset($conn, "utf8mb4");
?>
