<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

$id     = (int)($_GET['id'] ?? 0);
$userId = currentUserId();

if ($id <= 0) {
    header('Location: ../workouts.php?error=Invalid+ID'); exit;
}

// SQL: delete — user_id check for security
$stmt = mysqli_prepare($conn, "DELETE FROM workouts WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, 'ii', $id, $userId);

if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
    header('Location: ../workouts.php?success=Workout+delete+ho+gaya');
} else {
    header('Location: ../workouts.php?error=Delete+nahi+hua');
}
exit;
?>
