<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!empty($_SESSION['user_id']) || empty($_COOKIE['remember'])) {
    return;
}

if (strpos($_COOKIE['remember'], '|') === false) {
    return;
}

require_once __DIR__ . '/../../config/database.php';

[$id, $token] = explode('|', $_COOKIE['remember'], 2);
$id = (int) $id;
$hash = hash('sha256', $token);

$stmt = $conn->prepare("
    SELECT id, fullname, role
    FROM users
    WHERE id = ?
      AND remember_token = ?
      AND deleted_at IS NULL
      AND is_verified = 1
");
$stmt->bind_param("is", $id, $hash);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

if (!$user) {
    setcookie('remember', '', time() - 3600, '/homy');
    return;
}

$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['fullname'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['LAST_ACTIVITY'] = time();
