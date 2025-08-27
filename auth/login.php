<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include '../includes/db.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = trim($_POST['email']);
    $password = $_POST['password'];

    // Escape input
    $input = mysqli_real_escape_string($conn, $input);

    // Allow login with email or username
    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ? OR name = ?");
    $stmt->bind_param("ss", $input, $input);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Store user info in session
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];

            header("Location: ../user/dashboard.php");
            exit();
        } else {
            $errors[] = "❌ Incorrect password.";
        }
    } else {
        $errors[] = "❌ User not found.";
    }
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Finder Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    html, body {
      height: 100%;
      margin: 0;
    }
    .split {
      height: 100vh;
    }
    .left {
      background: linear-gradient(135deg, #4facfe, #00f2fe);
      background-size: cover;
      position: relative;
      color: white;
      display: flex;
      justify-content: center;
      align-items: center;
      text-align: center;
      padding: 20px;
    }
    .left::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.5);
      z-index: 1;
    }
    .left > div {
      position: relative;
      z-index: 2;
    }
    .right {
      display: flex;
      justify-content: center;
      align-items: center;
      padding: 40px;
    }
    .card {
      border-radius: 15px;
      box-shadow: 0 8px 20px rgba(0,0,0,0.2);
      width: 100%;
      max-width: 400px;
    }
    .logo {
      width: 80px;
      margin-bottom: 10px;
    }
  </style>
</head>
<body>
<div class="container-fluid h-100">
  <div class="row h-100">
    <!-- Left side: background -->
    <div class="col-md-6 left">
      <div>
        <h1>Welcome Back!</h1>
        <p>Login to continue exploring Finder.</p>
      </div>
    </div>

    <!-- Right side: Login form -->
    <div class="col-md-6 right">
      <div class="card p-4">
        <div class="text-center">
          <h2 class="fw-bold">FINDER</h2>
          <img src="../assets/finder.png" alt="Finder Logo" class="logo" />
          <p class="text-muted">LOGIN OR SIGNUP</p>
        </div>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
              <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="login.php" method="post">
          <div class="mb-3">
            <label class="form-label">Username or Email</label>
            <input type="text" name="email" class="form-control" placeholder="Enter email or username" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Enter password" required>
          </div>
          <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>

        <div class="d-flex justify-content-between mt-3">
          <a href="forgot_password.php" class="text-decoration-none">Forgot Password?</a>
          <a href="register.php" class="text-decoration-none">Create ID</a>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>




