<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';

redirectIfLoggedIn();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php'); exit;
}

$name     = clean($_POST['name']     ?? '');
$email    = clean($_POST['email']    ?? '');
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm']  ?? '';

if (empty($name) || empty($email) || empty($password)) {
    header('Location: ../index.php?tab=signup&error=Saare+fields+bharen'); exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header('Location: ../index.php?tab=signup&error=Email+format+galat+hai'); exit;
}
if (strlen($password) < 6) {
    header('Location: ../index.php?tab=signup&error=Password+6+characters+se+zyada+hona+chahiye'); exit;
}
if ($password !== $confirm) {
    header('Location: ../index.php?tab=signup&error=Passwords+match+nahi+karte'); exit;
}

// SQL: duplicate email check
$stmt = mysqli_prepare($conn, "SELECT id FROM users WHERE email = ? LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if (mysqli_num_rows($result) > 0) {
    header('Location: ../index.php?tab=signup&error=Yeh+email+pehle+se+registered+hai'); exit;
}

// SQL: insert new user
$hash = password_hash($password, PASSWORD_DEFAULT);
$stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
mysqli_stmt_bind_param($stmt, 'sss', $name, $email, $hash);

if (mysqli_stmt_execute($stmt)) {
    header('Location: ../index.php?success=Account+ban+gaya!+Ab+login+karein');
} else {
    header('Location: ../index.php?tab=signup&error=Server+error,+dobara+try+karein');
}
exit;
?>
