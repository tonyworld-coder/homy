<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!empty($_SESSION['user_id'])) {
    $userId = (int) $_SESSION['user_id'];
    $stmt = $conn->prepare("UPDATE users SET remember_token=NULL WHERE id=?");
    $stmt->bind_param("i", $userId);
    $stmt->execute();
}

setcookie('remember', '', [
    'expires' => time() - 3600,
    'path' => '/',
    'httponly' => true,
    'samesite' => 'Lax',
]);

$_SESSION = [];
session_destroy();

if (isset($_GET['timeout'])) {
    header("Location: ../../index.php?timeout=1");
} else {
    header("Location: ../../index.php?logout=1");
}

exit;
