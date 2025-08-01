<?php
session_start(); // Start session

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    die("Error: This page must be accessed via form submission!");
}

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$confirmpassword = $_POST['confirmpassword'] ?? '';

// Validate form fields
if (!$name || !$email || !$password || !$confirmpassword) {
    die("❌ Error: All fields are required!");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("❌ Error: Invalid email format!");
}

if ($password !== $confirmpassword) {
    die("❌ Error: Passwords do not match!");
}

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Connect to MySQL
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die('❌ Database Connection Failed: ' . $conn->connect_error);
}

// Check if email already exists
$checkEmail = $conn->prepare("SELECT id FROM registration WHERE email = ?");
$checkEmail->bind_param("s", $email);
$checkEmail->execute();
$checkEmail->store_result();

if ($checkEmail->num_rows > 0) {
    die("❌ Error: Email already registered!");
}

$checkEmail->close();

// Insert user data
$stmt = $conn->prepare("INSERT INTO registration (name, email, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "<script>alert('✅ Registration Successful!'); window.location.href = 'login.html';</script>";
} else {
    echo "❌ Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
