<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);

if (!$email) {
    echo json_encode([
        "status" => "error",
        "message" => "Enter a valid email"
    ]);
    exit;
}

// Check user
$stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode([
        "status" => "error",
        "message" => "Email not found"
    ]);
    exit;
}

// Generate reset token
$token = bin2hex(random_bytes(50));
$created = date("Y-m-d H:i:s");

$stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_created_at = ? WHERE email = ?");
$stmt->bind_param("sss", $token, $created, $email);
$stmt->execute();

require_once __DIR__ . '/../site.php';

// Create link
$link = homy_url('controller/auth/reset.php?token=' . $token);

// Send mail
$subject = "Password Reset";
$message = "Click here to reset password: $link";

$mail = homy_mail($email, $subject, $message);

if (!$mail) {
    $_SESSION['reset_link'] = $link; // fallback
}

echo json_encode([
    "status" => "success",
    "message" => "Reset link sent to your email"
]);