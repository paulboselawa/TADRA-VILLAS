<?php
session_start();

ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.html');
    exit;
}

$dbHost = '127.0.0.1';
$dbPort = 8889;   // MAMP MySQL port
$dbUser = 'root';
$dbPass = 'root';
$dbName = 'schema';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($username === '' || $password === '') {
    header('Location: login.html?error=missing');
    exit;
}

$conn = new mysqli($dbHost, $dbUser, $dbPass, $dbName, $dbPort);
if ($conn->connect_error) {
    header('Location: login.html?error=db');
    exit;
}

/* --- removed role column from query --- */
$stmt = $conn->prepare('SELECT adminid, fullname, username, password FROM administrator WHERE username = ? LIMIT 1');
if (!$stmt) {
    $conn->close();
    header('Location: login.html?error=db');
    exit;
}
$stmt->bind_param('s', $username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header('Location: login.html?error=invalid');
    exit;
}

$stmt->bind_result($adminid, $fullname, $dbUsername, $dbHash);
$stmt->fetch();
$stmt->close();

/* Accept hashed passwords (preferred). If stored value is plain text (legacy), allow direct compare as fallback. */
$verified = false;
if (is_string($dbHash) && $dbHash !== '') {
    if (password_verify($password, $dbHash)) {
        $verified = true;
    } elseif ($password === $dbHash) {
        // fallback for plain-text stored password (not recommended)
        $verified = true;
    }
}

if (!$verified) {
    $conn->close();
    header('Location: login.html?error=invalid');
    exit;
}

/* Successful login */
/* Determine admin by username (remove role dependency) */
session_regenerate_id(true);
if (strtolower($dbUsername) === 'admin') {
    $_SESSION['is_admin']   = true;
    $_SESSION['admin_id']   = (int)$aid;
    $_SESSION['admin_name'] = $fullname ?: $dbUsername;
    $conn->close();
    header('Location: admin_dashboard.php');
    exit;
}

/* Non-admin fallback */
$_SESSION['user_id']   = (int)$aid;
$_SESSION['user_name'] = $fullname ?: $dbUsername;
$conn->close();
header('Location: index.php');
exit;
?>