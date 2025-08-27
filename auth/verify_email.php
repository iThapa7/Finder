<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../includes/db.php';

// Check if verification code is in the URL
if (isset($_GET['code'])) {
    $code = $_GET['code'];

    // Check if code exists in DB
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE verification_code = ?");
    $stmt->bind_param("s", $code);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows == 1) {
        // Code is valid — mark as verified
        $stmt->bind_result($user_id);
        $stmt->fetch();

        // Clear code & mark as verified
        $update = $conn->prepare("UPDATE users SET verification_code = NULL, is_verified = TRUE WHERE user_id = ?");
        $update->bind_param("i", $user_id);
        $update->execute();

        echo "<script>alert('✅ Email verified! You can now log in.'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('❌ Invalid or expired verification link.'); window.location.href='register.php';</script>";
    }

    $stmt->close();
    $conn->close();
} else {
    echo "<script>alert('❗ No verification code provided.'); window.location.href='register.php';</script>";
}
?>
