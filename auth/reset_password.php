<?php
session_start();
include '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $new_pass = $_POST['password'];
    $confirm = $_POST['confirm_password'];
    $email = $_SESSION['reset_email'];

    if ($new_pass !== $confirm) {
        echo "<script>alert('❌ Passwords do not match'); window.history.back();</script>";
        exit();
    }

    $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("UPDATE users SET password = ?, reset_code = NULL WHERE email = ?");
    $stmt->bind_param("ss", $hashed, $email);
    if ($stmt->execute()) {
        session_destroy();
        echo "<script>alert('✅ Password reset successful!'); window.location.href='login.php';</script>";
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html>
<head><title>Reset Password</title></head>
<body>
<link rel="stylesheet" href="../css/reset.css">
<div class="container">
  <h2>Set New Password</h2>
  <form method="POST">
    <input type="password" name="password" placeholder="New Password" required><br>
    <input type="password" name="confirm_password" placeholder="Confirm Password" required><br>
    <button type="submit">Reset Password</button>
  </form>
</div>
</body>
</html>
