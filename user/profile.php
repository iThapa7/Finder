<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$sql = "SELECT name, email, phone, gender, dob, created_at, photo_path FROM users WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($name, $email, $phone, $gender, $dob, $created_at, $photo_path);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Your Profile</title>
    <link rel="stylesheet" href="../css/dashboard.css">
    <style>
        .profile-card {
            background: rgba(255, 255, 255, 0.15);
            padding: 2rem;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.35);
            max-width: 500px;
            margin: 2rem auto;
            text-align: center;
        }

        .profile-card h2 {
            margin-top: 0;
            font-size: 2rem;
            color: #e3f2fd;
        }

        .profile-card p {
            font-size: 1.1rem;
            color: #cfd8dc;
            margin: 0.4rem 0;
        }

        .profile-pic {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            margin-bottom: 1rem;
            border: 3px solid #fff;
        }

        .edit-btn {
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>User Profile</h1>
        <div class="profile-card">
            <?php if ($photo_path): ?>
                <img src="../uploads/<?= htmlspecialchars($photo_path) ?>" alt="Profile Photo" class="profile-pic">
            <?php endif; ?>

            <h2><?= htmlspecialchars($name) ?></h2>
            <p><strong>Email:</strong> <?= htmlspecialchars($email) ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($phone ?: 'N/A') ?></p>
            <p><strong>Gender:</strong> <?= htmlspecialchars($gender ?: 'N/A') ?></p>
            <p><strong>Date of Birth:</strong> <?= $dob ? date("F j, Y", strtotime($dob)) : 'N/A' ?></p>
            <p><strong>Joined:</strong> <?= date("F j, Y", strtotime($created_at)) ?></p>

            <a href="edit_profile.php">
                <button class="edit-btn">Edit Profile</button>
            </a>
        </div>
    </div>
</body>
</html>
