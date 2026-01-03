<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$user_role = $_SESSION['user_role'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];

// Read the platform.html content
$platform_content = file_get_contents('platform.html');

// Add authentication variables to the JavaScript
$auth_script = "
<script>
// Authentication variables from PHP
window.userRole = '" . $user_role . "';
window.userName = '" . htmlspecialchars($user_name, ENT_QUOTES) . "';
window.userEmail = '" . htmlspecialchars($user_email, ENT_QUOTES) . "';

// Override the userRole from localStorage with authenticated role
localStorage.setItem('userRole', window.userRole);
</script>
";

// Add logout functionality to header
$header_update = '
            <header class="flex justify-between items-center mb-8">
                <div class="flex flex-col">
                    <span class="text-lg font-semibold text-gray-800">Rural-IT-Hub Learning Platform</span>
                    <span class="text-sm text-gray-500">Welcome ' . htmlspecialchars($user_name) . ' (' . htmlspecialchars($user_role) . ')</span>
                </div>
                <div class="flex items-center space-x-4">';

if ($user_role === 'admin') {
    $header_update .= '';
}

$header_update .= '
                    <a href="logout.php" class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition duration-300 font-medium">Logout</a>
                </div>
            </header>';

// Replace the existing header in platform.html
$platform_content = preg_replace(
    '/<header class="flex justify-between items-center mb-8">.*?<\/header>/s',
    $header_update,
    $platform_content
);

// Insert authentication script before closing </body> tag
$platform_content = str_replace('</body>', $auth_script . '</body>', $platform_content);

// Output the modified content
echo $platform_content;
?>