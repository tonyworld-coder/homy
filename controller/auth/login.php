<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

require_once __DIR__ . '/../site.php';

header('Content-Type: application/json');

// CSRF CHECK
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "general" => "Invalid request. Refresh and try again."
        ]
    ]);
    exit;
}

// INPUTS
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$password = $_POST['password'] ?? '';

$errors = [];

// VALIDATION
if (!$email) {
    $errors['email'] = "Enter a valid email";
}

if (empty($password)) {
    $errors['password'] = "Password is required";
}

if (!empty($errors)) {
    echo json_encode([
        "status" => "error",
        "errors" => $errors
    ]);
    exit;
}

// CHECK USER
$stmt = $conn->prepare("SELECT id, fullname, password, role, is_verified, deleted_at FROM users WHERE email = ? AND deleted_at IS NULL");
$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

if (!$user) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "general" => "Invalid email or password"
        ]
    ]);
    exit;
}

// PASSWORD VERIFY
if (!password_verify($password, $user['password'])) {
    echo json_encode([
        "status" => "error",
        "errors" => [
            "general" => "Invalid email or password"
        ]
    ]);
    exit;
}

// CHECK VERIFIED
if ($user['is_verified'] == 0) {
    echo json_encode([
        "status" => "unverified",
        "message" => "Please verify your email before logging in."
    ]);
    exit;
}

// SUCCESS LOGIN
$_SESSION['user_id'] = $user['id'];
$_SESSION['user_name'] = $user['fullname'];
$_SESSION['user_role'] = $user['role'];
$_SESSION['LAST_ACTIVITY'] = time();

$redirect = null;

if (!empty($_POST['remember'])) {
    $token = bin2hex(random_bytes(32));
    $hash = hash('sha256', $token);
    $save = $conn->prepare("UPDATE users SET remember_token=? WHERE id=?");
    $save->bind_param("si", $hash, $user['id']);
    $save->execute();

    setcookie('remember', $user['id'] . '|' . $token, [
        'expires' => time() + 60 * 60 * 24 * 30,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
}

if ($user['role'] === 'landlord' || $user['role'] === 'admin') {
    $redirect = homy_url('dashboard/dashboard.php');
}

echo json_encode([
    "status" => "success",
    "message" => "Login successful",
    "redirect" => $redirect
]);
exit;
