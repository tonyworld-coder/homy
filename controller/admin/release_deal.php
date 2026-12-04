<?php
session_start();
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../site.php';
require_once __DIR__ . '/../payment/payout.php';

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header('Location: ' . homy_url('dashboard/dashboard.php?error=access_denied'));
    exit;
}

$dealId = (int) ($_POST['deal_id'] ?? 0);
homy_transfer_to_landlord($conn, $dealId);

header('Location: ' . homy_url('dashboard/deals.php?released=1'));
exit;
