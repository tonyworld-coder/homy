<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// =====================
// AUTH CHECK
// =====================
if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Unauthorized"
    ]);
    exit;
}

// =====================
// VALIDATE INPUT
// =====================
if (!isset($_POST['id'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid request"
    ]);
    exit;
}

$property_id = (int) $_POST['id'];
$user_id = $_SESSION['user_id'];

// =====================
// SOFT DELETE
// =====================
$stmt = $conn->prepare("
  UPDATE properties 
  SET status = 'deleted' 
  WHERE id = ? AND user_id = ?
");

$stmt->bind_param("ii", $property_id, $user_id);
$stmt->execute();

// =====================
// RESPONSE
// =====================
if ($stmt->affected_rows > 0) {
    echo json_encode([
        "status" => "success"
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Property not found or unauthorized"
    ]);
}