<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
requireLogin();
header('Content-Type: application/json');
if (!isset($_FILES['photo']) || $_FILES['photo']['error'] !== 0) { echo json_encode(['success'=>false,'message'=>'File error']); exit; }
$file    = $_FILES['photo'];
$allowed = ['image/jpeg','image/png','image/gif','image/webp'];
if (!in_array($file['type'], $allowed)) { echo json_encode(['success'=>false,'message'=>'Sirf JPG/PNG/GIF/WEBP allowed hai']); exit; }
if ($file['size'] > 2 * 1024 * 1024) { echo json_encode(['success'=>false,'message'=>'File 2MB se zyada nahi honi chahiye']); exit; }
$ext      = pathinfo($file['name'], PATHINFO_EXTENSION);
$filename = 'user_' . currentUserId() . '_' . time() . '.' . $ext;
$dest     = __DIR__ . '/../uploads/photos/' . $filename;
if (!is_dir(__DIR__ . '/../uploads/photos/')) mkdir(__DIR__ . '/../uploads/photos/', 0755, true);
if (move_uploaded_file($file['tmp_name'], $dest)) {
    $userId = currentUserId();
    $stmt = mysqli_prepare($conn, "UPDATE users SET photo=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, 'si', $filename, $userId);
    mysqli_stmt_execute($stmt);
    echo json_encode(['success'=>true]);
} else {
    echo json_encode(['success'=>false,'message'=>'Upload nahi hua']);
}
?>
