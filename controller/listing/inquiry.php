<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Login to send an inquiry"]);
    exit;
}

$propertyId = (int) ($_POST['property_id'] ?? 0);
$message = trim($_POST['message'] ?? '');

if ($propertyId <= 0 || $message === '') {
    echo json_encode(["status" => "error", "message" => "Write a message first"]);
    exit;
}

if (strlen($message) > 1000) {
    echo json_encode(["status" => "error", "message" => "Message is too long"]);
    exit;
}

$stmt = $conn->prepare("SELECT id, user_id, status FROM properties WHERE id=? AND deleted_at IS NULL");
$stmt->bind_param("i", $propertyId);
$stmt->execute();
$property = $stmt->get_result()->fetch_assoc();

if (!$property || $property['status'] !== 'approved') {
    echo json_encode(["status" => "error", "message" => "This listing is not available"]);
    exit;
}

if ((int) $property['user_id'] === (int) $_SESSION['user_id']) {
    echo json_encode(["status" => "error", "message" => "You cannot inquire on your own listing"]);
    exit;
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("INSERT INTO inquiries (property_id, user_id, message) VALUES (?, ?, ?)");
$stmt->bind_param("iis", $propertyId, $userId, $message);
$stmt->execute();

echo json_encode([
    "status" => "success",
    "message" => "Inquiry sent. The landlord can reach you from your account email."
]);
