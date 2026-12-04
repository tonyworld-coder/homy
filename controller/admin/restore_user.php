<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// ===========================
// AUTH
// ===========================
if (!isset($_SESSION['user_id'])) {

    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized"
    ]);

    exit;
}

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized"
    ]);
    exit;
}

// ===========================
// GET USER ID
// ===========================
$user_id = (int)($_POST['user_id'] ?? 0);

if ($user_id <= 0) {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid user"
    ]);

    exit;
}

// ===========================
// RESTORE USER
// ===========================
$stmt = $conn->prepare("
    UPDATE users
    SET deleted_at = NULL
    WHERE id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

// ===========================
// RESTORE PROPERTIES
// ===========================
$stmt = $conn->prepare("
    UPDATE properties
    SET deleted_at = NULL
    WHERE user_id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

// ===========================
// RESPONSE
// ===========================
echo json_encode([
    "status" => "success"
]);
