<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    echo json_encode(["status" => "error", "message" => "Only an admin can review listings"]);
    exit;
}

$propertyId = (int) ($_POST['property_id'] ?? 0);
$action = $_POST['action'] ?? '';
$note = trim($_POST['note'] ?? '');

if ($propertyId <= 0 || !in_array($action, ['approve', 'reject'], true)) {
    echo json_encode(["status" => "error", "message" => "Invalid review"]);
    exit;
}

if ($action === 'reject' && $note === '') {
    echo json_encode(["status" => "error", "message" => "Add a reason the proof was rejected"]);
    exit;
}

if ($action === 'approve') {
    $status = 'approved';
    $note = null;
    $stmt = $conn->prepare("UPDATE properties SET status=?, rejection_note=NULL WHERE id=? AND deleted_at IS NULL AND status != 'deleted'");
    $stmt->bind_param("si", $status, $propertyId);
} else {
    $status = 'rejected';
    $stmt = $conn->prepare("UPDATE properties SET status=?, rejection_note=? WHERE id=? AND deleted_at IS NULL AND status != 'deleted'");
    $stmt->bind_param("ssi", $status, $note, $propertyId);
}

$stmt->execute();

if ($stmt->affected_rows < 1) {
    echo json_encode(["status" => "error", "message" => "Listing was not updated"]);
    exit;
}

echo json_encode(["status" => "success"]);
