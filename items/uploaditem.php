<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id    = $_SESSION['user_id'];
$desc       = $_SESSION['description'] ?? '';
$date       = $_SESSION['date'] ?? '';
$location   = $_SESSION['location'] ?? '';
$contact    = $_SESSION['contact'] ?? '';
$image_path = $_SESSION['image_path'] ?? '';

if (empty($desc) || empty($image_path)) {
    echo "❌ Found items must include a description and image.";
    exit();
}

$sql = "INSERT INTO items (user_id, type, description, date, location, contact, image_path) VALUES (?, 'found', ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isssss", $user_id, $desc, $date, $location, $contact, $image_path);

if ($stmt->execute()) {
    unset($_SESSION['description'], $_SESSION['date'], $_SESSION['location'], $_SESSION['contact'], $_SESSION['image_path']);
    header("Location: success.php");
    exit();
} else {
    echo "❌ Failed to save found item.";
    exit();
}
?>