<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Login required');
}

$docId = (int) ($_GET['id'] ?? 0);

$stmt = $conn->prepare("
    SELECT d.document, d.doc_type, p.user_id
    FROM property_documents d
    JOIN properties p ON p.id = d.property_id
    WHERE d.id = ?
");
$stmt->bind_param("i", $docId);
$stmt->execute();
$doc = $stmt->get_result()->fetch_assoc();

if (!$doc) {
    http_response_code(404);
    exit('Document not found');
}

$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
$isOwner = (int) $_SESSION['user_id'] === (int) $doc['user_id'];

if (!$isAdmin && !$isOwner) {
    http_response_code(403);
    exit('You cannot view this document');
}

$path = __DIR__ . '/../../documents/user_' . (int) $doc['user_id'] . '/' . basename($doc['document']);

if (!is_file($path)) {
    http_response_code(404);
    exit('File missing');
}

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
$types = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'webp' => 'image/webp',
    'jfif' => 'image/jpeg',
];

header('Content-Type: ' . ($types[$ext] ?? 'application/octet-stream'));
header('Content-Disposition: inline; filename="ownership-proof.' . $ext . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
