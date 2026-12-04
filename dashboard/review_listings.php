<?php
require_once('../controller/auth/auth.php');
require_once __DIR__ . '/../config/database.php';

if (($_SESSION['user_role'] ?? '') !== 'admin') {
    header("Location: ./dashboard.php?error=access_denied");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();

$filter = $_GET['status'] ?? 'pending';
if (!in_array($filter, ['pending', 'approved', 'rejected'], true)) {
    $filter = 'pending';
}

$listStmt = $conn->prepare("
    SELECT p.*, u.fullname, u.email, u.tel
    FROM properties p
    JOIN users u ON u.id = p.user_id
    WHERE p.status = ?
      AND p.deleted_at IS NULL
    ORDER BY p.id DESC
");
$listStmt->bind_param("s", $filter);
$listStmt->execute();
$listings = $listStmt->get_result();

$messages = $conn->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 20");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review listings</title>
    <link rel="icon" type="image/png" sizes="56x56" href="../images/fav-icon/icon.png">
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css" media="all">
    <link rel="stylesheet" type="text/css" href="../css/style.min.css" media="all">
    <link rel="stylesheet" type="text/css" href="../css/responsive.css" media="all">
    <link rel="stylesheet" type="text/css" href="../css/main.css" media="all">
</head>

<body>
    <div class="main-page-wrapper">
        <div id="preloader">
            <div id="ctn-preloader" class="ctn-preloader">
                <div class="icon"><img src="../images/loader.gif" alt="" class="m-auto d-block" width="64"></div>
            </div>
        </div>

        <aside class="dash-aside-navbar">
            <div class="position-relative">
                <div class="logo d-md-block d-flex align-items-center justify-content-between plr bottom-line pb-30">
                    <a href="../index.php"><img src="../images/logo/logo_01.svg" alt=""></a>
                    <button class="close-btn d-block d-md-none"><i class="fa-light fa-circle-xmark"></i></button>
                </div>
                <nav class="dasboard-main-nav pt-30 pb-30 bottom-line">
                    <ul class="style-none">
                        <li class="plr"><a href="dashboard.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_1.svg" alt=""><span>Dashboard</span></a></li>
                        <li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
                        <li><div class="nav-title">Settings</div></li>
                        <li class="plr"><a href="restore_users.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_3.svg" alt=""><span>Restore Users</span></a></li>
                        <li class="plr"><a href="deals.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_2.svg" alt=""><span>Deals</span></a></li>
                    <li class="plr"><a href="review_listings.php" class="d-flex w-100 align-items-center active"><img src="images/icon/icon_6_active.svg" alt=""><span>Review Listings</span></a></li>
                        <li class="plr"><a href="account_settings.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_4.svg" alt=""><span>Account Settings</span></a></li>
                        <li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
                        <li><div class="nav-title">Listing</div></li>
                        <li class="plr"><a href="properties_list.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_6.svg" alt=""><span>My Properties</span></a></li>
                        <li class="plr"><a href="add_property.php" class="d-flex w-100 align-items-center"><img src="images/icon/icon_7.svg" alt=""><span>Add New Property</span></a></li>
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
                    <div class="d-flex align-items-center justify-content-end">
                        <h4 class="m0 d-none d-lg-block">Review listings</h4>
                        <button class="dash-mobile-nav-toggler d-block d-md-none me-auto"><span></span></button>
                        <div class="user-data position-relative ms-auto">
                            <button class="user-avatar online position-relative rounded-circle dropdown-toggle" type="button" id="profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <?php $user_profile_image = "images/profile/" . ($user['profile_picture'] ?? ''); ?>
                                <img src="<?= !empty($user['profile_picture']) ? $user_profile_image : 'images/avatar.png' ?>" alt="" class="lazy-img" style="height:100%;width:100%;object-fit:cover;">
                            </button>
                            <div class="user-name-data">
                                <ul class="dropdown-menu" aria-labelledby="profile-dropdown">
                                    <li><a class="dropdown-item" href="account_settings.php">Account Settings</a></li>
                                    <li><a class="dropdown-item" href="../controller/auth/logout.php">Logout</a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </header>

                <h2 class="main-title d-block d-lg-none">Review listings</h2>
                <p class="mb-3">A listing stays off the public site until you approve the ownership proof.</p>

                <div class="d-flex gap-2 mb-4">
                    <?php foreach (['pending', 'approved', 'rejected'] as $tab): ?>
                        <a class="btn <?= $filter === $tab ? 'btn-dark' : 'btn-outline-dark' ?>" href="?status=<?= $tab ?>"><?= ucfirst($tab) ?></a>
                    <?php endforeach; ?>
                </div>

                <?php if ($listings->num_rows === 0): ?>
                    <div class="alert alert-info">No <?= htmlspecialchars($filter) ?> listings.</div>
                <?php endif; ?>

                <?php while ($row = $listings->fetch_assoc()): ?>
                    <?php
                    $docStmt = $conn->prepare("SELECT id, document, doc_type FROM property_documents WHERE property_id=?");
                    $pid = (int) $row['id'];
                    $docStmt->bind_param("i", $pid);
                    $docStmt->execute();
                    $docs = $docStmt->get_result();
                    ?>
                    <div class="bg-white card-box border-20 p-4 mb-4">
                        <div class="d-flex justify-content-between flex-wrap gap-3">
                            <div>
                                <h5 class="mb-1"><?= htmlspecialchars($row['title']) ?></h5>
                                <div><?= htmlspecialchars($row['address']) ?>, <?= htmlspecialchars($row['city']) ?></div>
                                <div class="mt-2">₦<?= number_format($row['price']) ?> · <?= htmlspecialchars($row['listing_type']) ?></div>
                                <div class="mt-2"><strong>Name on document:</strong> <?= htmlspecialchars($row['ownership_name'] ?: 'Not given') ?></div>
                                <div><strong>Landlord:</strong> <?= htmlspecialchars($row['fullname']) ?> · <?= htmlspecialchars($row['email']) ?> · <?= htmlspecialchars($row['tel']) ?></div>
                                <?php if (!empty($row['rejection_note'])): ?>
                                    <div class="text-danger mt-2">Last rejection: <?= htmlspecialchars($row['rejection_note']) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="text-end">
                                <a class="btn btn-outline-dark btn-sm" href="../listing_details.php?id=<?= (int) $row['id'] ?>" target="_blank">View listing</a>
                            </div>
                        </div>
                        <div class="mt-3">
                            <strong>Ownership proof</strong>
                            <ul class="mt-2">
                                <?php if ($docs->num_rows === 0): ?>
                                    <li>No document uploaded.</li>
                                <?php endif; ?>
                                <?php while ($doc = $docs->fetch_assoc()): ?>
                                    <li>
                                        <a href="../controller/dashboard/view_document.php?id=<?= (int) $doc['id'] ?>" target="_blank">
                                            <?= htmlspecialchars($doc['doc_type'] ?: 'Ownership document') ?>
                                        </a>
                                    </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-success" data-review="approve" data-id="<?= (int) $row['id'] ?>">Approve</button>
                            <button type="button" class="btn btn-danger" data-review="reject" data-id="<?= (int) $row['id'] ?>">Reject</button>
                        </div>
                    </div>
                <?php endwhile; ?>

                <div class="bg-white card-box border-20 p-4 mt-5">
                    <h4 class="dash-title-three">Contact messages</h4>
                    <?php if (!$messages || $messages->num_rows === 0): ?>
                        <p>No contact messages yet.</p>
                    <?php else: ?>
                        <?php while ($msg = $messages->fetch_assoc()): ?>
                            <div class="border-bottom py-3">
                                <strong><?= htmlspecialchars($msg['name']) ?></strong>
                                · <?= htmlspecialchars($msg['email']) ?>
                                <div class="small text-muted"><?= htmlspecialchars($msg['created_at']) ?></div>
                                <p class="mb-0 mt-2"><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
                            </div>
                        <?php endwhile; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="../vendor/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/wow/wow.min.js"></script>
    <script src="../vendor/jquery.lazy.min.js"></script>
    <script src="../js/theme.js"></script>
    <script src="../js/dashboard/review_listings.js"></script>
    <script>
        const isLoggedIn = true;
    </script>
    <script src="../js/inactivity.js"></script>
</body>

</html>
