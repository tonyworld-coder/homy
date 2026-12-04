<?php
require_once('../controller/auth/auth.php');
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../controller/listing/price.php';

$userId = (int) $_SESSION['user_id'];
$role = $_SESSION['user_role'] ?? 'tenant';

if ($role === 'admin') {
    $sql = "SELECT d.*, p.title, t.fullname AS tenant_name, t.email AS tenant_email, l.fullname AS landlord_name
            FROM deals d
            JOIN properties p ON p.id = d.property_id
            JOIN users t ON t.id = d.tenant_id
            JOIN users l ON l.id = d.landlord_id
            WHERE d.status <> 'fee_pending'
            ORDER BY d.id DESC";
    $deals = $conn->query($sql);
} elseif ($role === 'landlord') {
    $stmt = $conn->prepare("SELECT d.*, p.title, t.fullname AS tenant_name, t.email AS tenant_email
            FROM deals d
            JOIN properties p ON p.id = d.property_id
            JOIN users t ON t.id = d.tenant_id
            WHERE d.landlord_id = ? AND d.status <> 'fee_pending'
            ORDER BY d.id DESC");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $deals = $stmt->get_result();
} else {
    $stmt = $conn->prepare("SELECT d.*, p.title
            FROM deals d
            JOIN properties p ON p.id = d.property_id
            WHERE d.tenant_id = ?
            ORDER BY d.id DESC");
    $stmt->bind_param('i', $userId);
    $stmt->execute();
    $deals = $stmt->get_result();
}

$labels = [
    'fee_pending' => 'Service fee not completed',
    'inspecting' => 'Inspecting. Contact is unlocked.',
    'declined' => 'Declined. Service fee kept.',
    'approved' => 'Approved. Property price not paid yet.',
    'held' => 'Property price is held by Homy.',
    'released' => 'Property price released to the landlord.',
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Deals</title>
    <link rel="icon" type="image/png" sizes="56x56" href="../images/fav-icon/icon.png">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.min.css">
    <link rel="stylesheet" href="../css/responsive.css">
    <link rel="stylesheet" href="../css/main.css">
</head>
<body>
<div class="main-page-wrapper">
    <aside class="dash-aside-navbar">
        <div class="position-relative">
            <div class="logo d-md-block d-flex align-items-center justify-content-between plr bottom-line pb-30">
                <a href="../index.php"><img src="../images/logo/logo_01.svg" alt=""></a>
                <button class="close-btn d-block d-md-none"><i class="fa-light fa-circle-xmark"></i></button>
            </div>
            <nav class="dasboard-main-nav pt-30 pb-30 bottom-line">
                <ul class="style-none">
                    <li class="plr"><a href="dashboard.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_1.svg" alt=""><span>Dashboard</span></a></li>
                    <li class="plr"><a href="deals.php" class="d-flex w-100 align-items-center active"><img src="images/icon/icon_2_active.svg" alt=""><span>Deals</span></a></li>
                    <?php if ($role === 'admin'): ?>
                        <li class="plr"><a href="review_listings.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_6.svg" alt=""><span>Review Listings</span></a></li>
                    <?php endif; ?>
                    <?php if ($role === 'landlord' || $role === 'admin'): ?>
                        <li class="plr"><a href="properties_list.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_6.svg" alt=""><span>My Properties</span></a></li>
                    <?php endif; ?>
                    <li class="plr"><a href="account_settings.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_4.svg" alt=""><span>Account Settings</span></a></li>
                </ul>
            </nav>
            <div class="plr">
                <a href="../controller/auth/logout.php" class="d-flex w-100 align-items-center logout-btn">
                    <div class="icon tran3s d-flex align-items-center justify-content-center rounded-circle"><img src="images/icon/icon_41.svg" alt=""></div>
                    <span>Logout</span>
                </a>
            </div>
        </div>
    </aside>

    <div class="dashboard-body">
        <div class="position-relative">
            <header class="dashboard-header">
                <div class="d-flex align-items-center">
                    <h4 class="m0">Deals</h4>
                    <button class="dash-mobile-nav-toggler d-block d-md-none ms-auto"><span></span></button>
                </div>
            </header>

            <?php if (!empty($_GET['released'])): ?>
                <div class="alert alert-success">The property payment was marked as released to the landlord.</div>
            <?php endif; ?>

            <p>
                <?php if ($role === 'tenant'): ?>
                    The service fee unlocks the landlord. After you approve an inspection, the property price is held here until an admin releases it.
                <?php elseif ($role === 'landlord'): ?>
                    These tenants have paid the service fee. After they pay the property price, Homy sends that amount to the bank account on your settings page.
                <?php else: ?>
                    Release sends the property price from the Paystack balance to the landlord's saved account. The service fee stays with Homy. A decline does not refund the service fee, and the property price has not been paid yet at that point.
                <?php endif; ?>
            </p>

            <?php if (!$deals || $deals->num_rows === 0): ?>
                <div class="alert alert-info">No deals yet.</div>
            <?php else: ?>
                <?php while ($row = $deals->fetch_assoc()): ?>
                    <div class="bg-white card-box border-20 p-4 mb-3">
                        <h5 class="mb-1"><?= htmlspecialchars($row['title']) ?></h5>
                        <div><?= htmlspecialchars($labels[$row['status']] ?? $row['status']) ?></div>
                        <div class="mt-2">Property price <?= homy_money($row['landlord_price']) ?> · Service fee <?= homy_money($row['service_fee']) ?></div>
                        <?php if (!empty($row['transfer_status'])): ?>
                            <div class="mt-2">Bank transfer: <?= htmlspecialchars($row['transfer_status']) ?>
                                <?php if (!empty($row['transfer_note'])): ?>
                                    · <?= htmlspecialchars($row['transfer_note']) ?>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($role !== 'tenant'): ?>
                            <div class="mt-2">Tenant: <?= htmlspecialchars($row['tenant_name']) ?> · <?= htmlspecialchars($row['tenant_email']) ?></div>
                        <?php endif; ?>
                        <?php if ($role === 'admin'): ?>
                            <div class="mt-2">Landlord: <?= htmlspecialchars($row['landlord_name']) ?></div>
                        <?php endif; ?>
                        <div class="mt-3 d-flex gap-2 flex-wrap">
                            <a class="btn btn-outline-dark btn-sm" href="../listing_details.php?id=<?= (int) $row['property_id'] ?>">Open listing</a>
                            <?php if ($role === 'admin' && in_array($row['status'], ['held', 'releasing'], true)): ?>
                                <form method="post" action="../controller/admin/release_deal.php">
                                    <input type="hidden" name="deal_id" value="<?= (int) $row['id'] ?>">
                                    <button class="btn btn-success btn-sm" type="submit">Send to landlord bank</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php endif; ?>
        </div>
    </div>
</div>
<script src="../vendor/jquery.min.js"></script>
<script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="../js/theme.js"></script>
<script>const isLoggedIn = true;</script>
<script src="../js/inactivity.js"></script>
</body>
</html>
