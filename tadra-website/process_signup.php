<?php
session_start();
$host = 'localhost:8889';  // MAMP MySQL port
$db   = 'schema';
$user = 'root';
$pass = 'root';  // MAMP default password

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die('Connection failed: ' . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = $_POST['fullname'] ?? '';
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Check if passwords match
    if ($password !== $confirm_password) {
        header('Location: signup.php?error=nomatch');
        exit;
    }

    // Hash the password for security
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO administrator (fullname, username, password, role, created_at) VALUES (?, ?, ?, 'user', NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sss", $fullname, $username, $hashed_password);

    if ($stmt->execute()) {
        header('Location: login.html?signup=success');
        exit;
    } else {
        header('Location: signup.php?error=1');
        exit;
    }
}
?>