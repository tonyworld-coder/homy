<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

$email = $_GET['email'] ?? '';

// ❌ No email → redirect properly (NO die)
if (empty($email)) {
    header("Location: ./notice.php?invalid=1");
    exit;
}

// SESSION Email
$_SESSION['email'] = $email;

// Cooldown (60 seconds)
if (isset($_SESSION['last_resend_time'])) {
    $elapsed = time() - $_SESSION['last_resend_time'];
    if ($elapsed < 60) {
        header("Location: ./notice.php?email=" . urlencode($email) . "&cooldown=1");
        exit;
    }
}

// Check user
$stmt = $conn->prepare("SELECT id, is_verified FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

// ❌ User not found → redirect
if (!$user) {
    header("Location: ./notice.php?invalid=1");
    exit;
}

// ❌ Already verified → redirect to login
if ($user['is_verified'] == 1) {
    header("Location: ../../index.php?verified=1");
    exit;
}

// Generate new token
$new_token = bin2hex(random_bytes(50));
$token_created_at = date("Y-m-d H:i:s");

// Save token
$stmt = $conn->prepare("
    UPDATE users 
    SET verification_token = ?, token_created_at = ? 
    WHERE email = ?
");
$stmt->bind_param("sss", $new_token, $token_created_at, $email);
$stmt->execute();

// Save resend time
$_SESSION['last_resend_time'] = time();

require_once __DIR__ . '/../site.php';

// Create verification link
$verify_link = homy_url('controller/auth/verify.php?token=' . $new_token);

// Email content
$subject = "Verify Your Account";
$message = "
Hello,

Click the link below to verify your account:

$verify_link

This link will expire in 1 hour.

If you did not request this, please ignore this message.
";

$mail_sent = homy_mail($email, $subject, $message);

// Fallback for localhost
if (!$mail_sent) {
    $_SESSION['verify_link'] = $verify_link;
}

// Redirect back
header("Location: ./notice.php?email=" . urlencode($email) . "&resent=1");
exit;