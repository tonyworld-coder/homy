<?php
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');
ob_clean(); // 🔥 prevent hidden output

$token = $_POST['token'] ?? '';
$password = $_POST['password'] ?? '';
$confirm = $_POST['confirm_password'] ?? '';

$errors = [];

// Validate
if (strlen($password) < 8) {
    $errors['password'] = "At least 8 characters required";
}

if (!preg_match("/[A-Z]/", $password)) {
    $errors['password'] = "Must include uppercase letter";
}

if (!preg_match("/[0-9]/", $password)) {
    $errors['password'] = "Must include a number";
}

if (!preg_match("/[\W]/", $password)) {
    $errors['password'] = "Must include special character";
}

if ($password !== $confirm) {
    $errors['confirm'] = "Passwords do not match";
}

if (!empty($errors)) {
    echo json_encode([
        "status" => "error",
        "errors" => $errors
    ]);
    exit;
}

// Get user (IMPORTANT: include email)
$stmt = $conn->prepare("
SELECT id, email 
FROM users 
WHERE reset_token = ?
");
$stmt->bind_param("s", $token);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode([
        "status" => "error",
        "errors" => ["Invalid or expired token"]
    ]);
    exit;
}

// Update password
$hashed = password_hash($password, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
UPDATE users 
SET password = ?, reset_token = NULL, reset_created_at = NULL 
WHERE id = ?
");
$stmt->bind_param("si", $hashed, $user['id']);
$stmt->execute();

// ✅ RETURN EMAIL (FIXED)
echo json_encode([
    "status" => "success",
    "email" => $user['email']
]);
exit;