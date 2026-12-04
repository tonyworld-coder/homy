<?php
require_once __DIR__ . '/../../config/database.php';

$token = $_GET['token'] ?? '';

if (empty($token)) {
    header("Location: ./notice.php?invalid=1");
    exit;
}

// Get user
$stmt = $conn->prepare("
SELECT id, email, is_verified, token_created_at 
FROM users 
WHERE verification_token = ?
");
$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    header("Location: ./notice.php?invalid=1");
    exit;
}

$email = $user['email'];

// Already verified
if ($user['is_verified'] == 1) {
    header("Location: ../../index.php?verified=1&email=" . urlencode($email));
    exit;
}

// 🔥 TOKEN EXPIRY CHECK (1 hour)
if (!empty($user['token_created_at'])) {
    $created_time = strtotime($user['token_created_at']);
    $current_time = time();

    if (($current_time - $created_time) > 3600) {
        // header("Location: ./notice.php?expired=1");
        header("Location: ./notice.php?expired=1&email=" . urlencode($email));
        exit;
    }
}

// Verify user
$stmt = $conn->prepare("
UPDATE users 
SET is_verified = 1, verification_token = NULL, token_created_at = NULL 
WHERE verification_token = ?
");
$stmt->bind_param("s", $token);
$stmt->execute();

// Redirect to login
header("Location: ../../index.php?verified=1&email=" . urlencode($email));
exit;