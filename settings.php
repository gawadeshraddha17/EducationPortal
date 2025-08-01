<?php
session_start();
require 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: admin.php");
    exit();
}

echo "<h2>Settings</h2>";
echo "<p>Change Password (Coming Soon)</p>";

?>
<a href='dashboard.php'>Back</a>
