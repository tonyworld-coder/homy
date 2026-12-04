<?php

require_once __DIR__ . '/paystack.php';

function homy_transfer_to_landlord($conn, $dealId)
{
    $dealId = (int) $dealId;
    $stmt = $conn->prepare("
        SELECT d.id, d.landlord_price, d.status, d.transfer_reference, u.paystack_recipient_code, u.account_number, p.title
        FROM deals d
        JOIN users u ON u.id = d.landlord_id
        JOIN properties p ON p.id = d.property_id
        WHERE d.id = ?
    ");
    $stmt->bind_param('i', $dealId);
    $stmt->execute();
    $deal = $stmt->get_result()->fetch_assoc();

    if (!$deal || !in_array($deal['status'], ['held', 'releasing'], true)) {
        return ['ok' => false, 'message' => 'This payment is not ready to send.'];
    }

    if (empty($deal['paystack_recipient_code'])) {
        $note = 'The landlord has not saved a bank account.';
        $update = $conn->prepare("UPDATE deals SET transfer_status='missing_account', transfer_note=? WHERE id=?");
        $update->bind_param('si', $note, $dealId);
        $update->execute();
        return ['ok' => false, 'message' => $note];
    }

    if (homy_paystack_keys()['secret_key'] === '') {
        return ['ok' => false, 'message' => 'Paystack is not configured.'];
    }

    $reference = 'homy_tr_' . bin2hex(random_bytes(8));
    $response = homy_paystack_request('POST', '/transfer', [
        'source' => 'balance',
        'amount' => (int) round($deal['landlord_price'] * 100),
        'recipient' => $deal['paystack_recipient_code'],
        'reason' => 'Homy payment for ' . $deal['title'],
        'reference' => $reference,
        'currency' => 'NGN',
    ]);

    $remoteStatus = $response['data']['status'] ?? 'failed';
    $note = $response['message'] ?? 'Transfer was not accepted.';

    if (empty($response['status'])) {
        $failed = 'failed';
        $update = $conn->prepare("UPDATE deals SET transfer_reference=?, transfer_status=?, transfer_note=? WHERE id=?");
        $update->bind_param('sssi', $reference, $failed, $note, $dealId);
        $update->execute();
        return ['ok' => false, 'message' => $note];
    }

    $next = in_array($remoteStatus, ['success', 'pending'], true) ? 'released' : 'releasing';
    $update = $conn->prepare("UPDATE deals SET status=?, transfer_reference=?, transfer_status=?, transfer_note=? WHERE id=?");
    $update->bind_param('ssssi', $next, $reference, $remoteStatus, $note, $dealId);
    $update->execute();

    return ['ok' => true, 'message' => $note, 'status' => $remoteStatus];
}
