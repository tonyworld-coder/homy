<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../listing/price.php';
require_once __DIR__ . '/../site.php';
require_once __DIR__ . '/paystack.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ' . homy_url('index.php'));
    exit;
}

$propertyId = (int) ($_GET['property_id'] ?? 0);
$purpose = $_GET['purpose'] ?? '';
$tenantId = (int) $_SESSION['user_id'];

$back = homy_url('listing_details.php?id=' . $propertyId);

if ($propertyId <= 0 || !in_array($purpose, ['fee', 'balance'], true)) {
    header('Location: ' . homy_url('listing.php'));
    exit;
}

$stmt = $conn->prepare("SELECT id, user_id, price, title, status FROM properties WHERE id=? AND deleted_at IS NULL");
$stmt->bind_param('i', $propertyId);
$stmt->execute();
$property = $stmt->get_result()->fetch_assoc();

if (!$property || $property['status'] !== 'approved' || (int) $property['user_id'] === $tenantId) {
    header('Location: ' . $back . '&pay_error=unavailable');
    exit;
}

$keys = homy_paystack_keys();
if ($keys['secret_key'] === '') {
    header('Location: ' . $back . '&pay_error=config');
    exit;
}

$userStmt = $conn->prepare("SELECT email FROM users WHERE id=? AND deleted_at IS NULL");
$userStmt->bind_param('i', $tenantId);
$userStmt->execute();
$tenant = $userStmt->get_result()->fetch_assoc();

$dealStmt = $conn->prepare("SELECT * FROM deals WHERE property_id=? AND tenant_id=? ORDER BY id DESC LIMIT 1");
$dealStmt->bind_param('ii', $propertyId, $tenantId);
$dealStmt->execute();
$deal = $dealStmt->get_result()->fetch_assoc();

$fee = homy_service_fee($property['price']);
$landlordPrice = (float) $property['price'];

if (!$deal || $deal['status'] === 'declined') {
    if ($purpose !== 'fee') {
        header('Location: ' . $back . '&pay_error=fee_first');
        exit;
    }
    $landlordId = (int) $property['user_id'];
    $insert = $conn->prepare("INSERT INTO deals (property_id, tenant_id, landlord_id, landlord_price, service_fee, status) VALUES (?, ?, ?, ?, ?, 'fee_pending')");
    $insert->bind_param('iiidd', $propertyId, $tenantId, $landlordId, $landlordPrice, $fee);
    $insert->execute();
    $dealId = (int) $insert->insert_id;
    $amount = $fee;
    $paymentPurpose = 'service_fee';
} else {
    $dealId = (int) $deal['id'];
    if ($purpose === 'fee') {
        if ($deal['status'] !== 'fee_pending') {
            header('Location: ' . $back . '&pay_error=already_paid');
            exit;
        }
        $amount = $fee;
        $paymentPurpose = 'service_fee';
    } else {
        if ($deal['status'] !== 'approved') {
            header('Location: ' . $back . '&pay_error=not_approved');
            exit;
        }
        $amount = (float) $deal['landlord_price'];
        $paymentPurpose = 'landlord_price';
    }
}

$reference = 'homy_' . bin2hex(random_bytes(8));
$pay = $conn->prepare("INSERT INTO payments (deal_id, user_id, purpose, amount, reference, status) VALUES (?, ?, ?, ?, ?, 'pending')");
$pay->bind_param('iisds', $dealId, $tenantId, $paymentPurpose, $amount, $reference);
$pay->execute();

$callback = homy_url('controller/payment/verify.php');

$response = homy_paystack_request('POST', '/transaction/initialize', [
    'email' => $tenant['email'],
    'amount' => (int) round($amount * 100),
    'currency' => 'NGN',
    'reference' => $reference,
    'callback_url' => $callback,
    'metadata' => [
        'deal_id' => $dealId,
        'purpose' => $paymentPurpose,
        'property_id' => $propertyId,
    ],
]);

if (empty($response['status']) || empty($response['data']['authorization_url'])) {
    $fail = $conn->prepare("UPDATE payments SET status='failed' WHERE reference=?");
    $fail->bind_param('s', $reference);
    $fail->execute();
    header('Location: ' . $back . '&pay_error=paystack');
    exit;
}

header('Location: ' . $response['data']['authorization_url']);
exit;
