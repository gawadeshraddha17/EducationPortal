<?php
$host = "localhost";
$user = "root";  // Default user in XAMPP
$pass = "";      // Default password is empty
$dbname = "test"; // Your database name

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Database connection failed: " . mysqli_connect_error());
}
?>
