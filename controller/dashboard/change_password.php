<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// AUTH
if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        "status" => "error"
    ]);

    exit;
}

$user_id = $_SESSION['user_id'];

// INPUTS
$old_password = trim($_POST['old_password'] ?? '');
$new_password = trim($_POST['new_password'] ?? '');
$confirm_password = trim($_POST['confirm_password'] ?? '');

$errors = [];

// VALIDATION
if ($old_password === '') {
    $errors['old_password'] = "Current password required";
}

if ($new_password === '') {
    $errors['new_password'] = "New password required";
}

if ($confirm_password === '') {
    $errors['confirm_password'] = "Confirm your password";
}

if ($new_password !== '' && strlen($new_password) < 8) {
    $errors['new_password'] = "Password must be at least 8 characters";
}

if (!preg_match("/[A-Z]/", $new_password)) {
    $errors['new_password'] = "Must contain uppercase letter";
}

if (!preg_match("/[0-9]/", $new_password)) {
    $errors['new_password'] = "Must contain a number";
}

if (!preg_match("/[\W]/", $new_password)) {
    $errors['new_password'] = "Must include a special character";
}

if ($new_password !== $confirm_password) {
    $errors['confirm_password'] = "Passwords do not match";
}

if (!empty($errors)) {

    echo json_encode([
        "status" => "validation",
        "errors" => $errors
    ]);

    exit;
}

// GET USER PASSWORD
$stmt = $conn->prepare("
    SELECT password
    FROM users
    WHERE id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// VERIFY OLD PASSWORD
if (!password_verify($old_password, $user['password'])) {

    echo json_encode([
        "status" => "old_password_wrong"
    ]);

    exit;
}

// CHECK IF SAME PASSWORD
if (password_verify($new_password, $user['password'])) {

    echo json_encode([
        "status" => "same_password"
    ]);

    exit;
}

// HASH NEW PASSWORD
$hashedPassword = password_hash($new_password, PASSWORD_DEFAULT);

// UPDATE PASSWORD
$stmt = $conn->prepare("
    UPDATE users
    SET password=?
    WHERE id=?
");

$stmt->bind_param(
    "si",
    $hashedPassword,
    $user_id
);

$stmt->execute();

echo json_encode([
    "status" => "success"
]);
