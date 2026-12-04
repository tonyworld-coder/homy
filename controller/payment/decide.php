<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

require_once __DIR__ . '/../site.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . homy_url('index.php'));
    exit;
}

$dealId = (int) ($_POST['deal_id'] ?? 0);
$action = $_POST['action'] ?? '';
$tenantId = (int) $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT id, property_id, status FROM deals WHERE id=? AND tenant_id=?");
$stmt->bind_param('ii', $dealId, $tenantId);
$stmt->execute();
$deal = $stmt->get_result()->fetch_assoc();

$back = homy_url('listing_details.php?id=' . (int) ($deal['property_id'] ?? 0));

if (!$deal || $deal['status'] !== 'inspecting' || !in_array($action, ['approve', 'decline'], true)) {
    header('Location: ' . $back);
    exit;
}

$next = $action === 'approve' ? 'approved' : 'declined';
$update = $conn->prepare("UPDATE deals SET status=? WHERE id=? AND status='inspecting'");
$update->bind_param('si', $next, $dealId);
$update->execute();

header('Location: ' . $back . '&decision=' . $next);
exit;
