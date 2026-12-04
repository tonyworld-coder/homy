<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// CSRF check
if (
    !isset($_POST['csrf_token']) ||
    !isset($_SESSION['csrf_token']) ||
    !hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
) {
    echo json_encode([
        "status" => "error",
        "errors" => ["general" => "Invalid request. Refresh and try again."]
    ]);
    exit;
}

// Inputs
$fullname = trim($_POST['fullname'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$tel = trim($_POST['tel'] ?? '');
$password = $_POST['password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';
$role = $_POST['role'] ?? '';
$terms = $_POST['terms'] ?? '';

$errors = [];

// ✅ FIELD-BASED VALIDATION
if (empty($fullname)) {
    $errors['fullname'] = "Full name is required";
}

if (!$email) {
    $errors['email'] = "Invalid email address";
}

if (empty($tel)) {
    $errors['tel'] = "Phone number is required";
}

if (strlen($password) < 8) {
    $errors['password'] = "Password must be at least 8 characters";
}

if (!preg_match("/[A-Z]/", $password)) {
    $errors['password'] = "Must contain uppercase letter";
}

if (!preg_match("/[0-9]/", $password)) {
    $errors['password'] = "Must contain a number";
}

if (!preg_match("/[\W]/", $password)) {
    $errors['password'] = "Must include a special character";
}

if (empty($confirm_password)) {
    $errors['confirm_password'] = "Confirm Password cannot be empty";
}

if ($password !== $confirm_password) {
    $errors['confirm_password'] = "Passwords do not match";
}

if (!in_array($role, ['tenant', 'landlord'])) {
    $errors['role'] = "Select if you're a Landlord or a Tenant";
}

if (empty($terms)) {
    $errors['terms'] = "You must agree to terms and condition to continue";
}

// Check email exists
if ($email) {
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $errors['email'] = "Email already registered";
    }
}

// ❌ STOP if errors
if (!empty($errors)) {
    echo json_encode([
        "status" => "error",
        "errors" => $errors
    ]);
    exit;
}

// Create user
$hashed_password = password_hash($password, PASSWORD_DEFAULT);
$token = bin2hex(random_bytes(50));
$token_created_at = date("Y-m-d H:i:s");

$stmt = $conn->prepare("
INSERT INTO users (fullname, email, password, tel, role, verification_token, token_created_at)
VALUES (?, ?, ?, ?, ?, ?, ?)
");

$stmt->bind_param("sssssss", $fullname, $email, $hashed_password, $tel, $role, $token, $token_created_at);

if ($stmt->execute()) {

    $_SESSION['email'] = $email;

require_once __DIR__ . '/../site.php';

    $verify_link = homy_url('controller/auth/verify.php?token=' . $token);

    homy_mail($email, 'Verify Your Account', "Click: $verify_link");

    echo json_encode([
        "status" => "success",
        // "email" => $email,
        "redirect" => "./controller/auth/notice.php?email=" . urlencode($email)
    ]);
    exit;

} else {
    echo json_encode([
        "status" => "error",
        "errors" => ["general" => "Something went wrong. Try again."]
    ]);
    exit;
}