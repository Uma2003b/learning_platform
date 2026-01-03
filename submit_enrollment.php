<?php
include "db.php";

// Helper for safe POST values
function s($key, $default = '') {
    return isset($_POST[$key]) ? trim($_POST[$key]) : $default;
}

// Collect data
$bootcamp_name = s('bootcamp_name');
$full_name = s('full_name');
$email = s('email');
$phone = s('phone');
$whatsapp = s('whatsapp');
$country = s('country');
$timezone = s('timezone');
$education_level = s('education_level');
$field_of_study = s('field_of_study');
$graduation_status = s('graduation_status');
$current_status = s('current_status');

$prior_knowledge = isset($_POST['prior_knowledge']) && is_array($_POST['prior_knowledge'])
    ? implode(', ', $_POST['prior_knowledge'])
    : '';

$preferred_learning_mode = s('preferred_learning_mode');
$preferred_batch_time = s('preferred_batch_time');
$weekly_time_commitment = s('weekly_time_commitment');

// INSERT INTO CORRECT TABLE
$sql = "INSERT INTO bootcamp_enrollments (
    bootcamp_name,
    full_name,
    email,
    phone,
    whatsapp,
    country,
    timezone,
    education_level,
    field_of_study,
    graduation_status,
    current_status,
    prior_knowledge,
    preferred_learning_mode,
    preferred_batch_time,
    weekly_time_commitment
) VALUES (
    '$bootcamp_name',
    '$full_name',
    '$email',
    '$phone',
    '$whatsapp',
    '$country',
    '$timezone',
    '$education_level',
    '$field_of_study',
    '$graduation_status',
    '$current_status',
    '$prior_knowledge',
    '$preferred_learning_mode',
    '$preferred_batch_time',
    '$weekly_time_commitment'
)";

if (!mysqli_query($conn, $sql)) {
    die("Database error: " . mysqli_error($conn));
}

mysqli_close($conn);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Enrollment Successful</title>
    <style>
        body { font-family: Arial, background:#f4f4f4; margin:0; height:100vh; display:flex; align-items:center; justify-content:center; }
        .card { width:420px; background:#fff; padding:22px; border-radius:10px; box-shadow:0 8px 24px rgba(0,0,0,0.08); text-align:center; }
        h2 { margin:0 0 8px; }
        p { color:#333; margin:8px 0 18px; }
        .info { color:#555; font-size:14px; }
        button { background:#16a34a; color:#fff; border:none; padding:10px 14px; border-radius:6px; cursor:pointer; }
    </style>
</head>
<body>
    <div class="card" role="status">
        <h2>Enrollment Successful 🎉</h2>
        <p class="info">
            We'll get back to you at <strong><?php echo htmlspecialchars($email); ?></strong> soon.
        </p>
        <form action="index.php" method="GET">
            <button type="submit">OK</button>
        </form>
    </div>
</body>
</html>
