<?php
session_start();
require_once "../config/db.php";

$email = $_POST['email'];
$pass  = $_POST['password'];

$stmt = $conn->prepare(
    "SELECT * FROM users WHERE email=? AND status='active'"
);
$stmt->bind_param("s", $email);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

if ($user && password_verify($pass, $user['password'])) {

    $_SESSION['user'] = [
        'id' => $user['id'],
        'name' => $user['name'],
        'role' => $user['role']
    ];

    header("Location: ../platform.php");
    exit;
} else {
    echo "Invalid login credentials";
}
