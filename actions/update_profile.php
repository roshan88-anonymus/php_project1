<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: ../profile.php'); exit; }
$userId   = currentUserId();
$name     = clean($_POST['name']   ?? '');
$email    = clean($_POST['email']  ?? '');
$age      = (int)($_POST['age']    ?? 0);
$weight   = (float)($_POST['weight'] ?? 0);
$height   = (float)($_POST['height'] ?? 0);
$redirect = in_array($_POST['redirect'] ?? '', ['profile.php','bmi.php']) ? $_POST['redirect'] : 'profile.php';
if (empty($name) || empty($email)) { header('Location: ../' . $redirect . '?error=Naam+aur+email+zaroori+hain'); exit; }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { header('Location: ../' . $redirect . '?error=Email+format+galat+hai'); exit; }
$stmt = mysqli_prepare($conn, "UPDATE users SET name=?, email=?, age=?, weight=?, height=? WHERE id=?");
mysqli_stmt_bind_param($stmt, 'ssiddi', $name, $email, $age, $weight, $height, $userId);
if (!mysqli_stmt_execute($stmt)) { header('Location: ../' . $redirect . '?error=Update+nahi+hua'); exit; }
$_SESSION['user_name'] = $name;
$newPass = $_POST['new_password'] ?? '';
if (!empty($newPass)) {
    if (strlen($newPass) < 6) { header('Location: ../' . $redirect . '?error=Password+6+characters+se+zyada+hona+chahiye'); exit; }
    $hash = password_hash($newPass, PASSWORD_DEFAULT);
    $s2   = mysqli_prepare($conn, "UPDATE users SET password=? WHERE id=?");
    mysqli_stmt_bind_param($s2, 'si', $hash, $userId);
    mysqli_stmt_execute($s2);
}
header('Location: ../' . $redirect . '?success=Profile+update+ho+gaya');
exit;
?>
