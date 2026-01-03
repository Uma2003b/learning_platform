<?php
session_start();
require_once __DIR__ . '/db.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    header('Location: login.php');
    exit;
}

$message = '';

// Handle password setting and approval
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = (int)$_POST['user_id'];
    $action = $_POST['action'];
    
    if ($action === 'set_password') {
        $password = trim($_POST['password']);
        if ($password) {
            // Always hash the password properly
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $mysqli = get_db();
            $sql = "UPDATE users SET password = ?, status = 'approved' WHERE id = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('si', $hashed_password, $user_id);
            
            if ($stmt->execute()) {
                $message = "Password set and user approved successfully.";
            }
            $stmt->close();
        }
    } elseif ($action === 'reject') {
        $mysqli = get_db();
        $sql = "UPDATE users SET status = 'rejected' WHERE id = ?";
        $stmt = $mysqli->prepare($sql);
        $stmt->bind_param('i', $user_id);
        
        if ($stmt->execute()) {
            $message = "User rejected successfully.";
        }
        $stmt->close();
    }
}

// Get pending users
$mysqli = get_db();
$sql = "SELECT * FROM users WHERE status = 'pending' ORDER BY created_at DESC";
$result = $mysqli->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - User Approvals</title>
</head>
<body class="bg-gray-100 p-6">
    <div class="max-w-6xl mx-auto">
        <div class="bg-white shadow rounded-lg p-6">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold">User Approvals</h1>
                <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">Logout</a>
            </div>

            <?php if ($message): ?>
                <div class="p-4 mb-4 bg-green-50 text-green-800 rounded">
                    <?= htmlspecialchars($message) ?>
                </div>
            <?php endif; ?>

            <div class="overflow-x-auto">
                <table class="w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="border border-gray-300 p-2">Name</th>
                            <th class="border border-gray-300 p-2">Email</th>
                            <th class="border border-gray-300 p-2">Role</th>
                            <th class="border border-gray-300 p-2">Education</th>
                            <th class="border border-gray-300 p-2">Experience</th>
                            <th class="border border-gray-300 p-2">Registered</th>
                            <th class="border border-gray-300 p-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($user = $result->fetch_assoc()): ?>
                            <tr>
                                <td class="border border-gray-300 p-2"><?= htmlspecialchars($user['full_name']) ?></td>
                                <td class="border border-gray-300 p-2"><?= htmlspecialchars($user['email']) ?></td>
                                <td class="border border-gray-300 p-2"><?= htmlspecialchars($user['role']) ?></td>
                                <td class="border border-gray-300 p-2"><?= htmlspecialchars($user['education_level']) ?></td>
                                <td class="border border-gray-300 p-2"><?= htmlspecialchars($user['experience_level']) ?></td>
                                <td class="border border-gray-300 p-2"><?= date('Y-m-d', strtotime($user['created_at'])) ?></td>
                                <td class="border border-gray-300 p-2">
                                    <form method="POST" class="flex gap-2 items-center">
                                        <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                        <input type="password" name="password" placeholder="Set password" class="px-2 py-1 border rounded text-sm" required>
                                        <button type="submit" name="action" value="set_password" class="bg-green-500 text-white px-3 py-1 rounded text-sm hover:bg-green-600">Set & Approve</button>
                                        <button type="submit" name="action" value="reject" class="bg-red-500 text-white px-3 py-1 rounded text-sm hover:bg-red-600">Reject</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>