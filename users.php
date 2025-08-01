<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

echo "<h2>Manage Users</h2>";

// Fetch users from the database
$sql = "SELECT id, username FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<ul>";
    while ($row = $result->fetch_assoc()) {
        echo "<li>{$row['username']} <a href='delete_user.php?id={$row['id']}'>Delete</a></li>";
    }
    echo "</ul>";
} else {
    echo "No users found.";
}

$conn->close();
?>
<a href='dashboard.php'>Back</a>
