<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

// GET PROPERTY ID
if (!isset($_GET['id'])) {
    header("Location: ../../dashboard/properties_list.php");
    exit;
}

$property_id = (int) $_GET['id'];

// FETCH PROPERTY
$stmt = $conn->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->bind_param("i", $property_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: ../../dashboard/properties_list.php");
    exit;
}

$property = $result->fetch_assoc();

// 🔐 ACCESS CONTROL
if ($property['status'] !== 'approved') {

    // allow only owner
    if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] != $property['user_id']) {
        header("Location: ../../dashboard/properties_list.php");
        exit;
    }

}
?>