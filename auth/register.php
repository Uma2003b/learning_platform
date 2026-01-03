<?php
require_once "../config/db.php";

$name  = $_POST['name'];
$email = $_POST['email'];
$role  = $_POST['role'];

$stmt = $conn->prepare(
    "INSERT INTO users (name, email, role, status) VALUES (?, ?, ?, 'pending')"
);
$stmt->bind_param("sss", $name, $email, $role);

if ($stmt->execute()) {
    echo "Registration successful. We will email your login credentials.";
} else {
    echo "Email already registered.";
}
