<?php
session_start();
require_once __DIR__ . '/controller/auth/remember.php';

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
  $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

$reset_success = isset($_GET['reset']);
$reset_email = $_GET['email'] ?? '';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/controller/listing/price.php';

$homeCount = (int) $conn->query("SELECT COUNT(*) c FROM properties WHERE status='approved' AND deleted_at IS NULL")->fetch_assoc()['c'];
$featured = $conn->query("
  SELECT p.*,
    (SELECT image FROM property_images WHERE property_id = p.id LIMIT 1) AS image
  FROM properties p
  WHERE p.status = 'approved' AND p.deleted_at IS NULL
  ORDER BY p.id DESC
  LIMIT 6
");

?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="keywords" content="Real estate, Property sale, Property buy, House rent, Find Apartments" />
  <meta name="description" content="Homy is a beautiful website designed for Real Estate Agency." />
  <meta property="og:site_name" content="Homy" />
  <meta property="og:url" content="https://creativegigstf.com/" />
  <meta property="og:type" content="website" />
  <meta property="og:title" content="Homy-Real Estate Platform" />
  <meta name="og:image" content="images/assets/ogg.png" />
  <!-- For IE -->
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- For Responsive Device -->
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
    <header class="theme-main-menu menu-overlay menu-style-seven white-vr sticky-menu">
      <div class="inner-content gap-one">
        <div class="top-header position-relative">
          <div class="d-flex align-items-center justify-content-between">
            <div class="logo order-lg-0">
              <a href="index.html" class="d-flex align-items-center">
                <img src="images/logo/logo_09.svg" alt="" />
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

                      <ul class="dropdown-menu dropdown-menu-dark dropdown-menu-end">
                        <li class="nav-item dashboard-menu">
                          <a class="nav-link" href="./dashboard/dashboard.php">Dashboard</a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                          <a class="dropdown-item" style="color: #fe6d2c;" href="./controller/auth/logout.php">Logout</a>
                        </li>
                      </ul>
                    </div>

                  <?php else: ?>

                    <!-- 🔥 LOGIN BUTTON -->
                    <li>
                      <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-one white-vr"><i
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
                      <a href="index.html" class="d-block"><img src="images/logo/logo_09.svg" alt="" /></a>
                    </div>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link active" href="#">Home </a>
                  </li>
                  <li class="nav-item">
                    <a class="nav-link" href="listing.php">Listing </a>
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
    =============================================
      Hero Banner
    ============================================== 
    -->
    <div class="hero-banner-eight z-1 pt-250 xl-pt-200 pb-250 xl-pb-150 lg-pb-100 position-relative">
      <div class="container position-relative">
        <div class="row">
          <div class="col-xl-9 col-lg-10 col-md-10 m-auto">
            <h1 class="hero-heading text-white text-center wow fadeInUp">
              Find the Right <br />
              Home for Your Family
            </h1>
            <p class="fs-24 text-white text-center pt-35 wow fadeInUp" data-wow-delay="0.1s">
              <?= $homeCount ?> approved <?= $homeCount === 1 ? 'property' : 'properties' ?> ready to rent or buy.
            </p>
          </div>
        </div>
        <div class="search-wrapper-four me-auto ms-auto mt-45 lg-mt-20 position-relative">
          <!-- <nav class="d-flex justify-content-center">
            <div class="nav nav-tabs border-0" role="tablist">
              <button class="nav-link active" id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy" type="button"
                role="tab" aria-controls="buy" aria-selected="true">
                Rent
              </button>
              <button class="nav-link" id="rent-tab" data-bs-toggle="tab" data-bs-target="#rent" type="button"
                role="tab" aria-controls="rent" aria-selected="false">
                Buy
              </button>
            </div>
          </nav> -->
          <div class="bg-wrapper mt-30">
            <div class="tab-content">
              <div class="tab-pane fade show active" id="buy" role="tabpanel" aria-labelledby="buy-tab" tabindex="0">
                <form action="listing.php" method="get" class="position-relative z-1">
                  <input type="text" name="location" placeholder="Type a city or state..." />
                  <button class="tran3s" type="submit">
                    <img src="images/icon/icon_75.svg" alt="" class="m-auto" />
                  </button>
                </form>
              </div>
              <div class="tab-pane fade" id="rent" role="tabpanel" aria-labelledby="rent-tab" tabindex="0">
                <form action="listing.php" method="get" class="position-relative z-1">
                  <input type="text" name="location" placeholder="Type a city or state..." />
                  <button class="tran3s" type="submit">
                    <img src="images/icon/icon_75.svg" alt="" class="m-auto" />
                  </button>
                </form>
              </div>
            </div>
            <!-- /.tab-content -->
          </div>
        </div>
        <!-- /.search-wrapper-four -->
      </div>
    </div>
    <!-- /.hero-banner-eight -->

    <!--
    =====================================================
      BLock Feature One
    =====================================================
    -->
    <div class="block-feature-one mt-150 xl-mt-120">
      <div class="container container-large">
        <div class="title-one text-center mb-60 xl-mb-30 lg-mb-20 wow fadeInUp">
          <h3>Find a Perfect Home</h3>
          <p class="fs-24">
            Your trusted real estate partner in every transaction.
          </p>
        </div>
        <!-- /.title-one -->

        <div class="row gx-xl-5">
          <div class="col-md-4">
            <div class="card-style-twelve text-center wow fadeInUp mt-20">
              <div class="icon d-flex align-items-center justify-content-center m-auto tran3s rounded-circle">
                <img src="images/icon/icon_76.svg" alt="" />
              </div>
              <h6 class="fs-20 text-uppercase fw-bold">2M+ Properties</h6>
              <p class="fs-22 ps-xxl-4 pe-xxl-4">
                Legal expertise for Dubai property concerns.
              </p>
            </div>
            <!-- /.card-style-twelve -->
          </div>
          <div class="col-md-4">
            <div class="card-style-twelve text-center wow fadeInUp mt-20" data-wow-delay="0.1s">
              <div class="icon d-flex align-items-center justify-content-center m-auto tran3s rounded-circle">
                <img src="images/icon/icon_77.svg" alt="" />
              </div>
              <h6 class="fs-20 text-uppercase fw-bold">BUY & RENT HOMES</h6>
              <p class="fs-24 ps-xxl-4 pe-xxl-4">
                Sell your home fast at the best market price.
              </p>
            </div>
            <!-- /.card-style-twelve -->
          </div>
          <div class="col-md-4">
            <div class="card-style-twelve text-center wow fadeInUp mt-20" data-wow-delay="0.2s">
              <div class="icon d-flex align-items-center justify-content-center m-auto tran3s rounded-circle">
                <img src="images/icon/icon_78.svg" alt="" />
              </div>
              <h6 class="fs-20 text-uppercase fw-bold">Quick process</h6>
              <p class="fs-24 ps-xxl-4 pe-xxl-4">
                It’s takes only 5 minutes to buy/sell your properties with
                homy
              </p>
            </div>
            <!-- /.card-style-twelve -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.block-feature-one -->

    <!-- 
    =============================================
      Property Listing One
    ============================================== 
    -->
    <div class="property-listing-one mt-170 xl-mt-120">
      <div class="container container-large">
        <div class="position-relative">
          <div class="title-one text-center mb-25 lg-mb-10 wow fadeInUp">
            <h3>Featured Listing</h3>
            <p class="fs-22 mt-xs">Explore featured properties for sale.</p>
          </div>
          <!-- /.title-one -->

          <div class="row gx-xxl-5">
            <?php if ($featured && $featured->num_rows > 0): ?>
              <?php while ($home = $featured->fetch_assoc()): ?>
                <?php
                $homeImage = !empty($home['image'])
                  ? 'uploads/user_' . (int) $home['user_id'] . '/' . $home['image']
                  : 'images/listing/img_20.jpg';
                ?>
                <div class="col-lg-4 col-md-6 mt-40 wow fadeInUp">
                  <div class="listing-card-four overflow-hidden d-flex align-items-end position-relative z-1" style="background-image: url(<?= htmlspecialchars($homeImage) ?>)">
                    <div class="tag fw-500"><?= $home['listing_type'] === 'rent' ? 'RENT' : 'SELL' ?></div>
                    <div class="property-info tran3s w-100">
                      <div class="d-flex align-items-center justify-content-between">
                        <div class="pe-3">
                          <a href="listing_details.php?id=<?= (int) $home['id'] ?>" class="title fw-500 tran4s"><?= htmlspecialchars($home['title']) ?></a>
                          <div class="address tran4s"><?= htmlspecialchars($home['address']) ?></div>
                          <div class="fw-500 color-dark mt-1"><?= homy_money(homy_public_price($home['price'])) ?></div>
                        </div>
                        <a href="listing_details.php?id=<?= (int) $home['id'] ?>" class="btn-four inverse"><i class="bi bi-arrow-up-right"></i></a>
                      </div>
                      <div class="pl-footer tran4s">
                        <ul class="style-none feature d-flex flex-wrap align-items-center justify-content-between">
                          <li>
                            <strong class="color-dark fw-500"><?= (int) $home['size'] ?></strong>
                            <span class="fs-16">sqft</span>
                          </li>
                          <li>
                            <strong class="color-dark fw-500"><?= (int) $home['bedrooms'] ?></strong>
                            <span class="fs-16">bed</span>
                          </li>
                          <li>
                            <strong class="color-dark fw-500"><?= (int) $home['bathrooms'] ?></strong>
                            <span class="fs-16">bath</span>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endwhile; ?>
            <?php else: ?>
              <div class="col-12 text-center mt-40">
                <p>No approved listings yet.</p>
              </div>
            <?php endif; ?>
          </div>

          <div class="text-center mt-100 md-mt-60">
            <a href="listing.php" class="btn-eight"><span>Explore All</span> <i class="bi bi-arrow-up-right"></i></a>
          </div>
        </div>
      </div>
    </div>
    <!-- /.property-listing-one -->

    <!--
    =====================================================
      Fancy Banner Nine
    =====================================================
    -->
    <div class="fancy-banner-nine mt-110 lg-mt-80">
      <div class="container container-large">
        <div class="row align-items-center">
          <div class="col-lg-4">
            <div class="d-flex align-items-center md-mb-30">
              <img src="images/media/me.jpg" alt="" class="rounded-circle avatar" />
              <div class="ps-3 text">
                <h6 class="fs-22">Anthony Anajemba</h6>
                <span class="fs-20">Founder & CEO of Homy</span>
              </div>
            </div>
          </div>
          <div class="col-xxl-7 col-lg-8">
            <blockquote>
              "We follow a process to provide our investors with top
              performing investment opportunities."
            </blockquote>
          </div>
        </div>

        <div class="fact-wrapper d-flex flex-wrap mt-60 md-mt-40">
          <div class="fact-box">
            <div class="text-meta text-sm-start d-inline-block">
              <div class="numb">2,000,000</div>
              <span>Parcels of Land Analyzed</span>
            </div>
          </div>
          <div class="fact-box">
            <div class="text-meta text-sm-start d-inline-block">
              <div class="numb">0.2%</div>
              <span>Passed Screening</span>
            </div>
          </div>
          <div class="fact-box">
            <div class="text-meta text-sm-start d-inline-block">
              <div class="numb">15%</div>
              <span>Passed Board Approval</span>
            </div>
          </div>
          <div class="fact-box">
            <div class="text-meta text-sm-start d-inline-block">
              <div class="numb">5%</div>
              <span>Purchased</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.fancy-banner-nine -->

    <!--
    =====================================================
      BLock Feature Fourteen
    =====================================================
    -->
    <div class="block-feature-fourteen pt-120 xl-pt-100 pb-140 xl-pb-100 mt-170 xl-mt-120">
      <div class="container container-large">
        <div class="title-one text-center wow fadeInUp">
          <h3 class="text-white">Why Choose Us</h3>
          <p class="fs-24 mt-xs text-white">
            Your leading real estate advocate, transforming houses into
            dreams.
          </p>
        </div>
        <!-- /.title-one -->

        <div class="card-bg-wrapper wow fadeInUp mt-70 lg-mt-50">
          <div class="row">
            <div class="col-lg-4">
              <div class="card-style-eight mt-45 wow fadeInUp">
                <div class="d-flex align-items-start pe-xxl-5">
                  <img src="images/lazy.svg" data-src="images/icon/icon_40.svg" alt="" class="lazy-img icon" />
                  <div class="text">
                    <h5 class="text-white">Property Insurance</h5>
                    <p>Elit esse cillum dol fug nulla tur nos ullamo.</p>
                  </div>
                </div>
              </div>
              <!-- /.card-style-eight -->
            </div>
            <div class="col-lg-4">
              <div class="card-style-eight mt-45 wow fadeInUp">
                <div class="d-flex align-items-start pe-xxl-2 ps-xxl-2">
                  <img src="images/lazy.svg" data-src="images/icon/icon_41.svg" alt="" class="lazy-img icon" />
                  <div class="text">
                    <h5 class="text-white">Easy Payments</h5>
                    <p>
                      quis nostrud exerct ulla security finibus ne derived.
                    </p>
                  </div>
                </div>
              </div>
              <!-- /.card-style-eight -->
            </div>
            <div class="col-lg-4">
              <div class="card-style-eight mt-45 wow fadeInUp">
                <div class="d-flex align-items-start ps-xxl-5">
                  <img src="images/lazy.svg" data-src="images/icon/icon_42.svg" alt="" class="lazy-img icon" />
                  <div class="text">
                    <h5 class="text-white">Quick Process</h5>
                    <p>
                      Duis aute irure do reprehe de Cicero's voluptat velit.
                    </p>
                  </div>
                </div>
              </div>
              <!-- /.card-style-eight -->
            </div>
          </div>
        </div>
        <!-- /.card-bg-wrapper -->
      </div>
    </div>
    <!-- /.block-feature-fourteen -->

    <!-- 
    =============================================
      Category Section Two
    ============================================== 
    -->
    <div class="category-section-two mt-170 xl-mt-120">
      <div class="container container-large">
        <div class="position-relative">
          <div class="title-one text-center text-lg-start mb-60 xl-mb-40 lg-mb-20 wow fadeInUp">
            <h3>Popular Categories.</h3>
          </div>
          <!-- /.title-one -->

          <div class="wrapper flex-wrap d-flex justify-content-center justify-content-md-between align-items-center">
            <div
              class="card-style-seven position-relative z-1 rounded-circle overflow-hidden d-flex align-items-center justify-content-center wow fadeInUp"
              style="background-image: url(images/media/img_38.jpg)">
              <a href="listing_03.html" class="title stretched-link">
                <h4 class="text-white tran3s">Apartments</h4>
              </a>
            </div>
            <!-- /.card-style-seven -->
            <div
              class="card-style-seven position-relative z-1 rounded-circle overflow-hidden d-flex align-items-center justify-content-center wow fadeInUp"
              style="background-image: url(images/media/img_39.jpg)" data-wow-delay="0.1s">
              <a href="listing_03.html" class="title stretched-link">
                <h4 class="text-white tran3s">House</h4>
              </a>
            </div>
            <!-- /.card-style-seven -->
            <div
              class="card-style-seven position-relative z-1 rounded-circle overflow-hidden d-flex align-items-center justify-content-center wow fadeInUp"
              style="background-image: url(images/media/img_40.jpg)" data-wow-delay="0.2s">
              <a href="listing_03.html" class="title stretched-link">
                <h4 class="text-white tran3s">Lofts</h4>
              </a>
            </div>
            <!-- /.card-style-seven -->
            <div
              class="card-style-seven position-relative z-1 rounded-circle overflow-hidden d-flex align-items-center justify-content-center wow fadeInUp"
              style="background-image: url(images/media/img_41.jpg)" data-wow-delay="0.3s">
              <a href="listing_03.html" class="title stretched-link">
                <h4 class="text-white tran3s">Villa</h4>
              </a>
            </div>
            <!-- /.card-style-seven -->
          </div>
          <div class="section-btn text-center md-mt-60">
            <a href="listing_02.html" class="btn-eleven"><span>See all categories</span>
              <i class="bi bi-chevron-right"></i></a>
          </div>
          <!-- /.section-btn -->
        </div>
      </div>
    </div>
    <!-- /.category-section-two -->

    <!--
    =====================================================
      BLock Feature Four
    =====================================================
    -->
    <div class="block-feature-four mt-170 xl-mt-130 md-mt-40">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 d-flex order-lg-last">
            <div class="ps-xxl-5 ms-xl-4 pt-100 xl-pt-80 pb-45 w-100 h-100 wow fadeInRight">
              <div class="title-one mb-60 lg-mb-40">
                <h3>
                  Get quick
                  <span>estimate<img src="images/lazy.svg" data-src="images/shape/title_shape_06.svg" alt=""
                      class="lazy-img" /></span>
                  on your home.
                </h3>
                <p class="fs-24 color-dark">
                  Master your property's valuation for a poised entry into the
                  real estate market, armed with self-assurance and insight.
                </p>
              </div>
              <!-- /.title-one -->
              <form action="#" class="me-xl-4">
                <input type="email" placeholder="Your Email Address..." />
                <button>Find out</button>
              </form>
              <div class="fs-16 mt-10 opacity-75">
                *For accurate info please
                <a href="contact.html" class="fst-italic color-dark text-decoration-underline">contact us.</a>
              </div>
            </div>
          </div>
          <div class="col-lg-6 d-flex">
            <div class="img-gallery position-relative z-1 w-100 h-100 me-lg-5 wow fadeInLeft">
              <div class="img-bg" style="background-image: url(images/media/img_11.jpg)"></div>
              <div class="card-one">
                <div class="text text-center z-1">
                  <h6>Your estimate is in!</h6>
                  <h3>$378,30.00</h3>
                </div>
                <img src="images/lazy.svg" data-src="images/assets/screen_12.webp" alt="" class="lazy-img w-100" />
              </div>
            </div>
            <!-- /.img-gallery -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.block-feature-four -->

    <!--
    =====================================================
      Feedback Section Six
    =====================================================
    -->
    <div
      class="feedback-section-six bg-pink-two position-relative z-1 mt-170 xl-mt-120 pt-110 xl-pt-80 pb-120 xl-pb-80">
      <div class="container container-large">
        <div class="title-one text-center mb-80 xl-mb-50 md-mb-30">
          <h3>Client Feedback</h3>
          <p class="fs-20 mt-xs">
            Client satisfaction speaks louder than our words. Hear from them.
          </p>
        </div>
        <!-- /.title-one -->
      </div>
      <div class="slider-left">
        <div class="feedback-slider-four">
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Found our dream home. Great Business with them.
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Jannat Ferdu,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_02.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Game-changer! Boosted efficiency, simplified tasks, time
                saved.
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Rashed Kabir,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_01.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Found our dream home. Great Business with them.
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Jannat Ferdu,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_02.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Efficient and friendly service, guided us perfectly Satisfied
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Jubayer Hasan,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_03.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
        </div>
      </div>

      <div class="slider-right mt-50">
        <div class="feedback-slider-four">
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Game-changer! Boosted efficiency, simplified tasks, time
                saved.
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Rashed Kabir,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_01.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Found our dream home. Great Business with them.
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Jannat Ferdu,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_02.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Efficient and friendly service, guided us perfectly Satisfied
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Jubayer Hasan,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_03.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
          <div class="item">
            <div class="feedback-block-six rounded-4">
              <div class="d-flex justify-content-between align-items-center">
                <ul class="rating style-none d-flex">
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                  <li><i class="fa-sharp fa-solid fa-star"></i></li>
                </ul>
                <img src="images/icon/icon_29.svg" alt="" class="icon" />
              </div>
              <blockquote>
                Found our dream home. Great Business with them.
              </blockquote>
              <div class="d-flex align-items-center justify-content-between">
                <h6 class="fs-20 m0">
                  Jannat Ferdu,
                  <span class="fw-normal opacity-50">Claifornia</span>
                </h6>
                <img src="images/media/img_02.jpg" alt="" class="rounded-circle avatar" />
              </div>
            </div>
            <!-- /.feedback-block-six -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.feedback-section-six -->

    <!--
    =====================================================
      Blog Section One
    =====================================================
    -->
    <div class="blog-section-one mt-150 xl-mt-120">
      <div class="container">
        <div class="position-relative">
          <div class="title-one mb-35 xl-mb-20 md-mb-10 wow fadeInUp">
            <h3>
              Latest
              <span>News
                <img src="images/lazy.svg" data-src="images/shape/title_shape_01.svg" alt="" class="lazy-img" /></span>
            </h3>
            <p class="fs-20 mt-xs">
              Get the latest update, trips & tricks from our expert.
            </p>
          </div>
          <!-- /.title-one -->

          <div class="row gx-xl-5">
            <div class="col-md-6">
              <article class="blog-meta-one mt-35 wow fadeInUp">
                <figure class="post-img position-relative rounded-5 m0"
                  style="background-image: url(images/blog/blog_img_01.jpg)">
                  <a href="blog_details.html" class="stretched-link date rounded-5 tran3s">09 FEB</a>
                </figure>
                <div class="post-data">
                  <div class="post-info">
                    <a href="blog_details.html">Rashed Ka .</a> 6 min
                  </div>
                  <div class="d-flex justify-content-between align-items-sm-center flex-wrap">
                    <a href="blog_details.html" class="blog-title">
                      <h4>
                        Spending Habits, 13 Tips for grow Your Money.
                      </h4>
                    </a>
                    <a href="blog_details.html"
                      class="read-btn d-flex align-items-center justify-content-center tran3s rounded-circle"><i
                        class="bi bi-arrow-up-right"></i></a>
                  </div>
                </div>
              </article>
              <!-- /.blog-meta-one -->
            </div>
            <div class="col-md-6">
              <article class="blog-meta-one mt-35 wow fadeInUp" data-wow-delay="0.1s">
                <figure class="post-img position-relative rounded-5 m0"
                  style="background-image: url(images/blog/blog_img_02.jpg)">
                  <a href="blog_details.html" class="stretched-link date rounded-5 tran3s">12 aug</a>
                </figure>
                <div class="post-data">
                  <div class="post-info">
                    <a href="blog_details.html">Jubayer Hasan .</a> 7 min
                  </div>
                  <div class="d-flex justify-content-between align-items-sm-center flex-wrap">
                    <a href="blog_details.html" class="blog-title">
                      <h4>
                        Designer’s Checklist for Every UX/UI Project.
                      </h4>
                    </a>
                    <a href="blog_details.html"
                      class="read-btn d-flex align-items-center justify-content-center tran3s rounded-circle"><i
                        class="bi bi-arrow-up-right"></i></a>
                  </div>
                </div>
              </article>
              <!-- /.blog-meta-one -->
            </div>
          </div>

          <div class="section-btn text-center md-mt-60">
            <a href="blog_03.html" class="btn-eight rounded-3"><span>Explore All</span> <i
                class="bi bi-arrow-up-right"></i></a>
          </div>
        </div>
      </div>
    </div>
    <!-- /.blog-section-one -->

    <!--
    =====================================================
      Fancy Banner Five
    =====================================================
    -->
    <div class="fancy-banner-five position-relative z-1 pt-90 lg-pt-70 pb-110 lg-pb-70 mt-170 xl-mt-120">
      <div class="container">
        <div class="row">
          <div class="col-xl-8 m-auto text-center">
            <div class="title-one mb-40 lg-mb-20">
              <h2 class="font-garamond fs-xl text-white">
                Any Inquiry? Feel free To contact Us.
              </h2>
            </div>
            <a href="contact.html" class="btn-nine text-uppercase"><span>SEND MESSAGE</span></a>
          </div>
        </div>
      </div>
      <img src="images/lazy.svg" data-src="images/shape/shape_30.svg" alt="" class="lazy-img shapes shape_01" />
    </div>
    <!-- /.fancy-banner-five -->

    <!--
    =====================================================
      Footer Three
    =====================================================
    -->
    <div class="footer-three">
      <div class="container container-large">
        <div class="bg-wrapper position-relative z-1">
          <div class="row">
            <div class="col-xl-3 mb-40 lg-mb-60">
              <div class="footer-intro pe-xxl-5 pe-xl-3">
                <div class="logo mb-15">
                  <a href="index.html">
                    <img src="images/logo/logo_06.svg" alt="" />
                  </a>
                </div>
                <!-- logo -->
                <p class="mb-45 lg-mb-30">
                  11910 Clyde Rapid Suite 210, Wil, Virginia, USA
                </p>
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
                <img src="images/lazy.svg" data-src="images/shape/shape_52.svg" alt=""
                  class="lazy-img ms-auto d-none d-xl-block" />
              </div>
            </div>
            <div class="col-lg-2 col-md-6 mb-30">
              <div class="footer-nav">
                <h5 class="footer-title">Links</h5>
                <ul class="footer-nav-link style-none">
                  <li><a href="index.html">Home</a></li>
                  <li>
                    <a href="dashboard/membership.html" target="_blank">Membership</a>
                  </li>
                  <li><a href="about_us_01.html">About Company</a></li>
                  <li><a href="blog_01.html">Blog</a></li>
                </ul>
              </div>
            </div>
            <div class="col-xl-2 col-lg-3 col-md-6 mb-30">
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
            <div class="col-xl-2 col-lg-3 col-md-6 mb-30">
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
            <div class="col-xl-3 col-lg-4 col-md-6 mb-30">
              <h5 class="footer-title">Newsletters</h5>
              <p class="pt-5">Join & get important new regularly</p>
              <form action="#" class="newsletter-form position-relative">
                <input type="email" placeholder="Enter your email" />
                <button class="fw-500 fs-16 text-white tran3s">Send</button>
              </form>
              <span class="fs-14 opacity-75">We only send interesting and relevant emails.</span>
            </div>
          </div>
        </div>
        <!-- /.bg-wrapper -->
        <div class="bottom-footer">
          <div class="d-md-flex justify-content-center justify-content-md-between align-items-center">
            <ul class="style-none bottom-nav d-flex justify-content-center">
              <li><a href="faq.html">Privacy &amp; Terms</a></li>
              <li><a href="contact.html">Contact Us</a></li>
            </ul>
            <p class="mb-15 text-center text-lg-start fs-16 order-md-first">
              Copyright @2024 Homy inc.
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- /.footer-three -->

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
                  <form id="loginForm" action="./controller/auth/login.php" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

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
													<span class="placeholder_icon"><span class="passVicon"><img src="images/icon/icon_68.svg" alt=""></span></span>
                          <div class="text-danger small error-password"></div>
												</div>
											</div>

											<div class="col-12">
												<div class="agreement-checkbox d-flex justify-content-between align-items-center">
													<div>
														<input type="checkbox" id="remember" name="remember" value="1">
														<label for="remember">Remember Me</label>
													</div>
													<a href="#" onclick="openForgotModal(event)">Forget Password?</a>
												</div>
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

                          <span class="placeholder_icon"><span class="regPassIcon"><img src="images/icon/icon_68.svg" alt=""></span></span>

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

                          <span class="placeholder_icon"><span class="regCPassIcon"><img src="images/icon/icon_68.svg" alt=""></span></span>

                          <?php if (isset($_SESSION['field_errors']['confirm_password'])): ?>
                            <div class="text-danger small">
                              <?php echo $_SESSION['field_errors']['confirm_password']; ?>
                            </div>
                          <?php endif; ?>
                        </div>
                      </div>

                      <!-- Role -->
                      <div class="btn-group w-100 mb-3">
                        <input type="radio" class="btn-check" name="role" id="tenant" value="tenant"
                          <?php echo (!isset($_SESSION['field_errors']['role']) || $_SESSION['field_errors']['role'] == 'tenant') ? 'is-invalid' : ''; ?>>
                        <label class="btn btn-outline-dark w-50" for="tenant">Tenant</label>
  
                        <input type="radio" class="btn-check" name="role" id="landlord" value="landlord"
                          <?php echo (isset($_SESSION['field_errors']['role']) && $_SESSION['field_errors']['role'] == 'landlord') ? 'is-invalid' : ''; ?>>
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
														<input type="checkbox" id="terms" name="terms" class="<?php echo isset($_SESSION['field_errors']['terms']) ? 'is-invalid' : ''; ?>">
														<label for="terms">By hitting the "Register" button, you agree to the <a href="#">Terms conditions</a> & <a href="#">Privacy Policy</a></label>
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
  
</body>

</html>