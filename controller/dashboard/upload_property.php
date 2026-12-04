<?php
session_start();

require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

// =====================
// AUTH CHECK
// =====================
if (!isset($_SESSION['user_id'])) {
  http_response_code(401);
  echo json_encode(["status" => "error", "message" => "Unauthorized"]);
  exit;
}

// USER ROLE CHECK & PAGE PROTECTION
if (
  !isset($_SESSION['user_id']) ||
  ($_SESSION['user_role'] !== 'landlord' && $_SESSION['user_role'] !== 'admin')
) {

  echo json_encode([
    "status" => "error",
    "message" => "Unauthorized"
  ]);
  exit;
}

// =====================
// SAFE INPUTS
// =====================
$data = [
  'title' => $_POST['title'] ?? '',
  'description' => $_POST['description'] ?? '',
  'category' => $_POST['category'] ?? '',
  'listing_type' => $_POST['listing_type'] ?? '',
  'price' => $_POST['price'] ?? '',
  'size' => $_POST['size'] ?? '',
  'bedrooms' => $_POST['bedrooms'] ?? 0,
  'bathrooms' => $_POST['bathrooms'] ?? 0,
  'garage' => $_POST['garage'] ?? 0,
  'garage_size' => $_POST['garage_size'] ?? 0,
  'year_built' => $_POST['year_built'] ?? 0,
  'floors' => $_POST['floors'] ?? 0,
  'country' => $_POST['country'] ?? '',
  'state' => $_POST['state'] ?? '',
  'city' => $_POST['city'] ?? '',
  'address' => $_POST['address'] ?? ''
];

$errors = [];

// =====================
// VALIDATION
// =====================
if (!$data['title'])
  $errors['title'] = "Title is required";
if (!$data['description'])
  $errors['description'] = "Description is required";
if (!$data['category'])
  $errors['category'] = "Select a category";
if (!$data['listing_type'])
  $errors['listing_type'] = "Select listing type";
if (!isset($data['price']) || !is_numeric($data['price']) || $data['price'] <= 0) {
  $errors['price'] = "Enter a valid price";
}
if (!$data['size'] || $data['size'] <= 0)
  $errors['size'] = "Enter valid size";
if (!$data['address'])
  $errors['address'] = "Address is required";
if (!$data['country'])
  $errors['country'] = "Select country";
if (!$data['state'])
  $errors['state'] = "Select state";
if (!$data['city'])
  $errors['city'] = "Select city";

$ownershipName = trim($_POST['ownership_name'] ?? '');
$docType = trim($_POST['doc_type'] ?? '');
$allowedDocTypes = [
  'Certificate of Occupancy',
  'Deed of Assignment',
  'Survey Plan',
  "Governor's Consent",
  'Purchase Receipt',
  'Other',
];

if ($ownershipName === '') {
  $errors['ownership_name'] = "Enter the name on the ownership document";
}
if (!in_array($docType, $allowedDocTypes, true)) {
  $errors['doc_type'] = "Select the type of ownership proof";
}

if (empty($_FILES['images']['name'][0])) {
  $errors['images'] = "Upload property images";
}

if (empty($_FILES['documents']['name'][0])) {
  $errors['documents'] = "Upload ownership documents";
}

// STOP IF ERRORS
if (!empty($errors)) {
  echo json_encode([
    "status" => "error",
    "errors" => $errors
  ]);
  exit;
}

// =====================
// INSERT PROPERTY
// =====================
$stmt = $conn->prepare("
INSERT INTO properties 
(user_id,title,description,category,listing_type,price,size,bedrooms,bathrooms,garage,garage_size,year_built,floors,country,state,city,address,ownership_name,status)
VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?, 'pending')
");

$stmt->bind_param(
  "issssdiiiiiiisssss",
  $_SESSION['user_id'],
  $data['title'],
  $data['description'],
  $data['category'],
  $data['listing_type'],
  $data['price'],
  $data['size'],
  $data['bedrooms'],
  $data['bathrooms'],
  $data['garage'],
  $data['garage_size'],
  $data['year_built'],
  $data['floors'],
  $data['country'],
  $data['state'],
  $data['city'],
  $data['address'],
  $ownershipName
);

$stmt->execute();
$property_id = $stmt->insert_id;

// =====================
// AMENITIES
// =====================
if (!empty($_POST['amenities'])) {
  foreach ($_POST['amenities'] as $a) {
    $stmt = $conn->prepare("INSERT INTO property_amenities (property_id, amenity_id) VALUES (?,?)");
    $stmt->bind_param("ii", $property_id, $a);
    $stmt->execute();
  }
}

// =====================
// CREATE USER FOLDERS
// =====================
$userId = $_SESSION['user_id'];

$uploadDir = "../../uploads/user_$userId/";
$docDir = "../../documents/user_$userId/";

if (!is_dir($uploadDir))
  mkdir($uploadDir, 0777, true);
if (!is_dir($docDir))
  mkdir($docDir, 0777, true);


// =====================
// TRACK SKIPPED FILES
// =====================
$skippedImages = [];
$skippedDocs = [];


// =====================
// IMAGES UPLOAD
// =====================
$allowedImages = ['jpg', 'jpeg', 'png', 'webp', 'jfif'];
$maxImageSize = 2 * 1024 * 1024; // 2MB

if (!empty($_FILES['images']['name'][0])) {

  foreach ($_FILES['images']['tmp_name'] as $key => $tmp) {

    $name = $_FILES['images']['name'][$key];
    $size = $_FILES['images']['size'][$key];
    $error = $_FILES['images']['error'][$key];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    // ❌ INVALID TYPE
    if (!in_array($ext, $allowedImages)) {
      $skippedImages[] = "$name (invalid type)";
      continue;
    }

    // ❌ ERROR
    if ($error !== 0) {
      $skippedImages[] = "$name (upload error)";
      continue;
    }

    // ❌ TOO LARGE
    if ($size > $maxImageSize) {
      $skippedImages[] = "$name (too large)";
      continue;
    }

    // ✅ UNIQUE NAME
    $fileName = bin2hex(random_bytes(8)) . '.' . $ext;

    if (move_uploaded_file($tmp, $uploadDir . $fileName)) {
      $stmt = $conn->prepare("INSERT INTO property_images (property_id, image) VALUES (?, ?)");
      $stmt->bind_param("is", $property_id, $fileName);
      $stmt->execute();
    }
  }
}


// =====================
// DOCUMENTS UPLOAD
// =====================
$allowedDocs = ['pdf', 'jpg', 'jpeg', 'png', 'webp', 'jfif'];
$maxDocSize = 5 * 1024 * 1024; // 5MB

if (!empty($_FILES['documents']['name'][0])) {

  foreach ($_FILES['documents']['tmp_name'] as $key => $tmp) {

    $name = $_FILES['documents']['name'][$key];
    $size = $_FILES['documents']['size'][$key];
    $error = $_FILES['documents']['error'][$key];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    // ❌ INVALID TYPE
    if (!in_array($ext, $allowedDocs)) {
      $skippedDocs[] = "$name (invalid type)";
      continue;
    }

    // ❌ ERROR
    if ($error !== 0) {
      $skippedDocs[] = "$name (upload error)";
      continue;
    }

    // ❌ TOO LARGE
    if ($size > $maxDocSize) {
      $skippedDocs[] = "$name (too large)";
      continue;
    }

    // ✅ UNIQUE NAME
    $fileName = bin2hex(random_bytes(8)) . '.' . $ext;

    if (move_uploaded_file($tmp, $docDir . $fileName)) {
      $stmt = $conn->prepare("INSERT INTO property_documents (property_id, document, doc_type) VALUES (?, ?, ?)");
      $stmt->bind_param("iss", $property_id, $fileName, $docType);
      $stmt->execute();
    }
  }
}


// =====================
// FINAL RESPONSE
// =====================
$response = [
  "status" => "success",
  "redirect" => "../dashboard/properties_list.php?success=1"
];

// ⚠️ INCLUDE WARNINGS
if (!empty($skippedImages) || !empty($skippedDocs)) {
  $response["warning"] = [
    "images" => $skippedImages,
    "documents" => $skippedDocs
  ];
}

echo json_encode($response);