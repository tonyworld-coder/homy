<?php
// START SESSION
session_start();
require_once __DIR__ . '/controller/auth/remember.php';

// CALL TO DATABASE
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controller/listing/price.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// $reset_success = isset($_GET['reset']);
// $reset_email = $_GET['email'] ?? '';

// =====================
// GET PROPERTY ID
// =====================
// 1. If ID exists → store it
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
  $_SESSION['last_property_id'] = $_GET['id'];
  $property_id = (int) $_GET['id'];
}
// 2. If ID missing → recover it
elseif (isset($_SESSION['last_property_id'])) {
  header("Location: listing_details.php?id=" . $_SESSION['last_property_id']);
  exit;
}
// 3. If nothing → invalid
else {
  die("Invalid property");
}

// =====================
// FETCH PROPERTY (IMPORTANT: includes user_id)
// =====================
$stmt = $conn->prepare("SELECT * FROM properties WHERE id=?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  die("Property not found");
}

$property = $result->fetch_assoc();

$isOwner = isset($_SESSION['user_id']) && $_SESSION['user_id'] == $property['user_id'];
$isAdmin = ($_SESSION['user_role'] ?? '') === 'admin';
$isPublic = $property['status'] === 'approved' && empty($property['deleted_at']);

if (!$isPublic && !$isOwner && !$isAdmin) {
  header("Location: listing.php");
  exit;
}

if ($property['status'] === 'deleted') {
  header("Location: listing.php");
  exit;
}

// =====================
// FETCH IMAGES
// =====================
$images = $conn->query("SELECT * FROM property_images WHERE property_id=$property_id");

// =====================
// DEAL AND LANDLORD CONTACT
// Contact is shown only after the service fee is paid.
// =====================
$deal = null;
$ownerContact = null;
$contactUnlocked = false;

if (!empty($_SESSION['user_id']) && !$isOwner) {
  $tenantId = (int) $_SESSION['user_id'];
  $dealStmt = $conn->prepare("SELECT * FROM deals WHERE property_id=? AND tenant_id=? ORDER BY id DESC LIMIT 1");
  $dealStmt->bind_param('ii', $property_id, $tenantId);
  $dealStmt->execute();
  $deal = $dealStmt->get_result()->fetch_assoc();

  $contactUnlocked = $deal && $deal['status'] !== 'fee_pending';

  if ($contactUnlocked) {
    $ownerStmt = $conn->prepare("SELECT fullname, email, tel FROM users WHERE id=? AND deleted_at IS NULL");
    $ownerId = (int) $property['user_id'];
    $ownerStmt->bind_param('i', $ownerId);
    $ownerStmt->execute();
    $ownerContact = $ownerStmt->get_result()->fetch_assoc();
  }
}

// =====================
// CATEGORY MAPPING
// =====================
$categoryMap = [
  1 => "Self Contain (Single Room)",
  2 => "Apartment / Flat",
  3 => "Duplex / House",
  4 => "Villa",
  5 => "Commercial Property",
  6 => "Land",
  7 => "Office Space",
  8 => "Shop / Retail Space"
];

// =====================
// FETCH AMENITIES
// =====================
$amenitiesResult = $conn->query("
    SELECT a.name 
    FROM amenities a
    JOIN property_amenities pa ON pa.amenity_id = a.id
    WHERE pa.property_id = $property_id
");

$amenities = [];

while ($row = $amenitiesResult->fetch_assoc()) {
  $amenities[] = $row['name'];
}

// =====================
// SIMILAR HOMES SECTION
// =====================
$similar = $conn->prepare("
    SELECT *
    FROM properties
    WHERE id != ?
    AND category = ?
    AND listing_type = ?
    AND city = ?
    AND status = 'approved'
    AND deleted_at IS NULL
    LIMIT 6
");

$similar->bind_param(
  "isss",
  $property_id,
  $property['category'],
  $property['listing_type'],
  $property['city']
);

$similar->execute();

$similarProperties = $similar->get_result();

?>


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="keywords" content="Real estate, Property sale, Property buy" />
  <meta name="description" content="Homy is a beautiful website template designed for Real Estate Agency." />
  <meta property="og:site_name" content="Homy" />
  <meta property="og:url" content="https://creativegigstf.com/" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="Homy-Real Estate HTML5 Template & Dashboard" />
  <meta name="og:image" content="images/assets/ogg.png" />
  <!-- For IE -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- For Resposive Device -->
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <!-- For Window Tab Color -->
  <!-- Chrome, Firefox OS and Opera -->
  <meta name="theme-color" content="#0D1A1C" />
  <!-- Windows Phone -->
  <meta name="msapplication-navbutton-color" content="#0D1A1C" />
  <!-- iOS Safari -->
  <meta name="apple-mobile-web-app-status-bar-style" content="#0D1A1C" />
  <title>Homy-Real Estate HTML5 Template & Dashboard</title>
  <!-- Favicon -->
  <link rel="icon" type="image/png" sizes="56x56" href="images/fav-icon/icon.png" />
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.min.css" media="all" />
  <!-- Main style sheet -->
  <link rel="stylesheet" type="text/css" href="css/style.min.css" media="all" />
  <!-- responsive style sheet -->
  <link rel="stylesheet" type="text/css" href="css/responsive.css" media="all" />
  <!-- My Main style sheet -->
  <link rel="stylesheet" type="text/css" href="css/main.css" media="all" />

  <!-- Fix Internet Explorer ______________________________________-->
  <!--[if lt IE 9]>
      <script src="http://html5shiv.googlecode.com/svn/trunk/html5.js"></script>
      <script src="vendor/html5shiv.js"></script>
      <script src="vendor/respond.js"></script>
    <![endif]-->
</head>

<body>
  <div class="main-page-wrapper">
    <!-- ===================================================
      Loading Transition
    ==================================================== -->
    <div id="preloader">
      <div id="ctn-preloader" class="ctn-preloader">
        <div class="icon">
          <img src="images/loader.gif" alt="" class="m-auto d-block" width="64" />
        </div>
      </div>
    </div>

    <!-- 
    =============================================
      Theme Main Menu
    ============================================== 
    -->
    <header class="theme-main-menu menu-overlay menu-style-one sticky-menu">
      <div class="inner-content gap-one">
        <div class="top-header position-relative">
          <div class="d-flex align-items-center justify-content-between">
            <div class="logo order-lg-0">
              <a href="index.php" class="d-flex align-items-center">
                <img src="images/logo/logo_01.svg" alt="" />
              </a>
            </div>
            <!-- logo -->
            <div class="right-widget ms-auto ms-lg-0 me-3 me-lg-0 order-lg-3">
              <ul class="d-flex align-items-center style-none">
                <li>
                  <?php if (isset($_SESSION['user_id'])): ?>

                    <!-- 🔥 USER DROPDOWN -->
                    <div class="dropdown">
                      <button class="btn btn-dark dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        👤 <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                      </button>

                      <ul class="dropdown-menu dropdown-menu-end">
                        <li class="nav-item dashboard-menu">
                          <a class="nav-link" href="./dashboard/dashboard.php">Dashboard</a>
                        </li>
                        <li>
                          <hr class="dropdown-divider">
                        </li>
                        <li>
                          <a class="dropdown-item" style="color: #fe6d2c;" href="./controller/auth/logout.php">Logout</a>
                        </li>
                      </ul>
                    </div>

                  <?php else: ?>

                    <!-- 🔥 LOGIN BUTTON -->
                <li>
                  <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-one"><i
                      class="fa-regular fa-lock"></i> <span>Login</span></a>
                </li>

              <?php endif; ?>
              </li>
              </ul>
            </div>
            <nav class="navbar navbar-expand-lg p0 order-lg-2">
              <button class="navbar-toggler d-block d-lg-none" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false"
                aria-label="Toggle navigation">
                <span></span>
              </button>
              <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav align-items-lg-center">
                  <li class="d-block d-lg-none">
                    <div class="logo">
                      <a href="index.php" class="d-block"><img src="images/logo/logo_01.svg" alt="" /></a>
                    </div>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="index.php">Home </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link active" href="listing.php">Listing </a>
                  </li>
                  <li class="nav-item dropdown mega-dropdown-sm">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown"
                      data-bs-auto-close="outside" aria-expanded="false">Pages
                    </a>
                    <ul class="dropdown-menu">
                      <li class="row gx-1">
                        <div class="col-lg-4">
                          <div class="menu-column">
                            <h6 class="mega-menu-title">Essential</h6>
                            <ul class="style-none mega-dropdown-list">
                              <li>
                                <a href="about_us.php" class="dropdown-item"><span>About us</span></a>
                              </li>
                            </ul>
                          </div>
                          <!--/.menu-column -->
                        </div>
                        <div class="col-lg-4">
                          <div class="menu-column">
                            <h6 class="mega-menu-title">Features</h6>
                            <ul class="style-none mega-dropdown-list">
                              <li>
                                <a href="service.php" class="dropdown-item"><span>Services</span></a>
                              </li>
                              <li>
                                <a href="project.php" class="dropdown-item"><span>Project</span></a>
                              </li>
                            </ul>
                          </div>
                          <!--/.menu-column -->
                        </div>
                        <div class="col-lg-4">
                          <div class="menu-column">
                            <h6 class="mega-menu-title">Others</h6>
                            <ul class="style-none mega-dropdown-list">
                              <li>
                                <a href="contact.php" class="dropdown-item"><span>Contact Us</span></a>
                              </li>
                              <li>
                                <a href="faq.php" class="dropdown-item"><span>FAQ's</span></a>
                              </li>
                            </ul>
                          </div>
                          <!--/.menu-column -->
                        </div>
                      </li>
                    </ul>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="blog.php">Blog </a>
                  </li>
                  <li class="d-md-none ps-2 pe-2 mt-20">
                    <a href="dashboard/add-property.html" class="btn-two w-100" target="_blank"><span>Add Listing</span>
                      <i class="fa-thin fa-arrow-up-right"></i></a>
                  </li>
                  <li class="d-md-none ps-2 pe-2 mt-20">
                    <a href="dashboard/add-property.html" class="btn-two w-100" target="_blank"><span>Add Listing</span>
                      <i class="fa-thin fa-arrow-up-right"></i></a>
                  </li>
                </ul>
              </div>
            </nav>
          </div>
        </div>
        <!--/.top-header-->
      </div>
      <!-- /.inner-content -->
    </header>
    <!-- /.theme-main-menu -->

    <!--
    =====================================================
      Property Listing Details
    =====================================================
    -->
    <div class="listing-details-one theme-details-one bg-pink pt-180 lg-pt-150 pb-150 xl-pb-120">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <h3 class="property-titlee"><?= htmlspecialchars($property['title']) ?></h3>
            <div class="d-flex flex-wrap mt-10">
              <div class="list-type text-uppercase border-20 mt-15 me-3">
                <?= $property['listing_type'] === 'rent' ? 'FOR RENT' : 'FOR SALE' ?>
              </div>
              <div class="address mt-15">
                <i class="bi bi-geo-alt"></i> <?= htmlspecialchars($property['address']) ?>
              </div>
            </div>
          </div>
          <div class="col-lg-6 text-lg-end">
            <div class="d-inline-block md-mt-40">
              <?php
              $serviceFee = homy_service_fee($property['price']);
              $tenantPrice = homy_public_price($property['price']);
              ?>
              <div class="price color-dark fw-500">
                Price: <?= homy_money($isOwner ? $property['price'] : $tenantPrice) ?>
              </div>
              <?php if ($isOwner): ?>
                <div class="fs-16 mt-2">Tenants are shown <?= homy_money($tenantPrice) ?>, including a <?= homy_money($serviceFee) ?> service fee.</div>
              <?php else: ?>
                <div class="fs-16 mt-2">Pay the service fee to meet the landlord. After you approve the inspection, the property price is sent to the landlord's bank.</div>
              <?php endif; ?>
              <?php if (!empty($_GET['pay_error'])): ?>
                <div class="alert alert-danger mt-3 text-start">
                  <?php
                  $payErrors = [
                    'config' => 'Payments are not set up yet. Add the Paystack keys in config/paystack.php.',
                    'paystack' => 'Paystack could not start this payment. Try again.',
                    'failed' => 'The payment was not completed.',
                    'unavailable' => 'This listing cannot be paid for.',
                    'fee_first' => 'Pay the service fee before the property price.',
                    'already_paid' => 'The service fee for this listing is already paid.',
                    'not_approved' => 'Approve the property after inspection before paying the property price.',
                  ];
                  echo htmlspecialchars($payErrors[$_GET['pay_error']] ?? 'The payment could not be started.');
                  ?>
                </div>
              <?php endif; ?>
              <ul class="style-none d-flex align-items-center action-btns flex-wrap">
                <?php if ($isOwner): ?>

                  <li>
                    <div class="alert alert-info">
                      This is your property
                    </div>
                  </li>

                  <a href="./dashboard/edit_property.php?id=<?= $property['id'] ?>"
                    class="btn btn-primary">
                    Edit Property
                  </a>

                <?php elseif (!isset($_SESSION['user_id'])): ?>

                  <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#loginModal">
                    Pay <?= homy_money($serviceFee) ?> to inspect
                  </button>

                <?php elseif (!$deal || $deal['status'] === 'fee_pending' || $deal['status'] === 'declined'): ?>

                  <a class="btn btn-success" href="./controller/payment/start.php?property_id=<?= (int) $property['id'] ?>&purpose=fee">
                    <?= $deal && $deal['status'] === 'declined' ? 'Pay again to inspect' : 'Pay ' . homy_money($serviceFee) . ' to inspect' ?>
                  </a>
                  <?php if ($deal && $deal['status'] === 'declined'): ?>
                    <div class="alert alert-warning mt-3 text-start w-100">You declined this property. The service fee was kept.</div>
                  <?php endif; ?>

                <?php else: ?>

                  <div class="text-start bg-white border-20 p-3 mt-3 w-100">
                    <div class="fw-500 mb-2">Landlord</div>
                    <?php if ($ownerContact): ?>
                      <div><?= htmlspecialchars($ownerContact['fullname']) ?></div>
                      <div><a href="tel:<?= htmlspecialchars($ownerContact['tel']) ?>"><?= htmlspecialchars($ownerContact['tel']) ?></a></div>
                      <div><a href="mailto:<?= htmlspecialchars($ownerContact['email']) ?>"><?= htmlspecialchars($ownerContact['email']) ?></a></div>
                    <?php endif; ?>

                    <?php if ($deal['status'] === 'inspecting'): ?>
                      <p class="mt-3 mb-2">After you inspect the property, approve it or decline it.</p>
                      <form method="post" action="./controller/payment/decide.php" class="d-flex gap-2">
                        <input type="hidden" name="deal_id" value="<?= (int) $deal['id'] ?>">
                        <button class="btn btn-success" name="action" value="approve" type="submit">Approve property</button>
                        <button class="btn btn-outline-danger" name="action" value="decline" type="submit">Decline</button>
                      </form>
                    <?php elseif ($deal['status'] === 'approved'): ?>
                      <p class="mt-3 mb-2">You approved this property. Pay <?= homy_money($property['price']) ?> next. That amount is sent to the landlord's bank. The service fee stays with Homy.</p>
                      <a class="btn btn-success" href="./controller/payment/start.php?property_id=<?= (int) $property['id'] ?>&purpose=balance">Pay <?= homy_money($property['price']) ?></a>
                    <?php elseif ($deal['status'] === 'held'): ?>
                      <div class="alert alert-info mt-3 mb-0">Your payment was received. If the landlord's bank transfer is still pending, Homy will retry it from the Deals page.</div>
                    <?php elseif ($deal['status'] === 'released'): ?>
                      <div class="alert alert-success mt-3 mb-0">Homy has released the property payment to the landlord.</div>
                    <?php endif; ?>
                  </div>

                <?php endif; ?>
              </ul>
            </div>
          </div>
        </div>

        <div class="media-gallery mt-100 xl-mt-80 lg-mt-60">
          <div id="media_slider" class="carousel slide row">
            <div class="col-lg-10">
              <div class="bg-white shadow4 border-20 p-30 md-mb-20">
                <div class="position-relative z-1 overflow-hidden border-20">
                  <!-- <div class="img-fancy-btn border-10 fw-500 fs-16 color-dark">
                    Sell all 37 Photos
                    <a href="images/listing/img_large_01.jpg" class="d-block" data-fancybox="mainImg"
                      data-caption="Duplex orkit villa."></a>
                    <a href="images/listing/img_large_02.jpg" class="d-block" data-fancybox="mainImg"
                      data-caption="Duplex orkit villa."></a>
                    <a href="images/listing/img_large_03.jpg" class="d-block" data-fancybox="mainImg"
                      data-caption="Duplex orkit villa."></a>
                  </div> -->

                  <!-- CAROUSEL MAIN IMAGES -->
                  <div class="carousel-inner">
                    <?php $i = 0;
                    while ($img = $images->fetch_assoc()): ?>
                      <div class="carousel-item <?= $i === 0 ? 'active' : '' ?>">
                        <img src="./uploads/user_<?= $property['user_id'] ?>/<?= $img['image'] ?>"
                          class="d-block w-100"
                          style="height:100vh; object-fit:cover;">
                      </div>
                    <?php $i++;
                    endwhile; ?>
                  </div>

                  <!-- RESET IMAGES ARRAY -->
                  <?php $images->data_seek(0); ?>

                  <!-- CAROUSEL MAIN IMAGES NEXT & PREV BUTTONS -->
                  <button class="carousel-control-prev" type="button" data-bs-target="#media_slider"
                    data-bs-slide="prev">
                    <i class="bi bi-chevron-left"></i>
                    <span class="visually-hidden">Previous</span>
                  </button>
                  <button class="carousel-control-next" type="button" data-bs-target="#media_slider"
                    data-bs-slide="next">
                    <i class="bi bi-chevron-right"></i>
                    <span class="visually-hidden">Next</span>
                  </button>
                </div>
              </div>
            </div>

            <!-- CAROUSEL IMAGE BUTTONS -->
            <div class="col-lg-2">
              <div class="carousel-indicators thumbnail-scroll position-relative border-15 bg-white shadow4 p-15 w-100 h-100">
                <?php $i = 0;
                while ($img = $images->fetch_assoc()): ?>

                  <button type="button"
                    data-bs-target="#media_slider"
                    data-bs-slide-to="<?= $i ?>"
                    class="<?= $i === 0 ? 'active' : '' ?>"
                    aria-label="Slide <?= $i + 1 ?>">

                    <img src="./uploads/user_<?= $property['user_id'] ?>/<?= $img['image'] ?>"
                      class="border-10 w-100"
                      style="height:22vh; object-fit:cover;">
                  </button>

                <?php $i++;
                endwhile; ?>
              </div>
            </div>
          </div>
        </div>
        <!-- /.media-gallery -->
        <div class="property-feature-list bg-white shadow4 border-20 p-40 mt-50 mb-60">
          <h4 class="sub-title-one mb-40 lg-mb-20">Property Overview</h4>
          <ul class="style-none d-flex flex-wrap align-items-center justify-content-between">
            <li>
              <img src="images/lazy.svg" data-src="images/icon/icon_47.svg" alt="" class="lazy-img icon" />
              <span class="fs-20 color-dark">Sqft . <?= number_format($property['size']) ?></span>
            </li>
            <li>
              <img src="images/lazy.svg" data-src="images/icon/icon_48.svg" alt="" class="lazy-img icon" />
              <span class="fs-20 color-dark">Bed . 0<?= $property['bedrooms'] ?></span>
            </li>
            <li>
              <img src="images/lazy.svg" data-src="images/icon/icon_49.svg" alt="" class="lazy-img icon" />
              <span class="fs-20 color-dark">Bath . <?= $property['bathrooms'] ?></span>
            </li>
            <li>
              <img src="images/lazy.svg" data-src="images/icon/icon_51.svg" alt="" class="lazy-img icon" />
              <span class="fs-20 color-dark">Type . <?= $categoryMap[$property['category']] ?? 'Unknown' ?></span>
            </li>
          </ul>
        </div>
        <!-- /.property-feature-list -->
        <div class="row">
          <div class="">
            <!-- /.property-overview -->
            <div class="property-feature-accordion bg-white shadow4 border-20 p-40 mb-50">
              <h4 class="mb-20">Property Description</h4>
              <p class="fs-20 lh-lg">
                <?= nl2br(htmlspecialchars($property['description'])) ?>
              </p>

              <div class="accordion-style-two mt-45">
                <div class="accordion" id="accordionTwo">
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseOneA" aria-expanded="false" aria-controls="collapseOneA">
                        Property Details
                      </button>
                    </h2>
                    <div id="collapseOneA" class="accordion-collapse collapse show" data-bs-parent="#accordionTwo">
                      <div class="accordion-body">
                        <div class="feature-list-two">
                          <ul class="style-none d-flex flex-wrap justify-content-between">
                            <li>
                              <span>Bedrooms: </span>
                              <span class="fw-500 color-dark">0<?= $property['bedrooms'] ?></span>
                            </li>
                            <li>
                              <span>Bathrooms: </span>
                              <span class="fw-500 color-dark">0<?= $property['bathrooms'] ?></span>
                            </li>
                            <li>
                              <span>Year Built: </span>
                              <span class="fw-500 color-dark"><?= $property['year_built'] ?></span>
                            </li>
                            <li>
                              <span>Floor: </span>
                              <span class="fw-500 color-dark"><?= $property['floors'] == 0 ? 'Ground' : $property['floors'] ?></span>
                            </li>
                            <li>
                              <span>Garage: </span>
                              <span class="fw-500 color-dark">0<?= $property['garage'] ?></span>
                            </li>
                            <li>
                              <span>Property Type: </span>
                              <span class="fw-500 color-dark"><?= $categoryMap[$property['category']] ?? 'Unknown' ?></span>
                            </li>
                            <li>
                              <span>Status: </span>
                              <span class="fw-500 color-dark"><?= $property['listing_type'] == 'sell' ? 'For Sale' : 'For Rent' ?></span>
                            </li>
                          </ul>
                        </div>
                        <!-- /.feature-list-two -->
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseTwoA" aria-expanded="false" aria-controls="collapseTwoA">
                        Utility Details
                      </button>
                    </h2>
                    <div id="collapseTwoA" class="accordion-collapse collapse" data-bs-parent="#accordionTwo">
                      <div class="accordion-body">
                        <div class="feature-list-two">
                          <ul class="style-none d-flex flex-wrap justify-content-between">
                            <li>
                              <span>24/7 Electricity: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('24/7 Electricity', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Walk-in Closet: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Walk-in Closet', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Air Condition: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Air Conditioning', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Balcony: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Balcony', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Fireplace: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Fireplace', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Cable TV: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Cable TV', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Elevator: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Elevator', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>WiFi: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('WiFi', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Water Supply: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Water Supply', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                          </ul>
                        </div>
                        <!-- /.feature-list-two -->
                      </div>
                    </div>
                  </div>
                  <div class="accordion-item">
                    <h2 class="accordion-header">
                      <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                        data-bs-target="#collapseThreeA" aria-expanded="true" aria-controls="collapseThreeA">
                        Outdoor Features
                      </button>
                    </h2>
                    <div id="collapseThreeA" class="accordion-collapse collapse" data-bs-parent="#accordionTwo">
                      <div class="accordion-body">
                        <div class="feature-list-two">
                          <ul class="style-none d-flex flex-wrap justify-content-between">
                            <li>
                              <span>Garage: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Garage', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Parking: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Parking', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Garden: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Garden', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Disabled Access: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Disabled Access', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Swimming Pool: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Swimming Pool', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Gated Estate: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Gated Estate', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Security: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Security', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                            <li>
                              <span>Pet Friendly: </span>
                              <span class="fw-500 color-dark">
                                <?= in_array('Pet Friendly', $amenities) ? 'Yes' : '--' ?>
                              </span>
                            </li>
                          </ul>
                        </div>
                        <!-- /.feature-list-two -->
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- /.property-feature-accordion -->
            <div class="property-amenities bg-white shadow4 border-20 p-40 mb-50">
              <h4 class="mb-20">Amenities</h4>
              <p class="fs-20 lh-lg pb-25">
                Risk management & compliance, when approached strategically,
                have the potential
              </p>
              <ul class="style-none d-flex flex-wrap justify-content-between list-style-two">
                <?php
                foreach ($amenities as $name) {
                  echo "<li>$name</li>";
                }
                ?>
              </ul>
              <!-- /.list-style-two -->
            </div>
            <!-- /.property-amenities -->

            <div class="similar-property">
              <h4 class="mb-40">Similar Homes You May Like</h4>
              <?php if ($similarProperties->num_rows > 0): ?>
                <div class="similar-listing-slider-one">

                  <?php while ($similarProperty = $similarProperties->fetch_assoc()): ?>

                    <?php

                    $imageQuery = $conn->query("
                    SELECT image
                    FROM property_images
                    WHERE property_id = {$similarProperty['id']}
                    LIMIT 1
                  ");

                    $image = $imageQuery->fetch_assoc();

                    $imagePath = !empty($image['image'])
                      ? "./uploads/user_{$similarProperty['user_id']}/" . $image['image']
                      : "./images/placeholder.png";

                    ?>

                    <div class="item">

                      <div class="listing-card-one shadow4 style-three border-30 mb-50">

                        <div class="img-gallery p-15">

                          <div class="position-relative border-20 overflow-hidden">

                            <div class="tag bg-white text-dark fw-500 border-20">

                              <?= $similarProperty['listing_type'] === 'rent' ? 'FOR RENT' : 'FOR SALE' ?>

                            </div>

                            <img
                              src="<?= $imagePath ?>"
                              class="w-100 border-20"
                              style="height:300px; object-fit:cover;">

                            <a href="listing_details.php?id=<?= $similarProperty['id'] ?>"
                              class="btn-four inverse rounded-circle position-absolute">

                              <i class="bi bi-arrow-up-right"></i>

                            </a>

                          </div>

                        </div>

                        <div class="property-info pe-4 ps-4">

                          <a href="listing_details.php?id=<?= $similarProperty['id'] ?>"
                            class="title tran3s">

                            <?= htmlspecialchars($similarProperty['title']) ?>

                          </a>

                          <div class="address m0 pb-5">

                            <?= htmlspecialchars($similarProperty['address']) ?>

                          </div>

                          <div class="pl-footer m0 d-flex align-items-center justify-content-between">

                            <?php
                            $similarOwned = isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === (int) $similarProperty['user_id'];
                            $similarPrice = $similarOwned ? $similarProperty['price'] : homy_public_price($similarProperty['price']);
                            ?>
                            <strong class="price fw-500 color-dark">

                              <?= homy_money($similarPrice) ?>

                            </strong>

                          </div>

                        </div>

                      </div>

                    </div>

                  <?php endwhile; ?>

                </div>
              <?php else: ?>

                <div class="alert alert-info text-center">
                  <i>No similar properties found.</i>
                </div>

              <?php endif; ?>
            </div>
            <!-- /.similar-property -->

            <!-- <div class="property-location mb-50">
              <h4 class="mb-40">Location</h4>
              <div class="bg-white shadow4 border-20 p-30">
                <div class="map-banner overflow-hidden border-15">
                  <div class="gmap_canvas h-100 w-100">
                    <iframe
                      src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d83088.3595592641!2d-105.54557276330914!3d39.29302101722867!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x874014749b1856b7%3A0xc75483314990a7ff!2sColorado%2C%20USA!5e0!3m2!1sen!2sbd!4v1699764452737!5m2!1sen!2sbd"
                      width="600" height="450" style="border: 0" allowfullscreen="" loading="lazy"
                      referrerpolicy="no-referrer-when-downgrade" class="w-100 h-100"></iframe>
                  </div>
                </div>
              </div>
            </div> -->
            <!-- /.property-location -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.listing-details-one -->

    <!--
    =====================================================
      Fancy Banner Two
    =====================================================
    -->
    <div class="fancy-banner-two position-relative z-1 pt-90 lg-pt-50 pb-90 lg-pb-50">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6">
            <div class="title-one text-center text-lg-start md-mb-40 pe-xl-5">
              <h3 class="text-white m0">
                Start your
                <span>Journey<img src="images/lazy.svg" data-src="images/shape/title_shape_06.svg" alt=""
                    class="lazy-img" /></span>
                As a Retailer.
              </h3>
            </div>
            <!-- /.title-one -->
          </div>
          <div class="col-lg-6">
            <div class="form-wrapper me-auto ms-auto me-lg-0">
              <form action="#">
                <input type="email" placeholder="Email address" />
                <button>Get Started</button>
              </form>
              <div class="fs-16 mt-10 text-white">
                Already a Agent?
                <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal">Sign in.</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.fancy-banner-two -->

    <!--
    =====================================================
      Footer Four
    =====================================================
    -->
    <div class="footer-four position-relative z-1">
      <div class="container container-large">
        <div class="bg-wrapper position-relative z-1">
          <div class="row">
            <div class="col-xxl-3 col-lg-4 mb-60">
              <div class="footer-intro">
                <div class="logo mb-20">
                  <a href="index.html">
                    <img src="images/logo/logo_06.svg" alt="" />
                  </a>
                </div>
                <!-- logo -->
                <p class="mb-30 xs-mb-20">
                  11910 Clyde Rapid Suite 210, Willyand, Virginia, United
                  States
                </p>
                <a href="#" class="email tran3s mb-60 md-mb-30">homyreal@demo.com</a>
                <ul class="style-none d-flex align-items-center social-icon">
                  <li>
                    <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                  </li>
                  <li>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-sm-4 ms-auto mb-30">
              <div class="footer-nav ps-xl-5">
                <h5 class="footer-title">Links</h5>
                <ul class="footer-nav-link style-none">
                  <li><a href="index.html">Home</a></li>
                  <li>
                    <a href="dashboard/membership.html" target="_blank">Membership</a>
                  </li>
                  <li><a href="about_us_01.html">About Company</a></li>
                  <li><a href="blog_01.html">Blog</a></li>
                  <li><a href="blog_02.html">Explore Careers</a></li>
                  <li><a href="pricing_02.html">Pricing</a></li>
                  <li>
                    <a href="dashboard/dashboard-index.html" target="_blank">Dashboard</a>
                  </li>
                </ul>
              </div>
            </div>
            <div class="col-lg-3 col-sm-4 mb-30">
              <div class="footer-nav">
                <h5 class="footer-title">Legal</h5>
                <ul class="footer-nav-link style-none">
                  <li><a href="faq.html">Terms & conditions</a></li>
                  <li><a href="faq.html">Cookie</a></li>
                  <li><a href="faq.html">Privacy policy</a></li>
                  <li><a href="faq.html">Faq’s</a></li>
                </ul>
              </div>
            </div>
            <div class="col-lg-2 col-sm-4 mb-30">
              <div class="footer-nav">
                <h5 class="footer-title">New Listing</h5>
                <ul class="footer-nav-link style-none">
                  <li><a href="listing_01.html">​Buy Apartments</a></li>
                  <li><a href="listing_02.html">Buy Condos</a></li>
                  <li><a href="listing_03.html">Rent Houses</a></li>
                  <li><a href="listing_04.html">Rent Industrial</a></li>
                  <li><a href="listing_05.html">Buy Villas</a></li>
                  <li><a href="listing_06.html">Rent Office</a></li>
                </ul>
              </div>
            </div>
          </div>
        </div>
        <!-- /.bg-wrapper -->
        <div class="bottom-footer">
          <p class="m0 text-center fs-16">Copyright @2024 Homy inc.</p>
        </div>
      </div>
      <img src="images/lazy.svg" data-src="images/assets/ils_06.svg" alt="" class="lazy-img shapes shape_01" />
    </div>
    <!-- /.footer-four -->

    <!-- ################### Login Modal ####################### -->
    <!-- Modal -->
    <div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="container">
          <div class="user-data-form modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>

            <div class="form-wrapper m-auto">
              <ul class="nav nav-tabs w-100" role="tablist">
                <li class="nav-item">
                  <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#fc1">
                    Login
                  </button>
                </li>
                <li class="nav-item">
                  <button class="nav-link" data-bs-toggle="tab" data-bs-target="#fc2">
                    Signup
                  </button>
                </li>
              </ul>

              <div class="tab-content mt-30">

                <!-- ================= LOGIN ================= -->
                <div class="tab-pane show active" id="fc1">
                  <div class="text-center mb-20">
                    <h2>Welcome Back!</h2>

                    <p class="fs-20 color-dark">
                      Still don't have an account? <a href="#" onclick="switchToSignup(event)">Sign up</a>
                    </p>
                  </div>
                  <?php if (isset($_GET['verified'])): ?>
                    <div class="alert alert-success text-center" id="verifyMsg">
                      ✅ Your account has been verified. You can now log in.
                    </div>
                  <?php endif; ?>
                  <form id="loginForm" action="./controller/auth/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?>" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" id="redirect"
                      value="<?= $_GET['redirect'] ?? $_SERVER['REQUEST_URI'] ?>">

                    <div class="row">
                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-25">
                          <input type="email" name="email" placeholder="example@gmail.com">
                          <div class="text-danger small error-email"></div>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-20">
                          <input type="password" name="password" placeholder="Enter Password" class="pass_log_id">
                          <span class="placeholder_icon"><span class="passVicon"><img src="images/icon/icon_68.svg"
                                alt=""></span></span>
                          <div class="text-danger small error-password"></div>
                        </div>
                      </div>

                      <!-- <div class="col-12">
                        <div class="agreement-checkbox d-flex justify-content-between align-items-center">
                          <div>
                            <input type="checkbox" id="remember" name="remember" value="1">
                            <label for="remember">Remember Me</label>
                          </div>
                          <a href="#" onclick="openForgotModal(event)">Forget Password?</a>
                        </div> 
                      </div> -->
                      <div class="d-flex justify-content-end">
                        <a href="#" onclick="openForgotModal(event)">Forget Password?</a>
                      </div>

                      <div class="col-12">
                        <button class="btn-two w-100 text-uppercase d-block mt-20" id="loginBtn">
                          <span class="btn-text">Login</span>
                          <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                      </div>
                    </div>
                  </form>
                </div>

                <!-- ================= REGISTER ================= -->
                <div class="tab-pane" id="fc2">

                  <div class="text-center mb-20">
                    <h2>Register</h2>
                    <p class="fs-20 color-dark">
                      Already have an account? <a href="#" onclick="switchToLogin(event)">Login</a>
                    </p>
                  </div>

                  <form id="registerForm" action="./controller/auth/registration.php" method="POST">
                    <div class="row">

                      <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-25">
                          <input type="text" name="fullname" placeholder="Full Name"
                            class="<?php echo isset($_SESSION['field_errors']['fullname']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo $_SESSION['old']['fullname'] ?? ''; ?>">

                          <?php if (isset($_SESSION['field_errors']['fullname'])): ?>
                            <div class="text-danger small">
                              <?php echo $_SESSION['field_errors']['fullname']; ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-25">
                          <input type="email" name="email" placeholder="Email Address"
                            class="<?php echo isset($_SESSION['field_errors']['email']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo $_SESSION['old']['email'] ?? ''; ?>">

                          <?php if (isset($_SESSION['field_errors']['email'])): ?>
                            <div class="text-danger small">
                              <?php echo $_SESSION['field_errors']['email']; ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-25">
                          <input type="text" name="tel" placeholder="Phone Number"
                            class="<?php echo isset($_SESSION['field_errors']['tel']) ? 'is-invalid' : ''; ?>"
                            value="<?php echo $_SESSION['old']['tel'] ?? ''; ?>">

                          <?php if (isset($_SESSION['field_errors']['tel'])): ?>
                            <div class="text-danger small">
                              <?php echo $_SESSION['field_errors']['tel']; ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-25">
                          <input type="password" name="password" placeholder="Enter Password" id="regPassId"
                            class="<?php echo isset($_SESSION['field_errors']['password']) ? 'is-invalid' : ''; ?>">

                          <span class="placeholder_icon"><span class="regPassIcon"><img src="images/icon/icon_68.svg"
                                alt=""></span></span>

                          <?php if (isset($_SESSION['field_errors']['password'])): ?>
                            <div class="text-danger small">
                              <?php echo $_SESSION['field_errors']['password']; ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <div class="col-12">
                        <div class="input-group-meta position-relative mb-25">
                          <input type="password" name="confirm_password" placeholder="Confirm Password" id="regCPassId"
                            class="<?php echo isset($_SESSION['field_errors']['confirm_password']) ? 'is-invalid' : ''; ?>">

                          <span class="placeholder_icon"><span class="regCPassIcon"><img src="images/icon/icon_68.svg"
                                alt=""></span></span>

                          <?php if (isset($_SESSION['field_errors']['confirm_password'])): ?>
                            <div class="text-danger small">
                              <?php echo $_SESSION['field_errors']['confirm_password']; ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <!-- Role -->
                      <div class="btn-group w-100 mb-3">
                        <input type="radio" class="btn-check" name="role" id="tenant" value="tenant" <?php echo (!isset($_SESSION['field_errors']['role']) || $_SESSION['field_errors']['role'] == 'tenant') ? 'is-invalid' : ''; ?>>
                        <label class="btn btn-outline-dark w-50" for="tenant">Tenant</label>

                        <input type="radio" class="btn-check" name="role" id="landlord" value="landlord" <?php echo (isset($_SESSION['field_errors']['role']) && $_SESSION['field_errors']['role'] == 'landlord') ? 'is-invalid' : ''; ?>>
                        <label class="btn btn-outline-dark w-50" for="landlord">Landlord</label>

                        <?php if (isset($_SESSION['field_errors']['role'])): ?>
                          <div class="text-danger small">
                            <?php echo $_SESSION['field_errors']['role']; ?>
                          </div>
                        <?php endif; ?>
                      </div>

                      <div class="col-12 mb-3">
                        <div class="agreement-checkbox d-flex justify-content-between align-items-center">
                          <div>
                            <input type="checkbox" id="terms" name="terms"
                              class="<?php echo isset($_SESSION['field_errors']['terms']) ? 'is-invalid' : ''; ?>">
                            <label for="terms">By hitting the "Register" button, you agree to the <a href="#">Terms
                                conditions</a> & <a href="#">Privacy Policy</a></label>
                            <?php if (isset($_SESSION['field_errors']['terms'])): ?>
                              <div class="text-danger small">
                                <?php echo $_SESSION['field_errors']['terms']; ?>
                              </div>
                            <?php endif; ?>
                          </div>
                        </div> <!-- /.agreement-checkbox -->
                      </div>

                      <button class="btn-two w-100" id="signUpBtn">
                        <span class="btn-text">Sign Up</span>
                        <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                      </button>
                    </div>
                  </form>

                  <?php unset($_SESSION['old']); ?>

                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Forget Password Modal -->
    <div class="modal fade" id="forgotModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content p-4">

          <h4 class="mb-3">Reset Password</h4>

          <form id="forgotForm" action="./controller/auth/forgot.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <input type="email" name="email" class="form-control mb-3" placeholder="Enter your email" required>

            <div class="text-danger small error-forgot mb-2"></div>

            <button class="btn-two w-100" id="forgotBtn">
              <span class="btn-text">Send Reset Link</span>
              <span class="spinner-border spinner-border-sm d-none"></span>
            </button>
          </form>

        </div>
      </div>
    </div>

    <button class="scroll-top">
      <i class="bi bi-arrow-up-short"></i>
    </button>

    <!-- Optional JavaScript _____________________________  -->

    <!-- jQuery first, then Bootstrap JS -->
    <!-- jQuery -->
    <script src="vendor/jquery.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <!-- WOW js -->
    <script src="vendor/wow/wow.min.js"></script>
    <!-- Slick Slider -->
    <script src="vendor/slick/slick.min.js"></script>
    <!-- Fancybox -->
    <script src="vendor/fancybox/fancybox.umd.js"></script>
    <!-- Lazy -->
    <script src="vendor/jquery.lazy.min.js"></script>
    <!-- js Counter -->
    <script src="vendor/jquery.counterup.min.js"></script>
    <script src="vendor/jquery.waypoints.min.js"></script>
    <!-- Nice Select -->
    <script src="vendor/nice-select/jquery.nice-select.min.js"></script>
    <!-- validator js -->
    <script src="vendor/validator.js"></script>
    <!-- isotop -->
    <script src="vendor/isotope.pkgd.min.js"></script>

    <!-- Theme js -->
    <script src="js/theme.js"></script>

    <script>
      window.APP_DATA = {
        resetSuccess: <?php echo isset($_GET['reset']) ? 'true' : 'false'; ?>,
        resetEmail: "<?php echo htmlspecialchars($_GET['email'] ?? ''); ?>"
      };
    </script>

    <!-- My Main js -->
    <script src="js/main.js"></script>
  </div>
  <!-- /.main-page-wrapper -->
</body>

</html>