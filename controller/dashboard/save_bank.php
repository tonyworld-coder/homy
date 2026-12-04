<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../payment/paystack.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'error', 'message' => 'Login required']);
    exit;
}

if (!in_array($_SESSION['user_role'] ?? '', ['landlord', 'admin'], true)) {
    echo json_encode(['status' => 'error', 'message' => 'Only a landlord can save a payout account']);
    exit;
}

$bankCode = preg_replace('/\D/', '', $_POST['bank_code'] ?? '');
$bankName = trim($_POST['bank_name'] ?? '');
$accountNumber = preg_replace('/\D/', '', $_POST['account_number'] ?? '');

if ($bankCode === '' || $bankName === '' || strlen($accountNumber) !== 10) {
    echo json_encode(['status' => 'error', 'message' => 'Choose a bank and enter a 10-digit account number']);
    exit;
}

$accountName = '';
$recipient = '';

if (homy_paystack_keys()['secret_key'] !== '') {
    $resolved = homy_paystack_request('GET', '/bank/resolve?account_number=' . urlencode($accountNumber) . '&bank_code=' . urlencode($bankCode));
    if (empty($resolved['status'])) {
        echo json_encode(['status' => 'error', 'message' => $resolved['message'] ?? 'That account could not be confirmed']);
        exit;
    }
    $accountName = $resolved['data']['account_name'] ?? '';

    $created = homy_paystack_request('POST', '/transferrecipient', [
        'type' => 'nuban',
        'name' => $accountName,
        'account_number' => $accountNumber,
        'bank_code' => $bankCode,
        'currency' => 'NGN',
    ]);
    if (empty($created['status'])) {
        echo json_encode(['status' => 'error', 'message' => $created['message'] ?? 'Paystack could not save this account']);
        exit;
    }
    $recipient = $created['data']['recipient_code'] ?? '';
}

$userId = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("UPDATE users SET bank_name=?, bank_code=?, account_number=?, account_name=?, paystack_recipient_code=? WHERE id=?");
$stmt->bind_param('sssssi', $bankName, $bankCode, $accountNumber, $accountName, $recipient, $userId);
$stmt->execute();

echo json_encode([
    'status' => 'success',
    'message' => $accountName !== '' ? 'Payout account saved for ' . $accountName : 'Payout account saved. It will be confirmed when Paystack is connected.',
    'account_name' => $accountName,
]);
