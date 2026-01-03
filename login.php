<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $role = trim($_POST['role'] ?? '');

    // Basic validation
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    }
    if ($password === '') {
        $errors[] = 'Password is required.';
    }
    if ($role === '') {
        $errors[] = 'Role is required.';
    }

    if (empty($errors)) {
        $mysqli = get_db();
        if (!$mysqli) {
            $errors[] = 'Database connection error.';
        } else {
            $sql = "SELECT id, full_name, email, password, role, status FROM users WHERE email = ? AND role = ?";
            $stmt = $mysqli->prepare($sql);
            $stmt->bind_param('ss', $email, $role);
            $stmt->execute();
            $result = $stmt->get_result();
            
            // Debug: Check what we found
            error_log("Login attempt - Email: $email, Role: $role, Rows found: " . $result->num_rows);
            
            if ($result->num_rows === 1) {
                $user = $result->fetch_assoc();
                
                // Debug: Log user data
                error_log("User found - Status: " . $user['status'] . ", Has password: " . (!empty($user['password']) ? 'Yes' : 'No'));
                
                if (!empty($user['password']) && password_verify($password, $user['password'])) {
                    if ($user['status'] === 'approved') {
                        $_SESSION['user_id'] = $user['id'];
                        $_SESSION['user_name'] = $user['full_name'];
                        $_SESSION['user_email'] = $user['email'];
                        $_SESSION['user_role'] = $user['role'];
                        
                        // All users redirect to platform_auth.php
                        // Admin access is handled within platform.html based on role
                        header('Location: platform_auth.php');
                        exit;
                    } else {
                        $errors[] = 'Your account is pending approval.';
                    }
                } elseif (empty($user['password'])) {
                    $errors[] = 'Your account is pending password setup.';
                } else {
                    $errors[] = 'Invalid password.';
                }
            } else {
                $errors[] = 'Invalid email or role combination.';
            }
            $stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Rural-IT-Hub Learning Platform</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <link rel="stylesheet" href="static/styles.css">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'primary-dark': '#047857',
                        'accent-main': '#34d399',
                        'secondary-accent': '#f59e0b',
                        'accent-light': '#ecfdf5',
                        'bg-light': '#f0fdf4',
                        'text-dark': '#1f2937',
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                }
            }
        }
    </script>
</head>
<body class="bg-bg-light font-sans antialiased text-text-dark min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4">
        <div class="bg-white shadow-xl rounded-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-primary-dark mb-2">Login</h1>
                <p class="text-gray-600">Welcome back to Rural-IT-Hub</p>
            </div>

            <?php if (!empty($errors)): ?>
                <div class="p-4 mb-6 bg-red-50 text-red-800 rounded-lg">
                    <ul class="list-disc pl-5">
                        <?php foreach ($errors as $error): ?>
                            <li><?= htmlspecialchars($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" class="space-y-6">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" id="email" name="email" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent"
                           value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <input type="password" id="password" name="password" required 
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent">
                </div>

                <div>
                    <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <select id="role" name="role" required 
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent">
                        <option value="">Select Role</option>
                        <option value="learner" <?= ($_POST['role'] ?? '') === 'learner' ? 'selected' : '' ?>>Learner</option>
                        <option value="trainer" <?= ($_POST['role'] ?? '') === 'trainer' ? 'selected' : '' ?>>Trainer</option>
                        <option value="admin" <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                    </select>
                </div>

                <button type="submit" 
                        class="w-full bg-primary-dark text-white py-2 px-4 rounded-lg hover:bg-accent-main transition duration-300 font-medium">
                    Login
                </button>
            </form>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="register.php" class="text-accent-main hover:text-primary-dark font-medium">Register here</a>
                </p>
                <p class="mt-2">
                    <a href="index.php" class="text-gray-500 hover:text-primary-dark">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>