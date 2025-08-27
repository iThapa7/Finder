<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch current user data
$sql = "SELECT name, phone, gender, dob, photo_path FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $phone, $gender, $dob, $photo_path);
$stmt->fetch();
$stmt->close();

$success = "";
$error = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $new_name = trim($_POST['name']);
    $new_phone = trim($_POST['phone']);
    $new_gender = $_POST['gender'];
    $new_dob = $_POST['dob'];

    $new_photo_path = $photo_path;

    // Handle profile image upload
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
        $targetDir = "../uploads/";
        $fileName = basename($_FILES["photo"]["name"]);
        $targetFilePath = $targetDir . time() . "_" . $fileName;
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

        // Allow only image files
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($fileType, $allowedTypes)) {
            if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFilePath)) {
                $new_photo_path = basename($targetFilePath);
            } else {
                $error = "Failed to upload image.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, and GIF files are allowed.";
        }
    }

    // Only update if no upload error
    if (!$error) {
        $sql = "UPDATE users SET name = ?, phone = ?, gender = ?, dob = ?, photo_path = ? WHERE user_id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("sssssi", $new_name, $new_phone, $new_gender, $new_dob, $new_photo_path, $user_id);
        if ($stmt->execute()) {
            $success = "Profile updated successfully.";
            $name = $new_name;
            $phone = $new_phone;
            $gender = $new_gender;
            $dob = $new_dob;
            $photo_path = $new_photo_path;
        } else {
            $error = "Failed to update profile.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <style>
        form {
            max-width: 600px;
            margin: 2rem auto;
            background: rgba(255, 255, 255, 0.1);
            padding: 2rem;
            border-radius: 14px;
            box-shadow: 0 8px 18px rgba(0, 0, 0, 0.4);
        }

        label {
            display: block;
            margin: 1rem 0 0.3rem;
            font-weight: 600;
        }

        input, select {
            width: 100%;
            padding: 0.7rem;
            font-size: 1rem;
            border-radius: 8px;
            border: none;
            outline: none;
            margin-bottom: 1rem;
        }

        input[type="file"] {
            padding: 0.5rem;
            background: #fff;
        }

        .form-actions {
            text-align: center;
        }

        .form-actions button {
            padding: 0.75rem 2rem;
        }

        .msg {
            text-align: center;
            font-weight: 600;
            margin-bottom: 1rem;
        }

        .msg.success {
            color: #2ecc71;
        }

        .msg.error {
            color: #e74c3c;
        }

        .back-btn {
            text-align: center;
            margin-top: 1rem;
        }

        .back-btn a {
            color: #f0f2f5;
            text-decoration: underline;
        }
        .back-btn {
            text-align: center;
            margin-top: 1.5rem;
            font-size: 1rem;
        }

        .back-btn a.btn-link {
            color: #f0f2f5;
            text-decoration: underline;
            font-weight: 500;
            transition: color 0.2s ease;
        }

        .back-btn a.btn-link:hover {
            color: #ffffff;
            text-shadow: 0 0 6px rgba(255, 255, 255, 0.4);
        }

    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Your Profile</h1>

        <?php if ($success): ?>
            <div class="msg success"><?= $success ?></div>
        <?php elseif ($error): ?>
            <div class="msg error"><?= $error ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
            <label for="name">Full Name:</label>
            <input type="text" name="name" id="name" value="<?= htmlspecialchars($name) ?>" required>

            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" value="<?= htmlspecialchars($phone) ?>">

            <label for="gender">Gender:</label>
            <select name="gender" id="gender">
                <option value="">-- Select --</option>
                <option value="Male" <?= ($gender === "Male") ? "selected" : "" ?>>Male</option>
                <option value="Female" <?= ($gender === "Female") ? "selected" : "" ?>>Female</option>
                <option value="Other" <?= ($gender === "Other") ? "selected" : "" ?>>Other</option>
            </select>

            <label for="dob">Date of Birth:</label>
            <input type="date" name="dob" id="dob" value="<?= htmlspecialchars($dob) ?>">

            <label for="photo">Profile Photo:</label>
            <input type="file" name="photo" id="photo" accept="image/*">

            <div class="form-actions">
                <button type="submit">Save Changes</button>
            </div>
        </form>

        <div class="back-btn">
            <a href="profile.php" class="btn-link">&larr; Back to Profile</a>
            &nbsp;|&nbsp;
            <a href="../dashboard.php" class="btn-link">🏠 Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
