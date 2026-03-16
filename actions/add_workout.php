<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../workouts.php'); exit;
}

$userId   = currentUserId();
$type     = clean($_POST['type']     ?? '');
$duration = (int)($_POST['duration'] ?? 0);
$calories = (int)($_POST['calories'] ?? 0);
$status   = in_array($_POST['status'] ?? '', ['done','pending','new']) ? $_POST['status'] : 'new';
$date     = $_POST['workout_date'] ?? date('Y-m-d');

if (empty($type) || $duration <= 0 || $calories <= 0) {
    header('Location: ../workouts.php?error=Saare+fields+sahi+bharen'); exit;
}

// SQL: workout insert
$stmt = mysqli_prepare($conn, "INSERT INTO workouts (user_id, type, duration, calories, status, workout_date) VALUES (?, ?, ?, ?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'isiiis', $userId, $type, $duration, $calories, $status, $date);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../workouts.php?success=Workout+add+ho+gaya');
} else {
    header('Location: ../workouts.php?error=Save+nahi+hua');
}
exit;
?>
