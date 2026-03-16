<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../goals.php'); exit;
}

$userId = currentUserId();
$action = $_POST['action'] ?? 'add';

if ($action === 'add') {
    $title      = clean($_POST['title']       ?? '');
    $target     = (float)($_POST['target']    ?? 0);
    $currentVal = (float)($_POST['current_val'] ?? 0);
    $unit       = clean($_POST['unit']        ?? '');

    if (empty($title) || $target <= 0) {
        header('Location: ../goals.php?error=Title+aur+target+zaroori+hain'); exit;
    }

    // SQL: insert goal
    $stmt = mysqli_prepare($conn, "INSERT INTO goals (user_id, title, target, current_val, unit) VALUES (?, ?, ?, ?, ?)");
    mysqli_stmt_bind_param($stmt, 'isdds', $userId, $title, $target, $currentVal, $unit);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: ../goals.php?success=Goal+add+ho+gaya');
    } else {
        header('Location: ../goals.php?error=Save+nahi+hua');
    }

} elseif ($action === 'update') {
    $goalId     = (int)($_POST['goal_id']       ?? 0);
    $currentVal = (float)($_POST['current_val'] ?? 0);

    // SQL: update progress — user_id check
    $stmt = mysqli_prepare($conn, "UPDATE goals SET current_val = ? WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, 'dii', $currentVal, $goalId, $userId);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: ../goals.php?success=Progress+update+ho+gaya');
    } else {
        header('Location: ../goals.php?error=Update+nahi+hua');
    }

} elseif ($action === 'delete') {
    $goalId = (int)($_POST['goal_id'] ?? 0);

    // SQL: delete goal
    $stmt = mysqli_prepare($conn, "DELETE FROM goals WHERE id = ? AND user_id = ?");
    mysqli_stmt_bind_param($stmt, 'ii', $goalId, $userId);

    if (mysqli_stmt_execute($stmt)) {
        header('Location: ../goals.php?success=Goal+delete+ho+gaya');
    } else {
        header('Location: ../goals.php?error=Delete+nahi+hua');
    }
}
exit;
?>
