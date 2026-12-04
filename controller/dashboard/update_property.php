<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// =====================
// AUTH
// =====================
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["status" => "error", "message" => "Unauthorized"]);
    exit;
}

$user_id = $_SESSION['user_id'];

// =====================
// GET DATA
// =====================
$property_id = (int) ($_POST['property_id'] ?? 0);

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$price = str_replace(',', '', $_POST['price'] ?? '');
$category = $_POST['category'] ?? '';
$listing_type = $_POST['listing_type'] ?? '';

$size = trim($_POST['size'] ?? '') ?: null;
$bedrooms = $_POST['bedrooms'] !== '' ? (int) $_POST['bedrooms'] : null;
$bathrooms = $_POST['bathrooms'] !== '' ? (int) $_POST['bathrooms'] : null;
$garage = $_POST['garage'] !== '' ? (int) $_POST['garage'] : null;
$garage_size = trim($_POST['garage_size'] ?? '') ?: null;
$year_built = trim($_POST['year_built'] ?? '') ?: null;
$floors = $_POST['floors'] !== '' ? (int) $_POST['floors'] : null;

$address = trim($_POST['address'] ?? '');
$country = $_POST['country'] ?? '';
$state = $_POST['state'] ?? '';
$city = $_POST['city'] ?? '';
$ownershipName = trim($_POST['ownership_name'] ?? '');
$docType = trim($_POST['doc_type'] ?? '');

$amenities = $_POST['amenities'] ?? [];

// =====================
// VALIDATION
// =====================
$errors = [];

if ($title === '') $errors['title'] = "Title required";
if ($description === '') $errors['description'] = "Description required";
if ($price === '') $errors['price'] = "Price required";
if ($category === '') $errors['category'] = "Category required";
if ($listing_type === '') $errors['listing_type'] = "Listing type required";
if ($address === '') $errors['address'] = "Address required";
if ($country === '') $errors['country'] = "Country required";
if ($state === '') $errors['state'] = "State required";
if ($city === '') $errors['city'] = "City required";
if ($ownershipName === '') $errors['ownership_name'] = "Enter the name on the ownership document";
if (!empty($_FILES['documents']['name'][0]) && $docType === '') {
    $errors['doc_type'] = "Select the type of ownership proof";
}

if (!empty($errors)) {
    echo json_encode(["status" => "error", "errors" => $errors]);
    exit;
}

// =====================
// FETCH EXISTING DATA
// =====================
$checkStmt = $conn->prepare("SELECT * FROM properties WHERE id=? AND user_id=?");
$checkStmt->bind_param("ii", $property_id, $user_id);
$checkStmt->execute();
$existing = $checkStmt->get_result()->fetch_assoc();

// =====================
// CHECK MAIN FIELD CHANGES
// =====================
$noChange =
    $existing['title'] === $title &&
    $existing['description'] === $description &&
    $existing['price'] == $price &&
    $existing['category'] == $category &&
    $existing['listing_type'] === $listing_type &&
    $existing['size'] == $size &&
    $existing['bedrooms'] == $bedrooms &&
    $existing['bathrooms'] == $bathrooms &&
    $existing['garage'] == $garage &&
    $existing['garage_size'] == $garage_size &&
    $existing['year_built'] == $year_built &&
    $existing['floors'] == $floors &&
    $existing['address'] === $address &&
    $existing['country'] === $country &&
    $existing['state'] === $state &&
    $existing['city'] === $city &&
    ($existing['ownership_name'] ?? '') === $ownershipName;

// =====================
// CHECK AMENITIES CHANGE (FIXED POSITION)
// =====================
$existingAmenities = [];
$res = $conn->query("SELECT amenity_id FROM property_amenities WHERE property_id=$property_id");

while ($row = $res->fetch_assoc()) {
    $existingAmenities[] = (int)$row['amenity_id'];
}

sort($existingAmenities);

$incomingAmenities = array_map('intval', $amenities);
sort($incomingAmenities);

$amenitiesChanged = $existingAmenities !== $incomingAmenities;

// =====================
// FILE CHECK
// =====================
$hasNewImages = !empty($_FILES['images']['name'][0]);
$hasNewDocs = !empty($_FILES['documents']['name'][0]);

// =====================
// EXISTING FILE DELETION CHECK
// =====================
$deletedImages = json_decode($_POST['deleted_images'] ?? '[]', true);
$deletedDocs = json_decode($_POST['deleted_docs'] ?? '[]', true);

$hasDeletedImages = !empty($deletedImages);
$hasDeletedDocs = !empty($deletedDocs);

// =====================
// FINAL NO CHANGE CHECK
// =====================
if (
    $noChange &&
    !$amenitiesChanged &&
    !$hasNewImages &&
    !$hasNewDocs &&
    !$hasDeletedImages &&
    !$hasDeletedDocs
) {
    echo json_encode(["status" => "nochange"]);
    exit;
}

// =====================
// UPDATE PROPERTY
// =====================
$stmt = $conn->prepare("
UPDATE properties SET
title=?, description=?, price=?, category=?, listing_type=?,
size=?, bedrooms=?, bathrooms=?, garage=?, garage_size=?,
year_built=?, floors=?, address=?, country=?, state=?, city=?, ownership_name=?, status='pending', rejection_note=NULL
WHERE id=? AND user_id=?
");

$stmt->bind_param(
    "ssssssiiissssssssii",
    $title,
    $description,
    $price,
    $category,
    $listing_type,
    $size,
    $bedrooms,
    $bathrooms,
    $garage,
    $garage_size,
    $year_built,
    $floors,
    $address,
    $country,
    $state,
    $city,
    $ownershipName,
    $property_id,
    $user_id
);

$stmt->execute();

// =====================
// UPDATE AMENITIES
// =====================
$conn->query("DELETE FROM property_amenities WHERE property_id=$property_id");

if (!empty($amenities)) {
    $stmtIns = $conn->prepare("INSERT INTO property_amenities (property_id, amenity_id) VALUES (?, ?)");

    foreach ($amenities as $a) {
        $a = (int)$a;
        $stmtIns->bind_param("ii", $property_id, $a);
        $stmtIns->execute();
    }
}

// =====================
// FILE UPLOAD
// =====================
$imgDir = "../../uploads/user_$user_id/";
$docDir = "../../documents/user_$user_id/";

if (!is_dir($imgDir)) mkdir($imgDir, 0777, true);
if (!is_dir($docDir)) mkdir($docDir, 0777, true);

$skippedImages = [];
$skippedDocs = [];

// =====================
// IMAGES
// =====================
$allowedImages = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
$maxImageSize = 2 * 1024 * 1024;

if (!empty($_FILES['images']['name'][0])) {
    foreach ($_FILES['images']['tmp_name'] as $k => $tmp) {

        $name = $_FILES['images']['name'][$k];
        $size = $_FILES['images']['size'][$k];
        $error = $_FILES['images']['error'][$k];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedImages) || $error !== 0 || $size > $maxImageSize) {
            $skippedImages[] = $name;
            continue;
        }

        $fileName = bin2hex(random_bytes(8)) . '.' . $ext;

        if (move_uploaded_file($tmp, $imgDir . $fileName)) {
            $stmt = $conn->prepare("INSERT INTO property_images (property_id,image) VALUES (?,?)");
            $stmt->bind_param("is", $property_id, $fileName);
            $stmt->execute();
        }
    }
}

// =====================
// DOCUMENTS
// =====================
$allowedDocs = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'jfif'];
$maxDocSize = 5 * 1024 * 1024;

if (!empty($_FILES['documents']['name'][0])) {
    foreach ($_FILES['documents']['tmp_name'] as $k => $tmp) {

        $name = $_FILES['documents']['name'][$k];
        $size = $_FILES['documents']['size'][$k];
        $error = $_FILES['documents']['error'][$k];
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        if (!in_array($ext, $allowedDocs) || $error !== 0 || $size > $maxDocSize) {
            $skippedDocs[] = $name;
            continue;
        }

        $fileName = bin2hex(random_bytes(8)) . '.' . $ext;

        if (move_uploaded_file($tmp, $docDir . $fileName)) {
            $stmt = $conn->prepare("INSERT INTO property_documents (property_id,document,doc_type) VALUES (?,?,?)");
            $stmt->bind_param("iss", $property_id, $fileName, $docType);
            $stmt->execute();
        }
    }
}

// =====================
// RESPONSE
// =====================
echo json_encode([
    "status" => "success",
    "warning" => [
        "images" => $skippedImages,
        "documents" => $skippedDocs
    ]
]);
