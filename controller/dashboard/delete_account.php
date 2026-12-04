<?php

session_start();

require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// =====================
// AUTH
// =====================
if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        "status" => "error"
    ]);

    exit;
}

$user_id = $_SESSION['user_id'];

$password = trim($_POST['password'] ?? '');

// =====================
// VALIDATION
// =====================
if ($password === '') {

    echo json_encode([
        "status" => "validation",
        "message" => "Password required"
    ]);

    exit;
}

// =====================
// GET USER
// =====================
$stmt = $conn->prepare("
    SELECT password
    FROM users
    WHERE id=?
    AND deleted_at IS NULL
");

$stmt->bind_param("i", $user_id);

$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// =====================
// VERIFY PASSWORD
// =====================
if (!$user || !password_verify($password, $user['password'])) {

    echo json_encode([
        "status" => "wrong_password"
    ]);

    exit;
}

// =====================
// SOFT DELETE ACCOUNT
// =====================
$stmt = $conn->prepare("
    UPDATE users
    SET deleted_at = NOW()
    WHERE id=?
");

$stmt->bind_param("i", $user_id);

$stmt->execute();

// =====================
// OPTIONAL:
// HIDE USER PROPERTIES
// =====================
$conn->query("
    UPDATE properties
    SET deleted_at = NOW()
    WHERE user_id = $user_id
");

// =====================
// LOGOUT USER
// =====================
session_unset();

session_destroy();

echo json_encode([
    "status" => "success"
]);
