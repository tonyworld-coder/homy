<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$id = (int) $_POST['id'];

$stmt = $conn->prepare("SELECT image, property_id FROM property_images WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();

if (!$res) {
    echo json_encode(["status" => "error"]);
    exit;
}

// DELETE FILE
$file = "../../uploads/user_{$_SESSION['user_id']}/" . $res['image'];
if (file_exists($file))
    unlink($file);

// DELETE DB
$stmtDel = $conn->prepare("DELETE FROM property_images WHERE id=?");
$stmtDel->bind_param("i", $id);
$stmtDel->execute();

echo json_encode(["status" => "success"]);