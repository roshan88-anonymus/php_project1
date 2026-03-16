<?php
// actions/update_water.php — water_log table use karta hai
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/functions.php';

requireLogin();
header('Content-Type: application/json');

$cups   = (int)($_GET['cups'] ?? 0);
$userId = currentUserId();

// SQL: INSERT INTO water_log ... ON DUPLICATE KEY UPDATE
$success = updateWaterCups($conn, $userId, $cups);

echo json_encode(['success' => $success, 'cups' => $cups]);
?>
