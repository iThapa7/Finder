<?php
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input_code = $_POST['code'];

    if ($input_code == $_SESSION['reset_code']) {
        header("Location: reset_password.php");
        exit();
    } else {
        echo "<script>alert('❌ Invalid code'); window.history.back();</script>";
    }
}
?>

<!-- HTML -->
<!DOCTYPE html>
<html>
<head><title>Verify Code</title></head>

<body>
<link rel="stylesheet" href="../css/reset.css">
<div class="container">
  <h2>Enter the Code Sent to Your Email</h2> <!-- Move inside .container -->

  <form method="POST">
    <input type="text" name="code" placeholder="Enter 6-digit code" required>
    <button type="submit">Verify</button>
  </form>
</div>
</body>
</html>
