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
if ($_SESSION['user_role'] !== 'admin') {
	header("Location: ./dashboard.php?error=access_denied");
	exit;
}

// GET USER'S ID FROM SESSION 
$user_id = $_SESSION['user_id'];

// SELECT & GET USER PROFILE PICTURE FROM DB
$stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// SELECT & GET ALL DELETED USERS FROM DB
// ===========================
// SEARCH
// ===========================
$search = trim($_GET['search'] ?? '');

// ===========================
// QUERY
// ===========================
if ($search !== '') {

	$keyword = "%{$search}%";

	$stmt = $conn->prepare("
        SELECT id, fullname, email, tel, deleted_at
        FROM users
        WHERE deleted_at IS NOT NULL
        AND (
            fullname LIKE ?
            OR email LIKE ?
            OR tel LIKE ?
        )
        ORDER BY deleted_at DESC
    ");

	$stmt->bind_param(
		"sss",
		$keyword,
		$keyword,
		$keyword
	);
} else {

	$stmt = $conn->prepare("
        SELECT id, fullname, email, tel, deleted_at
        FROM users
        WHERE deleted_at IS NOT NULL
        ORDER BY deleted_at DESC
    ");
}

$stmt->execute();

$users = $stmt->get_result();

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
	<!-- My Main style sheet -->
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
								<a href="#" class="d-flex w-100 align-items-center active">
									<img src="images/icon/icon_3_active.svg" alt="">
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
					<a href="#" class="d-flex w-100 align-items-center logout-btn">
						<div class="icon tran3s d-flex align-items-center justify-content-center rounded-circle"><img src="images/icon/icon_41.svg" alt=""></div>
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
						<h4 class="m0 d-none d-lg-block">Restore Users</h4>
						<button class="dash-mobile-nav-toggler d-block d-md-none me-auto">
							<span></span>
						</button>
						<form action="#" class="search-form ms-auto">
							<input type="text" placeholder="Search here..">
							<button><img src="../images/lazy.svg" data-src="images/icon/icon_43.svg" alt="" class="lazy-img m-auto"></button>
						</form>
						<div class="profile-notification position-relative dropdown-center ms-3 ms-md-5 me-4">
							<button class="noti-btn dropdown-toggle" type="button" id="notification-dropdown" data-bs-toggle="dropdown" data-bs-auto-close="outside" aria-expanded="false">
								<img src="../images/lazy.svg" data-src="images/icon/icon_11.svg" alt="" class="lazy-img">
								<div class="badge-pill"></div>
							</button>
							<ul class="dropdown-menu" aria-labelledby="notification-dropdown">
								<li>
									<h4>Notification</h4>
									<ul class="style-none notify-list">
										<li class="d-flex align-items-center unread">
											<img src="../images/lazy.svg" data-src="images/icon/icon_36.svg" alt="" class="lazy-img icon">
											<div class="flex-fill ps-2">
												<h6>You have 3 new mails</h6>
												<span class="time">3 hours ago</span>
											</div>
										</li>
										<li class="d-flex align-items-center">
											<img src="../images/lazy.svg" data-src="images/icon/icon_37.svg" alt="" class="lazy-img icon">
											<div class="flex-fill ps-2">
												<h6>Your listing post has been approved</h6>
												<span class="time">1 day ago</span>
											</div>
										</li>
										<li class="d-flex align-items-center unread">
											<img src="../images/lazy.svg" data-src="images/icon/icon_38.svg" alt="" class="lazy-img icon">
											<div class="flex-fill ps-2">
												<h6>Your meeting is cancelled</h6>
												<span class="time">3 days ago</span>
											</div>
										</li>
									</ul>
								</li>
							</ul>
						</div>
						<!-- <div class="d-none d-md-block me-3">
							<a href="add-property.html" class="btn-two"><span>Add Listing</span> <i class="fa-thin fa-arrow-up-right"></i></a>
						</div> -->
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
										<a class="dropdown-item d-flex align-items-center" href="account-settings.html"><img src="../images/lazy.svg" data-src="images/icon/icon_24.svg" alt="" class="lazy-img"><span class="ms-2 ps-1">Account Settings</span></a>
									</li>
									<li>
										<a class="dropdown-item d-flex align-items-center" href="#" data-bs-toggle="modal" data-bs-target="#deleteModal"><img src="../images/lazy.svg" data-src="images/icon/icon_25.svg" alt="" class="lazy-img"><span class="ms-2 ps-1">Delete Account</span></a>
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

				<!-- RESTORE USER SEARCH FORM -->
				<form method="GET" class="search-form ms-auto mb-4">

					<div class="position-relative d-flex align-items-center">

						<input
							type="text"
							name="search"
							class="form-control restore-search-input"
							placeholder="Search deleted users..."
							value="<?= htmlspecialchars($_GET['search'] ?? '') ?>">

						<button
							type="submit"
							class="restore-search-btn">

							<img
								src="../images/lazy.svg"
								data-src="images/icon/icon_43.svg"
								alt=""
								class="lazy-img m-auto">

						</button>

					</div>

				</form>

				<h2 class="main-title d-block d-lg-none">Restore Users</h2>

				<div class="bg-white card-box border-20">
					<?php if ($users->num_rows > 0): ?>

						<table class="table">

							<thead>
								<tr>
									<th>Name</th>
									<th>Email</th>
									<th>Phone</th>
									<th>Deleted At</th>
									<th>Action</th>
								</tr>
							</thead>

							<tbody>

								<?php while ($user = $users->fetch_assoc()): ?>

									<tr>

										<td><?= htmlspecialchars($user['fullname']) ?></td>

										<td><?= htmlspecialchars($user['email']) ?></td>

										<td><?= htmlspecialchars($user['tel']) ?></td>

										<td><?= $user['deleted_at'] ?></td>

										<td>

											<button
												class="btn btn-success restore-user"
												data-id="<?= $user['id'] ?>">

												Restore

											</button>

										</td>

									</tr>

								<?php endwhile; ?>

							</tbody>

						</table>

					<?php else: ?>

						<div class="alert alert-info text-center">

							<i>
								<?= $search !== ''
									? 'No deleted users matched your search.'
									: 'No deleted users found.' ?>
							</i>

						</div>

					<?php endif; ?>
				</div>
			</div>
		</div>
		<!-- /.dashboard-body -->


		<!-- Restore Users Modal -->
		<div class="modal fade" id="restoreModal" tabindex="-1">

			<div class="modal-dialog modal-dialog-centered">

				<div class="modal-content">

					<div class="modal-header">
						<h5 class="modal-title">
							Restore User
						</h5>

						<button type="button"
							class="btn-close"
							data-bs-dismiss="modal"></button>
					</div>

					<div class="modal-body">
						Restore this user account and properties?
					</div>

					<div class="modal-footer">

						<button type="button"
							class="btn btn-secondary"
							data-bs-dismiss="modal">
							Cancel
						</button>

						<button type="button"
							class="btn btn-success"
							id="confirmRestoreBtn">
							Restore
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

		<!-- Restore Users js -->
		<script src="../js/dashboard/restore_users.js"></script>

		<!-- Session expired js -->
		<script>
			const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
		</script>
		<script src="../js/inactivity.js"></script>
	</div> <!-- /.main-page-wrapper -->
</body>

</html>