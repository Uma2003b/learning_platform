<?php
require_once __DIR__ . '/db.php';

// Turn on temporary debugging to show DB errors and incoming POST payload.
// Set to false when issue is resolved.
define('DEBUG_DB', true);

$errors = [];
$success = false;
$insertedId = null;
$prefill = [
    'course'    => isset($_GET['course']) ? trim($_GET['course']) : '',
    'category'  => isset($_GET['category']) ? trim($_GET['category']) : '',
];

// DEBUG: log incoming POST for troubleshooting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && DEBUG_DB) {
    error_log('course_register POST: ' . json_encode($_POST));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // collect and sanitize
    $course    = trim($_POST['course'] ?? '');
    $category  = trim($_POST['category'] ?? '');
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $phone     = trim($_POST['phone'] ?? '');
    $education = trim($_POST['education_level'] ?? '');
    $experience = trim($_POST['experience_level'] ?? '');
    $learning_goal = trim($_POST['learning_goal'] ?? '');
    $country   = trim($_POST['country'] ?? '');
    $timezone  = trim($_POST['timezone'] ?? '');
    $current_status = trim($_POST['current_status'] ?? '');
    $preferred_learning_mode = trim($_POST['preferred_learning_mode'] ?? '');
    $weekly_time_commitment = trim($_POST['weekly_time_commitment'] ?? '');
    $preferred_study_time = trim($_POST['preferred_study_time'] ?? '');
    $career_goal = trim($_POST['career_goal'] ?? '');

    // basic validation
    if ($full_name === '') $errors[] = 'Full name is required.';
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($course === '') $errors[] = 'Course is required.';

    if (empty($errors)) {
        $mysqli = get_db();
        if (!$mysqli) {
            $errors[] = 'Database connection error (check server logs).';
            if (DEBUG_DB) $errors[] = 'DB connection failed (see server logs)';
        } else {
            $sql = "INSERT INTO course_registrations 
                (course_name, category, full_name, email, phone, education_level, experience_level, learning_goal, country, timezone, current_status, preferred_learning_mode, weekly_time_commitment, preferred_study_time, career_goal, created_at)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";
            $stmt = $mysqli->prepare($sql);
            if (!$stmt) {
                error_log("Prepare failed: " . $mysqli->error);
                $errors[] = 'Database error (prepare).';
                if (DEBUG_DB) $errors[] = 'Prepare error detail: ' . $mysqli->error;
            } else {
                $values = [
                    $course, $category, $full_name, $email, $phone,
                    $education, $experience, $learning_goal, $country, $timezone,
                    $current_status, $preferred_learning_mode, $weekly_time_commitment, $preferred_study_time, $career_goal
                ];
                $types = str_repeat('s', count($values));
                $params = array_merge([$types], $values);

                // call_user_func_array requires references
                $refs = [];
                foreach ($params as $key => $value) {
                    $refs[$key] = &$params[$key];
                }

                if (!call_user_func_array([$stmt, 'bind_param'], $refs)) {
                    error_log("Bind failed: " . $stmt->error);
                    $errors[] = 'Database error (bind).';
                    if (DEBUG_DB) $errors[] = 'Bind error detail: ' . $stmt->error;
                } else {
                    if ($stmt->execute()) {
                        // verify affected rows to be safe
                        if ($mysqli->affected_rows === 1) {
                            $success = true;
                            $insertedId = $mysqli->insert_id;
                        } else {
                            error_log("Execute succeeded but affected_rows != 1: " . $mysqli->affected_rows);
                            $errors[] = 'Unexpected DB result (no rows inserted).';
                            if (DEBUG_DB) $errors[] = 'Affected rows: ' . $mysqli->affected_rows;
                        }
                    } else {
                        error_log("Execute failed: " . $stmt->error);
                        $errors[] = 'Database error (execute). Please check server logs for details.';
                        if (DEBUG_DB) $errors[] = 'Execute error detail: ' . $stmt->error;
                    }
                }
                $stmt->close();
            }
        }
    }
    // keep entered values for redisplay in case of error
    $prefill = compact('course','category','full_name','email','phone','education','experience','learning_goal','country','timezone','current_status','preferred_learning_mode','weekly_time_commitment','preferred_study_time','career_goal');
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Register for Course</title>
<link rel="stylesheet" href="static/styles.css">
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-bg-light font-sans p-6">
<div class="max-w-3xl mx-auto bg-white shadow rounded p-6">
    <h1 class="text-2xl font-bold mb-4">Course Registration</h1>

    <?php if ($success): ?>
        <?php
            $recipient = $email ?? ($prefill['email'] ?? 'your email');
            $successMsgRaw = "Registration successful. We will get back to {$recipient} with further details — stay tuned.";
        ?>
        <div class="p-4 mb-4 bg-green-50 text-green-800 rounded">
            <?= htmlspecialchars($successMsgRaw) ?>
        </div>

        <!-- Notify parent to close sidebar and display success toast, then clear iframe -->
        <script>
            if (window.parent) {
                if (typeof window.parent.closeEnrollment === 'function') {
                    try { window.parent.closeEnrollment(); } catch(e) { /* ignore */ }
                }
                if (typeof window.parent.showRegistrationSuccess === 'function') {
                    try { window.parent.showRegistrationSuccess(<?= json_encode($successMsgRaw) ?>); } catch(e) { /* ignore */ }
                }
                // clear iframe src to avoid resubmission if user refreshes iframe
                try { window.parent.document.getElementById('enrollment-iframe').src = 'about:blank'; } catch(e) { /* ignore */ }
            }
        </script>

        <!-- fallback link if JS disabled -->
        <noscript>
            <p class="mb-4"><a href="index.php" class="text-accent-main underline">Back to site</a></p>
        </noscript>

    <?php else: ?>
        <?php if (!empty($errors)): ?>
            <div class="p-3 mb-4 bg-red-50 text-red-800 rounded">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $err): ?>
                        <li><?= htmlspecialchars($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="post" action="course_register.php" class="space-y-4">
            <input type="hidden" name="course" value="<?= htmlspecialchars($prefill['course'] ?? '') ?>">
            <input type="hidden" name="category" value="<?= htmlspecialchars($prefill['category'] ?? '') ?>">

            <div><label class="block text-sm font-medium">Course</label>
                <div class="mt-1 text-gray-700"><?= htmlspecialchars($prefill['course'] ?? '—') ?> <small class="text-gray-500"> (<?= htmlspecialchars($prefill['category'] ?? '') ?>)</small></div>
            </div>

            <div>
                <label class="block text-sm font-medium">Full name</label>
                <input name="full_name" required class="w-full p-2 border rounded" value="<?= htmlspecialchars($prefill['full_name'] ?? '') ?>">
            </div>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Email</label>
                    <input type="email" name="email" required class="w-full p-2 border rounded" value="<?= htmlspecialchars($prefill['email'] ?? '') ?>">
                </div>
                <div>
                    <label class="block text-sm font-medium">Phone</label>
                    <input type="tel" name="phone" class="w-full p-2 border rounded" value="<?= htmlspecialchars($prefill['phone'] ?? '') ?>">
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium">Education level</label>
                    <select name="education_level" class="w-full p-2 border rounded">
                        <?php $e = $prefill['education'] ?? ''; ?>
                        <option value="">Select</option>
                        <option value="High School" <?= $e === 'High School' ? 'selected' : '' ?>>High School</option>
                        <option value="Diploma" <?= $e === 'Diploma' ? 'selected' : '' ?>>Diploma</option>
                        <option value="Bachelors" <?= $e === 'Bachelors' ? 'selected' : '' ?>>Bachelors</option>
                        <option value="Masters" <?= $e === 'Masters' ? 'selected' : '' ?>>Masters</option>
                        <option value="PhD" <?= $e === 'PhD' ? 'selected' : '' ?>>PhD</option>
                        <option value="Other" <?= $e === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium">Experience level</label>
                    <select name="experience_level" class="w-full p-2 border rounded">
                        <?php $x = $prefill['experience'] ?? ''; ?>
                        <option value="">Select</option>
                        <option value="None" <?= $x === 'None' ? 'selected' : '' ?>>None</option>
                        <option value="0-1 years" <?= $x === '0-1 years' ? 'selected' : '' ?>>0-1 years</option>
                        <option value="1-3 years" <?= $x === '1-3 years' ? 'selected' : '' ?>>1-3 years</option>
                        <option value="3-5 years" <?= $x === '3-5 years' ? 'selected' : '' ?>>3-5 years</option>
                        <option value="5+ years" <?= $x === '5+ years' ? 'selected' : '' ?>>5+ years</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium">Current status</label>
                    <select name="current_status" class="w-full p-2 border rounded">
                        <?php $cs = $prefill['current_status'] ?? ''; ?>
                        <option value="">Select</option>
                        <option value="Student" <?= $cs === 'Student' ? 'selected' : '' ?>>Student</option>
                        <option value="Employed" <?= $cs === 'Employed' ? 'selected' : '' ?>>Employed</option>
                        <option value="Unemployed" <?= $cs === 'Unemployed' ? 'selected' : '' ?>>Unemployed</option>
                        <option value="Freelancer" <?= $cs === 'Freelancer' ? 'selected' : '' ?>>Freelancer</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Learning goal / notes</label>
                <textarea name="learning_goal" class="w-full p-2 border rounded"><?= htmlspecialchars($prefill['learning_goal'] ?? '') ?></textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium">Country</label>
                    <select name="country" class="w-full p-2 border rounded">
                        <?php $c = $prefill['country'] ?? ''; ?>
                        <option value="">Select country</option>
                        <option value="India" <?= $c === 'India' ? 'selected' : '' ?>>India</option>
                        <option value="USA" <?= $c === 'USA' ? 'selected' : '' ?>>USA</option>
                        <option value="UK" <?= $c === 'UK' ? 'selected' : '' ?>>UK</option>
                        <option value="Australia" <?= $c === 'Australia' ? 'selected' : '' ?>>Australia</option>
                        <option value="Other" <?= $c === 'Other' ? 'selected' : '' ?>>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Timezone</label>
                    <select name="timezone" class="w-full p-2 border rounded">
                        <?php $tz = $prefill['timezone'] ?? ''; ?>
                        <option value="">Select timezone</option>
                        <option value="UTC" <?= $tz === 'UTC' ? 'selected' : '' ?>>UTC</option>
                        <option value="UTC+5:30" <?= $tz === 'UTC+5:30' ? 'selected' : '' ?>>UTC+5:30 (IST)</option>
                        <option value="UTC+1" <?= $tz === 'UTC+1' ? 'selected' : '' ?>>UTC+1 (CET)</option>
                        <option value="UTC-5" <?= $tz === 'UTC-5' ? 'selected' : '' ?>>UTC-5 (EST)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Preferred learning mode</label>
                    <select name="preferred_learning_mode" class="w-full p-2 border rounded">
                        <?php $plm = $prefill['preferred_learning_mode'] ?? ''; ?>
                        <option value="">Select</option>
                        <option value="Online" <?= $plm === 'Online' ? 'selected' : '' ?>>Online</option>
                        <option value="Offline" <?= $plm === 'Offline' ? 'selected' : '' ?>>Offline</option>
                        <option value="Hybrid" <?= $plm === 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium">Weekly time commitment</label>
                    <select name="weekly_time_commitment" class="w-full p-2 border rounded">
                        <?php $wt = $prefill['weekly_time_commitment'] ?? ''; ?>
                        <option value="">Select</option>
                        <option value="Less than 5 hours" <?= $wt === 'Less than 5 hours' ? 'selected' : '' ?>>Less than 5 hours</option>
                        <option value="5-10 hours" <?= $wt === '5-10 hours' ? 'selected' : '' ?>>5-10 hours</option>
                        <option value="10-20 hours" <?= $wt === '10-20 hours' ? 'selected' : '' ?>>10-20 hours</option>
                        <option value="20+ hours" <?= $wt === '20+ hours' ? 'selected' : '' ?>>20+ hours</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium">Preferred study time</label>
                    <select name="preferred_study_time" class="w-full p-2 border rounded">
                        <?php $pst = $prefill['preferred_study_time'] ?? ''; ?>
                        <option value="">Select</option>
                        <option value="Mornings" <?= $pst === 'Mornings' ? 'selected' : '' ?>>Mornings</option>
                        <option value="Afternoons" <?= $pst === 'Afternoons' ? 'selected' : '' ?>>Afternoons</option>
                        <option value="Evenings" <?= $pst === 'Evenings' ? 'selected' : '' ?>>Evenings</option>
                        <option value="Weekends" <?= $pst === 'Weekends' ? 'selected' : '' ?>>Weekends</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-sm font-medium">Career goal</label>
                <input name="career_goal" class="w-full p-2 border rounded" value="<?= htmlspecialchars($prefill['career_goal'] ?? '') ?>">
            </div>

            <div>
                <button type="submit" class="btn-primary">Submit Registration</button>
                <a href="index.php" class="btn-secondary ml-2">Cancel</a>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>