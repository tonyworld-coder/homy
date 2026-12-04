<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$id = (int) ($_POST['id'] ?? 0);
$userId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT d.document, p.user_id
    FROM property_documents d
    JOIN properties p ON p.id = d.property_id
    WHERE d.id = ?
");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if (!$res || ((int) $res['user_id'] !== $userId && ($_SESSION['user_role'] ?? '') !== 'admin')) {
    echo json_encode(["status" => "error", "message" => "Document not found"]);
    exit;
}

$file = __DIR__ . '/../../documents/user_' . (int) $res['user_id'] . '/' . basename($res['document']);
if (is_file($file)) {
    unlink($file);
}

$stmtDel = $conn->prepare("DELETE FROM property_documents WHERE id=?");
$stmtDel->bind_param("i", $id);
$stmtDel->execute();

echo json_encode(["status" => "success"]);
