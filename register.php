<?php
session_start();
require_once __DIR__ . '/db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect and sanitize form data
    $full_name = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $role = trim($_POST['role'] ?? '');
    $education_level = trim($_POST['education_level'] ?? '');
    $country = trim($_POST['country'] ?? '');
    $timezone = trim($_POST['timezone'] ?? '');
    $learning_goal = trim($_POST['learning_goal'] ?? '');

    // Basic validation
    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Valid email is required.';
    } elseif (!preg_match('/^[a-zA-Z0-9._%+-]+@(gmail|yahoo|outlook|hotmail|icloud)\.com$/', $email)) {
        $errors[] = 'Please use a valid email from Gmail, Yahoo, Outlook, Hotmail, or iCloud.';
    }
    if ($phone !== '' && !preg_match('/^[\+]?[1-9]?[0-9]{7,15}$/', $phone)) {
        $errors[] = 'Please enter a valid phone number (7-15 digits, optional + and country code).';
    }
    if ($role === '') $errors[] = 'Role is required.';

    if (empty($errors)) {
        $mysqli = get_db();
        if (!$mysqli) {
            $errors[] = 'Database connection error.';
        } else {
            // Check if email or phone already exists
            $check_sql = "SELECT id FROM users WHERE email = ? OR (phone IS NOT NULL AND phone != '' AND phone = ?)";
            $check_stmt = $mysqli->prepare($check_sql);
            $check_stmt->bind_param('ss', $email, $phone);
            $check_stmt->execute();
            $result = $check_stmt->get_result();
            
            if ($result->num_rows > 0) {
                $errors[] = 'Email or phone number already registered.';
            } else {
                // Insert user without password (will be set by admin later)
                $sql = "INSERT INTO users (full_name, email, phone, role, education_level, country, timezone, learning_goal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
                $stmt = $mysqli->prepare($sql);
                $stmt->bind_param('ssssssss', $full_name, $email, $phone, $role, $education_level, $country, $timezone, $learning_goal);
                
                if ($stmt->execute()) {
                    $success = true;
                } else {
                    $errors[] = 'Registration failed. Please try again.';
                }
                $stmt->close();
            }
            $check_stmt->close();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Rural-IT-Hub Learning Platform</title>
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
<body class="bg-bg-light font-sans antialiased text-text-dark min-h-screen py-8">
    <div class="max-w-2xl mx-auto px-4">
        <div class="bg-white shadow-xl rounded-lg p-8">
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-primary-dark mb-2">Register</h1>
                <p class="text-gray-600">Join Rural-IT-Hub Learning Platform</p>
            </div>

            <?php if ($success): ?>
                <div class="p-4 mb-6 bg-green-50 text-green-800 rounded-lg">
                    Registration successful! We will get back to you at <?= htmlspecialchars($_POST['email'] ?? 'your email') ?> with login credentials after verification.
                </div>
            <?php else: ?>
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
                        <label for="full_name" class="block text-sm font-medium text-gray-700 mb-2">Full Name *</label>
                        <input type="text" id="full_name" name="full_name" required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent"
                               value="<?= htmlspecialchars($_POST['full_name'] ?? '') ?>">
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                            <input type="email" id="email" name="email" required 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent"
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone</label>
                            <input type="tel" id="phone" name="phone" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent"
                                   placeholder="+1234567890 or 1234567890"
                                   pattern="[\+]?[1-9]?[0-9]{7,15}"
                                   title="Enter a valid phone number (7-15 digits, optional + and country code)"
                                   value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
                        </div>
                    </div>

                    <div>
                        <label for="role" class="block text-sm font-medium text-gray-700 mb-2">Role *</label>
                        <select id="role" name="role" required 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent">
                            <option value="">Select Role</option>
                            <option value="learner" <?= ($_POST['role'] ?? '') === 'learner' ? 'selected' : '' ?>>Learner</option>
                            <option value="trainer" <?= ($_POST['role'] ?? '') === 'trainer' ? 'selected' : '' ?>>Trainer</option>
                            <option value="admin" <?= ($_POST['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label for="education_level" class="block text-sm font-medium text-gray-700 mb-2">Education Level</label>
                        <select id="education_level" name="education_level" 
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent">
                            <option value="">Select</option>
                            <option value="High School" <?= ($_POST['education_level'] ?? '') === 'High School' ? 'selected' : '' ?>>High School</option>
                            <option value="Diploma" <?= ($_POST['education_level'] ?? '') === 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                            <option value="Bachelors" <?= ($_POST['education_level'] ?? '') === 'Bachelors' ? 'selected' : '' ?>>Bachelors</option>
                            <option value="Masters" <?= ($_POST['education_level'] ?? '') === 'Masters' ? 'selected' : '' ?>>Masters</option>
                            <option value="PhD" <?= ($_POST['education_level'] ?? '') === 'PhD' ? 'selected' : '' ?>>PhD</option>
                            <option value="Other" <?= ($_POST['education_level'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                        </select>
                    </div>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label for="country" class="block text-sm font-medium text-gray-700 mb-2">Country</label>
                            <select id="country" name="country" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent">
                                <option value="">Select Country</option>
                                <option value="United States" <?= ($_POST['country'] ?? '') === 'United States' ? 'selected' : '' ?>>United States</option>
                                <option value="Canada" <?= ($_POST['country'] ?? '') === 'Canada' ? 'selected' : '' ?>>Canada</option>
                                <option value="United Kingdom" <?= ($_POST['country'] ?? '') === 'United Kingdom' ? 'selected' : '' ?>>United Kingdom</option>
                                <option value="Australia" <?= ($_POST['country'] ?? '') === 'Australia' ? 'selected' : '' ?>>Australia</option>
                                <option value="Germany" <?= ($_POST['country'] ?? '') === 'Germany' ? 'selected' : '' ?>>Germany</option>
                                <option value="France" <?= ($_POST['country'] ?? '') === 'France' ? 'selected' : '' ?>>France</option>
                                <option value="India" <?= ($_POST['country'] ?? '') === 'India' ? 'selected' : '' ?>>India</option>
                                <option value="Japan" <?= ($_POST['country'] ?? '') === 'Japan' ? 'selected' : '' ?>>Japan</option>
                                <option value="China" <?= ($_POST['country'] ?? '') === 'China' ? 'selected' : '' ?>>China</option>
                                <option value="Brazil" <?= ($_POST['country'] ?? '') === 'Brazil' ? 'selected' : '' ?>>Brazil</option>
                                <option value="Mexico" <?= ($_POST['country'] ?? '') === 'Mexico' ? 'selected' : '' ?>>Mexico</option>
                                <option value="South Africa" <?= ($_POST['country'] ?? '') === 'South Africa' ? 'selected' : '' ?>>South Africa</option>
                                <option value="Nigeria" <?= ($_POST['country'] ?? '') === 'Nigeria' ? 'selected' : '' ?>>Nigeria</option>
                                <option value="Kenya" <?= ($_POST['country'] ?? '') === 'Kenya' ? 'selected' : '' ?>>Kenya</option>
                                <option value="Other" <?= ($_POST['country'] ?? '') === 'Other' ? 'selected' : '' ?>>Other</option>
                            </select>
                        </div>
                        <div>
                            <label for="timezone" class="block text-sm font-medium text-gray-700 mb-2">Timezone</label>
                            <select id="timezone" name="timezone" 
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent">
                                <option value="">Select Timezone</option>
                                <option value="UTC-12:00" <?= ($_POST['timezone'] ?? '') === 'UTC-12:00' ? 'selected' : '' ?>>UTC-12:00 (Baker Island)</option>
                                <option value="UTC-11:00" <?= ($_POST['timezone'] ?? '') === 'UTC-11:00' ? 'selected' : '' ?>>UTC-11:00 (Hawaii)</option>
                                <option value="UTC-10:00" <?= ($_POST['timezone'] ?? '') === 'UTC-10:00' ? 'selected' : '' ?>>UTC-10:00 (Alaska)</option>
                                <option value="UTC-09:00" <?= ($_POST['timezone'] ?? '') === 'UTC-09:00' ? 'selected' : '' ?>>UTC-09:00 (Pacific)</option>
                                <option value="UTC-08:00" <?= ($_POST['timezone'] ?? '') === 'UTC-08:00' ? 'selected' : '' ?>>UTC-08:00 (Mountain)</option>
                                <option value="UTC-07:00" <?= ($_POST['timezone'] ?? '') === 'UTC-07:00' ? 'selected' : '' ?>>UTC-07:00 (Central)</option>
                                <option value="UTC-06:00" <?= ($_POST['timezone'] ?? '') === 'UTC-06:00' ? 'selected' : '' ?>>UTC-06:00 (Eastern)</option>
                                <option value="UTC-05:00" <?= ($_POST['timezone'] ?? '') === 'UTC-05:00' ? 'selected' : '' ?>>UTC-05:00 (Colombia)</option>
                                <option value="UTC-04:00" <?= ($_POST['timezone'] ?? '') === 'UTC-04:00' ? 'selected' : '' ?>>UTC-04:00 (Atlantic)</option>
                                <option value="UTC-03:00" <?= ($_POST['timezone'] ?? '') === 'UTC-03:00' ? 'selected' : '' ?>>UTC-03:00 (Brazil)</option>
                                <option value="UTC-02:00" <?= ($_POST['timezone'] ?? '') === 'UTC-02:00' ? 'selected' : '' ?>>UTC-02:00 (Mid-Atlantic)</option>
                                <option value="UTC-01:00" <?= ($_POST['timezone'] ?? '') === 'UTC-01:00' ? 'selected' : '' ?>>UTC-01:00 (Azores)</option>
                                <option value="UTC+00:00" <?= ($_POST['timezone'] ?? '') === 'UTC+00:00' ? 'selected' : '' ?>>UTC+00:00 (GMT/London)</option>
                                <option value="UTC+01:00" <?= ($_POST['timezone'] ?? '') === 'UTC+01:00' ? 'selected' : '' ?>>UTC+01:00 (Central Europe)</option>
                                <option value="UTC+02:00" <?= ($_POST['timezone'] ?? '') === 'UTC+02:00' ? 'selected' : '' ?>>UTC+02:00 (Eastern Europe)</option>
                                <option value="UTC+03:00" <?= ($_POST['timezone'] ?? '') === 'UTC+03:00' ? 'selected' : '' ?>>UTC+03:00 (Moscow)</option>
                                <option value="UTC+04:00" <?= ($_POST['timezone'] ?? '') === 'UTC+04:00' ? 'selected' : '' ?>>UTC+04:00 (Dubai)</option>
                                <option value="UTC+05:00" <?= ($_POST['timezone'] ?? '') === 'UTC+05:00' ? 'selected' : '' ?>>UTC+05:00 (Pakistan)</option>
                                <option value="UTC+05:30" <?= ($_POST['timezone'] ?? '') === 'UTC+05:30' ? 'selected' : '' ?>>UTC+05:30 (India)</option>
                                <option value="UTC+06:00" <?= ($_POST['timezone'] ?? '') === 'UTC+06:00' ? 'selected' : '' ?>>UTC+06:00 (Bangladesh)</option>
                                <option value="UTC+07:00" <?= ($_POST['timezone'] ?? '') === 'UTC+07:00' ? 'selected' : '' ?>>UTC+07:00 (Thailand)</option>
                                <option value="UTC+08:00" <?= ($_POST['timezone'] ?? '') === 'UTC+08:00' ? 'selected' : '' ?>>UTC+08:00 (China/Singapore)</option>
                                <option value="UTC+09:00" <?= ($_POST['timezone'] ?? '') === 'UTC+09:00' ? 'selected' : '' ?>>UTC+09:00 (Japan/Korea)</option>
                                <option value="UTC+10:00" <?= ($_POST['timezone'] ?? '') === 'UTC+10:00' ? 'selected' : '' ?>>UTC+10:00 (Australia East)</option>
                                <option value="UTC+11:00" <?= ($_POST['timezone'] ?? '') === 'UTC+11:00' ? 'selected' : '' ?>>UTC+11:00 (Solomon Islands)</option>
                                <option value="UTC+12:00" <?= ($_POST['timezone'] ?? '') === 'UTC+12:00' ? 'selected' : '' ?>>UTC+12:00 (New Zealand)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="learning_goal" class="block text-sm font-medium text-gray-700 mb-2">Learning Goal</label>
                        <textarea id="learning_goal" name="learning_goal" rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-accent-main focus:border-transparent"
                                  placeholder="What do you hope to achieve with your learning?"><?= htmlspecialchars($_POST['learning_goal'] ?? '') ?></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-primary-dark text-white py-2 px-4 rounded-lg hover:bg-accent-main transition duration-300 font-medium">
                        Register
                    </button>
                </form>
            <?php endif; ?>

            <div class="mt-6 text-center">
                <p class="text-gray-600">
                    Already have an account? 
                    <a href="login.php" class="text-accent-main hover:text-primary-dark font-medium">Login here</a>
                </p>
                <p class="mt-2">
                    <a href="index.php" class="text-gray-500 hover:text-primary-dark">← Back to Home</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>