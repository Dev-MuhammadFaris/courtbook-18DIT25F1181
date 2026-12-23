
<?php

if (session_status() === PHP_SESSION_NONE) {
    require_once __DIR__ . '/config.php';
}

// Check 10 minutes inactivity
if (
    isset($_SESSION['last_activity']) &&
    (time() - $_SESSION['last_activity']) > 600
) {
    $_SESSION = [];
    session_destroy();

    header('Location: login.php?status=timeout');
    exit;
}

// Update last activity time
$_SESSION['last_activity'] = time();

// Check login status
if (
    !isset($_SESSION['logged_in']) ||
    $_SESSION['logged_in'] !== true
) {
    header('Location: login.php');
    exit;
}
