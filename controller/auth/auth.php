<?php
// =====================
// START SESSION SAFELY
// =====================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../site.php';

// =====================
// SETTINGS
// =====================
$timeout = 600; // 10 minutes (use 600, not 600000)

// =====================
// NOT LOGGED IN
// =====================
if (!isset($_SESSION['user_id'])) {
    header('Location: ' . homy_url('index.php'));
    exit;
}

// =====================
// CHECK INACTIVITY
// =====================
if (isset($_SESSION['LAST_ACTIVITY']) && (time() - $_SESSION['LAST_ACTIVITY'] > $timeout)) {

    session_unset();
    session_destroy();
    $_SESSION = [];

    header('Location: ' . homy_url('index.php?timeout=1'));
    exit;
}

// =====================
// UPDATE LAST ACTIVITY
// =====================
$_SESSION['LAST_ACTIVITY'] = time();