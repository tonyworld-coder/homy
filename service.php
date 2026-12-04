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
                    <a href="#" data-bs-toggle="modal" data-bs-target="#loginModal" class="btn-one"><i
                        class="fa-regular fa-lock"></i> <span>Login</span></a>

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
                    <a class="nav-link" href="listing.php">Listing </a>
                  </li>
                  <li class="nav-item dropdown mega-dropdown-sm">
                    <a class="nav-link dropdown-toggle active" href="#" role="button" data-bs-toggle="dropdown"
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
                                <a href="#" class="dropdown-item active"><span>Services</span></a>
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
    =============================================
      Inner Banner
    ============================================== 
    -->
    <div class="inner-banner-two inner-banner z-1 pt-160 lg-pt-130 pb-160 xl-pb-120 md-pb-80 position-relative"
      style="background-image: url(images/media/img_49.jpg)">
      <div class="container">
        <div class="row">
          <div class="col-lg-6">
            <h3 class="mb-35 xl-mb-20 pt-15">Our Services</h3>
            <ul
              class="theme-breadcrumb style-none d-inline-flex align-items-center justify-content-center position-relative z-1 bottom-line">
              <li><a href="index.php">Home</a></li>
              <li>/</li>
              <li>Services</li>
            </ul>
          </div>
          <div class="col-lg-6">
            <p class="sub-heading">
              Over 745,000 listings, apartments, lots and plots available now!
            </p>
          </div>
        </div>
      </div>
    </div>
    <!-- /.inner-banner-two -->

    <!-- 
    =============================================
      BLock Feature Eleven
    ============================================== 
    -->
    <div class="block-feature-eleven mt-150 xl-mt-100">
      <div class="container container-large">
        <div class="row">
          <div class="col-lg-5">
            <div class="title-one md-mb-40">
              <h3>
                1,230+
                <span>Companies
                  <img src="images/lazy.svg" data-src="images/shape/title_shape_10.svg" alt=""
                    class="lazy-img" /></span>Trust by us.
              </h3>
            </div>
            <!-- /.title-one -->
          </div>
          <div class="col-xxl-6 col-lg-7 ms-auto">
            <p class="fs-24 lh-lg mb-30 color-dark">
              Your leading real estate advocate, transforming houses into
              dreams. Trust us to expertly guide you home. 745,000 apartments
              & home for sell, rent & mortgage.
            </p>
            <div class="d-inline-flex flex-wrap align-items-center">
              <a href="about_us.html" class="btn-five md rounded-0 mt-20 me-5"><span>More Details</span></a>
              <a href="contact.html" class="btn-three mt-20"><span>Request a Callback</span>
                <i class="fa-light fa-arrow-right-long"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.block-feature-eleven -->

    <!--
    =====================================================
      Partner Section Two
    =====================================================
    -->
    <div class="partner-section-two mt-100 lg-mt-80">
      <div class="container container-large">
        <div class="wrapper bottom-border pb-55 lg-pb-40">
          <div class="partner-logo-two">
            <div class="item">
              <img src="images/logo/p_logo_07.png" alt="" />
            </div>
            <div class="item">
              <img src="images/logo/p_logo_08.png" alt="" />
            </div>
            <div class="item">
              <img src="images/logo/p_logo_09.png" alt="" />
            </div>
            <div class="item">
              <img src="images/logo/p_logo_10.png" alt="" />
            </div>
            <div class="item">
              <img src="images/logo/p_logo_11.png" alt="" />
            </div>
            <div class="item">
              <img src="images/logo/p_logo_12.png" alt="" />
            </div>
            <div class="item">
              <img src="images/logo/p_logo_09.png" alt="" />
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- /.partner-section-two -->

    <!--
    =====================================================
      BLock Feature Seven
    =====================================================
    -->
    <div class="block-feature-seven position-relative z-1 mt-150 xl-mt-120 lg-mt-100">
      <div class="container container-large">
        <div class="position-relative">
          <div class="text-center wow fadeInUp">
            <div class="title-one">
              <h3>
                <span>We’r Here
                  <img src="images/lazy.svg" data-src="images/shape/title_shape_10.svg" alt=""
                    class="lazy-img" /></span>to help you
              </h3>
              <p class="fs-22 mt-xs">Explore featured properties for sale.</p>
            </div>
            <!-- /.title-one -->
          </div>

          <div class="wrapper position-relative z-1 mt-45 lg-mt-20 mb-100 lg-mb-50">
            <div class="row gx-xxl-5">
              <div class="col-lg-4 col-md-6 wow fadeInUp">
                <div class="card-style-two overflow-hidden position-relative z-1 mt-30">
                  <img src="images/lazy.svg" data-src="images/media/img_19.webp" alt="" class="lazy-img w-100 tran5s" />
                  <div class="content text-center">
                    <div class="btn-line tran3s fw-500 text-uppercase">
                      BUY PROPERTY
                    </div>
                    <h4 class="mt-15 mb-35">Explore Home & Buy</h4>
                    <a href="listing_02.html" class="btn-four rounded-circle m-auto"><i
                        class="bi bi-arrow-up-right"></i></a>
                  </div>
                  <!-- /.content -->
                </div>
                <!-- /.card-style-two -->
              </div>
              <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.1s">
                <div class="card-style-two overflow-hidden position-relative z-1 mt-30">
                  <img src="images/lazy.svg" data-src="images/media/img_20.webp" alt="" class="lazy-img w-100 tran5s" />
                  <div class="content text-center">
                    <div class="btn-line tran3s fw-500 text-uppercase">
                      RENT PROPERTY
                    </div>
                    <h4 class="mt-15 mb-35">List & Sell Quickly</h4>
                    <a href="listing_02.html" class="btn-four rounded-circle m-auto"><i
                        class="bi bi-arrow-up-right"></i></a>
                  </div>
                  <!-- /.content -->
                </div>
                <!-- /.card-style-two -->
              </div>
              <div class="col-lg-4 col-md-6 wow fadeInUp" data-wow-delay="0.2s">
                <div class="card-style-two overflow-hidden position-relative z-1 mt-30">
                  <img src="images/lazy.svg" data-src="images/media/img_21.webp" alt="" class="lazy-img w-100 tran5s" />
                  <div class="content text-center">
                    <div class="btn-line tran3s fw-500 text-uppercase">
                      SELL PROPERTY
                    </div>
                    <h4 class="mt-15 mb-35">Discover & get Rental</h4>
                    <a href="listing_02.html" class="btn-four rounded-circle m-auto"><i
                        class="bi bi-arrow-up-right"></i></a>
                  </div>
                  <!-- /.content -->
                </div>
                <!-- /.card-style-two -->
              </div>
            </div>
          </div>
          <!-- /.wrapper -->
        </div>
      </div>
    </div>
    <!-- /.block-feature-seven -->

    <!--
    =====================================================
      BLock Feature Seventeen
    =====================================================
    -->
    <div class="block-feature-seventeen dark-bg position-relative z-1 pt-120 xl-pt-80 pb-140 xl-pb-80">
      <div class="container">
        <div class="row">
          <div class="col-xl-8 m-auto">
            <div class="title-one text-center wow fadeInUp mb-40 lg-mb-20">
              <h3 class="text-white">
                Core
                <span>Services<img src="images/lazy.svg" data-src="images/shape/title_shape_07.svg" alt=""
                    class="lazy-img" /></span>
              </h3>
              <p class="fs-22 color-dark text-white">
                Over 745K listings of apartments, lots, plots - available
                today.
              </p>
            </div>
            <!-- /.title-one -->
          </div>
        </div>
        <div class="row gx-xxl-5">
          <div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp">
            <div class="card-style-ten rounded-0 d-flex align-items-start flex-column w-100 h-100">
              <div class="icon d-flex align-items-center justify-content-center rounded-circle tran3s">
                <img src="images/lazy.svg" data-src="images/icon/icon_69.svg" alt="" class="lazy-img" />
              </div>
              <h6>Buy a home</h6>
              <p>
                Explore homy’s 2 million+ homes and uncover your ideal living
                space.
              </p>
              <a href="service_details.html" class="btn-twelve sm mt-auto">Buy Home</a>
            </div>
            <!-- /.card-style-ten -->
          </div>
          <div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp" data-wow-delay="0.1s">
            <div class="card-style-ten rounded-0 d-flex align-items-start flex-column w-100 h-100">
              <div class="icon d-flex align-items-center justify-content-center rounded-circle tran3s">
                <img src="images/lazy.svg" data-src="images/icon/icon_70.svg" alt="" class="lazy-img" />
              </div>
              <h6>Rent a Home</h6>
              <p>
                Discover a rental you'll love on homy, thanks to 35+ filters.
              </p>
              <a href="service_details.html" class="btn-twelve sm mt-auto">Rent Home</a>
            </div>
            <!-- /.card-style-ten -->
          </div>
          <div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp" data-wow-delay="0.2s">
            <div class="card-style-ten rounded-0 d-flex align-items-start flex-column w-100 h-100">
              <div class="icon d-flex align-items-center justify-content-center rounded-circle tran3s">
                <img src="images/lazy.svg" data-src="images/icon/icon_71.svg" alt="" class="lazy-img" />
              </div>
              <h6>Sell Home</h6>
              <p>
                List, sell, thrive – with our top-notch real estate agency.
              </p>
              <a href="service_details.html" class="btn-twelve sm mt-auto">Sell Home</a>
            </div>
            <!-- /.card-style-ten -->
          </div>
          <div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp">
            <div class="card-style-ten rounded-0 d-flex align-items-start flex-column w-100 h-100">
              <div class="icon d-flex align-items-center justify-content-center rounded-circle tran3s">
                <img src="images/lazy.svg" data-src="images/icon/icon_69.svg" alt="" class="lazy-img" />
              </div>
              <h6>Mortgage</h6>
              <p>
                Explore homy’s 2 million+ homes and uncover your ideal living
                space.
              </p>
              <a href="service_details.html" class="btn-twelve sm mt-auto">Buy Home</a>
            </div>
            <!-- /.card-style-ten -->
          </div>
          <div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp" data-wow-delay="0.1s">
            <div class="card-style-ten rounded-0 d-flex align-items-start flex-column w-100 h-100">
              <div class="icon d-flex align-items-center justify-content-center rounded-circle tran3s">
                <img src="images/lazy.svg" data-src="images/icon/icon_70.svg" alt="" class="lazy-img" />
              </div>
              <h6>Consulting</h6>
              <p>
                Discover a rental you'll love on homy, thanks to 35+ filters.
              </p>
              <a href="service_details.html" class="btn-twelve sm mt-auto">Rent Home</a>
            </div>
            <!-- /.card-style-ten -->
          </div>
          <div class="col-lg-4 col-md-6 d-flex mt-40 wow fadeInUp" data-wow-delay="0.2s">
            <div class="card-style-ten rounded-0 d-flex align-items-start flex-column w-100 h-100">
              <div class="icon d-flex align-items-center justify-content-center rounded-circle tran3s">
                <img src="images/lazy.svg" data-src="images/icon/icon_71.svg" alt="" class="lazy-img" />
              </div>
              <h6>Property Managements</h6>
              <p>
                List, sell, thrive – with our top-notch real estate agency.
              </p>
              <a href="service_details.html" class="btn-twelve sm mt-auto">Sell Home</a>
            </div>
            <!-- /.card-style-ten -->
          </div>
        </div>
      </div>
      <img src="images/lazy.svg" data-src="images/shape/shape_75.svg" alt="" class="lazy-img shapes shape_01" />
      <img src="images/lazy.svg" data-src="images/shape/shape_76.svg" alt="" class="lazy-img shapes shape_02" />
    </div>
    <!-- /.block-feature-seventeen -->

    <!-- 
    =============================================
      BLock Feature Ten
    ============================================== 
    -->
    <div class="block-feature-ten mt-170 xl-mt-120 md-mt-100 mb-150 xl-mb-100">
      <div class="container container-large">
        <div class="row">
          <div class="col-xxl-5 col-lg-6 ms-auto order-lg-last wow fadeInRight">
            <div class="pb-45">
              <div class="title-one mb-70 lg-mb-50">
                <div class="upper-title">Why US</div>
                <h3>Find you Dream Home Easily.</h3>
              </div>
              <!-- /.title-one -->
              <div class="accordion accordion-style-one top-bottom-line p0 mb-80 lg-mb-50" id="accordionOne">
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapseOne" aria-expanded="false" aria-controls="collapseOne">
                      Advance Search
                    </button>
                  </h2>
                  <div id="collapseOne" class="accordion-collapse collapse show" data-bs-parent="#accordionOne">
                    <div class="accordion-body">
                      <p>
                        It only takes 5 minutes. Set-up is smooth & simple,
                        with fully customisable filter to the right one.
                      </p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                      Exert Agents for any help
                    </button>
                  </h2>
                  <div id="collapseTwo" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                    <div class="accordion-body">
                      <p>
                        It only takes 5 minutes. Set-up is smooth & simple,
                        with fully customisable filter to the right one.
                      </p>
                    </div>
                  </div>
                </div>
                <div class="accordion-item">
                  <h2 class="accordion-header">
                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                      data-bs-target="#collapseThree" aria-expanded="true" aria-controls="collapseThree">
                      Protected payments, every time
                    </button>
                  </h2>
                  <div id="collapseThree" class="accordion-collapse collapse" data-bs-parent="#accordionOne">
                    <div class="accordion-body">
                      <p>
                        It only takes 5 minutes. Set-up is smooth & simple,
                        with fully customisable filter to the right one.
                      </p>
                    </div>
                  </div>
                </div>
              </div>
              <a href="contact.html" class="btn-five rounded-0">Contact us</a>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="media-gallery position-relative z-1 h-100 wow fadeInLeft">
              <div class="bg" style="background-image: url(images/media/img_56.jpg)">
                <div class="card-style-three p0">
                  <div class="bg-wrapper text-center">
                    <h3>07+</h3>
                    <p>Years Experience <br />with proud.</p>
                  </div>
                </div>
                <img src="images/lazy.svg" data-src="images/assets/screen_05.webp" alt="" class="lazy-img screen_01" />
              </div>
            </div>
            <!-- /.media-gallery -->
          </div>
        </div>
      </div>
    </div>
    <!-- /.block-feature-ten -->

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
                <input type="email" placeholder="Email address" class="rounded-0" />
                <button class="rounded-0">Get Started</button>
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

    <!-- ################### Search Modal ####################### -->
    <!-- Modal -->
    <div class="modal fade" id="searchModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content d-flex justify-content-center">
          <form action="#">
            <input type="text" placeholder="Buy Apartments, Rent Condos, Sell Houses" />
            <button><i class="fa-light fa-arrow-right-long"></i></button>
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