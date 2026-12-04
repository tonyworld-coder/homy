<?php
session_start();
require_once __DIR__ . '/controller/auth/remember.php';

// require_once('./controller/auth.php'); 

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$reset_success = isset($_GET['reset']);
$reset_email = $_GET['email'] ?? '';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controller/listing/price.php';

// ===========================
// PAGINATION
// ===========================
$page = isset($_GET['page'])
  ? (int) $_GET['page']
  : 1;

$limit = 6;

if ($page < 1) {
  $page = 1;
}

$offset = ($page - 1) * $limit;

// ===========================
// SORTING
// ===========================
$sort = $_GET['sort'] ?? 'newest';

$orderBy = "id DESC";

if ($sort === 'price_low') {

  $orderBy = "price ASC";
} elseif ($sort === 'price_high') {

  $orderBy = "price DESC";
}

// ===========================
// FILTERS
// ===========================
$search = trim($_GET['search'] ?? '');
$location = trim($_GET['location'] ?? '');
$listingType = trim($_GET['listing_type'] ?? '');
$minPrice = trim($_GET['min_price'] ?? '');
$maxPrice = trim($_GET['max_price'] ?? '');
$bedrooms = trim($_GET['bedrooms'] ?? '');

// ===========================
// BASE QUERY
// ===========================
$where = "
  status='approved'
  AND deleted_at IS NULL
";

$params = [];
$types = "";

// KEYWORD
if ($search != '') {

  $where .= "
    AND (
      title LIKE ?
      OR description LIKE ?
      OR address LIKE ?
    )
  ";

  $keyword = "%$search%";

  $params[] = $keyword;
  $params[] = $keyword;
  $params[] = $keyword;

  $types .= "sss";
}

// LOCATION
if ($location != '') {

  $where .= "
    AND (
      city LIKE ?
      OR state LIKE ?
    )
  ";

  $locationKeyword = "%$location%";

  $params[] = $locationKeyword;
  $params[] = $locationKeyword;

  $types .= "ss";
}

// LISTING TYPE
if ($listingType != '') {

  $where .= "
    AND listing_type=?
  ";

  $params[] = $listingType;

  $types .= "s";
}

// MIN PRICE
if ($minPrice != '') {

  $where .= "
    AND price >= ?
  ";

  $params[] = $minPrice;

  $types .= "i";
}

// MAX PRICE
if ($maxPrice != '') {

  $where .= "
    AND price <= ?
  ";

  $params[] = $maxPrice;

  $types .= "i";
}

// BEDROOMS
if ($bedrooms != '') {

  $where .= "
    AND bedrooms >= ?
  ";

  $params[] = $bedrooms;

  $types .= "i";
}

// ===========================
// COUNT TOTAL
// ===========================
$countSql = "
  SELECT COUNT(*) as total
  FROM properties
  WHERE $where
";

$countStmt = $conn->prepare($countSql);

if (!empty($params)) {
  $countStmt->bind_param($types, ...$params);
}

$countStmt->execute();

$totalResult = $countStmt->get_result();

$totalRows = $totalResult->fetch_assoc()['total'];

$totalPages = ceil($totalRows / $limit);

// ===========================
// FETCH PROPERTIES
// ===========================
$sql = "
  SELECT *
  FROM properties
  WHERE $where
  ORDER BY $orderBy
  LIMIT ? OFFSET ?
";

$stmt = $conn->prepare($sql);

if (!empty($params)) {

  $bindParams = [...$params, $limit, $offset];

  $stmt->bind_param(
    $types . "ii",
    ...$bindParams
  );
} else {

  $stmt->bind_param(
    "ii",
    $limit,
    $offset
  );
}

$stmt->execute();

$properties = $stmt->get_result();

// ===========================
// DISPLAY INFO
// ===========================
$start = ($page - 1) * $limit + 1;

if ($totalRows == 0) {
  $start = 0;
}

$end = min($start + $limit - 1, $totalRows);

$total = $totalRows;

?>

<!doctype html>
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
  <title>Homy-Real Estate & Rent</title>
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
                    <a class="nav-link active" href="#">Listing </a>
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
      Property Listing Six
    =====================================================
    -->

    <div class="property-listing-six bg-pink-two pt-110 md-pt-80 pb-170 xl-pb-120 mt-150 xl-mt-120">
      <div class="container">
        <div class="title-one text-center mb-55 xl-mb-30 lg-mb-20 wow fadeInUp">
          <h3>Find Your <span>Home <img src="images/lazy.svg" data-src="images/shape/title_shape_02.svg" alt=""
                class="lazy-img"></span></h3>
          <p class="fs-24 mt-xs">We’ve more than <?= $total ?> apartments, place & plot.</p>
        </div>

        <!-- ===========================
        SEARCH FORM
        =========================== -->
        <div class="search-wrapper-one layout-one bg position-relative mb-75 md-mb-50">

          <div class="bg-wrapper border-layout">

            <!-- MAIN FORM -->
            <form method="GET" id="propertySearchForm">

              <!-- PRESERVE SORT -->
              <input
                type="hidden"
                name="sort"
                value="<?= htmlspecialchars($_GET['sort'] ?? 'newest') ?>">

              <div class="row gx-0 align-items-center">

                <!-- LISTING TYPE -->
                <div class="col-xl-2 col-lg-3">

                  <div class="input-box-one border-left">

                    <div class="label">
                      Property Type
                    </div>

                    <select class="nice-select" name="listing_type">

                      <option value="">
                        Any
                      </option>

                      <option
                        value="rent"
                        <?= ($_GET['listing_type'] ?? '') == 'rent' ? 'selected' : '' ?>>
                        For Rent
                      </option>

                      <option
                        value="sell"
                        <?= ($_GET['listing_type'] ?? '') == 'sell' ? 'selected' : '' ?>>
                        For Sale
                      </option>

                    </select>

                  </div>

                </div>

                <!-- LOCATION -->
                <div class="col-xl-2 col-lg-3">

                  <div class="input-box-one border-left">

                    <div class="label">
                      Location
                    </div>

                    <input
                      type="text"
                      name="location"
                      placeholder="City or State"
                      value="<?= htmlspecialchars($_GET['location'] ?? '') ?>"
                      class="type-input">

                  </div>

                </div>

                <!-- KEYWORD -->
                <div class="col-xl-3 col-lg-3">

                  <div class="input-box-one border-left">

                    <div class="label">
                      Keyword
                    </div>

                    <input
                      type="text"
                      name="search"
                      placeholder="Apartment, Duplex..."
                      value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                      class="type-input">

                  </div>

                </div>

                <!-- MAX PRICE -->
                <div class="col-xl-2 col-lg-3">

                  <div class="input-box-one border-left border-lg-0">

                    <div class="label">
                      Max Price
                    </div>

                    <input
                      type="text"
                      name="max_price"
                      id="max_price"
                      placeholder="₦ Max"
                      value="<?= htmlspecialchars($_GET['max_price'] ?? '') ?>"
                      class="type-input price-input">

                  </div>

                </div>

                <!-- SEARCH BUTTON -->
                <div class="col-xl-2 col-lg-12">

                  <div class="input-box-one">

                    <div class="d-flex align-items-center h-100 gap-2">

                      <!-- ADVANCED FILTER -->
                      <a
                        href="#"
                        data-bs-toggle="modal"
                        data-bs-target="#advanceFilterModal"
                        class="search-modal-btn sm tran3s text-uppercase fw-500 d-inline-flex align-items-center justify-content-center flex-shrink-0">

                        <i class="fa-light fa-sliders-up"></i>

                      </a>

                      <!-- SEARCH -->
                      <button
                        type="submit"
                        class="fw-500 text-uppercase tran3s search-btn w-100">

                        Search

                      </button>

                    </div>

                  </div>

                </div>

              </div>

            </form>

          </div>

        </div>

        <!-- ===========================
        ADVANCED FILTER MODAL
        =========================== -->
        <div
          class="modal fade"
          id="advanceFilterModal"
          tabindex="-1"
          aria-hidden="true">

          <div class="modal-dialog modal-dialog-centered">

            <div class="container">

              <div class="row">

                <div class="col-xl-8 m-auto">

                  <div class="modal-content">

                    <!-- CLOSE -->
                    <button
                      type="button"
                      class="btn-close ms-auto mt-20 me-4"
                      data-bs-dismiss="modal">

                      <i class="fa-regular fa-xmark"></i>

                    </button>

                    <div class="advance-search-panel">

                      <div class="main-bg border-0">

                        <div class="row gx-lg-5">

                          <!-- BEDROOMS -->
                          <div class="col-md-6">

                            <div class="input-box-one mb-35">

                              <div class="label">
                                Bedrooms
                              </div>

                              <select
                                class="nice-select fw-normal"
                                name="bedrooms"
                                form="propertySearchForm">

                                <option value="">
                                  Any
                                </option>

                                <?php for ($i = 1; $i <= 10; $i++): ?>

                                  <option
                                    value="<?= $i ?>"
                                    <?= ($_GET['bedrooms'] ?? '') == $i ? 'selected' : '' ?>>

                                    <?= $i ?>+

                                  </option>

                                <?php endfor; ?>

                              </select>

                            </div>

                          </div>

                          <!-- MIN PRICE -->
                          <div class="col-md-6">

                            <div class="input-box-one mb-35">

                              <div class="label">
                                Min Price
                              </div>

                              <input
                                type="text"
                                name="min_price"
                                placeholder="₦ Minimum"
                                value="<?= htmlspecialchars($_GET['min_price'] ?? '') ?>"
                                class="type-input price-input"
                                form="propertySearchForm">

                            </div>

                          </div>

                          <!-- RESET -->
                          <div class="col-md-6">

                            <a
                              href="listing.php"
                              class="btn-five w-100 text-center">

                              Reset Filters

                            </a>

                          </div>

                          <!-- APPLY FILTER -->
                          <div class="col-md-6">

                            <button
                              class="fw-500 text-uppercase tran3s apply-search w-100"
                              type="submit"
                              form="propertySearchForm">

                              <i class="fa-light fa-magnifying-glass"></i>

                              <span>
                                Apply Filters
                              </span>

                            </button>

                          </div>

                        </div>

                      </div>

                    </div>

                  </div>

                </div>

              </div>

            </div>

          </div>

        </div>

        <!-- /.search-wrapper-one -->
        <div class="listing-header-filter d-sm-flex justify-content-between align-items-center mb-40 lg-mb-30">
          <p class="fs-16">
            Showing <span class="color-dark fw-500"><?= $start ?> - <?= $end ?></span> of <span
              class="color-dark fw-500"><?= $total ?></span> results
          </p>
          <div class="d-flex align-items-center xs-mt-20">
            <div class="short-filter d-flex align-items-center">
              <div class="fs-16 me-2">Sort by:</div>
              <form method="GET" class="mb-3">

                <!-- KEEP PAGE -->
                <input type="hidden" name="page" value="<?= $_GET['page'] ?? 1 ?>">
                <select class="nice-select" name="sort" onchange="this.form.submit()">
                  <option value="newest" <?= ($sort == 'newest') ? 'selected' : '' ?>>Newest</option>
                  <option value="price_low" <?= ($sort == 'price_low') ? 'selected' : '' ?>>Price Low</option>
                  <option value="price_high" <?= ($sort == 'price_high') ? 'selected' : '' ?>>Price High</option>
                </select>
              </form>
            </div>
          </div>
        </div>
        <!-- /.listing-header-filter -->

        <!-- PREVIEW ALL APPROVED PROPERTIES -->
        <div class="row gx-xxl-5">

          <?php if ($properties->num_rows > 0): ?>

            <?php while ($row = $properties->fetch_assoc()): ?>

              <?php
              $imgStmt = $conn->prepare("
            SELECT image
            FROM property_images
            WHERE property_id = ?
            LIMIT 1
        ");

              $imgStmt->bind_param("i", $row['id']);
              $imgStmt->execute();

              $imgResult = $imgStmt->get_result();

              $img = $imgResult->fetch_assoc();

              $imagePath = !empty($img['image'])
                ? 'uploads/user_' . $row['user_id'] . '/' . $img['image']
                : 'assets/default.jpg';
              ?>

              <div class="col-lg-4 col-md-6 d-flex mb-50 wow fadeInUp">

                <div class="listing-card-one border-25 h-100 w-100">

                  <div class="img-gallery p-15">

                    <div class="position-relative border-25 overflow-hidden">

                      <!-- TAG -->
                      <div class="tag border-25 <?= $row['listing_type'] == 'rent' ? '' : 'sale' ?>">

                        <?= $row['listing_type'] == 'rent'
                          ? 'FOR RENT'
                          : 'FOR SALE' ?>

                      </div>

                      <!-- IMAGE -->
                      <img
                        src="<?= $imagePath ?>"
                        class="card-img-top w-100"
                        style="height:220px; object-fit:cover;">

                    </div>

                  </div>

                  <!-- PROPERTY INFO -->
                  <div class="property-info p-25">

                    <!-- TITLE -->
                    <a
                      href="listing_details.php?id=<?= $row['id'] ?>"
                      class="title tran3s">

                      <?= htmlspecialchars($row['title']) ?>

                    </a>

                    <!-- ADDRESS -->
                    <div class="address">

                      <?= htmlspecialchars($row['address']) ?>

                    </div>

                    <!-- LOCATION -->
                    <div class="small text-muted">

                      <?= htmlspecialchars($row['city']) ?>,
                      <?= htmlspecialchars($row['state']) ?>,
                      <?= htmlspecialchars($row['country']) ?>

                    </div>

                    <!-- FOOTER -->
                    <div class="pl-footer top-border d-flex align-items-center justify-content-between">

                      <?php
                      $viewerOwnsListing = isset($_SESSION['user_id']) && (int) $_SESSION['user_id'] === (int) $row['user_id'];
                      $cardPrice = $viewerOwnsListing ? $row['price'] : homy_public_price($row['price']);
                      ?>
                      <strong class="price fw-500 color-dark">

                        <?= homy_money($cardPrice) ?>

                      </strong>

                      <a
                        href="listing_details.php?id=<?= $row['id'] ?>"
                        class="btn-four rounded-circle">

                        <i class="bi bi-arrow-up-right"></i>

                      </a>

                    </div>

                  </div>

                </div>

              </div>

            <?php endwhile; ?>

          <?php else: ?>

            <div class="col-12">

              <div class="alert alert-info text-center">

                <i>No properties found.</i>

              </div>

            </div>

          <?php endif; ?>

        </div>

        <!-- PAGINATION -->
        <ul class="pagination custom-pagination">

          <?php
          $pageQuery = $_GET;
          unset($pageQuery['page']);
          $pageLink = function ($pageNum) use ($pageQuery) {
            $pageQuery['page'] = max(1, (int) $pageNum);
            return '?' . http_build_query($pageQuery);
          };
          ?>

          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $pageLink(1) ?>">« First</a>
          </li>
          <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $pageLink($page - 1) ?>">‹</a>
          </li>

          <?php
          $range = 2;
          for ($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++):
          ?>
            <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
              <a class="page-link" href="<?= $pageLink($i) ?>"><?= $i ?></a>
            </li>
          <?php endfor; ?>

          <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $pageLink($page + 1) ?>">›</a>
          </li>
          <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
            <a class="page-link" href="<?= $pageLink($totalPages) ?>">Last »</a>
          </li>

        </ul>
      </div>
    </div>
    <!-- /.property-listing-six -->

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
                  <a href="index.php">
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
                  <li><a href="index.php">Home</a></li>
                  <li>
                    <a href="dashboard/membership.html" target="_blank">Membership</a>
                  </li>
                  <li><a href="about_us_01.html">About Company</a></li>
                  <li><a href="blog_01.html">Blog</a></li>
                  <li><a href="blog_02.html">Explore Careers</a></li>
                  <li><a href="pricing_02.html">Pricing</a></li>
                  <li>
                    <a href="dashboard/dashboard-index.php" target="_blank">Dashboard</a>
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
                  <form id="loginForm" action="./controller/auth/login.php?redirect=<?= urlencode($_SERVER['REQUEST_URI']) ?></form>" method="POST">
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

    <!-- Listing js -->
    <script src="js/listing.js"></script>
  </div>
</body>

</html>