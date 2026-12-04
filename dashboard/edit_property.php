<?php
// LINK TO AUTH PAGE
require_once('../controller/auth/auth.php');

// CALL TO DATABASE
require_once __DIR__ . '/../config/database.php';

// 🚫 BLOCK UNAUTHORIZED USER
if (!isset($_SESSION['user_id'])) {
    header("Location: ../index.php");
    exit;
}

// 🚫 BLOCK TENANTS
if ($_SESSION['user_role'] !== 'landlord' && $_SESSION['user_role'] !== 'admin') {
    header("Location: ./dashboard.php?error=access_denied");
    exit;
}

if (!isset($_GET['id'])) {
    die("Invalid request");
}

$property_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

// SELECT/GET USER PROFILE PICTURE 
$stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// 🔐 GET ONLY OWNER PROPERTY
$stmt = $conn->prepare("
  SELECT * FROM properties 
  WHERE id = ? AND user_id = ? AND status != 'deleted'
");
$stmt->bind_param("ii", $property_id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Property not found");
}

$property = $result->fetch_assoc();

// =====================
// FETCH SELECTED AMENITIES
// =====================
$amenitiesStmt = $conn->prepare("
  SELECT amenity_id FROM property_amenities WHERE property_id = ?
");
$amenitiesStmt->bind_param("i", $property_id);
$amenitiesStmt->execute();

$resultAmen = $amenitiesStmt->get_result();

$selectedAmenities = [];

while ($rowAmen = $resultAmen->fetch_assoc()) {
    $selectedAmenities[] = $rowAmen['amenity_id'];
}

// PROPERTY IMAGES SECTION
$imgStmt = $conn->prepare("SELECT id, image FROM property_images WHERE property_id=?");
$imgStmt->bind_param("i", $property_id);
$imgStmt->execute();
$images = $imgStmt->get_result();

// PROPERTY DOCUMENTS SECTION
$docStmt = $conn->prepare("SELECT id, document, doc_type FROM property_documents WHERE property_id=?");
$docStmt->bind_param("i", $property_id);
$docStmt->execute();
$docs = $docStmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="keywords" content="Real estate, Property sale, Property buy">
    <meta name="description" content="Homy is a beautiful website template designed for Real Estate Agency.">
    <meta property="og:site_name" content="Homy">
    <meta property="og:url" content="https://creativegigstf.com/">
    <meta property="og:type" content="website">
    <meta property="og:title" content="Homy-Real Estate HTML5 Template & Dashboard">
    <meta name='og:image' content='../images/assets/ogg.png'>
    <!-- For IE -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!-- For Resposive Device -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- For Window Tab Color -->
    <!-- Chrome, Firefox OS and Opera -->
    <meta name="theme-color" content="#0D1A1C">
    <!-- Windows Phone -->
    <meta name="msapplication-navbutton-color" content="#0D1A1C">
    <!-- iOS Safari -->
    <meta name="apple-mobile-web-app-status-bar-style" content="#0D1A1C">
    <title>Homy-Real Estate HTML5 Template & Dashboard</title>
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="56x56" href="../images/fav-icon/icon.png">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" type="text/css" href="../css/bootstrap.min.css" media="all">
    <!-- Main style sheet -->
    <link rel="stylesheet" type="text/css" href="../css/style.min.css" media="all">
    <!-- responsive style sheet -->
    <link rel="stylesheet" type="text/css" href="../css/responsive.css" media="all">

    <link rel="stylesheet" type="text/css" href="../css/main.css" media="all">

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
                <div class="icon"><img src="../images/loader.gif" alt="" class="m-auto d-block" width="64"></div>
            </div>
        </div>

        <!-- 
        =============================================
            Dashboard Aside Menu
        ============================================== 
        -->
        <aside class="dash-aside-navbar">
            <div class="position-relative">
                <div class="logo d-md-block d-flex align-items-center justify-content-between plr bottom-line pb-30">
                    <a href="../index.php">
                        <img src="../images/logo/logo_01.svg" alt="">
                    </a>
                    <button class="close-btn d-block d-md-none"><i class="fa-light fa-circle-xmark"></i></button>
                </div>
                <nav class="dasboard-main-nav pt-30 pb-30 bottom-line">
                    <ul class="style-none">
                        <li class="plr">
                            <a href="dashboard.php" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_1.svg" alt="">
                                <span>Dashboard</span>
                            </a>
                        </li>
                        <li class="plr">
                            <a href="deals.php" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_2.svg" alt="">
                                <span>Deals</span>
                            </a>
                        </li>
                        <li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
                        <li>
                            <div class="nav-title">Settings</div>
                        </li>
                        <?php if ($_SESSION['user_role'] === 'admin'): ?>
                            <li class="plr">
                                <a href="restore_users.php" class="d-flex w-100 align-items-center">
                                    <img src="images/icon/icon_3.svg" alt="">
                                    <span>Restore Users</span>
                                </a>
                            </li>
                            <li class="plr">
                                <a href="review_listings.php" class="d-flex w-100 align-items-center">
                                    <img src="images/icon/icon_6.svg" alt="">
                                    <span>Review Listings</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="plr">
                            <a href="account_settings.php" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_4.svg" alt="">
                                <span>Account Settings</span>
                            </a>
                        </li>
                        <li class="plr">
                            <a href="membership.html" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_5.svg" alt="">
                                <span>Membership</span>
                            </a>
                        </li>
                        <li class="bottom-line pt-30 lg-pt-20 mb-40 lg-mb-30"></li>
                        <li>
                            <div class="nav-title">Listing</div>
                        </li>
                        <?php if ($_SESSION['user_role'] === 'landlord' || $_SESSION['user_role'] === 'admin'): ?>
                            <li class="plr">
                                <a href="properties_list.php" class="d-flex w-100 align-items-center">
                                    <img src="images/icon/icon_6.svg" alt="">
                                    <span>My Properties</span>
                                </a>
                            </li>
                            <li class="plr">
                                <a href="add_property.php" class="d-flex w-100 align-items-center">
                                    <img src="images/icon/icon_7.svg" alt="">
                                    <span>Add New Property</span>
                                </a>
                            </li>
                        <?php endif; ?>
                        <li class="plr">
                            <a href="favourites.html" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_8.svg" alt="">
                                <span>Favourites</span>
                            </a>
                        </li>
                        <li class="plr">
                            <a href="saved-search.html" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_9.svg" alt="">
                                <span>Saved Search</span>
                            </a>
                        </li>
                        <li class="plr">
                            <a href="review.html" class="d-flex w-100 align-items-center">
                                <img src="images/icon/icon_10.svg" alt="">
                                <span>Reviews</span>
                            </a>
                        </li>
                    </ul>
                </nav>
                <!-- /.dasboard-main-nav -->
                <div class="profile-complete-status bottom-line pb-35 plr">
                    <div class="progress-value fw-500">82%</div>
                    <div class="progress-line position-relative">
                        <div class="inner-line" style="width:80%;"></div>
                    </div>
                    <p>Profile Complete</p>
                </div>
                <!-- /.profile-complete-status -->

                <div class="plr">
                    <a href="../controller/auth/logout.php" class="d-flex w-100 align-items-center logout-btn">
                        <div class="icon tran3s d-flex align-items-center justify-content-center rounded-circle"><img
                                src="images/icon/icon_41.svg" alt=""></div>
                        <span>Logout</span>
                    </a>
                </div>
            </div>
        </aside>
        <!-- /.dash-aside-navbar -->

        <!-- 
        =============================================
            Dashboard Body
        ============================================== 
        -->
        <div class="dashboard-body">
            <div class="position-relative">
                <!-- ************************ Header **************************** -->
                <header class="dashboard-header">
                    <div class="d-flex align-items-center justify-content-end">
                        <h4 class="m0 d-none d-lg-block">Edit Property</h4>
                        <button class="dash-mobile-nav-toggler d-block d-md-none me-auto">
                            <span></span>
                        </button>
                        <form action="#" class="search-form ms-auto">
                            <input type="text" placeholder="Search here..">
                            <button><img src="../images/lazy.svg" data-src="images/icon/icon_43.svg" alt=""
                                    class="lazy-img m-auto"></button>
                        </form>
                        <div class="profile-notification position-relative dropdown-center ms-3 ms-md-5 me-4">
                            <button class="noti-btn dropdown-toggle" type="button" id="notification-dropdown"
                                data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                <img src="../images/lazy.svg" data-src="images/icon/icon_11.svg" alt=""
                                    class="lazy-img">
                                <div class="badge-pill"></div>
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="notification-dropdown">
                                <li>
                                    <h4>Notification</h4>
                                    <ul class="style-none notify-list">
                                        <li class="d-flex align-items-center unread">
                                            <img src="../images/lazy.svg" data-src="images/icon/icon_36.svg" alt=""
                                                class="lazy-img icon">
                                            <div class="flex-fill ps-2">
                                                <h6>You have 3 new mails</h6>
                                                <span class="time">3 hours ago</span>
                                            </div>
                                        </li>
                                        <li class="d-flex align-items-center">
                                            <img src="../images/lazy.svg" data-src="images/icon/icon_37.svg" alt=""
                                                class="lazy-img icon">
                                            <div class="flex-fill ps-2">
                                                <h6>Your listing post has been approved</h6>
                                                <span class="time">1 day ago</span>
                                            </div>
                                        </li>
                                        <li class="d-flex align-items-center unread">
                                            <img src="../images/lazy.svg" data-src="images/icon/icon_38.svg" alt=""
                                                class="lazy-img icon">
                                            <div class="flex-fill ps-2">
                                                <h6>Your meeting is cancelled</h6>
                                                <span class="time">3 days ago</span>
                                            </div>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                        </div>
                        <div class="user-data position-relative">
                            <button class="user-avatar online position-relative rounded-circle dropdown-toggle" type="button" id="profile-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
                                <?php $user_profile_image = "images/profile/" . $user['profile_picture']; ?>
                                <img
                                    src="../images/lazy.svg" data-src="<?= !empty($user['profile_picture']) ? $user_profile_image : 'images/avatar.png' ?>"
                                    alt="" class="lazy-img" id="profilePrev" style="height: 100%; width: 100%; object-fit: contain;">
                            </button>
                            <!-- /.user-avatar -->
                            <div class="user-name-data">
                                <ul class="dropdown-menu" aria-labelledby="profile-dropdown">
                                   <li>
                                        <a class="dropdown-item d-flex align-items-center"
                                            href="account_settings.php"><img src="../images/lazy.svg"
                                                data-src="images/icon/icon_4.svg" alt="" class="lazy-img"><span
                                                class="ms-2 ps-1">Account Settings</span></a>
                                    </li>
                                    <li>
										<a class="dropdown-item d-flex align-items-center" href="../controller/auth/logout.php"><img src="../images/lazy.svg" data-src="images/icon/logout.png" alt="" class="lazy-img"><span class="ms-2 ps-1">Logout</span></a>
									</li>
                                </ul>
                            </div>
                        </div>
                        <!-- /.user-data -->
                    </div>
                </header>
                <!-- End Header -->

                <h2 class="main-title d-block d-lg-none">Add New Property</h2>

                <form method="post" id="editPropertyForm" enctype="multipart/form-data">
                    <div class="bg-white card-box border-20">
                        <h4 class="dash-title-three">Overview</h4>
                        <input type="hidden" name="property_id" value="<?= $property['id'] ?>">
                        <div class="dash-input-wrapper mb-30">
                            <label for="">Property Title*</label>
                            <input type="text" name="title" id="title"
                                value="<?= htmlspecialchars($property['title']) ?>">
                            <div class="error-title text-danger small"></div>
                        </div>
                        <!-- /.dash-input-wrapper -->
                        <div class="dash-input-wrapper mb-30">
                            <label for="">Description*</label>
                            <textarea class="size-lg" name="description"
                                id="description"><?= htmlspecialchars($property['description']) ?></textarea>
                            <div class="error-description text-danger small"></div>
                        </div>
                        <!-- /.dash-input-wrapper -->
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Category*</label>
                                    <select class="nice-select" name="category" id="category">
                                        <option value="" disabled selected>Apartments</option>
                                        <option value="1" <?= $property['category'] === '1' ? 'selected' : '' ?>>Self
                                            Contain (Single Room)
                                        </option>
                                        <option value="2" <?= $property['category'] === '2' ? 'selected' : '' ?>>
                                            Apartment / Flat
                                        </option>
                                        <option value="3" <?= $property['category'] === '3' ? 'selected' : '' ?>>
                                            Duplex / House
                                        </option>
                                        <option value="4" <?= $property['category'] === '4' ? 'selected' : '' ?>>
                                            Villa
                                        </option>
                                        <option value="5" <?= $property['category'] === '5' ? 'selected' : '' ?>>
                                            Commercial Property
                                        </option>
                                        <option value="6" <?= $property['category'] === '6' ? 'selected' : '' ?>>
                                            Land
                                        </option>
                                        <option value="7" <?= $property['category'] === '7' ? 'selected' : '' ?>>
                                            Office Space
                                        </option>
                                        <option value="8" <?= $property['category'] === '8' ? 'selected' : '' ?>>
                                            Shop / Retail Space
                                        </option>
                                    </select>
                                    <div class="error-category text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Listed in*</label>
                                    <select class="nice-select" name="listing_type" id="listing_type">
                                        <option value="" disabled selected>All Listing</option>
                                        <option value="sell" <?= $property['listing_type'] === 'sell' ? 'selected' : '' ?>>
                                            Sell
                                        </option>
                                        <option value="rent" <?= $property['listing_type'] === 'rent' ? 'selected' : '' ?>>
                                            Rent
                                        </option>
                                    </select>
                                    <div class="error-listing_type text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Price*</label>
                                    <input type="text" name="price" id="price" value="<?= number_format((float)$property['price'], 0, '.', ',') ?>"
                                        inputmode="numeric">
                                    <div class="error-price text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                        </div>
                    </div>
                    <!-- /.card-box -->
                    <div class="bg-white card-box border-20 mt-40">
                        <h4 class="dash-title-three">Listing Details</h4>
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Size in ft*</label>
                                    <input type="text" name="size" id="size"
                                        value="<?= htmlspecialchars($property['size'] ?? '') ?>">
                                    <div class="error-size text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Bedrooms</label>
                                    <select class="nice-select" name="bedrooms" id="bedrooms">
                                        <option value="0" <?= $property['bedrooms'] == 0 ? 'selected' : '' ?>>0</option>
                                        <option value="1" <?= $property['bedrooms'] == 1 ? 'selected' : '' ?>>1</option>
                                        <option value="2" <?= $property['bedrooms'] == 2 ? 'selected' : '' ?>>2</option>
                                        <option value="3" <?= $property['bedrooms'] == 3 ? 'selected' : '' ?>>3</option>
                                        <option value="4" <?= $property['bedrooms'] == 4 ? 'selected' : '' ?>>4</option>
                                        <option value="5" <?= $property['bedrooms'] == 5 ? 'selected' : '' ?>>5</option>
                                    </select>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Bathrooms</label>
                                    <select class="nice-select" name="bathrooms" id="bathrooms">
                                        <option value="0" <?= $property['bathrooms'] == 0 ? 'selected' : '' ?>>0</option>
                                        <option value="1" <?= $property['bathrooms'] == 1 ? 'selected' : '' ?>>1</option>
                                        <option value="2" <?= $property['bathrooms'] == 2 ? 'selected' : '' ?>>2</option>
                                        <option value="3" <?= $property['bathrooms'] == 3 ? 'selected' : '' ?>>3</option>
                                        <option value="4" <?= $property['bathrooms'] == 4 ? 'selected' : '' ?>>4</option>
                                        <option value="5" <?= $property['bathrooms'] == 5 ? 'selected' : '' ?>>5</option>
                                    </select>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Garages</label>
                                    <select class="nice-select" name="garage" id="garage">
                                        <option value="0" <?= $property['garage'] == 0 ? 'selected' : '' ?>>0</option>
                                        <option value="1" <?= $property['garage'] == 1 ? 'selected' : '' ?>>1</option>
                                        <option value="2" <?= $property['garage'] == 2 ? 'selected' : '' ?>>2</option>
                                        <option value="3" <?= $property['garage'] == 3 ? 'selected' : '' ?>>3</option>
                                        <option value="4" <?= $property['garage'] == 4 ? 'selected' : '' ?>>4</option>
                                        <option value="5" <?= $property['garage'] == 5 ? 'selected' : '' ?>>5</option>
                                    </select>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Garage Size</label>
                                    <input type="text" name="garage_size" id="garage_size"
                                        value="<?= htmlspecialchars($property['garage_size'] ?? '') ?>">
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Year Built</label>
                                    <input type="text" name="year_built" id="year_built"
                                        value="<?= htmlspecialchars($property['year_built'] ?? '') ?>">
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-30">
                                    <label for="">Floors No</label>
                                    <select class="nice-select" name="floors" id="floors">
                                        <option value="0" <?= $property['floors'] == 0 ? 'selected' : '' ?>>Ground</option>
                                        <option value="1" <?= $property['floors'] == 1 ? 'selected' : '' ?>>1</option>
                                        <option value="2" <?= $property['floors'] == 2 ? 'selected' : '' ?>>2</option>
                                        <option value="3" <?= $property['floors'] == 3 ? 'selected' : '' ?>>3</option>
                                        <option value="4" <?= $property['floors'] == 4 ? 'selected' : '' ?>>4</option>
                                        <option value="5" <?= $property['floors'] == 5 ? 'selected' : '' ?>>5</option>
                                    </select>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                        </div>
                    </div>
                    <!-- /.card-box -->

                    <div class="bg-white card-box border-20 mt-40">
                        <h4 class="dash-title-three">Photos of (Apartment, House, or Land)</h4>
                        <div class="dash-input-wrapper mb-20">
                            <label for="">File Attachment*</label>
                        </div>
                        <!-- /.dash-input-wrapper -->
                        <div class="row">
                            <?php while ($img = $images->fetch_assoc()): ?>
                                <?php $imgPath = "../uploads/user_$user_id/" . $img['image']; ?>

                                <div class="col-md-3 mb-3" id="image-<?= $img['id'] ?>">

                                    <div class="image-zoom">
                                        <img src="<?= file_exists($imgPath) ? $imgPath : '../images/placeholder.png' ?>"
                                            class="img-fluid rounded" style="height:150px; object-fit:cover; width:100%;">
                                    </div>

                                    <button type="button" class="btn btn-sm btn-danger w-100 mt-2 remove-image"
                                        data-id="<?= $img['id'] ?>">
                                        Remove
                                    </button>

                                </div>
                            <?php endwhile; ?>

                            <!-- PREVIEW -->
                            <h6 class="mt-3">New Images Preview</h6>
                            <div id="preview" class="row"></div>

                            <div class="mt-3">
                                <label>Add More Images</label>
                                <input type="file" name="images[]" id="images" multiple class="form-control">
                            </div>
                        </div>
                    </div>
                    <!-- /.card-box -->

                    <div class="bg-white card-box border-20 mt-40">
                        <h4 class="dash-title-three">Proof of ownership</h4>
                        <?php if (($property['status'] ?? '') === 'rejected' && !empty($property['rejection_note'])): ?>
                            <div class="alert alert-danger">
                                This proof was rejected: <?= htmlspecialchars($property['rejection_note']) ?>
                                Saving the listing sends it back for review.
                            </div>
                        <?php endif; ?>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-20">
                                    <label for="ownership_name">Name on the document*</label>
                                    <input type="text" name="ownership_name" id="ownership_name" value="<?= htmlspecialchars($property['ownership_name'] ?? '') ?>">
                                    <div class="error-ownership_name text-danger small"></div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="dash-input-wrapper mb-20">
                                    <label for="doc_type">Document type for new files</label>
                                    <select class="nice-select" name="doc_type" id="doc_type">
                                        <option value="">Select proof</option>
                                        <option value="Certificate of Occupancy">Certificate of Occupancy</option>
                                        <option value="Deed of Assignment">Deed of Assignment</option>
                                        <option value="Survey Plan">Survey Plan</option>
                                        <option value="Governor's Consent">Governor's Consent</option>
                                        <option value="Purchase Receipt">Purchase Receipt</option>
                                        <option value="Other">Other</option>
                                    </select>
                                    <div class="error-doc_type text-danger small"></div>
                                </div>
                            </div>
                        </div>
                        <div class="dash-input-wrapper mb-20">
                            <label for="">Upload Ownership Document*</label>
                        </div>
                        <!-- /.dash-input-wrapper -->
                        <ul>
                            <?php while ($doc = $docs->fetch_assoc()): ?>
                                <li id="doc-<?= $doc['id'] ?>">

                                    <a href="../controller/dashboard/view_document.php?id=<?= (int) $doc['id'] ?>" target="_blank">
                                        <?= htmlspecialchars($doc['doc_type'] ?: 'Ownership document') ?>
                                    </a>

                                    <button type="button" class="btn btn-sm btn-danger remove-doc"
                                        data-id="<?= $doc['id'] ?>">
                                        Remove
                                    </button>

                                </li>
                            <?php endwhile; ?>
                        </ul>

                        <!-- PREVIEW -->
                        <h6 class="mt-3">New Documents Preview</h6>
                        <div id="docPreview" class="row"></div>

                        <div class="mt-3">
                            <label>Add More Documents</label>
                            <input type="file" name="documents[]" multiple class="form-control">
                        </div>
                    </div>
                    <!-- /.card-box -->

                    <div class="bg-white card-box border-20 mt-40">
                        <h4 class="dash-title-three m0 pb-5">Select Amenities</h4>
                        <ul class="style-none d-flex flex-wrap filter-input">
                            <?php
                            $result = $conn->query("SELECT * FROM amenities");

                            while ($row = $result->fetch_assoc()):
                            ?>
                                <li>
                                    <input type="checkbox" name="amenities[]" value="<?= $row['id'] ?>"
                                        <?= in_array($row['id'], $selectedAmenities) ? 'checked' : '' ?>>
                                    <label><?= htmlspecialchars($row['name']) ?></label>
                                </li>
                            <?php endwhile; ?>
                        </ul>
                    </div>
                    <!-- /.card-box -->

                    <div class="bg-white card-box border-20 mt-40">
                        <h4 class="dash-title-three">Address & Location</h4>
                        <div class="row">
                            <div class="col-12">
                                <div class="dash-input-wrapper mb-25">
                                    <label for="">Address*</label>
                                    <input type="text" name="address" id="address"
                                        value="<?= htmlspecialchars($property['address'] ?? '') ?>">
                                    <div class="error-address text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-lg-4">
                                <div class="dash-input-wrapper mb-25">
                                    <label for="">Country*</label>
                                    <select class="nice-select" name="country" id="country">
                                        <option value="" disabled selected>Select Country</option>
                                    </select>
                                    <div class="error-country text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-lg-4">
                                <div class="dash-input-wrapper mb-25">
                                    <label for="">State*</label>
                                    <select class="nice-select" name="state" id="state">
                                        <option value="" disabled selected>Select State</option>
                                    </select>
                                    <div class="error-state text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                            <div class="col-lg-4">
                                <div class="dash-input-wrapper mb-25">
                                    <label for="">City*</label>
                                    <select class="nice-select" name="city" id="city">
                                        <option value="" disabled selected>Select City</option>
                                    </select>
                                    <div class="error-city text-danger small"></div>
                                </div>
                                <!-- /.dash-input-wrapper -->
                            </div>
                        </div>
                    </div>
                    <!-- /.card-box -->
                    <!-- Skipped File Message -->
                    <div id="uploadWarning" class="alert alert-warning d-none"></div>
                    <div class="button-group d-inline-flex align-items-center mt-30">

                        <button type="submit" class="dash-btn-two tran3s me-3" id="editPropertyBtn">
                            <span class="btn-text">Update Property</span>
                            <span class="spinner-border spinner-border-sm d-none" role="status"></span>
                        </button>
                        <a href="properties_list.php" class="dash-cancel-btn tran3s">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
        <!-- /.dashboard-body -->


        <!-- Modal -->
        <!-- DELETE CONFIRM MODAL -->
        <div class="modal fade" id="confirmDeleteModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">

                    <div class="modal-header">
                        <h5 class="modal-title">Confirm Action</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <div class="modal-body">
                        <p id="confirmMessage">Are you sure?</p>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                            Cancel
                        </button>
                        <button type="button" class="btn btn-danger" id="confirmDeleteBtn">
                            Yes, Remove
                        </button>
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
        <script src="../vendor/jquery.min.js"></script>
        <!-- Bootstrap JS -->
        <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
        <!-- WOW js -->
        <script src="../vendor/wow/wow.min.js"></script>
        <!-- Slick Slider -->
        <script src="../vendor/slick/slick.min.js"></script>
        <!-- Fancybox -->
        <script src="../vendor/fancybox/fancybox.umd.js"></script>
        <!-- Lazy -->
        <script src="../vendor/jquery.lazy.min.js"></script>
        <!-- js Counter -->
        <script src="../vendor/jquery.counterup.min.js"></script>
        <script src="../vendor/jquery.waypoints.min.js"></script>
        <!-- Nice Select -->
        <script src="../vendor/nice-select/jquery.nice-select.min.js"></script>
        <!-- validator js -->
        <script src="../vendor/validator.js"></script>

        <!-- Theme js -->
        <script src="../js/theme.js"></script>

        <script id="s0l9c1">
            const selectedCountry = "<?= $property['country'] ?? '' ?>";
            const selectedState = "<?= $property['state'] ?? '' ?>";
            const selectedCity = "<?= $property['city'] ?? '' ?>";
        </script>
        <!-- Edit Property js -->
        <script src="../js/dashboard/edit_property.js"></script>

        <!-- Session expired js -->
        <script>
            const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
        </script>
        <script src="../js/inactivity.js"></script>

    </div> <!-- /.main-page-wrapper -->
</body>

</html>