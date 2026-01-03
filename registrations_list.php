<?php
require_once __DIR__ . '/db.php';
$mysqli = get_db();
$rows = [];
if ($mysqli) {
	$res = $mysqli->query("SELECT id, course_name, category, full_name, email, phone, education_level, experience_level, learning_goal, created_at, country, timezone, current_status, preferred_learning_mode, weekly_time_commitment, preferred_study_time, career_goal FROM course_registrations ORDER BY created_at DESC");
	if ($res) $rows = $res->fetch_all(MYSQLI_ASSOC);
	else error_log("Query failed: " . $mysqli->error);
} else {
	error_log("DB connection failed for registrations_list.php");
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Registrations List</title>
<link rel="stylesheet" href="static/styles.css">

</head>
<body class="bg-bg-light font-sans p-6">
<div class="max-w-6xl mx-auto bg-white shadow rounded p-6">
	<h1 class="text-2xl font-bold mb-4">Course Registrations</h1>
	<?php if (empty($rows)): ?>
		<p class="text-gray-600">No registrations found.</p>
	<?php else: ?>
		<div class="overflow-x-auto">
			<table class="min-w-full text-sm">
				<thead>
					<tr class="bg-gray-100">
						<th class="p-2 text-left">ID</th>
						<th class="p-2 text-left">Course</th>
						<th class="p-2 text-left">Category</th>
						<th class="p-2 text-left">Name</th>
						<th class="p-2 text-left">Email</th>
						<th class="p-2 text-left">Phone</th>
						<th class="p-2 text-left">Education</th>
						<th class="p-2 text-left">Experience</th>
						<th class="p-2 text-left">Goal</th>
						<th class="p-2 text-left">Created</th>
					</tr>
				</thead>
				<tbody>
				<?php foreach ($rows as $r): ?>
					<tr class="border-t">
						<td class="p-2"><?= (int)$r['id'] ?></td>
						<td class="p-2"><?= htmlspecialchars($r['course_name']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['category']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['full_name']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['email']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['phone']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['education_level']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['experience_level']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['learning_goal']) ?></td>
						<td class="p-2"><?= htmlspecialchars($r['created_at']) ?></td>
					</tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	<?php endif; ?>

	<p class="mt-4"><a href="index.php" class="btn-secondary">Back</a></p>
</div>
</body>
</html>
