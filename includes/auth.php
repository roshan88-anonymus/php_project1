<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Session timeout — 30 min inactive
define('SESSION_TIMEOUT', 1800);

function isLoggedIn() {
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) return false;
    
    // Session timeout check
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > SESSION_TIMEOUT) {
            session_unset();
            session_destroy();
            return false;
        }
    }
    $_SESSION['last_activity'] = time();
    return true;
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . getBaseUrl() . 'index.php?error=Session+timeout+ho+gaya,+dobara+login+karein');
        exit;
    }
}

function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header('Location: ' . getBaseUrl() . 'dashboard.php');
        exit;
    }
}

function currentUserId() {
    return (int)($_SESSION['user_id'] ?? 0);
}

function currentUserName() {
    return htmlspecialchars($_SESSION['user_name'] ?? 'User');
}

function clean($value) {
    return htmlspecialchars(strip_tags(trim($value)));
}

function getBaseUrl() {
    $dir = dirname($_SERVER['PHP_SELF']);
    // Remove /actions if called from actions folder
    $dir = str_replace('/actions', '', $dir);
    return rtrim($dir, '/') . '/';
}

// Remaining session time in seconds
function sessionTimeLeft() {
    if (!isset($_SESSION['last_activity'])) return SESSION_TIMEOUT;
    return SESSION_TIMEOUT - (time() - $_SESSION['last_activity']);
}
?>
