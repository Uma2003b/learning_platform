<?php
session_start();
require_once "../config/db.php";

// ADMIN CHECK
if ($_SESSION['user']['role'] !== 'admin') {
    die("Access denied");
}

// Fetch pending users
$result = $conn->query("SELECT * FROM users WHERE status='pending'");

while ($row = $result->fetch_assoc()) {
    echo $row['email'];

    echo "<form method='POST'>
        <input type='hidden' name='email' value='{$row['email']}'>
        <button name='activate'>Activate</button>
    </form>";
}

// Handle activation
if (isset($_POST['activate'])) {
    $email = $_POST['email'];

    $plain = bin2hex(random_bytes(4));
    $hash  = password_hash($plain, PASSWORD_DEFAULT);

    $stmt = $conn->prepare(
        "UPDATE users SET password=?, status='active' WHERE email=?"
    );
    $stmt->bind_param("ss", $hash, $email);
    $stmt->execute();

    echo "Password for $email is: $plain (email this)";
}
