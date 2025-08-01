<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'test');

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    // Fetch user from database
    $stmt = $conn->prepare("SELECT id, name, password FROM registration WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $name, $hashed_password);
        $stmt->fetch();

        // Verify password
        if (password_verify($password, $hashed_password)) {
            // Set session variables
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;

            echo "<script>alert('✅ Login successful!'); window.location.href='dashboard.php';</script>";
            exit();
        } else {
            echo "<script>alert('❌ Incorrect password! Try again.'); window.location.href='login.html';</script>";
        }
    } else {
        echo "<script>alert('❌ No account found! Please register.'); window.location.href='registration.html';</script>";
    }
    $stmt->close();
}
$conn->close();
?>
