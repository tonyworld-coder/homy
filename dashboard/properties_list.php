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

// GET USER'S ID FROM SESSION 
$user_id = $_SESSION['user_id'];

// SELECT/GET USER PROFILE PICTURE 
$stmt = $conn->prepare("SELECT profile_picture FROM users WHERE id=?");
$stmt->bind_param("i", $user_id);
$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

// ✅ Fetch ONLY this user's properties
$stmt = $conn->prepare("SELECT * FROM properties WHERE user_id = ? AND status != 'deleted' AND deleted_at IS NULL ORDER BY id DESC");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
// PAGINATION 
$page = isset($_GET['page']) ? (int) $_GET['page'] : 1;
$limit = 6; // properties per page
$offset = ($page - 1) * $limit;

$countStmt = $conn->prepare("SELECT COUNT(*) as total FROM properties WHERE user_id = ? AND status != 'deleted' AND deleted_at IS NULL");
$countStmt->bind_param("i", $_SESSION['user_id']);
$countStmt->execute();
$countResult = $countStmt->get_result();
$total = $countResult->fetch_assoc()['total'];

$totalPages = ceil($total / $limit);

$stmt = $conn->prepare("
  SELECT * FROM properties 
  WHERE user_id = ?
  AND status != 'deleted' 
  AND deleted_at IS NULL
  ORDER BY id DESC 
  LIMIT ? OFFSET ?
");

$stmt->bind_param("iii", $_SESSION['user_id'], $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

$start = $offset + 1;
$end = min($offset + $limit, $total);

// SORT BY
$sort = $_GET['sort'] ?? 'newest';

$orderBy = "id DESC";

if ($sort === 'price_low') {
	$orderBy = "CAST(price AS UNSIGNED) ASC";
} elseif ($sort === 'price_high') {
	$orderBy = "CAST(price AS UNSIGNED) DESC";
}

$stmt = $conn->prepare("
  SELECT * FROM properties 
  WHERE user_id = ?
  AND status != 'deleted' 
  AND deleted_at IS NULL
  ORDER BY $orderBy 
  LIMIT ? OFFSET ?
");

$stmt->bind_param("iii", $_SESSION['user_id'], $limit, $offset);

$stmt->execute();
$result = $stmt->get_result();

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
	<!-- My Main CSS -->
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
								<a href="#" class="d-flex w-100 align-items-center active">
									<img src="images/icon/icon_6_active.svg" alt="">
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
						<h4 class="m0 d-none d-lg-block">My Properties</h4>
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
						<div class="d-none d-md-block me-3">
							<a href="add_property.php" class="btn-two"><span>Add Listing</span> <i
									class="fa-thin fa-arrow-up-right"></i></a>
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

				<h2 class="main-title d-block d-lg-none">My Properties</h2>
				<div class="d-sm-flex align-items-center justify-content-between mb-25">
					<p class="fs-16">
						Showing <span class="color-dark fw-500"><?= $start ?> - <?= $end ?></span> of <span
							class="color-dark fw-500"><?= $total ?></span> results
					</p>
					<form method="GET" id="sortForm">
						<div class="d-flex ms-auto xs-mt-30">
							<div class="short-filter d-flex align-items-center ms-sm-auto">
								<!-- KEEP CURRENT PAGE -->
								<input type="hidden" name="page" value="<?= $_GET['page'] ?? 1 ?>">
								<div class="fs-16 me-2">Sort by:</div>
								<select class="nice-select" name="sort" class="nice-select"
									onchange="this.form.submit()">

									<option value="newest" <?= ($_GET['sort'] ?? '') == 'newest' ? 'selected' : '' ?>>
										Newest
									</option>
									<option value="price_low" <?= ($_GET['sort'] ?? '') == 'price_low' ? 'selected' : '' ?>>
										Low Price
									</option>
									<option value="price_high" <?= ($_GET['sort'] ?? '') == 'price_high' ? 'selected' : '' ?>>
										High Price
									</option>
									<!-- <option value="best_seller">Best Seller</option> -->
									<!-- <option value="best_match">Best Match</option> -->
								</select>
							</div>
						</div>
					</form>
				</div>

				<!-- Success Message after successfully adding a property from add_property.php -->
				<?php if (isset($_GET['success'])): ?>
					<div class="alert alert-success property-success text-center">
						✅ Property submitted successfully. Awaiting approval.
					</div>
				<?php endif; ?>

				<div class="bg-white card-box p0 border-20">
					<div class="table-responsive pt-25 pb-25 pe-4 ps-4">
						<table class="table property-list-table">
							<thead>
								<tr>
									<th scope="col">Title</th>
									<th scope="col">Date</th>
									<th scope="col">Proof</th>
									<th scope="col">Status</th>
									<th scope="col">Action</th>
								</tr>
							</thead>
							<tbody class="border-0">


								<?php if ($result->num_rows > 0): ?>
									<?php while ($row = $result->fetch_assoc()): ?>
										<tr id="property-<?= $row['id'] ?>">
											<td>
												<div class="image-zoom">
													<div class="d-lg-flex align-items-center position-relative">
														<!-- PROPERTY IMAGE -->
														<?php
														$imgQuery = $conn->prepare("SELECT image FROM property_images WHERE property_id = ? LIMIT 1");
														$imgQuery->bind_param("i", $row['id']);
														$imgQuery->execute();
														$imgResult = $imgQuery->get_result();
														$img = $imgResult->fetch_assoc();
														?>
														<div>
															<img src="../uploads/user_<?= $user_id ?>/<?= $img['image'] ?? 'default.png' ?>"
																class="img-fluid rounded" style="height:150px; object-fit:cover;">
														</div>
														<div class="ps-lg-4 md-pt-10">
															<a href="../listing_details.php?id=<?= $row['id'] ?>"
																class="property-name tran3s color-dark fw-500 fs-20 stretched-link">
																<?= htmlspecialchars($row['title']) ?>
															</a>
															<div class="mt-2"><?= htmlspecialchars($row['address']) ?></div>
															<div class="small text-muted mb-1">
																<?= $row['city'] ?>, <?= $row['state'] ?>, <?= $row['country'] ?>
															</div>
															<strong class="price color-dark">₦<?= number_format($row['price']) ?>
															</strong>
														</div>
													</div>
												</div>
											</td>
											<td><?= date("d M, Y", strtotime($row['created_at'])) ?></td>
											<td>
												<?php
												$proofStmt = $conn->prepare("SELECT COUNT(*) AS total FROM property_documents WHERE property_id=?");
												$proofId = (int) $row['id'];
												$proofStmt->bind_param("i", $proofId);
												$proofStmt->execute();
												$proofCount = (int) $proofStmt->get_result()->fetch_assoc()['total'];
												echo $proofCount;
												?>
											</td>
											<td>
												<?php
												if ($row['status'] == 'pending') {
													$status = 'pending';
												} else if ($row['status'] == 'rejected') {
													$status = 'rejected';
												} else {
													$status = '';
												}
												?>
												<div class="property-status <?= $status ?>"><?= htmlspecialchars($row['status']) ?></div>
												<?php if ($row['status'] === 'rejected' && !empty($row['rejection_note'])): ?>
													<div class="small text-danger mt-1"><?= htmlspecialchars($row['rejection_note']) ?></div>
												<?php endif; ?>
											</td>
											<td>
												<div class="action-dots float-end">
													<button class="action-btn dropdown-toggle" type="button"
														data-bs-toggle="dropdown" aria-expanded="false">
														<span></span>
													</button>
													<ul class="dropdown-menu dropdown-menu-end">
														<li>
															<a class="dropdown-item"
																href="../listing_details.php?id=<?= $row['id'] ?>">
																<img src="../images/lazy.svg" data-src="images/icon/icon_18.svg"
																	alt="" class="lazy-img">
																View
															</a>
														</li>

														<li>
															<a class="dropdown-item"
																href="edit_property.php?id=<?= $row['id'] ?>">
																<img src="../images/lazy.svg" data-src="images/icon/icon_20.svg"
																	alt="" class="lazy-img">
																Edit
															</a>
														</li>
														<li>
															<a class="dropdown-item open-delete-modal" href="#"
																data-bs-toggle="modal" data-bs-target="#deletePropertyModal"
																data-id="<?= $row['id'] ?>">
																<img src="../images/lazy.svg" data-src="images/icon/icon_21.svg"
																	alt="" class="lazy-img">
																Delete
															</a>
														</li>
													</ul>
												</div>
											</td>
										</tr>
									<?php endwhile; ?>

								<?php else: ?>

									<div class="col-12">
										<div class="alert alert-info text-center">
											<i>You haven’t added any property yet.</i>
										</div>
									</div>

								<?php endif; ?>

							</tbody>
						</table>
						<!-- /.table property-list-table -->
					</div>
				</div>
				<!-- /.card-box -->

				<!-- PAGINATION -->
				<ul class="pagination custom-pagination">

					<?php
					// preserve sort
					$sort = $_GET['sort'] ?? 'newest';
					?>

					<!-- FIRST -->
					<li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
						<a class="page-link" href="?page=1&sort=<?= $sort ?>">« First</a>
					</li>

					<!-- PREVIOUS -->
					<li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
						<a class="page-link" href="?page=<?= $page - 1 ?>&sort=<?= $sort ?>">‹</a>
					</li>

					<?php
					$range = 2;

					for ($i = max(1, $page - $range); $i <= min($totalPages, $page + $range); $i++):
					?>
						<li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
							<a class="page-link" href="?page=<?= $i ?>&sort=<?= $sort ?>">
								<?= $i ?>
							</a>
						</li>
					<?php endfor; ?>

					<!-- NEXT -->
					<li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
						<a class="page-link" href="?page=<?= $page + 1 ?>&sort=<?= $sort ?>">›</a>
					</li>

					<!-- LAST -->
					<li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
						<a class="page-link" href="?page=<?= $totalPages ?>&sort=<?= $sort ?>">Last »</a>
					</li>

				</ul>
			</div>
		</div>
		<!-- /.dashboard-body -->


		<!-- Delete Account Modal -->
		<div class="modal fade" id="deleteAcctModal" tabindex="-1" aria-hidden="true">
			<div class="modal-dialog modal-fullscreen modal-dialog-centered">
				<div class="container">
					<div class="remove-account-popup text-center modal-content">
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						<img src="../images/lazy.svg" data-src="images/icon/icon_22.svg" alt="" class="lazy-img m-auto">
						<h2>Are you sure?</h2>
						<p>Are you sure to delete your account? All data will be lost.</p>
						<div class="button-group d-inline-flex justify-content-center align-items-center pt-15">
							<a href="#" class="confirm-btn fw-500 tran3s me-3">Yes</a>
							<button type="button" class="btn-close fw-500 ms-3" data-bs-dismiss="modal"
								aria-label="Close">Cancel</button>
						</div>
					</div>
					<!-- /.remove-account-popup -->
				</div>
			</div>
		</div>

		<!-- Delete Property Modal -->
		<div class="modal fade" id="deletePropertyModal" tabindex="-1" aria-hidden="true">
			<div class="modal-dialog modal-fullscreen modal-dialog-centered">
				<div class="container">
					<div class="remove-account-popup text-center modal-content">
						<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
						<img src="../images/lazy.svg" data-src="images/icon/icon_22.svg" alt="" class="lazy-img m-auto">
						<h2>Are you sure?</h2>
						<p>Are you sure to delete this Property?</p>
						<div class="button-group d-inline-flex justify-content-center align-items-center pt-15">
							<button class="confirm-btn fw-500 tran3s me-3 confirm-delete-btn"
								data-id="<?= $row['id'] ?>">Yes</button>
							<button type="button" class="btn-close fw-500 ms-3" data-bs-dismiss="modal"
								aria-label="Close">Cancel</button>
						</div>
					</div>
					<!-- /.remove-account-popup -->
				</div>
			</div>
		</div>

		<!-- Delete Property Confirmation Toast Msg -->
		<div class="position-fixed top-0 end-0 p-3" style="z-index: 9999">

			<div id="deleteToast" class="toast align-items-center text-bg-success border-0" role="alert">
				<div class="d-flex">
					<div class="toast-body">
						✅ Property deleted successfully
					</div>
					<button type="button" class="btn-close btn-close-white me-2 m-auto"
						data-bs-dismiss="toast"></button>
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

		<!-- Add property js -->
		<script src="../js/dashboard/properties_list.js"></script>

		<!-- Session expired js -->
		<script>
			const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
		</script>
		<script src="../js/inactivity.js"></script>

		<?php if (isset($_GET['updated'])): ?>
			<script>
				document.addEventListener("DOMContentLoaded", function() {
					setTimeout(() => {
						showToast("Property updated successfully", "success");
					}, 1000);

					// Remove ?updated=1 from URL without reload
					if (window.history.replaceState) {
						const url = new URL(window.location);
						url.searchParams.delete("updated");
						window.history.replaceState({}, document.title, url.pathname);
					}
				});
			</script>
		<?php endif; ?>

	</div> <!-- /.main-page-wrapper -->
</body>

</html>