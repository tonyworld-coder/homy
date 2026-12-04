<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../site.php';
require_once __DIR__ . '/paystack.php';

$reference = $_GET['reference'] ?? ($_GET['trxref'] ?? '');
$reference = preg_replace('/[^a-zA-Z0-9_]/', '', $reference);

if ($reference === '') {
    header('Location: ' . homy_url('listing.php'));
    exit;
}

$stmt = $conn->prepare("
    SELECT p.*, d.property_id, d.status AS deal_status
    FROM payments p
    JOIN deals d ON d.id = p.deal_id
    WHERE p.reference = ?
");
$stmt->bind_param('s', $reference);
$stmt->execute();
$payment = $stmt->get_result()->fetch_assoc();

if (!$payment) {
    header('Location: ' . homy_url('listing.php'));
    exit;
}

$back = homy_url('listing_details.php?id=' . (int) $payment['property_id']);

if ($payment['status'] === 'success') {
    header('Location: ' . $back);
    exit;
}

$result = homy_paystack_request('GET', '/transaction/verify/' . rawurlencode($reference));
$paid = !empty($result['status'])
    && ($result['data']['status'] ?? '') === 'success'
    && (int) ($result['data']['amount'] ?? 0) === (int) round($payment['amount'] * 100);

if (!$paid) {
    $fail = $conn->prepare("UPDATE payments SET status='failed' WHERE id=? AND status='pending'");
    $fail->bind_param('i', $payment['id']);
    $fail->execute();
    header('Location: ' . $back . '&pay_error=failed');
    exit;
}

$conn->begin_transaction();

$mark = $conn->prepare("UPDATE payments SET status='success' WHERE id=? AND status='pending'");
$mark->bind_param('i', $payment['id']);
$mark->execute();

if ($payment['purpose'] === 'service_fee') {
    $next = 'inspecting';
    $deal = $conn->prepare("UPDATE deals SET status=? WHERE id=? AND status='fee_pending'");
    $deal->bind_param('si', $next, $payment['deal_id']);
    $deal->execute();
    $flag = 'paid=fee';
} else {
    $next = 'held';
    $deal = $conn->prepare("UPDATE deals SET status=? WHERE id=? AND status='approved'");
    $deal->bind_param('si', $next, $payment['deal_id']);
    $deal->execute();
    $flag = 'paid=balance';
}

$conn->commit();

if ($payment['purpose'] !== 'service_fee') {
    require_once __DIR__ . '/payout.php';
    homy_transfer_to_landlord($conn, (int) $payment['deal_id']);
}

header('Location: ' . $back . '&' . $flag);
exit;
