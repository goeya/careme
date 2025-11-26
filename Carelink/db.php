<?php
// db.php
// Database connection file used across the app.
// Edit these values if your MySQL credentials are different.

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "carelink";

// Create connection (mysqli)
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    // Be careful not to leak credentials on production systems.
    die("Database connection failed: " . mysqli_connect_error());
}

// Optional: set charset
mysqli_set_charset($conn, "utf8mb4");
?>
