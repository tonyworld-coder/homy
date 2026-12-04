<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode([
        "status" => "error"
    ]);
    exit;
}

$user_id = $_SESSION['user_id'];

// ===========================
// GET DATA
// ===========================
$full_name = trim($_POST['full_name'] ?? '');
$phone = trim($_POST['phone'] ?? '');

// ===========================
// VALIDATION
// ===========================
$errors = [];

if ($full_name === '') {
    $errors['full_name'] = "Full name required";
}

if ($phone === '') {
    $errors['phone'] = "Phone number required";
}

if (!empty($errors)) {
    echo json_encode([
        "status" => "validation",
        "errors" => $errors
    ]);
    exit;
}

// ===========================
// GET CURRENT USER
// ===========================
$stmt = $conn->prepare("
    SELECT fullname, tel,
    profile_picture
    FROM users
    WHERE id=?
");

$stmt->bind_param("i", $user_id);
$stmt->execute();

$current = $stmt->get_result()->fetch_assoc();

$profilePicture = $current['profile_picture'];

// ===========================
// PROFILE IMAGE
// ===========================
if (!empty($_FILES['profile_picture']['name'])) {

    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    $name = $_FILES['profile_picture']['name'];
    $tmp = $_FILES['profile_picture']['tmp_name'];
    $size = $_FILES['profile_picture']['size'];
    $error = $_FILES['profile_picture']['error'];

    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

    if (!in_array($ext, $allowed)) {

        echo json_encode([
            "status" => "error",
            "message" => "Invalid image type"
        ]);

        exit;
    }

    if ($size > 2 * 1024 * 1024) {

        echo json_encode([
            "status" => "error",
            "message" => "Image too large"
        ]);

        exit;
    }

    if ($error !== 0) {

        echo json_encode([
            "status" => "error",
            "message" => "Upload failed"
        ]);

        exit;
    }

    $uploadDir = "../../dashboard/images/profile/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // DELETE OLD IMAGE
    if (!empty($profilePicture)) {

        $oldPath = $uploadDir . $profilePicture;

        if (file_exists($oldPath)) {
            unlink($oldPath);
        }
    }

    // SAVE NEW IMAGE
    $newName = bin2hex(random_bytes(8)) . '.' . $ext;

    move_uploaded_file($tmp, $uploadDir . $newName);

    $profilePicture = $newName;
}

// ===========================
// CHECK CHANGES
// ===========================
$hasNewProfilePicture = !empty($_FILES['profile_picture']['name']);

if (
    $current['fullname'] === $full_name &&
    $current['tel'] === $phone &&
    !$hasNewProfilePicture

) {
    echo json_encode([
        "status" => "nochange"
    ]);
    exit;
}

// ===========================
// UPDATE USER
// ===========================
$stmt = $conn->prepare("
    UPDATE users
    SET fullname=?, tel=?, profile_picture=?
    WHERE id=?
");

$stmt->bind_param(
    "sssi",
    $full_name,
    $phone,
    $profilePicture,
    $user_id
);

$stmt->execute();

echo json_encode([
    "status" => "success"
]);
