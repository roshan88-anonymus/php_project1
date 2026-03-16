<?php
// actions/login.php — user_tokens table use karta hai Remember Me ke liye
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfLoggedIn();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php'); exit;
}

$email    = clean($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';

if (empty($email) || empty($password)) {
    header('Location: ../index.php?error=Email+aur+password+zaroori+hain'); exit;
}

// SQL: user dhundhein
$stmt = mysqli_prepare($conn, "SELECT id, name, password FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$user = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$user || !password_verify($password, $user['password'])) {
    header('Location: ../index.php?error=Email+ya+password+galat+hai'); exit;
}

$_SESSION['user_id']       = $user['id'];
$_SESSION['user_name']     = $user['name'];
$_SESSION['last_activity'] = time();

// ============================================================
// REMEMBER ME — user_tokens table mein save karo
// SQL: INSERT INTO user_tokens ... ON DUPLICATE KEY UPDATE
// ============================================================
if (!empty($_POST['remember'])) {
    $token  = bin2hex(random_bytes(32));
    $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));

    $stmt2 = mysqli_prepare($conn,
        "INSERT INTO user_tokens (user_id, remember_token, token_expiry)
         VALUES (?, ?, ?)
         ON DUPLICATE KEY UPDATE
           remember_token = VALUES(remember_token),
           token_expiry   = VALUES(token_expiry)"
    );
    mysqli_stmt_bind_param($stmt2, 'iss', $user['id'], $token, $expiry);
    mysqli_stmt_execute($stmt2);

    setcookie('remember_token', $token, strtotime('+30 days'), '/', '', false, true);
}

header('Location: ../dashboard.php');
exit;
?>
