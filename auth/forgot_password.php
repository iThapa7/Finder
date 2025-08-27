<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../includes/db.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $code = rand(100000, 999999);  // 6-digit code

    // Check if email exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows === 1) {
        // Save code in DB
        $stmt = $conn->prepare("UPDATE users SET reset_code = ? WHERE email = ?");
        $stmt->bind_param("ss", $code, $email);
        $stmt->execute();

        // Simulate sending email (replace with mail() or PHPMailer in production)
        $_SESSION['reset_email'] = $email;
        $_SESSION['reset_code'] = $code;

        // Send email (optional actual mail)
        mail($email, "Finder Password Reset Code", "Your password reset code is: $code");

        header("Location: verify_code.php");
        exit();
    } else {
        echo "<script>alert('❌ Email not found'); window.history.back();</script>";
    }
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html>
<head>
  <title>Forgot Password</title>
</head>
<body>
 <link rel="stylesheet" href="../css/reset.css">

<div class="container">
  <h2>Forgot Password</h2>
  <form method="POST">
    <input type="email" name="email" placeholder="Enter your registered email" required>
    <button type="submit">Send Code</button>
  </form>
</div> 
</body>
</html>
