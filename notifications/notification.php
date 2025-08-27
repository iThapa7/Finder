<?php
session_start();
include '../includes/db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Get latest 50 notifications
$sql = "SELECT id, message, link, created_at, is_seen
        FROM notifications 
        WHERE user_id = ? 
        ORDER BY created_at DESC 
        LIMIT 50";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Mark all unseen as seen
$update = $conn->prepare("UPDATE notifications SET is_seen = 1 WHERE user_id = ? AND is_seen = 0");
$update->bind_param("i", $user_id);
$update->execute();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications</title>
<style>
  body { font-family: Arial, sans-serif; background: #f8f9fa; padding: 30px; }
  .notif-box {
    background: #fff;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
  }
  .notif-time { color: #888; font-size: 12px; }
  a { color: #007bff; text-decoration: none; }
  a:hover { text-decoration: underline; }
</style>
</head>
<body>
  <h2>Your Notifications</h2>

  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="notif-box">
      <p><?= htmlspecialchars($row['message']) ?></p>
      <?php if (!empty($row['link'])): ?>
        <p><a href="<?= htmlspecialchars($row['link']) ?>">View</a></p>
      <?php endif; ?>
      <p class="notif-time"><?= htmlspecialchars($row['created_at']) ?></p>
    </div>
  <?php endwhile; ?>

</body>
</html>



