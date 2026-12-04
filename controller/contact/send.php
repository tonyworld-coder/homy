<?php
session_start();
require_once __DIR__ . '/../../config/database.php';

header('Content-Type: application/json');

$name = trim($_POST['name'] ?? '');
$email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
$message = trim($_POST['message'] ?? '');

if ($name === '' || !$email || $message === '') {
    echo json_encode([
        "type" => "danger",
        "message" => "Name, a valid email, and a message are required."
    ]);
    exit;
}

$stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $name, $email, $message);
$stmt->execute();

$admin = $conn->query("SELECT email FROM users WHERE role='admin' AND deleted_at IS NULL LIMIT 1");
$to = $admin ? ($admin->fetch_assoc()['email'] ?? '') : '';

if ($to !== '') {
    $body = "Name: $name\nEmail: $email\n\n$message";
    @mail($to, "Homy contact form", $body, "Reply-To: $email");
}

echo json_encode([
    "type" => "success",
    "message" => "Message received. We will get back to you."
]);
