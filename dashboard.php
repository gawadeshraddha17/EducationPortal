<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: admin.php"); // Redirect to login if not logged in
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            text-align: center;
            margin: 0;
            padding: 0;
        }
        .container {
            background: #fff;
            padding: 20px;
            border-radius: 10px;
            width: 50%;
            margin: 50px auto;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.2);
        }
        h2 {
            color: #333;
        }
        .btn {
            display: block;
            background: #007bff;
            color: white;
            padding: 10px;
            margin: 10px auto;
            width: 80%;
            text-align: center;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn:hover {
            background: #0056b3;
        }
        .logout-btn {
            background: #dc3545;
        }
        .logout-btn:hover {
            background: #a71d2a;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Welcome, Admin!</h2>
    <p>Manage your website from here:</p>

    <a href="manage_users.php" class="btn">Manage Users</a>
    <a href="manage_content.php" class="btn">Manage Content</a>
    <a href="settings.php" class="btn">Settings</a>
    <a href="logout.php" class="btn logout-btn">Logout</a>
</div>

</body>
</html>

