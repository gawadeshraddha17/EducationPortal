<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Check if user already exists
    $stmt = $conn->prepare("SELECT id FROM registration WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<script>alert('❌ Email already registered! Try logging in.'); window.location.href='login.html';</script>";
    } else {
        // Hash the password before saving
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        // Insert new user into the database
        $stmt = $conn->prepare("INSERT INTO registration (name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $hashed_password);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Registration successful! You can now log in.'); window.location.href='login.html';</script>";
        } else {
            echo "<script>alert('❌ Registration failed! Try again.');</script>";
        }
    }
    $stmt->close();
}
$conn->close();
?>
