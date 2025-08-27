<?php
// PHP logic remains the same as before
error_reporting(E_ALL);
ini_set('display_errors', 1);
include '../includes/db.php';

$name = $email = $gender = $dob = '';
$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $dob = $_POST['dob'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "❌ Invalid email format.";
    }
    if ($password !== $confirm) {
        $errors[] = "❌ Passwords do not match.";
    }

    $checkStmt = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $checkStmt->store_result();
    if ($checkStmt->num_rows > 0) {
        $errors[] = "⚠️ Email already registered.";
    }
    $checkStmt->close();

    if (empty($errors)) {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (name, email, gender, dob, password) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $gender, $dob, $hashedPassword);

        if ($stmt->execute()) {
            echo "<script>alert('✅ Registration successful! You can now log in.'); window.location.href='login.php';</script>";
            exit();
        } else {
            $errors[] = "Registration failed: " . $stmt->error;
        }
        $stmt->close();
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Create ID - Finder</title>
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
  max-width: 450px;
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
    <!-- Left side: Gradient / Image -->
    <div class="col-md-6 left">
      <div>
        <h1>Welcome to Finder</h1>
        <p>Create your account easily and start exploring!</p>
      </div>
    </div>

    <!-- Right side: Form -->
    <div class="col-md-6 right">
      <div class="card p-4">
        <div class="text-center">
          <h2 class="fw-bold">FINDER</h2>
          <img src="../assets/finder.png" alt="Finder Logo" class="logo" />
          <p class="text-muted">CREATE ID</p>
        </div>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
          <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
              <div><?= htmlspecialchars($error) ?></div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <!-- Form: 2-column layout -->
        <form action="register.php" method="post">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required value="<?= htmlspecialchars($name) ?>">
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Date of Birth</label>
              <input type="date" name="dob" class="form-control" required value="<?= htmlspecialchars($dob) ?>">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Gender</label>
              <select name="gender" class="form-select" required>
                <option value="" disabled <?= ($gender === '') ? 'selected' : '' ?>>Select Gender</option>
                <option value="Male" <?= ($gender === "Male") ? "selected" : "" ?>>Male</option>
                <option value="Female" <?= ($gender === "Female") ? "selected" : "" ?>>Female</option>
                <option value="Other" <?= ($gender === "Other") ? "selected" : "" ?>>Other</option>
              </select>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required value="<?= htmlspecialchars($email) ?>">
            </div>
          </div>

          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label">Confirm Password</label>
              <input type="password" name="confirm_password" class="form-control" required>
            </div>
          </div>

          <button type="submit" class="btn btn-primary w-100">CREATE ACCOUNT</button>
        </form>

        <p class="text-center mt-3 mb-0">
          Already have an account? <a href="login.php" class="text-decoration-none">Login</a>
        </p>
      </div>
    </div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>