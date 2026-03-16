<?php
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth.php';

// Remember me cookie aur token delete karo
if (isset($_COOKIE['remember_token'])) {
    $token  = $_COOKIE['remember_token'];
    $userId = currentUserId();

    // SQL: user_tokens table se token delete karo
    $stmt = mysqli_prepare($conn, "DELETE FROM user_tokens WHERE user_id = ? AND remember_token = ?");
    mysqli_stmt_bind_param($stmt, 'is', $userId, $token);
    mysqli_stmt_execute($stmt);

    // Cookie delete karo (past time set karo)
    setcookie('remember_token', '', time() - 3600, '/', '', false, true);
}

// Session destroy
$_SESSION = [];
session_unset();
session_destroy();

// Naya session start karke redirect
session_start();
header('Location: index.php?success=Aap+logout+ho+gaye');
exit;
?>
